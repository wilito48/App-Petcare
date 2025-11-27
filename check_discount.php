<?php
// Script temporal para verificar descuentos
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$product = App\Models\Product::find(1);

echo "=== VERIFICACIÓN DE DESCUENTO ===\n";
echo "ID: " . $product->id . "\n";
echo "Nombre: " . $product->nombre . "\n";
echo "Precio Venta: S/ " . $product->precio_venta . "\n";
echo "Descuento %: " . $product->descuento_porcentaje . "\n";
echo "Fecha Fin: " . ($product->fecha_fin_descuento ?? 'Sin fecha') . "\n";
echo "\n";

if ($product->descuento_porcentaje > 0) {
    $precio_final = $product->precio_venta * (1 - $product->descuento_porcentaje / 100);
    echo "✅ TIENE DESCUENTO\n";
    echo "Precio Final: S/ " . number_format($precio_final, 2) . "\n";
    
    if ($product->fecha_fin_descuento && $product->fecha_fin_descuento < now()) {
        echo "⚠️ DESCUENTO EXPIRADO\n";
    } else {
        echo "✅ DESCUENTO ACTIVO\n";
    }
} else {
    echo "❌ NO TIENE DESCUENTO\n";
}
