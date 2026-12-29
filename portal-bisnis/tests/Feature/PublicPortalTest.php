<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\News;
use App\Models\Product;
use App\Models\Startup;
use App\Models\User;
use Database\Seeders\PortalSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PortalSeeder::class);
    }

    public function test_homepage_displays_all_required_sections_and_dynamic_data(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('STB Portal');
        $response->assertSee('Sambutan Institusi');
        $response->assertSee('Visi dan Misi Institusi');
        $response->assertSee('Highlight Startup Mahasiswa');
        $response->assertSee('Produk Unggulan Mahasiswa');
        $response->assertSee('Program Studi Unggulan');
        $response->assertSee('Berita Terbaru');
        $response->assertSee('Pengumuman');
        $response->assertSee('Fasilitas Kampus');
        $response->assertSee('KopiLab Nusantara');
        $response->assertSee('Arabika Drip Box Priangan');
    }

    public function test_institutional_pages_are_accessible_without_login(): void
    {
        $this->get(route('profile'))->assertOk()->assertSee('Profil Sekolah Tinggi Bisnis');
        $this->get(route('programs.index'))->assertOk()->assertSee('Manajemen Bisnis');
        $this->get(route('facilities.index'))->assertOk()->assertSee('Inkubator Bisnis & Coworking Space');
    }

    public function test_news_and_announcement_listing_and_detail_pages_work(): void
    {
        $news = News::firstOrFail();
        $announcement = Announcement::firstOrFail();

        $this->get(route('news.index'))
            ->assertOk()
            ->assertSee($news->title);

        $this->get(route('news.show', $news))
            ->assertOk()
            ->assertSee($news->title)
            ->assertSee($news->excerpt);

        $this->get(route('announcements.index'))
            ->assertOk()
            ->assertSee($announcement->title);

        $this->get(route('announcements.show', $announcement))
            ->assertOk()
            ->assertSee($announcement->title);
    }

    public function test_startup_listing_filters_and_detail_with_products_work(): void
    {
        $startup = Startup::where('slug', 'kopilab-nusantara')->firstOrFail();

        $this->get(route('startups.index'))
            ->assertOk()
            ->assertSee('KopiLab Nusantara')
            ->assertSee('NusaCraft Studio');

        $filtered = $this->get(route('startups.index', ['status' => 'Komersial']));
        $filtered->assertOk()
            ->assertSee('KopiLab Nusantara')
            ->assertDontSee('TempeCrunch Co.');

        $this->get(route('startups.show', $startup))
            ->assertOk()
            ->assertSee($startup->name)
            ->assertSee($startup->founder_team)
            ->assertSee('Arabika Drip Box Priangan');
    }

    public function test_product_catalog_filters_and_detail_page_work(): void
    {
        $product = Product::where('slug', 'arabika-drip-box-priangan')->firstOrFail();

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee('Arabika Drip Box Priangan')
            ->assertSee('Rp 45.000');

        $this->get(route('products.index', ['startup' => 'kopilab-nusantara']))
            ->assertOk()
            ->assertSee('Arabika Drip Box Priangan')
            ->assertDontSee('Totebag Kanvas Batik Indigo');

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee($product->name)
            ->assertSee('Rp 45.000')
            ->assertSee('KopiLab Nusantara');
    }

    public function test_missing_slug_returns_404(): void
    {
        $this->get('/startup/tidak-ada-slug')->assertNotFound();
        $this->get('/produk/tidak-ada-produk')->assertNotFound();
        $this->get('/berita/tidak-ada-berita')->assertNotFound();
    }

    public function test_login_page_validates_and_authenticates_user(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('Masuk ke Akun');

        $this->post(route('login.attempt'), [
            'email' => '',
            'password' => '',
        ])->assertSessionHasErrors(['email', 'password']);

        $user = User::factory()->create([
            'email' => 'mahasiswa@stb-portal.ac.id',
            'password' => bcrypt('secret123'),
        ]);

        $this->post(route('login.attempt'), [
            'email' => 'mahasiswa@stb-portal.ac.id',
            'password' => 'wrongpass',
        ])->assertSessionHasErrors(['email']);

        $this->post(route('login.attempt'), [
            'email' => 'mahasiswa@stb-portal.ac.id',
            'password' => 'secret123',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();
    }
}
