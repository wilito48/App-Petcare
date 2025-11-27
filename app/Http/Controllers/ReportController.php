<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pet;
use App\Models\Treatment;
use App\Models\Sale;
use App\Models\User;
use App\Models\Appointment;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Cache;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $fechaInicio = $request->get('fecha_inicio', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $fechaFin    = $request->get('fecha_fin', Carbon::now()->format('Y-m-d'));

        if ($user->hasRole('admin')) {
            $data = $this->getAdminReportData($fechaInicio, $fechaFin);
            return view('reports.global', array_merge($data, compact('fechaInicio', 'fechaFin')));
        } 
        
        if ($user->hasRole('vet')) {
            $data = $this->getVetReportData($fechaInicio, $fechaFin);
            return view('reports.vet', array_merge($data, compact('fechaInicio', 'fechaFin')));
        }

        abort(403, 'No tienes permisos para ver reportes.');
    }

    public function pdf(Request $request)
    {
        $user = auth()->user();
        $fechaInicio = $request->get('fecha_inicio', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $fechaFin    = $request->get('fecha_fin', Carbon::now()->format('Y-m-d'));

        if ($user->hasRole('admin')) {
            $data = $this->getAdminReportData($fechaInicio, $fechaFin);
            
            $pdf = Pdf::loadView('reports.global-pdf', array_merge($data, compact('fechaInicio', 'fechaFin')));
            return $pdf->download('reporte_' . date('d-m-Y') . '.pdf');
        }

        abort(403, 'No tienes permisos para generar reportes PDF.');
    }

    /**
     * Obtiene los datos del reporte para administradores.
     * 
     * @param string $fechaInicio
     * @param string $fechaFin
     * @return array
     */
    private function getAdminReportData(string $fechaInicio, string $fechaFin): array
    {
        // Caché de 5 minutos para mejorar performance
        $cacheKey = "report_admin_{$fechaInicio}_{$fechaFin}";
        
        return Cache::remember($cacheKey, 300, function () use ($fechaInicio, $fechaFin) {
            return [
                // KPIs generales
                'mascotas' => Pet::count(),
                'mascotasNuevas' => Pet::whereBetween('created_at', [$fechaInicio, $fechaFin])->count(),
                'tratamientos' => Treatment::count(),
                'tratamientosNuevos' => Treatment::whereBetween('created_at', [$fechaInicio, $fechaFin])->count(),
                'ventas' => Sale::count(),
                'ventasTotal' => Sale::whereBetween('created_at', [$fechaInicio, $fechaFin])->sum('total'),
                'usuarios' => User::count(),
                'clientes' => User::role('client')->count(),
                'vets' => User::role('vet')->count(),

                // Datos del período (con eager loading para evitar N+1)
                'petsPeriodo' => Pet::with(['owner', 'specie'])
                    ->whereBetween('created_at', [$fechaInicio, $fechaFin])
                    ->get(),
                'tratamientosPeriodo' => Treatment::with('user')
                    ->whereBetween('created_at', [$fechaInicio, $fechaFin])
                    ->get(),
                'ventasPeriodo' => Sale::with('user')
                    ->whereBetween('created_at', [$fechaInicio, $fechaFin])
                    ->get(),
                'citasPeriodo' => Appointment::with(['pet', 'owner', 'vet'])
                    ->whereBetween('inicio', [$fechaInicio, $fechaFin])
                    ->orderBy('inicio')
                    ->get(),
            ];
        });
    }

    /**
     * Obtiene los datos del reporte para veterinarios.
     * 
     * @param string $fechaInicio
     * @param string $fechaFin
     * @return array
     */
    private function getVetReportData(string $fechaInicio, string $fechaFin): array
    {
        $cacheKey = "report_vet_{$fechaInicio}_{$fechaFin}";
        
        return Cache::remember($cacheKey, 300, function () use ($fechaInicio, $fechaFin) {
            return [
                'mascotas' => Pet::count(),
                'tratamientos' => Treatment::whereBetween('created_at', [$fechaInicio, $fechaFin])->count(),
                'tratamientosPeriodo' => Treatment::with('user')
                    ->whereBetween('created_at', [$fechaInicio, $fechaFin])
                    ->get(),
            ];
        });
    }
}

