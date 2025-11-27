<?php
// Test directo de actualización de producto
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== TEST DE ACTUALIZACIÓN DE PRODUCTO ===\n\n";

// Obtener el primer producto
$product = App\Models\Product::first();

echo "Producto ANTES:\n";
echo "ID: " . $product->id . "\n";
echo "Nombre: " . $product->nombre . "\n";
echo "Descuento: " . $product->descuento_porcentaje . "%\n";
echo "Fecha fin: " . ($product->fecha_fin_descuento ?? 'Sin fecha') . "\n\n";

// Intentar actualizar
$product->nombre = $product->nombre . " TEST";
$product->descuento_porcentaje = 30;
$product->fecha_fin_descuento = '2025-12-31';

$result = $product->save();

echo "Resultado del save(): " . ($result ? "✅ SUCCESS" : "❌ FAILED") . "\n\n";

// Recargar desde BD
$product->refresh();

echo "Producto DESPUÉS:\n";
echo "ID: " . $product->id . "\n";
echo "Nombre: " . $product->nombre . "\n";
echo "Descuento: " . $product->descuento_porcentaje . "%\n";
echo "Fecha fin: " . ($product->fecha_fin_descuento ?? 'Sin fecha') . "\n";
