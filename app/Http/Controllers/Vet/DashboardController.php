<?php

namespace App\Http\Controllers\Vet;

use App\Http\Controllers\Controller;
use App\Models\{Appointment, Pet, Treatment};
use Illuminate\Support\Facades\{Auth, DB};
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Estadísticas generales del veterinario
        $stats = [
            'appointments_today' => Appointment::where('vet_id', $user->id)
                ->whereDate('inicio', today())
                ->count(),
            'total_pets' => Pet::whereHas('appointments', function($q) use ($user) {
                $q->where('vet_id', $user->id);
            })->distinct()->count('id'),
            'active_treatments' => Treatment::count(),
            'pending_appointments' => Appointment::where('vet_id', $user->id)
                ->where('estado', 'PENDIENTE')
                ->where('inicio', '>=', now())
                ->count(),
        ];

        // Citas de hoy
        $todayAppointments = Appointment::where('vet_id', $user->id)
            ->whereDate('inicio', today())
            ->with(['pet:id,nombre,foto', 'owner:id,nombre'])
            ->orderBy('inicio')
            ->get();

        // Próximos tratamientos programados
        $upcomingTreatments = Treatment::with('pets:id,nombre')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Datos para gráfico de citas por estado
        $statusChart = $this->getAppointmentsByStatus($user->id);

        // Datos para gráfico de especies atendidas
        $speciesChart = $this->getSpeciesChartData($user->id);

        // Datos para gráfico de citas por mes (últimos 6 meses)
        $appointmentsChart = $this->getAppointmentsChartData($user->id);

        return view('vet.dashboard', compact(
            'stats',
            'todayAppointments',
            'upcomingTreatments',
            'statusChart',
            'speciesChart',
            'appointmentsChart'
        ));
    }

    /**
     * Obtiene citas agrupadas por estado
     */
    private function getAppointmentsByStatus(int $vetId): array
    {
        $statuses = Appointment::where('vet_id', $vetId)
            ->select('estado', DB::raw('count(*) as total'))
            ->groupBy('estado')
            ->pluck('total', 'estado')
            ->toArray();

        return [
            'labels' => array_keys($statuses),
            'data' => array_values($statuses),
        ];
    }

    /**
     * Obtiene datos de especies atendidas
     */
    private function getSpeciesChartData(int $vetId): array
    {
        $species = Pet::whereHas('appointments', function($q) use ($vetId) {
                $q->where('vet_id', $vetId);
            })
            ->with('specie:id,nombre')
            ->get()
            ->groupBy('specie.nombre')
            ->map->count()
            ->toArray();

        return [
            'labels' => array_keys($species),
            'data' => array_values($species),
        ];
    }

    /**
     * Obtiene datos para el gráfico de citas de los últimos 6 meses
     */
    private function getAppointmentsChartData(int $vetId): array
    {
        $months = [];
        $counts = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $months[] = $date->locale('es')->isoFormat('MMM');
            
            $count = Appointment::where('vet_id', $vetId)
                ->whereYear('inicio', $date->year)
                ->whereMonth('inicio', $date->month)
                ->count();
            
            $counts[] = $count;
        }

        return [
            'labels' => $months,
            'data' => $counts,
        ];
    }
}
