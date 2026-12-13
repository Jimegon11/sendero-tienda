<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['mochila-ruta-24', 'Mochila Ruta 24', 'Mochilas', 'Mochila de 24 litros con respaldo ventilado y bolsillos laterales para rutas de un día.', 6490, 15],
            ['mochila-cumbre-38', 'Mochila Cumbre 38', 'Mochilas', 'Mochila de 38 litros con cinturón acolchado y funda para la lluvia.', 8990, 6],
            ['cantimplora-norte-750', 'Cantimplora Norte 750', 'Accesorios', 'Botella de acero inoxidable de 750 ml con tapón de rosca.', 1990, 28],
            ['bastones-tramo', 'Bastones Tramo', 'Accesorios', 'Par de bastones telescópicos de aluminio con empuñadura de corcho.', 4290, 12],
            ['linterna-lumbre', 'Linterna frontal Lumbre', 'Iluminación', 'Frontal recargable de 350 lúmenes con luz roja y cinta ajustable.', 2990, 19],
            ['farol-brasa', 'Farol Brasa', 'Iluminación', 'Farol compacto de luz cálida con gancho para colgar dentro de la tienda.', 2490, 0],
            ['esterilla-valle', 'Esterilla Valle', 'Acampada', 'Esterilla plegable de espuma aislante para dormir sobre terreno frío.', 3490, 8],
            ['saco-horizonte', 'Saco Horizonte', 'Acampada', 'Saco de dormir sintético con cremallera lateral y bolsa de transporte.', 7490, 10],
        ];

        foreach ($products as [$slug, $name, $category, $description, $price, $stock]) {
            Product::firstOrCreate(['slug' => $slug], [
                'name' => $name,
                'category' => $category,
                'description' => $description,
                'price_cents' => $price,
                'stock' => $stock,
            ]);
        }
    }
}
