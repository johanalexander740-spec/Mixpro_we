<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_home_catalog_and_mixcel_pages_render_from_the_server(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('La química detrás de cada mezcla')
            ->assertSee('ESPACIO RESERVADO PARA IMAGEN REAL')
            ->assertDontSee('hero-materiales.svg')
            ->assertDontSee('mixcel-material.svg')
            ->assertDontSee('experiencia-planta.svg');

        $this->get('/productos')
            ->assertOk()
            ->assertSee('MIXCEL')
            ->assertSee('MIXPOL')
            ->assertSee('MIXKAOL')
            ->assertSee('MIXADD');

        $this->get('/productos/mixcel-hpmc')
            ->assertOk()
            ->assertSee('Éteres de celulosa HPMC')
            ->assertSee('Viscosidad (sol. 2 %, 20 °C)');
    }

    public function test_uploaded_product_photos_appear_in_homepage_image_slots(): void
    {
        Product::where('code', 'MIXCEL')->update([
            'image_path' => 'productos/mixcel.jpg',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('storage/productos/mixcel.jpg')
            ->assertDontSee('hero-materiales.svg');
    }

    public function test_quote_request_is_persisted(): void
    {
        $this->from(route('home'))
            ->post('/cotizaciones', [
                'name' => 'Ana Pérez',
                'email' => 'ana@example.com',
                'product_interest' => 'MIXCEL',
                'application' => 'Pegante cerámico',
            ])
            ->assertRedirect(route('home'));

        $this->assertDatabaseHas('quote_requests', [
            'name' => 'Ana Pérez',
            'email' => 'ana@example.com',
            'product_interest' => 'MIXCEL',
            'application' => 'Pegante cerámico',
            'status' => 'pendiente',
        ]);
    }

    public function test_admin_redirects_guests_to_authentication(): void
    {
        $this->get('/admin')
            ->assertRedirect(route('filament.admin.auth.login'));
    }
}
