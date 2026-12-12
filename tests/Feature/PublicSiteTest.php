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
            ->assertSee('MIXPRO HPMC 200A')
            ->assertSee('Ficha_Tecnica_MIXPRO_HPMC_150.docx');
    }

    public function test_homepage_publishes_both_hpmc_sheets_and_verified_product_data(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('MIXPRO HPMC 200A')
            ->assertSee('MIXPRO HPMC 150B')
            ->assertSee('150.000–200.000 cP')
            ->assertSee('70–90 °C (valor típico)')
            ->assertSee('https://wa.me/573108930867')
            ->assertSee('Ficha_Tecnica_MIXPRO_HPMC_200.docx')
            ->assertSee('Ficha_Tecnica_MIXPRO_HPMC_150.docx');

        $this->assertFileExists(public_path('documentos/fichas-tecnicas/Ficha_Tecnica_MIXPRO_HPMC_200.docx'));
        $this->assertFileExists(public_path('documentos/fichas-tecnicas/Ficha_Tecnica_MIXPRO_HPMC_150.docx'));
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
