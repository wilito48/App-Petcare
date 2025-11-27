<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Owner;
use App\Models\Pet;
use App\Models\Appointment;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;
use App\Models\PetWeightHistory;
use App\Models\CustomerInteraction;
use App\Models\ProductPriceHistory;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class MlSyntheticDataSeeder extends Seeder
{
    /**
     * Genera datos sintéticos realistas para entrenar modelos ML
     * 
     * Genera:
     * - 6 meses de datos históricos
     * - Citas con no-shows realistas
     * - Ventas con patrones
     * - Interacciones de clientes
     * - Historial de peso de mascotas
     * - Cambios de precios
     */
    public function run(): void
    {
        $this->command->info('🚀 Generando datos sintéticos para ML...');
        
        // Configuración
        $startDate = Carbon::now()->subMonths(6);
        $endDate = Carbon::now();
        
        // 1. Generar datos históricos de citas (con no-shows)
        $this->command->info('📅 Generando citas históricas...');
        $this->generateAppointments($startDate, $endDate);
        
        // 2. Generar ventas históricas
        $this->command->info('💰 Generando ventas históricas...');
        $this->generateSales($startDate, $endDate);
        
        // 3. Generar interacciones de clientes
        $this->command->info('📞 Generando interacciones de clientes...');
        $this->generateCustomerInteractions($startDate, $endDate);
        
        // 4. Generar historial de peso de mascotas
        $this->command->info('⚖️ Generando historial de peso...');
        $this->generateWeightHistory($startDate, $endDate);
        
        // 5. Generar cambios de precio de productos
        $this->command->info('💵 Generando historial de precios...');
        $this->generatePriceHistory($startDate, $endDate);
        
        $this->command->info('✅ Datos sintéticos generados exitosamente!');
        $this->command->info('📊 Ahora puedes entrenar los modelos ML');
    }
    
    /**
     * Genera citas con patrones realistas de no-shows
     */
    private function generateAppointments($startDate, $endDate)
    {
        $owners = Owner::with('pets')->get();
        $appointmentCount = 0;
        
        $currentDate = $startDate->copy();
        
        while ($currentDate <= $endDate) {
            // Generar 5-15 citas por día
            $dailyAppointments = rand(5, 15);
            
            for ($i = 0; $i < $dailyAppointments; $i++) {
                $owner = $owners->random();
                
                if ($owner->pets->isEmpty()) continue;
                
                $pet = $owner->pets->random();
                
                // Hora aleatoria entre 9am y 6pm
                $hour = rand(9, 18);
                $appointmentTime = $currentDate->copy()->setTime($hour, rand(0, 59));
                
                // Determinar si será no-show (basado en patrones realistas)
                $isNoShow = $this->shouldBeNoShow($appointmentTime, $owner, $pet);
                
                $appointment = Appointment::create([
                    'owner_id' => $owner->id,
                    'pet_id' => $pet->id,
                    'inicio' => $appointmentTime,
                    'fin' => $appointmentTime->copy()->addHour(),
                    'tipo' => $this->randomAppointmentType(),
                    'estado' => $isNoShow ? 'NO_SHOW' : 'COMPLETADA',
                    'canal' => $this->randomChannel(),
                    'precio' => rand(50, 200),
                    'confirmado_at' => rand(0, 1) ? $appointmentTime->copy()->subHours(rand(2, 48)) : null,
                    'confirmacion_metodo' => rand(0, 1) ? ['sms', 'email', 'llamada'][rand(0, 2)] : null,
                    'created_at' => $appointmentTime->copy()->subDays(rand(1, 7)),
                ]);
                
                $appointmentCount++;
            }
            
            $currentDate->addDay();
        }
        
        $this->command->info("   ✓ {$appointmentCount} citas generadas");
    }
    
    /**
     * Determina si una cita debería ser no-show basado en patrones realistas
     */
    private function shouldBeNoShow($appointmentTime, $owner, $pet)
    {
        $probability = 0.15; // Base 15%
        
        // Factores que aumentan probabilidad de no-show:
        
        // 1. Día de la semana (lunes y viernes más no-shows)
        if (in_array($appointmentTime->dayOfWeek, [1, 5])) {
            $probability += 0.05;
        }
        
        // 2. Hora temprana o tardía
        if ($appointmentTime->hour < 10 || $appointmentTime->hour > 17) {
            $probability += 0.05;
        }
        
        return rand(1, 100) <= ($probability * 100);
    }
    
    /**
     * Genera ventas históricas con patrones
     */
    private function generateSales($startDate, $endDate)
    {
        $owners = Owner::all();
        $products = Product::where('activo', 1)->get();
        $salesCount = 0;
        
        if ($products->isEmpty()) {
            $this->command->warn('   ⚠ No hay productos. Saltando generación de ventas.');
            return;
        }
        
        $currentDate = $startDate->copy();
        
        while ($currentDate <= $endDate) {
            // Generar 3-10 ventas por día
            $dailySales = rand(3, 10);
            
            for ($i = 0; $i < $dailySales; $i++) {
                $owner = $owners->random();
                
                $sale = Sale::create([
                    'owner_id' => $owner->id,
                    'metodo_pago' => ['efectivo', 'tarjeta', 'transferencia'][rand(0, 2)],
                    'estado' => 'COMPLETADA',
                    'canal' => ['tienda', 'web'][rand(0, 1)],
                    'subtotal' => 0,
                    'total' => 0,
                    'created_at' => $currentDate->copy()->addHours(rand(9, 18)),
                ]);
                
                // Agregar 1-5 items a la venta
                $itemCount = rand(1, 5);
                $subtotal = 0;
                
                for ($j = 0; $j < $itemCount; $j++) {
                    $product = $products->random();
                    $quantity = rand(1, 3);
                    $price = $product->precio_venta;
                    
                    SaleItem::create([
                        'sale_id' => $sale->id,
                        'product_id' => $product->id,
                        'cantidad' => $quantity,
                        'precio_unitario' => $price,
                        'subtotal' => $price * $quantity,
                    ]);
                    
                    $subtotal += $price * $quantity;
                }
                
                $sale->update([
                    'subtotal' => $subtotal,
                    'total' => $subtotal,
                ]);
                
                $salesCount++;
            }
            
            $currentDate->addDay();
        }
        
        $this->command->info("   ✓ {$salesCount} ventas generadas");
    }
    
    /**
     * Genera interacciones de clientes
     */
    private function generateCustomerInteractions($startDate, $endDate)
    {
        $owners = Owner::all();
        $interactionCount = 0;
        
        foreach ($owners as $owner) {
            // Cada cliente tiene 2-10 interacciones en 6 meses
            $interactions = rand(2, 10);
            
            for ($i = 0; $i < $interactions; $i++) {
                $date = Carbon::instance(fake()->dateTimeBetween($startDate, $endDate));
                
                CustomerInteraction::create([
                    'owner_id' => $owner->id,
                    'tipo' => ['email', 'llamada', 'sms', 'whatsapp', 'presencial'][rand(0, 4)],
                    'direccion' => ['entrante', 'saliente'][rand(0, 1)],
                    'motivo' => $this->randomInteractionReason(),
                    'duracion_segundos' => rand(30, 600),
                    'created_at' => $date,
                ]);
                
                $interactionCount++;
            }
        }
        
        $this->command->info("   ✓ {$interactionCount} interacciones generadas");
    }
    
    /**
     * Genera historial de peso de mascotas
     */
    private function generateWeightHistory($startDate, $endDate)
    {
        $pets = Pet::all();
        $weightCount = 0;
        
        foreach ($pets as $pet) {
            $baseWeight = $pet->peso_actual ?? rand(5, 30);
            
            // Generar 3-8 mediciones en 6 meses
            $measurements = rand(3, 8);
            $currentDate = $startDate->copy();
            $interval = $endDate->diffInDays($startDate) / $measurements;
            
            for ($i = 0; $i < $measurements; $i++) {
                // Variación natural de peso ±10%
                $weight = $baseWeight + (rand(-10, 10) / 10);
                
                PetWeightHistory::create([
                    'pet_id' => $pet->id,
                    'peso' => round($weight, 2),
                    'fecha_medicion' => $currentDate->copy(),
                    'notas' => $this->randomWeightNote(),
                ]);
                
                $currentDate->addDays($interval);
                $weightCount++;
            }
        }
        
        $this->command->info("   ✓ {$weightCount} mediciones de peso generadas");
    }
    
    /**
     * Genera historial de cambios de precio
     */
    private function generatePriceHistory($startDate, $endDate)
    {
        $products = Product::where('activo', 1)->get();
        $priceChangeCount = 0;
        
        foreach ($products as $product) {
            // 20% de productos tienen cambios de precio
            if (rand(1, 100) > 20) continue;
            
            // 1-3 cambios de precio en 6 meses
            $changes = rand(1, 3);
            $currentPrice = $product->precio_venta;
            
            for ($i = 0; $i < $changes; $i++) {
                $changeDate = Carbon::instance(fake()->dateTimeBetween($startDate, $endDate));
                
                // Cambio de precio ±15%
                $newPrice = $currentPrice * (1 + (rand(-15, 15) / 100));
                
                ProductPriceHistory::create([
                    'product_id' => $product->id,
                    'precio_venta_anterior' => $currentPrice,
                    'precio_venta_nuevo' => round($newPrice, 2),
                    'fecha_cambio' => $changeDate,
                    'motivo' => $this->randomPriceChangeReason(),
                ]);
                
                $currentPrice = $newPrice;
                $priceChangeCount++;
            }
        }
        
        $this->command->info("   ✓ {$priceChangeCount} cambios de precio generados");
    }
    
    // Helper methods
    
    private function randomAppointmentType()
    {
        return ['consulta', 'vacuna', 'baño', 'cirugia', 'emergencia'][rand(0, 4)];
    }
    
    private function randomChannel()
    {
        return ['web', 'telefono', 'presencial', 'whatsapp'][rand(0, 3)];
    }
    
    private function randomInteractionReason()
    {
        $reasons = [
            'Consulta de información',
            'Recordatorio de cita',
            'Seguimiento post-consulta',
            'Consulta de precios',
            'Reclamo',
            'Agradecimiento',
        ];
        return $reasons[array_rand($reasons)];
    }
    
    private function randomWeightNote()
    {
        $notes = [
            'Peso normal para la edad',
            'Ligero sobrepeso',
            'Peso ideal',
            'Bajo peso, revisar alimentación',
            'Ganancia de peso saludable',
        ];
        return $notes[array_rand($notes)];
    }
    
    private function randomPriceChangeReason()
    {
        $reasons = [
            'Ajuste por inflación',
            'Cambio de proveedor',
            'Promoción temporal',
            'Actualización de costos',
            'Estrategia comercial',
        ];
        return $reasons[array_rand($reasons)];
    }
}

