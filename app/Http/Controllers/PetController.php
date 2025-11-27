<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePetRequest;
use App\Http\Requests\UpdatePetRequest;
use App\Http\Requests\RenamePetRequest;
use App\Models\Pet;
use App\Models\Treatment;
use App\Rules\MatchPassword;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Repositories\PetRepository;
use App\Services\PetService;
use App\Services\FileStorageService;
use App\Services\CacheService;

class PetController extends Controller
{
    public function __construct(
        private PetRepository $petRepository,
        private PetService $petService,
        private FileStorageService $fileStorage,
        private CacheService $cache
    ) {
        $this->middleware('verified')->except('index');
    }

    public function index()
    {
        $user = Auth::user();
        $pets = $this->petRepository->getAllForUser($user);
        $species = $this->petRepository->getSpecies();
        
        return view('pets.petList', compact('pets', 'species'));
    }

    public function create()
    {
        $this->authorize('create', Pet::class);

        $owners = $this->petRepository->getOwners();
        $clients = $this->petRepository->getClientsWithoutOwner();
        $species = $this->petRepository->getSpecies();

        return view('pets.newPet', compact('owners', 'clients', 'species'));
    }

    public function store(StorePetRequest $request)
    {
        $this->authorize('create', Pet::class);

        $petData = $request->validated();

        // Manejar foto
        if ($request->hasFile('foto')) {
            $petData['foto'] = $this->fileStorage->storeFile($request->file('foto'), 'uploads');
        } else {
            $petData['foto'] = 'img/PetAvatarDefault.png';
        }

        // Crear mascota con lógica de owner
        $pet = $this->petService->createPetWithOwner($petData, $request->owner_id);

        // Notificar a admins y vets
        $this->petService->notifyAdminsAndVets($pet);

        // Limpiar caché
        $this->cache->forgetPetCache();

        return redirect()->route('pet.index')->with('message', '¡Mascota agregada con éxito!');
    }

    public function show(Pet $pet)
    {
        $this->authorize('view', $pet);

        // Cargar solo tratamientos de esta mascota con eager loading
        $treatments = $pet->treatments()->with('user')->get();
        return view('pets.showPet', compact('pet', 'treatments'));
    }

    public function edit(Pet $pet)
    {
        $this->authorize('update', $pet);

        $owners = $this->petRepository->getOwners();
        $owner = $pet->owner;
        $species = $this->petRepository->getSpecies();
        
        return view('pets.petEdit', compact('pet', 'owners', 'owner', 'species'));
    }

    public function update(UpdatePetRequest $request, Pet $pet)
    {
        $this->authorize('update', $pet);

        $petData = $request->validated();
        $oldOwnerId = $pet->owner_id;

        // Manejar foto
        if ($request->hasFile('foto')) {
            $currentFoto = $pet->foto !== 'img/PetAvatarDefault.png' ? $pet->foto : null;
            $petData['foto'] = $this->fileStorage->replaceFile(
                $currentFoto,
                $request->file('foto'),
                'uploads'
            );
        }

        // Manejar adoptabilidad
        if ((int)($request->owner_id) === 0) {
            $petData['adoptable'] = 1;
            $petData['owner_id'] = null;
        } else {
            $petData['adoptable'] = 0;
        }

        // Actualizar mascota
        $this->petRepository->update($pet, $petData);

        // Limpiar owner huérfano si cambió
        $newOwnerId = $petData['owner_id'] ?? null;
        $this->petService->handleOwnerCleanup($oldOwnerId, $newOwnerId);

        // Limpiar caché
        $this->cache->forgetPetCache();

        return redirect()->route('pet.index')->with('message','¡Información de la mascota modificada!');
    }

    public function destroy(Request $request, Pet $pet)
    {
        $this->authorize('delete', $pet);

        $request->validate([
            'password' => ['required', new MatchPassword]
        ]);

        // Eliminar foto si no es la default
        if ($pet->foto !== 'img/PetAvatarDefault.png') {
            $this->fileStorage->deleteFile($pet->foto);
        }

        $ownerId = $pet->owner_id;
        $this->petRepository->delete($pet);

        // Limpiar owner huérfano
        if ($ownerId) {
            $owner = $this->petRepository->findOwner($ownerId);
            if ($owner && $owner->pets()->count() === 0) {
                $this->petRepository->deleteOwner($owner);
            }
        }

        return redirect()->route('pet.index')->with('message','¡Mascota eliminada con éxito!');
    }

    public function addTreatment(Request $request, Pet $pet)
    {
        $this->authorize('update', $pet);

        $validated = $request->validate([
            "treatment_id" => ['required','exists:App\Models\Treatment,id'],
            "fecha_aplicacion" => ['required', 'date'],
            "observaciones_aplicacion" => ['nullable', 'string', 'max:255'],
        ]);

        $this->petService->attachTreatment($pet, $validated);

        return redirect()->route('pet.show',$pet)->with('message','¡Se ha añadido un tratamiento a esta mascota!');
    }

    public function deleteTreatment(Pet $pet, Treatment $treatment)
    {
        $this->authorize('update', $pet);

        $this->petService->detachTreatment($pet, $treatment);

        return redirect()->route('pet.show', $pet)->with('message','¡Se ha eliminado un tratamiento de esta mascota!');
    }

    /**
     * Renombrar mascota (solo para clientes dueños)
     */
    public function rename(RenamePetRequest $request, Pet $pet)
    {
        $this->authorize('rename', $pet);

        $this->petRepository->update($pet, $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Mascota renombrada correctamente',
            'pet'     => $pet
        ]);
    }
}
