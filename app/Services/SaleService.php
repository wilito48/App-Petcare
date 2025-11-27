<?php

namespace App\Services;

use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;

class SaleService
{
    /**
     * Crear una nueva venta con sus ítems y descontar stock.
     *
     * @param array $data Datos validados del request (cliente, metodo_pago, etc.)
     * @param array $items Array de ítems ['product_id', 'cantidad']
     * @param int $userId ID del usuario que registra la venta
     * @return Sale
     */
    public function createSale(array $data, array $items, int $userId): Sale
    {
        return DB::transaction(function () use ($data, $items, $userId) {
            $subtotal = 0; 
            $impuestos = 0; 
            $total = 0;

            // 1. Crear la cabecera de la venta
            $sale = Sale::create([
                'user_id'        => $userId,
                'owner_id'       => $data['owner_id'] ?? null,
                'cliente_nombre' => $data['cliente_nombre'] ?? null,
                'cliente_doc'    => $data['cliente_doc'] ?? null,
                'metodo_pago'    => $data['metodo_pago'],
                'canal'          => $data['canal'],
                'estado'         => 'COMPLETADA',
            ]);

            // 2. Procesar ítems
            foreach ($items as $row) {
                /** @var Product $product */
                $product  = Product::lockForUpdate()->findOrFail($row['product_id']);
                $cantidad = (int)$row['cantidad'];

                // Control de stock
                if ($product->existencias < $cantidad) {
                    throw new \Exception("Stock insuficiente para {$product->nombre}. Disponible: {$product->existencias}");
                }

                // Cálculos
                $precio = (float)$product->precio_venta;
                $pct    = (float)$product->impuesto;

                $line_subtotal = round($precio * $cantidad, 2);
                $line_tax      = round(($line_subtotal * $pct) / 100, 2);
                $line_total    = round($line_subtotal + $line_tax, 2);

                // Crear ítem
                SaleItem::create([
                    'sale_id'         => $sale->id,
                    'product_id'      => $product->id,
                    'descripcion'     => $product->nombre,
                    'unidad'          => $product->unidad,
                    'precio_unitario' => $precio,
                    'impuesto_pct'    => $pct,
                    'cantidad'        => $cantidad,
                    'impuesto_monto'  => $line_tax,
                    'total_linea'     => $line_total,
                ]);

                // Acumular
                $subtotal  += $line_subtotal;
                $impuestos += $line_tax;
                $total     += $line_total;

                // Descontar stock
                $product->decrement('existencias', $cantidad);
            }

            // 3. Actualizar totales
            $sale->update([
                'subtotal'  => round($subtotal, 2),
                'impuestos' => round($impuestos, 2),
                'total'     => round($total, 2),
            ]);

            // 4. Actualizar ML del Dueño (si existe)
            if ($sale->owner_id) {
                $owner = \App\Models\Owner::find($sale->owner_id);
                if ($owner) {
                    $owner->update([
                        'ultima_interaccion' => now(),
                        'tipo_interaccion'   => 'compra',
                    ]);
                }
            }

            // 5. Limpiar caché
            $this->clearDashboardCache();

            return $sale;
        });
    }

    /**
     * Anular una venta y restaurar stock.
     */
    public function cancelSale(Sale $sale): void
    {
        if (strtoupper($sale->estado) === 'ANULADA') {
            throw new \Exception("La venta ya estaba anulada.");
        }

        DB::transaction(function () use ($sale) {
            $sale->load('items');

            foreach ($sale->items as $item) {
                /** @var Product $product */
                $product = Product::lockForUpdate()->find($item->product_id);
                if ($product) {
                    $product->increment('existencias', (int)$item->cantidad);
                }
            }

            $sale->update(['estado' => 'ANULADA']);
        });

        $this->clearDashboardCache();
    }

    private function clearDashboardCache()
    {
        Cache::forget('dashboard.stats');
        Cache::forget('dashboard.sales_by_month');
    }
}
