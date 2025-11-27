<?php

namespace App\Http\Controllers;

use App\Http\Requests\{StoreAppointmentRequest, UpdateAppointmentRequest};
use App\Http\Traits\RespondsWithJsonOrRedirect;
use App\Models\{Appointment, Pet, User};
use App\Repositories\AppointmentRepository;
use App\Services\{AppointmentService, NoShowRiskCalculator};
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Cache};
use Illuminate\Validation\ValidationException;

class AppointmentController extends Controller
{
    use RespondsWithJsonOrRedirect;

    public function __construct(
        private AppointmentService $appointmentService,
        private AppointmentRepository $repository,
        private NoShowRiskCalculator $riskCalculator
    ) {}

    /**
     * Listado con scoping por rol, filtros y riesgo de no-show
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $filters = $request->only(['estado', 'vet_id', 'desde', 'hasta']);
        
        $appointments = $this->repository->getForUser($user, $filters);
        
        // Calcular riesgo de no-show
        $appointments->setCollection(
            $this->riskCalculator->calculateForAppointments($appointments->getCollection())
        );
        
        $estados = Appointment::ESTADOS;
        $vets = User::whereHas('roles', fn($q) => $q->where('name', 'vet'))
            ->select('id', 'name')
            ->get();

        return view('appointments.index', compact('appointments', 'estados', 'vets'));
    }

    /**
     * Guardar nueva cita
     */
    public function store(StoreAppointmentRequest $request)
    {
        $this->authorize('create', [Appointment::class, $request->owner_id]);

        // Validar que la mascota pertenece al owner
        $pet = Pet::where('id', $request->pet_id)
            ->where('owner_id', $request->owner_id)
            ->first();

        if (!$pet) {
            throw ValidationException::withMessages([
                'pet_id' => 'La mascota no pertenece al propietario.'
            ]);
        }

        $inicio = new Carbon($request->inicio);
        $fin = new Carbon($request->fin);

        try {
            $this->appointmentService->assertNoOverlap($request->vet_id, $inicio, $fin);
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        $this->repository->create([
            'owner_id' => $request->owner_id,
            'pet_id' => $request->pet_id,
            'vet_id' => $request->vet_id,
            'inicio' => $inicio,
            'fin' => $fin,
            'tipo' => $request->tipo,
            'estado' => 'PENDIENTE',
            'motivo' => $request->motivo,
            'notas' => $request->notas,
            'precio' => $request->precio,
            'canal' => $request->input('canal', 'web'),
        ]);

        Cache::forget('dashboard.stats');

        return redirect()->route('appointments.index')
            ->with('success', '¡Cita registrada correctamente!');
    }

    /**
     * Ver detalle de cita
     */
    public function show(Appointment $appointment)
    {
        $this->authorize('view', $appointment);
        return view('appointments.show', compact('appointment'));
    }

    /**
     * Actualizar cita
     */
    public function update(UpdateAppointmentRequest $request, Appointment $appointment)
    {
        $this->authorize('update', $appointment);

        $inicio = $request->has('inicio') ? new Carbon($request->inicio) : $appointment->inicio;
        $fin = $request->has('fin') ? new Carbon($request->fin) : $appointment->fin;

        try {
            $this->appointmentService->assertNoOverlap($appointment->vet_id, $inicio, $fin, 10, $appointment->id);
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        $this->repository->update($appointment, $request->validated());
        Cache::forget('dashboard.stats');

        return redirect()->route('appointments.index')
            ->with('success', '¡Cita actualizada correctamente!');
    }

    /**
     * Confirmar cita (pendiente -> confirmada)
     */
    public function confirmar(Request $request, Appointment $appointment)
    {
        $this->authorize('confirmar', $appointment);

        try {
            $this->appointmentService->confirm($appointment);
            
            return $this->jsonOrRedirect(
                $request,
                true,
                'Cita confirmada.',
                200,
                ['estado' => $appointment->estado]
            );
        } catch (\Exception $e) {
            return $this->jsonOrRedirect($request, false, $e->getMessage(), 422);
        }
    }

    /**
     * Check-in (confirmada -> en consulta)
     */
    public function checkin(Request $request, Appointment $appointment)
    {
        $this->authorize('checkin', $appointment);

        try {
            $this->appointmentService->checkin($appointment);

            return $this->jsonOrRedirect(
                $request,
                true,
                'Cita en consulta.',
                200,
                ['estado' => $appointment->estado]
            );
        } catch (\Exception $e) {
            return $this->jsonOrRedirect($request, false, $e->getMessage(), 422);
        }
    }

    /**
     * Finalizar (en consulta -> completada)
     */
    public function finalizar(Request $request, Appointment $appointment)
    {
        $this->authorize('finalizar', $appointment);

        try {
            $this->appointmentService->finish($appointment);

            return $this->jsonOrRedirect(
                $request,
                true,
                'Cita finalizada.',
                200,
                ['estado' => $appointment->estado]
            );
        } catch (\Exception $e) {
            return $this->jsonOrRedirect($request, false, $e->getMessage(), 422);
        }
    }

    /**
     * Marcar como NO_SHOW
     */
    public function noShow(Request $request, Appointment $appointment)
    {
        $this->authorize('checkin', $appointment);

        try {
            $this->appointmentService->noShow($appointment);

            return $this->jsonOrRedirect(
                $request,
                true,
                'Cita marcada como NO_SHOW.',
                200,
                ['estado' => $appointment->estado]
            );
        } catch (\Exception $e) {
            return $this->jsonOrRedirect($request, false, $e->getMessage(), 422);
        }
    }

    /**
     * Cancelar cita
     */
    public function cancelar(Request $request, Appointment $appointment)
    {
        $this->authorize('cancel', $appointment);

        try {
            $this->appointmentService->cancel($appointment, $request->input('motivo', ''), Auth::user());

            return $this->jsonOrRedirect(
                $request,
                true,
                'Cita cancelada.',
                200,
                ['estado' => $appointment->estado]
            );
        } catch (\Exception $e) {
            return $this->jsonOrRedirect($request, false, $e->getMessage(), $e->getCode() ?: 422);
        }
    }

    /**
     * Slots libres para un veterinario (JSON)
     */
    public function slots(Request $request, User $vet)
    {
        $fecha = new Carbon($request->query('fecha', now()->toDateString()));
        $tipo = $request->query('tipo', 'consulta');
        $slots = $this->appointmentService->generateSlots($vet->id, $fecha, $tipo);
        
        return response()->json($slots);
    }

    /**
     * Vista de calendario
     */
    public function calendarView(Request $request)
    {
        $user = Auth::user();
        $appointments = $this->repository->getForCalendar($user);

        $calendarEvents = $appointments->map(function ($appointment) {
            return $this->appointmentService->mapAppointmentToCalendarEvent($appointment);
        })->values()->all();

        return view('appointments.calendar', ['calendarEvents' => $calendarEvents]);
    }

    /**
     * Form crear
     */
    public function create()
    {
        $user = Auth::user();
        $data = $this->repository->getFormData($user->hasRole('admin'), $user);
        
        return view('appointments.form', $data);
    }

    /**
     * Form editar
     */
    public function edit(Appointment $appointment)
    {
        $user = Auth::user();
        $data = $this->repository->getFormData($user->hasRole('admin'), $user);
        $data['appointment'] = $appointment;
        
        return view('appointments.form', $data);
    }

    /**
     * Endpoint JSON por rango (para FullCalendar)
     */
    public function calendarEvents(Request $request)
    {
        $user = Auth::user();
        $start = $request->query('start');
        $end = $request->query('end');

        $appointments = $this->repository->getByDateRange($user, $start, $end);

        $events = $appointments->map(function ($appointment) {
            return $this->appointmentService->mapAppointmentToCalendarEvent($appointment);
        });

        return response()->json($events);
    }


}
