<?php

namespace App\Http\Controllers;

use App\Models\Adoption;
use App\Rules\MatchPassword;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreAdoptionRequest;
use App\Http\Requests\UpdateAdoptionRequest;
use App\Repositories\AdoptionRepository;
use App\Services\AdoptionService;

class AdoptionController extends Controller
{
    public function __construct(
        private AdoptionRepository $adoptionRepository,
        private AdoptionService $adoptionService
    ) {
        // Público: solo el catálogo de mascotas adoptables
        $this->middleware(['auth','verified'])->except(['publicIndex']);
    }

    /**
     * Catálogo PÚBLICO de mascotas adoptables (sin login)
     */
    public function publicIndex(Request $request)
    {
        $filters = [
            'search' => $request->input('search'),
            'specie_id' => $request->input('specie_id'),
            'raza' => $request->input('raza'),
        ];

        $pets = $this->adoptionRepository->getAdoptablePets($filters);
        $species = \App\Models\Specie::orderBy('nombre')->get();

        return view('adoptions.adoptionListPublic', compact('pets','species'));
    }

    /**
     * Listado de solicitudes de adopción
     * - Admin/Vet: ven todas las solicitudes
     * - Client: ve solo las suyas
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->hasAnyRole(['admin','vet'])) {
            $this->authorize('viewAny', Adoption::class);
            $adoptions = $this->adoptionRepository->getAllWithRelations();
            return view('adoptions.adoptionList', compact('adoptions'));
        }

        if ($user->hasRole('client')) {
            $owner = $user->owner;
        
            if (!$owner) {
                return redirect()->route('adoption.public')->withErrors([
                    'owner' => 'No se encontró perfil de dueño asociado al usuario.'
                ]);
            }
        
            $adoptions = $this->adoptionRepository->getByOwner($owner->id);
            return view('adoptions.myAdoptions', compact('adoptions'));
        }

        abort(403, 'Acceso no autorizado.');
    }

    /**
     * Formulario interno para crear solicitud manual
     */
    public function create()
    {
        $this->authorize('create', Adoption::class);

        $pets = $this->adoptionRepository->getAdoptablePetsForForm();
        $owners = $this->adoptionRepository->getAllOwners();

        return view('adoptions.newAdoption', compact('pets','owners'));
    }

    /**
     * Guardar solicitud de adopción
     */
    public function store(StoreAdoptionRequest $request)
    {
        $payload = $request->validated();

        // Si es cliente, asignar automáticamente su owner_id
        if (auth()->user()->hasRole('client')) {
            $owner = auth()->user()->owner;
            
            if (!$owner) {
                return back()->withErrors([
                    'owner' => 'Tu cuenta no está vinculada a un registro de dueño.'
                ])->withInput();
            }
            
            $payload['owner_id'] = $owner->id;
            $payload['estado'] = 'pendiente';
            $payload['fecha_solicitud'] = now()->toDateString();
        }

        // Validar que no haya otra solicitud pendiente
        if ($this->adoptionRepository->hasPendingAdoption($payload['pet_id'])) {
            return back()->withErrors([
                'pet_id' => 'Ya existe una solicitud pendiente para esta mascota.'
            ])->withInput();
        }

        $adoption = $this->adoptionRepository->create($payload);

        // Notificar a admins y vets
        $this->adoptionService->notifyAdminsAndVets($adoption);

        return redirect()->route('adoption.public')
            ->with('message','¡Solicitud registrada! Te contactaremos pronto.');
    }

    /**
     * Ver detalle de una solicitud
     */
    public function show(Adoption $adoption)
    {
        $this->authorize('view', $adoption);

        $adoption = $this->adoptionRepository->loadRelations($adoption);
        return view('adoptions.adoptionShow', compact('adoption'));
    }

    /**
     * Editar una solicitud
     */
    public function edit(Adoption $adoption)
    {
        $this->authorize('update', $adoption);

        $pets = $this->adoptionRepository->getAllPets();
        $owners = $this->adoptionRepository->getAllOwners();

        return view('adoptions.adoptionEdit', compact('adoption','pets','owners'));
    }

    /**
     * Actualizar solicitud
     */
    public function update(UpdateAdoptionRequest $request, Adoption $adoption)
    {
        $this->authorize('update', $adoption);

        $data = $request->validated();
        $data = $this->adoptionService->adjustDates($data);

        $this->adoptionRepository->update($adoption, $data);

        return redirect()->route('adoption.index')
            ->with('message','¡Solicitud actualizada!');
    }

    /**
     * Eliminar solicitud
     */
    public function destroy(Request $request, Adoption $adoption)
    {
        $this->authorize('delete', $adoption);
        
        $request->validate(['password' => ['required', new MatchPassword]]);
        
        $this->adoptionRepository->delete($adoption);

        return redirect()->route('adoption.index')
            ->with('message','¡Solicitud eliminada!');
    }

    /**
     * Aprobar solicitud
     */
    public function approve(Adoption $adoption)
    {
        $this->authorize('update', $adoption);

        try {
            $this->adoptionService->approve($adoption);
            
            return redirect()->route('adoption.show', $adoption)
                ->with('message','¡Adopción aprobada!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Rechazar solicitud
     */
    public function reject(Request $request, Adoption $adoption)
    {
        $this->authorize('update', $adoption);

        $request->validate([
            'motivo_rechazo' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $this->adoptionService->reject($adoption, $request->input('motivo_rechazo'));
            
            return redirect()->route('panel.adoption.show', $adoption)
                ->with('message', 'Solicitud rechazada.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Cancelar solicitud (solo el cliente dueño)
     */
    public function cancel(Request $request, Adoption $adoption)
    {
        $user = Auth::user();
        $adoption->loadMissing('owner.user');

        $ownerUserId = optional(optional($adoption->owner)->user)->id;
        abort_if(!$ownerUserId || $ownerUserId !== $user->id, 403, 'No autorizado para cancelar esta solicitud.');

        try {
            $this->adoptionService->cancel($adoption);
            
            return response()->json([
                'message' => 'Solicitud cancelada',
                'id'      => $adoption->id,
                'estado'  => $adoption->estado,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 422);
        }
    }
}
