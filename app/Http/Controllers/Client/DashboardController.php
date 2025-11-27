<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\{Pet, Appointment, Treatment};
use Illuminate\Support\Facades\{Auth, Http, Cache};
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $owner = $user->owner;

        // Si el usuario no tiene owner asociado, mostrar mensaje
        if (!$owner) {
            return view('client.dashboard', [
                'weatherData' => $this->fetchWeatherData(),
                'stats' => null,
                'pets' => collect([]),
                'upcomingAppointments' => collect([]),
                'recentTreatments' => collect([]),
                'appointmentsChart' => [],
            ]);
        }

        // Estadísticas generales
        $stats = [
            'total_pets' => $owner->pets()->count(),
            'upcoming_appointments' => $owner->appointments()
                ->where('estado', 'PENDIENTE')
                ->where('inicio', '>=', now())
                ->count(),
            'active_treatments' => Treatment::whereHas('pets', function($q) use ($owner) {
                $q->where('owner_id', $owner->id);
            })->count(),
            'completed_appointments' => $owner->appointments()
                ->where('estado', 'COMPLETADA')
                ->count(),
        ];

        // Mascotas del cliente
        $pets = $owner->pets()
            ->with('specie:id,nombre')
            ->select(['id', 'nombre', 'foto', 'raza', 'sexo', 'specie_id', 'nacimiento'])
            ->orderBy('nombre')
            ->get();

        // Próximas citas (las 5 más cercanas)
        $upcomingAppointments = $owner->appointments()
            ->with(['pet:id,nombre', 'vet:id,name'])
            ->where('inicio', '>=', now())
            ->whereIn('estado', ['PENDIENTE', 'CONFIRMADA'])
            ->orderBy('inicio')
            ->limit(5)
            ->get();

        // Tratamientos recientes (últimos 5)
        $recentTreatments = Treatment::whereHas('pets', function($q) use ($owner) {
                $q->where('owner_id', $owner->id);
            })
            ->with('pets:id,nombre')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Datos para gráfico de citas (últimos 6 meses)
        $appointmentsChart = $this->getAppointmentsChartData($owner->id);

        // Datos del clima
        $weatherData = $this->fetchWeatherData();

        return view('client.dashboard', compact(
            'stats',
            'pets',
            'upcomingAppointments',
            'recentTreatments',
            'appointmentsChart',
            'weatherData'
        ));
    }

    /**
     * Obtiene datos para el gráfico de citas de los últimos 6 meses
     */
    private function getAppointmentsChartData(int $ownerId): array
    {
        $months = [];
        $counts = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $months[] = $date->locale('es')->isoFormat('MMM');
            
            $count = Appointment::where('owner_id', $ownerId)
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

    /**
     * Función privada para llamar a la API de Clima (Open-Meteo.com), usando caché.
     * @return array Los datos del clima o un array de error.
     */
    private function fetchWeatherData(): array
    {
        // Usamos caché para llamar a la API solo una vez cada 60 minutos
        return Cache::remember('current_weather_data', 60, function () {
            
            // Obtener coordenadas y nombre de la ciudad del .env
            $lat = env('WEATHER_LATITUDE');
            $lon = env('WEATHER_LONGITUDE');
            $cityName = env('WEATHER_CITY_NAME', 'Tu Ciudad');

            if (empty($lat) || empty($lon)) {
                 return ['temp' => 'N/A', 'desc' => 'Error: Coordenadas no configuradas.', 'alert' => false, 'city' => $cityName];
            }

            // 🚨 URL OFICIAL de Open-Meteo (estable, sin API Key) 🚨
            $url = "https://api.open-meteo.com/v1/forecast";

            try {
                // Ejecutamos el GET con timeout y reintentos
                $response = Http::timeout(5) // Max 5 segundos
                    ->retry(2, 100) // Reintenta 2 veces con 100ms entre intentos
                    ->get($url, [
                        'latitude' => $lat,
                        'longitude' => $lon,
                        'hourly' => 'temperature_2m,weather_code',
                        'temperature_unit' => 'celsius',
                        'forecast_days' => 1
                    ]);

                if ($response->successful()) {
                    $data = $response->json();
                    
                    // Open-Meteo devuelve la hora actual en el índice [0] del array 'hourly'.
                    $temp = round($data['hourly']['temperature_2m'][0] ?? 0);
                    $weatherCode = $data['hourly']['weather_code'][0] ?? 0;
                    
                    // Convertir el código numérico a texto legible
                    $desc = $this->getWeatherDescription($weatherCode);
                    
                    // Lógica de alerta (si la temperatura es alta)
                    $alert = $temp >= 30;

                    return [
                        'temp' => "{$temp}°C",
                        'desc' => ucfirst($desc),
                        'alert' => $alert,
                        'city' => $cityName
                    ];
                } else {
                    // Manejo de otros errores de API (ej. 400 por coordenadas inválidas)
                    return ['temp' => 'N/A', 'desc' => 'Error de API: ' . $response->status() . '. Revisa las coordenadas.', 'alert' => false, 'city' => $cityName];
                }

            } catch (\Exception $e) {
                return ['temp' => 'N/A', 'desc' => 'Error de conexión de red.', 'alert' => false, 'city' => $cityName];
            }
        });
    }
    
    /**
     * Helper: Convierte el código WMO de Open-Meteo a una descripción legible.
     * @param int $code Código WMO.
     * @return string Descripción del clima.
     */
    private function getWeatherDescription(int $code): string
    {
        $descriptions = [
            0 => 'Cielo Despejado',
            1 => 'Mayormente Despejado',
            2 => 'Parcialmente Nublado',
            3 => 'Nublado',
            45 => 'Niebla',
            51 => 'Llovizna Ligera',
            61 => 'Lluvia Moderada',
            71 => 'Nieve Ligera',
            95 => 'Tormenta Eléctrica',
            // Añade más según la documentación de Open-Meteo
        ];

        return $descriptions[$code] ?? 'Condición Desconocida';
    }
}