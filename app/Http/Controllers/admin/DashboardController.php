<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    protected $dashboardService;

    public function __construct(\App\Services\DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    public function index()
    {
        return view('admin.dashboard', [
            'stats'                => $this->dashboardService->getStats(),
            'upcomingAppointments' => $this->dashboardService->getUpcomingAppointments(),
            'salesByMonth'         => $this->dashboardService->getSalesByMonth(),
            'topProducts'          => $this->dashboardService->getTopProducts(),
            'speciesDistribution'  => $this->dashboardService->getSpeciesDistribution(),
            'appointmentsByStatus' => $this->dashboardService->getAppointmentsByStatus(),
            'registrosMensuales'   => $this->dashboardService->getMonthlyRegistrations(),
        ]);
    }
}
