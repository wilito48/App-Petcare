<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Proveedor;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $proveedores = [
            'NutriPets Perú S.A.C.' => [
                ['nombre' => 'Alimento Premium Adulto', 'categoria' => 'alimento', 'subcategoria' => 'premium', 'especies' => ['perro'], 'precio_c' => 45, 'precio_v' => 65],
                ['nombre' => 'Alimento Cachorro Nutrición', 'categoria' => 'alimento', 'subcategoria' => 'cachorro', 'especies' => ['perro'], 'precio_c' => 50, 'precio_v' => 72],
                ['nombre' => 'Alimento Gato Adulto', 'categoria' => 'alimento', 'subcategoria' => 'premium', 'especies' => ['gato'], 'precio_c' => 42, 'precio_v' => 60],
                ['nombre' => 'Alimento Senior Perro', 'categoria' => 'alimento', 'subcategoria' => 'senior', 'especies' => ['perro'], 'precio_c' => 48, 'precio_v' => 68],
                ['nombre' => 'Snacks Naturales Pollo', 'categoria' => 'snack', 'subcategoria' => 'natural', 'especies' => ['perro', 'gato'], 'precio_c' => 12, 'precio_v' => 18],
                ['nombre' => 'Alimento Light Perro', 'categoria' => 'alimento', 'subcategoria' => 'dieta', 'especies' => ['perro'], 'precio_c' => 46, 'precio_v' => 66],
                ['nombre' => 'Alimento Gatito Kitten', 'categoria' => 'alimento', 'subcategoria' => 'cachorro', 'especies' => ['gato'], 'precio_c' => 44, 'precio_v' => 62],
                ['nombre' => 'Snacks Dental Perro', 'categoria' => 'snack', 'subcategoria' => 'dental', 'especies' => ['perro'], 'precio_c' => 15, 'precio_v' => 22],
                ['nombre' => 'Alimento Hipoalergénico', 'categoria' => 'alimento', 'subcategoria' => 'medicado', 'especies' => ['perro', 'gato'], 'precio_c' => 55, 'precio_v' => 78],
                ['nombre' => 'Alimento Razas Pequeñas', 'categoria' => 'alimento', 'subcategoria' => 'premium', 'especies' => ['perro'], 'precio_c' => 47, 'precio_v' => 67],
                ['nombre' => 'Alimento Razas Grandes', 'categoria' => 'alimento', 'subcategoria' => 'premium', 'especies' => ['perro'], 'precio_c' => 52, 'precio_v' => 74],
                ['nombre' => 'Snacks Hígado Res', 'categoria' => 'snack', 'subcategoria' => 'natural', 'especies' => ['perro'], 'precio_c' => 13, 'precio_v' => 19],
                ['nombre' => 'Alimento Gato Esterilizado', 'categoria' => 'alimento', 'subcategoria' => 'dieta', 'especies' => ['gato'], 'precio_c' => 43, 'precio_v' => 61],
                ['nombre' => 'Alimento Digestivo Sensible', 'categoria' => 'alimento', 'subcategoria' => 'medicado', 'especies' => ['perro', 'gato'], 'precio_c' => 54, 'precio_v' => 76],
                ['nombre' => 'Snacks Zanahoria Natural', 'categoria' => 'snack', 'subcategoria' => 'vegetal', 'especies' => ['perro', 'roedor'], 'precio_c' => 10, 'precio_v' => 15],
                ['nombre' => 'Alimento Control Peso', 'categoria' => 'alimento', 'subcategoria' => 'dieta', 'especies' => ['perro', 'gato'], 'precio_c' => 49, 'precio_v' => 70],
                ['nombre' => 'Alimento Pelo Brillante', 'categoria' => 'alimento', 'subcategoria' => 'premium', 'especies' => ['gato'], 'precio_c' => 45, 'precio_v' => 64],
                ['nombre' => 'Snacks Salmón Omega-3', 'categoria' => 'snack', 'subcategoria' => 'premium', 'especies' => ['gato'], 'precio_c' => 16, 'precio_v' => 24],
                ['nombre' => 'Alimento Articulaciones', 'categoria' => 'alimento', 'subcategoria' => 'medicado', 'especies' => ['perro'], 'precio_c' => 56, 'precio_v' => 79],
                ['nombre' => 'Snacks Mix Frutas', 'categoria' => 'snack', 'subcategoria' => 'natural', 'especies' => ['roedor', 'ave'], 'precio_c' => 11, 'precio_v' => 16],
            ],
            'Lima PetFoods S.A.' => [
                ['nombre' => 'Comida Húmeda Pollo', 'categoria' => 'alimento', 'subcategoria' => 'humedo', 'especies' => ['perro', 'gato'], 'precio_c' => 8, 'precio_v' => 12],
                ['nombre' => 'Comida Húmeda Res', 'categoria' => 'alimento', 'subcategoria' => 'humedo', 'especies' => ['perro'], 'precio_c' => 9, 'precio_v' => 13],
                ['nombre' => 'Paté Gourmet Salmón', 'categoria' => 'alimento', 'subcategoria' => 'humedo', 'especies' => ['gato'], 'precio_c' => 10, 'precio_v' => 15],
                ['nombre' => 'Comida Húmeda Pavo', 'categoria' => 'alimento', 'subcategoria' => 'humedo', 'especies' => ['perro', 'gato'], 'precio_c' => 8.5, 'precio_v' => 12.5],
                ['nombre' => 'Paté Hígado Pollo', 'categoria' => 'alimento', 'subcategoria' => 'humedo', 'especies' => ['gato'], 'precio_c' => 7, 'precio_v' => 11],
                ['nombre' => 'Comida Húmeda Cordero', 'categoria' => 'alimento', 'subcategoria' => 'humedo', 'especies' => ['perro'], 'precio_c' => 11, 'precio_v' => 16],
                ['nombre' => 'Paté Mix Mariscos', 'categoria' => 'alimento', 'subcategoria' => 'humedo', 'especies' => ['gato'], 'precio_c' => 12, 'precio_v' => 17],
                ['nombre' => 'Comida Húmeda Atún', 'categoria' => 'alimento', 'subcategoria' => 'humedo', 'especies' => ['gato'], 'precio_c' => 9.5, 'precio_v' => 14],
                ['nombre' => 'Paté Vegetales Pollo', 'categoria' => 'alimento', 'subcategoria' => 'humedo', 'especies' => ['perro'], 'precio_c' => 8, 'precio_v' => 12],
                ['nombre' => 'Comida Húmeda Conejo', 'categoria' => 'alimento', 'subcategoria' => 'humedo', 'especies' => ['perro', 'gato'], 'precio_c' => 13, 'precio_v' => 18],
                ['nombre' => 'Paté Premium Trucha', 'categoria' => 'alimento', 'subcategoria' => 'premium', 'especies' => ['gato'], 'precio_c' => 14, 'precio_v' => 20],
                ['nombre' => 'Comida Húmeda Venado', 'categoria' => 'alimento', 'subcategoria' => 'premium', 'especies' => ['perro'], 'precio_c' => 15, 'precio_v' => 21],
                ['nombre' => 'Paté Light Bajo Grasa', 'categoria' => 'alimento', 'subcategoria' => 'dieta', 'especies' => ['gato'], 'precio_c' => 10, 'precio_v' => 15],
                ['nombre' => 'Comida Húmeda Cachorro', 'categoria' => 'alimento', 'subcategoria' => 'cachorro', 'especies' => ['perro'], 'precio_c' => 11, 'precio_v' => 16],
                ['nombre' => 'Paté Kitten Leche', 'categoria' => 'alimento', 'subcategoria' => 'cachorro', 'especies' => ['gato'], 'precio_c' => 10.5, 'precio_v' => 15.5],
                ['nombre' => 'Comida Húmeda Senior', 'categoria' => 'alimento', 'subcategoria' => 'senior', 'especies' => ['perro', 'gato'], 'precio_c' => 12, 'precio_v' => 17],
                ['nombre' => 'Paté Digestivo', 'categoria' => 'alimento', 'subcategoria' => 'medicado', 'especies' => ['gato'], 'precio_c' => 13, 'precio_v' => 18.5],
                ['nombre' => 'Comida Húmeda Renal', 'categoria' => 'alimento', 'subcategoria' => 'medicado', 'especies' => ['perro', 'gato'], 'precio_c' => 16, 'precio_v' => 22],
                ['nombre' => 'Paté Orgánico Pollo', 'categoria' => 'alimento', 'subcategoria' => 'premium', 'especies' => ['gato'], 'precio_c' => 15, 'precio_v' => 21],
                ['nombre' => 'Comida Húmeda Mix Carnes', 'categoria' => 'alimento', 'subcategoria' => 'humedo', 'especies' => ['perro'], 'precio_c' => 10, 'precio_v' => 14.5],
            ],
            'Juguetes AnimalFun S.A.C.' => [
                ['nombre' => 'Pelota Goma Resistente', 'categoria' => 'juguete', 'subcategoria' => 'interactivo', 'especies' => ['perro'], 'precio_c' => 8, 'precio_v' => 15],
                ['nombre' => 'Ratón Peluche Gato', 'categoria' => 'juguete', 'subcategoria' => 'peluche', 'especies' => ['gato'], 'precio_c' => 5, 'precio_v' => 10],
                ['nombre' => 'Cuerda Dental Perro', 'categoria' => 'juguete', 'subcategoria' => 'dental', 'especies' => ['perro'], 'precio_c' => 7, 'precio_v' => 13],
                ['nombre' => 'Varita Plumas Gato', 'categoria' => 'juguete', 'subcategoria' => 'interactivo', 'especies' => ['gato'], 'precio_c' => 6, 'precio_v' => 11],
                ['nombre' => 'Frisbee Flexible', 'categoria' => 'juguete', 'subcategoria' => 'exterior', 'especies' => ['perro'], 'precio_c' => 10, 'precio_v' => 18],
                ['nombre' => 'Túnel Plegable Gato', 'categoria' => 'juguete', 'subcategoria' => 'escondite', 'especies' => ['gato'], 'precio_c' => 15, 'precio_v' => 25],
                ['nombre' => 'Kong Rellenable', 'categoria' => 'juguete', 'subcategoria' => 'interactivo', 'especies' => ['perro'], 'precio_c' => 12, 'precio_v' => 20],
                ['nombre' => 'Láser Automático Gato', 'categoria' => 'juguete', 'subcategoria' => 'electronico', 'especies' => ['gato'], 'precio_c' => 25, 'precio_v' => 40],
                ['nombre' => 'Hueso Nylon Grande', 'categoria' => 'juguete', 'subcategoria' => 'masticable', 'especies' => ['perro'], 'precio_c' => 9, 'precio_v' => 16],
                ['nombre' => 'Rascador Poste Sisal', 'categoria' => 'juguete', 'subcategoria' => 'rascador', 'especies' => ['gato'], 'precio_c' => 30, 'precio_v' => 50],
                ['nombre' => 'Pelota Dispensadora', 'categoria' => 'juguete', 'subcategoria' => 'interactivo', 'especies' => ['perro'], 'precio_c' => 14, 'precio_v' => 22],
                ['nombre' => 'Circuito Bolas Gato', 'categoria' => 'juguete', 'subcategoria' => 'interactivo', 'especies' => ['gato'], 'precio_c' => 18, 'precio_v' => 30],
                ['nombre' => 'Mordedor Caucho Natural', 'categoria' => 'juguete', 'subcategoria' => 'masticable', 'especies' => ['perro'], 'precio_c' => 11, 'precio_v' => 19],
                ['nombre' => 'Cascabel Ratones 3 Pack', 'categoria' => 'juguete', 'subcategoria' => 'peluche', 'especies' => ['gato'], 'precio_c' => 8, 'precio_v' => 14],
                ['nombre' => 'Disco Volador LED', 'categoria' => 'juguete', 'subcategoria' => 'exterior', 'especies' => ['perro'], 'precio_c' => 16, 'precio_v' => 26],
                ['nombre' => 'Árbol Rascador Grande', 'categoria' => 'juguete', 'subcategoria' => 'rascador', 'especies' => ['gato'], 'precio_c' => 80, 'precio_v' => 130],
                ['nombre' => 'Pelota Sonido Squeaky', 'categoria' => 'juguete', 'subcategoria' => 'sonoro', 'especies' => ['perro'], 'precio_c' => 7, 'precio_v' => 13],
                ['nombre' => 'Alfombra Olfativa', 'categoria' => 'juguete', 'subcategoria' => 'mental', 'especies' => ['perro'], 'precio_c' => 22, 'precio_v' => 35],
                ['nombre' => 'Caña Pescar Plumas', 'categoria' => 'juguete', 'subcategoria' => 'interactivo', 'especies' => ['gato'], 'precio_c' => 9, 'precio_v' => 15],
                ['nombre' => 'Set Pelotas Tenis 6 Unid', 'categoria' => 'juguete', 'subcategoria' => 'exterior', 'especies' => ['perro'], 'precio_c' => 12, 'precio_v' => 20],
            ],
        ];

        $this->seedProveedorProducts($proveedores);
        $this->seedRemainingProveedores();
    }

    private function seedProveedorProducts($proveedores)
    {
        foreach ($proveedores as $proveedorNombre => $productos) {
            $proveedor = Proveedor::where('nombre', $proveedorNombre)->first();
            if (!$proveedor) continue;

            foreach ($productos as $prod) {
                Product::create([
                    'sku' => 'SKU-' . strtoupper(substr(md5($prod['nombre']), 0, 8)),
                    'nombre' => $prod['nombre'],
                    'descripcion' => 'Producto de calidad para mascotas',
                    'precio_compra' => $prod['precio_c'],
                    'precio_venta' => $prod['precio_v'],
                    'existencias' => rand(10, 100),
                    'stock_minimo' => rand(5, 15),
                    'unidad' => in_array($prod['categoria'], ['alimento', 'snack']) ? 'kg' : 'unidad',
                    'impuesto' => 18.00,
                    'activo' => true,
                    'proveedor_id' => $proveedor->id,
                    'lead_time_dias' => rand(3, 15),
                    'categoria' => $prod['categoria'],
                    'subcategoria' => $prod['subcategoria'],
                    'especies_aplicables' => json_encode($prod['especies']),
                    'estacional' => rand(0, 1) ? true : false,
                    'temporada' => rand(0, 1) ? ['verano', 'invierno', 'todo_año'][rand(0, 2)] : null,
                ]);
            }
        }
    }

    private function seedRemainingProveedores()
    {
        $remaining = [
            'FarmaPet Lima S.R.L.' => 'medicamento',
            'Accesorios Peluditos S.A.C.' => 'accesorio',
            'Mascotas Gourmet E.I.R.L.' => 'alimento',
            'PetCare Higiene S.A.C.' => 'higiene',
        ];

        foreach ($remaining as $nombre => $tipo) {
            $proveedor = Proveedor::where('nombre', $nombre)->first();
            if (!$proveedor) continue;

            for ($i = 1; $i <= 20; $i++) {
                Product::create([
                    'sku' => 'SKU-' . strtoupper(substr(md5($nombre . $i), 0, 8)),
                    'nombre' => ucfirst($tipo) . ' ' . $i,
                    'descripcion' => 'Producto de ' . $tipo . ' para mascotas',
                    'precio_compra' => rand(10, 80),
                    'precio_venta' => rand(15, 120),
                    'existencias' => rand(10, 100),
                    'stock_minimo' => rand(5, 15),
                    'unidad' => $tipo === 'alimento' ? 'kg' : 'unidad',
                    'impuesto' => 18.00,
                    'activo' => true,
                    'proveedor_id' => $proveedor->id,
                    'lead_time_dias' => rand(3, 15),
                    'categoria' => $tipo,
                    'subcategoria' => ['premium', 'basico', 'medicado'][rand(0, 2)],
                    'especies_aplicables' => json_encode([['perro', 'gato', 'ave', 'roedor'][rand(0, 3)]]),
                    'estacional' => rand(0, 1) ? true : false,
                    'temporada' => rand(0, 1) ? ['verano', 'invierno', 'todo_año'][rand(0, 2)] : null,
                ]);
            }
        }
    }
}
