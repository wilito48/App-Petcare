<?php

namespace App\Services;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class DashboardService
{
    /**
     * Get main KPIs for the dashboard.
     */
    public function getStats(): array
    {
        // Cache por 5 minutos (300 segundos)
        return Cache::remember('dashboard.stats', 300, function() {
            $hoy = Carbon::today();
            $inicioMes = Carbon::now()->startOfMonth();
            $finMes = Carbon::now()->endOfMonth();

            return [
                'owners'             => DB::table('owners')->count(),
                'pets'               => DB::table('pets')->count(),
                'adoptablePets'      => DB::table('pets')->where('adoptable', 1)->count(),
                'appointmentsToday'  => DB::table('appointments')->whereDate('inicio', $hoy)->count(),
                'appointmentsPending'=> DB::table('appointments')->where('estado', 'PENDIENTE')->count(),
                'salesToday'         => (float) DB::table('sales')->whereDate('created_at', $hoy)->sum('total'),
                'salesMonth'         => (float) DB::table('sales')->whereBetween('created_at', [$inicioMes, $finMes])->sum('total'),
                'lowStockProducts'   => DB::table('products')->whereColumn('existencias', '<=', 'stock_minimo')->count(),
                'adoptionsPending'   => DB::table('adoptions')->where('estado', 'PENDIENTE')->count(),
            ];
        });
    }

    /**
     * Get the next 5 upcoming appointments.
     */
    public function getUpcomingAppointments()
    {
        return DB::table('appointments as a')
            ->leftJoin('pets as p', 'p.id', '=', 'a.pet_id')
            ->leftJoin('owners as o', 'o.id', '=', 'a.owner_id')
            ->select(
                'a.id', 'a.inicio', 'a.tipo', 'a.estado',
                'p.nombre as pet_nombre',
                DB::raw("CONCAT(o.nombre,' ',o.apellido_paterno) as owner_nombre")
            )
            ->where('a.inicio', '>=', Carbon::now())
            ->orderBy('a.inicio', 'asc')
            ->limit(5)
            ->get();
    }

    /**
     * Get sales data for the last 12 months.
     */
    public function getSalesByMonth()
    {
        // Cache por 10 minutos
        return Cache::remember('dashboard.sales_by_month', 600, function() {
            $hace12Meses = Carbon::now()->startOfMonth()->subMonths(11);

            $salesByMonthRaw = DB::table('sales')
                ->selectRaw("DATE_FORMAT(created_at, '%Y-%m-01') as mes, SUM(total) as total_mes")
                ->whereDate('created_at', '>=', $hace12Meses)
                ->groupBy('mes')
                ->orderBy('mes')
                ->get();

            // Normalize missing months to 0
            $periodo = collect();
            for ($d = $hace12Meses->copy(); $d <= Carbon::now()->startOfMonth(); $d->addMonth()) {
                $periodo->push($d->format('Y-m-01'));
            }

            return $periodo->map(function ($mes) use ($salesByMonthRaw) {
            $encontrado = $salesByMonthRaw->firstWhere('mes', $mes);
            return [
                'mes' => Carbon::parse($mes)->isoFormat('MMM YYYY'),
                'total' => $encontrado ? (float) $encontrado->total_mes : 0.0
            ];
            });
        });
    }

    /**
     * Get top 5 products by quantity sold.
     */
    public function getTopProducts()
    {
        // Cache por 5 minutos
        return Cache::remember('dashboard.top_products', 300, function() {
            return DB::table('sale_items as si')
                ->join('products as p', 'p.id', '=', 'si.product_id')
                ->select('p.nombre', DB::raw('SUM(si.cantidad) as total_cantidad'))
                ->groupBy('p.nombre')
                ->orderByDesc('total_cantidad')
                ->limit(5)
                ->get();
        });
    }

    /**
     * Get species distribution.
     */
    public function getSpeciesDistribution()
    {
        // Cache por 5 minutos
        return Cache::remember('dashboard.species', 300, function() {
            return DB::table('pets as p')
                ->join('species as s', 's.id', '=', 'p.specie_id')
                ->select('s.nombre as especie', DB::raw('COUNT(*) as total'))
                ->groupBy('s.nombre')
                ->orderByDesc('total')
                ->get();
        });
    }

    /**
     * Get appointments distribution by status.
     */
    public function getAppointmentsByStatus()
    {
        // Cache por 5 minutos
        return Cache::remember('dashboard.appointments_status', 300, function() {
            return DB::table('appointments')
                ->select('estado', DB::raw('COUNT(*) as total'))
                ->groupBy('estado')
                ->orderByDesc('total')
                ->get();
        });
    }

    /**
     * Get monthly registrations for the last 6 months (Pets & Owners).
     */
    public function getMonthlyRegistrations()
    {
        // Cache por 5 minutos
        return Cache::remember('dashboard.monthly_registrations', 300, function() {
            $hace6Meses = Carbon::now()->subMonths(5)->startOfMonth();
            $registrosMensuales = collect();
            
            for ($d = $hace6Meses->copy(); $d <= Carbon::now()->startOfMonth(); $d->addMonth()) {
                $mesInicio = $d->copy();
                $mesFin = $d->copy()->endOfMonth();
                
                $registrosMensuales->push([
                    'mes' => $mesInicio->isoFormat('MMM YY'),
                    'mascotas' => DB::table('pets')->whereBetween('created_at', [$mesInicio, $mesFin])->count(),
                    'owners' => DB::table('owners')->whereBetween('created_at', [$mesInicio, $mesFin])->count(),
                ]);
            }

            return $registrosMensuales;
        });
    }
}
