<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'code' => 'MIXCEL',
                'slug' => 'mixcel-hpmc',
                'name' => 'Éteres de celulosa HPMC',
                'category' => 'Éteres de celulosa (HPMC)',
                'short_description' => 'Retención de agua, trabajabilidad y tiempo abierto. Varias viscosidades expresadas en cP.',
                'description' => 'Éteres de celulosa para el ajuste de retención de agua, trabajabilidad y tiempo abierto en mezclas cementicias. Datos específicos de grado y desempeño pendientes de confirmación.',
                'uses' => 'Pegantes cerámicos, morteros, estucos y revoques.',
                'applications' => ['Pegantes cerámicos', 'Morteros secos', 'Estucos y revoques', 'Boquillas y lechadas'],
                'specifications' => [
                    'Viscosidad (sol. 2 %, 20 °C)' => '[VALOR] cP ± [TOL] %',
                    'Método' => '[BROOKFIELD / NDJ]',
                    'Humedad' => '≤ [VALOR] %',
                    'Granulometría' => '[VALOR] % pasa malla [N]',
                    'pH (sol. 1 %)' => '[VALOR]',
                    'Dosificación recomendada' => '[VALOR] % sobre mezcla seca',
                    'Presentación' => 'Saco 25 kg',
                ],
                'seo_title' => 'MIXCEL HPMC | Éteres de celulosa para morteros',
                'meta_description' => 'Éteres de celulosa HPMC MIXCEL para pegantes, morteros y estucos. Solicita ficha técnica y asesoría de formulación.',
            ],
            [
                'code' => 'MIXPOL',
                'slug' => 'mixpol-polvo-redispersable',
                'name' => 'Polvos redispersables',
                'category' => 'Polvos redispersables',
                'short_description' => 'Polímero en polvo que aporta adherencia, flexibilidad y resistencia al agua a la mezcla seca.',
                'description' => 'Polvo polimérico redispersable para formulaciones cementicias. Grados, parámetros y presentaciones específicas pendientes de confirmación.',
                'uses' => 'Pegantes C2, impermeabilizantes y autonivelantes.',
                'applications' => ['Pegantes cerámicos', 'Morteros secos', 'Impermeabilizantes cementosos', 'Boquillas y lechadas'],
                'specifications' => ['Ficha técnica' => 'Pendiente de confirmación'],
                'seo_title' => 'MIXPOL | Polvos redispersables',
                'meta_description' => 'Polvos redispersables MIXPOL para mejorar adherencia y flexibilidad. Consulta disponibilidad y ficha técnica.',
            ],
            [
                'code' => 'MIXKAOL',
                'slug' => 'mixkaol-caolin-calcinado',
                'name' => 'Caolín calcinado',
                'category' => 'Caolín calcinado',
                'short_description' => 'Mineral de alta blancura y finura que mejora opacidad, cubrimiento y resistencia.',
                'description' => 'Caolín calcinado para pinturas, estucos y morteros. Especificaciones de blancura, finura y empaque pendientes de confirmación.',
                'uses' => 'Pinturas, estucos y morteros de alto desempeño.',
                'applications' => ['Estucos y revoques', 'Pinturas'],
                'specifications' => ['Ficha técnica' => 'Pendiente de confirmación'],
                'seo_title' => 'MIXKAOL | Caolín calcinado',
                'meta_description' => 'Caolín calcinado MIXKAOL para mejorar opacidad y cubrimiento. Solicita asesoría y ficha técnica.',
            ],
            [
                'code' => 'MIXADD',
                'slug' => 'mixadd-aditivos-especiales',
                'name' => 'Aditivos especiales',
                'category' => 'Aditivos especiales',
                'short_description' => 'Complementos para el ajuste fino de tu fórmula.',
                'description' => 'Línea de aditivos especiales. La lista de referencias y propiedades está pendiente de confirmación.',
                'uses' => 'Formulaciones a la medida.',
                'applications' => ['Impermeabilizantes cementosos', 'Pinturas'],
                'specifications' => ['Portafolio' => 'Pendiente de confirmación'],
                'seo_title' => 'MIXADD | Aditivos especiales',
                'meta_description' => 'Aditivos especiales MIXADD y soporte para el ajuste de formulaciones. Cuéntanos qué necesitas fabricar.',
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(['code' => $product['code']], $product);
        }

        $settings = [
            'hero_eyebrow' => 'Soluciones químicas y aditivos',
            'hero_title' => 'La química detrás de cada mezcla',
            'hero_description' => 'Éteres de celulosa, polvos redispersables y caolín calcinado para fabricantes de pegantes, morteros, estucos y pinturas. Fichas técnicas en las unidades que usa Colombia y soporte de formulación de quien sí fabrica.',
            'seo_home_title' => 'MIXPRO — Soluciones químicas y aditivos',
            'seo_home_description' => 'Éteres de celulosa, polvos redispersables y caolín calcinado para fabricantes de pegantes, morteros, estucos y pinturas.',
            'portfolio_title' => 'Cuatro líneas. Una mezcla que rinde.',
            'portfolio_description' => 'Aditivos para fabricantes de pegantes, morteros, estucos y pinturas.',
            'contact_title' => 'Cuéntanos qué necesitas formular',
            'contact_description' => 'Un asesor técnico te responde con cotización, ficha técnica y muestra.',
            'whatsapp' => '[+57 NÚMERO]',
            'email' => 'ventas@[DOMINIO]',
            'address' => 'Medellín, Antioquia · [DIRECCIÓN]',
            'delivery_time' => '[TIEMPO DE ENTREGA]',
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
