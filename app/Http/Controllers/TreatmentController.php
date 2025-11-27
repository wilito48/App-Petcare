<?php

namespace App\Http\Controllers;

use App\Models\Treatment;
use Illuminate\Http\Request;
use App\Rules\MatchPassword;
use App\Http\Requests\StoreTreatmentRequest;
use App\Http\Requests\UpdateTreatmentRequest;
use App\Repositories\TreatmentRepository;

class TreatmentController extends Controller
{
    public function __construct(
        private TreatmentRepository $treatmentRepository
    ) {
        $this->middleware(['auth', 'verified']);
        
        // Protege los métodos de administración solo para admin y vet
        $this->middleware(['role:admin|vet'])->except([
            'clientTreatments', 
            'clientVaccinations'
        ]);

        // Usa TreatmentPolicy para autorizar automáticamente
        $this->authorizeResource(Treatment::class, 'treatment');
    }

    /**
     * Listado general para admin/vet
     */
    public function index()
    {
        $treatments = $this->treatmentRepository->getAll();
        return view('treatments.treatmentList', compact('treatments'));
    }

    public function create()
    {
        return view('treatments.newTreatment');
    }

    public function store(StoreTreatmentRequest $request)
    {
        $this->treatmentRepository->create($request->validated());

        return redirect()->route('treatment.index')
            ->with('message', '¡Tratamiento añadido con éxito!');
    }

    public function show(Treatment $treatment)
    {
        $treatment = $this->treatmentRepository->loadUser($treatment);
        return view('treatments.treatmentShow', compact('treatment'));
    }

    public function edit(Treatment $treatment)
    {
        return view('treatments.treatmentEdit', compact('treatment'));
    }

    public function update(UpdateTreatmentRequest $request, Treatment $treatment)
    {
        $this->treatmentRepository->update($treatment, $request->validated());

        return redirect()->route('treatment.index')
            ->with('message', '¡Información de tratamiento actualizada!');
    }

    public function destroy(Request $request, Treatment $treatment)
    {
        $request->validate([
            'password' => ['required', new MatchPassword],
        ]);
        
        $this->treatmentRepository->delete($treatment);

        return redirect()->route('treatment.index')
            ->with('message', '¡Tratamiento eliminado con éxito!');
    }

    /**
     * Historial de tratamientos generales del cliente
     */
    public function clientTreatments()
    {
        $treatments = $this->getClientTreatments();
        return view('client.treatments', compact('treatments'));
    }

    /**
     * Historial de vacunación del cliente
     */
    public function clientVaccinations()
    {
        $treatments = $this->getClientTreatments(['tipo' => 'vacuna', 'order' => 'asc']);
        return view('client.vaccinations', compact('treatments'));
    }

    /**
     * Método privado para obtener tratamientos del cliente
     *
     * @param array $filters
     * @return \Illuminate\Database\Eloquent\Collection
     */
    private function getClientTreatments(array $filters = [])
    {
        $owner = auth()->user()->owner;
        
        if (!$owner) {
            return collect();
        }

        $petIds = $owner->pets()->pluck('id')->toArray();
        
        return $this->treatmentRepository->getByOwnerPets($petIds, $filters);
    }
}
