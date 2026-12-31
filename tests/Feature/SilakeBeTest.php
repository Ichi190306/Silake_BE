<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SilakeBeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Setting::clearCache();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_homepage_renders_required_content_and_five_navigation_menus(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Silake Be');
        $response->assertSee('Keluarga Sehat, Masa Depan Lebih Terencana.');
        $response->assertSee('jembatan-muara-sabak.jpg');
        $response->assertSee('Keluarga Berencana, Untuk Tanjab Timur Merata');
        $response->assertSee('Komplek Perkantoran Bukit Menderang Muara Sabak');
        $response->assertDontSee('Tentang Kami');
    }

    public function test_all_public_pages_return_ok(): void
    {
        $this->get('/layanan-kb')->assertStatus(200)->assertSee('Layanan Keluarga Berencana');
        $this->get('/pendaftaran')->assertStatus(200)->assertSee('Buka Google Form');
        $this->get('/informasi')->assertStatus(200)->assertSee('Informasi Terbaru');
        $this->get('/kontak')->assertStatus(200)->assertSee('Komplek Perkantoran Bukit Menderang Muara Sabak');

        $service = Service::query()->firstOrFail();
        $this->get('/layanan-kb/'.$service->slug)->assertStatus(200)->assertSee($service->name);

        $article = Article::query()->firstOrFail();
        $this->get('/informasi/'.$article->slug)->assertStatus(200)->assertSee($article->title);
    }

    public function test_registration_page_shows_notice_when_google_form_url_is_empty(): void
    {
        Setting::setValue('google_form_url', '');

        $response = $this->get('/pendaftaran');

        $response->assertStatus(200);
        $response->assertSee('Pendaftaran Online Belum Tersedia');
    }

    public function test_articles_search_filters_results(): void
    {
        $response = $this->get('/informasi?q=Bangga+Kencana');

        $response->assertStatus(200);
        $response->assertSee('Sosialisasi Program Bangga Kencana di Kecamatan');
    }

    public function test_admin_routes_require_authentication_and_admin_role(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');

        $regularUser = User::factory()->create([
            'is_admin' => false,
            'password' => Hash::make('secret123'),
        ]);

        $this->actingAs($regularUser)
            ->get('/admin')
            ->assertRedirect('/admin/login');
    }

    public function test_admin_can_login_and_manage_articles_services_and_settings(): void
    {
        $admin = User::query()->where('email', 'admin@silakebe.go.id')->firstOrFail();

        $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'password123',
        ])->assertRedirect('/admin');

        $this->actingAs($admin)->get('/admin')->assertStatus(200)->assertSee('Ringkasan Sistem');

        // Create article
        $this->actingAs($admin)->post('/admin/articles', [
            'title' => 'Berita Uji Coba Silake Be',
            'excerpt' => 'Ringkasan berita uji coba.',
            'content' => 'Konten lengkap berita uji coba Silake Be.',
            'is_published' => '1',
        ])->assertRedirect('/admin/articles');

        $this->assertDatabaseHas('articles', ['title' => 'Berita Uji Coba Silake Be']);

        // Create service
        $this->actingAs($admin)->post('/admin/services', [
            'name' => 'Layanan KB Uji Coba',
            'category' => 'Konseling',
            'short_description' => 'Ringkasan layanan uji coba.',
            'description' => 'Penjelasan layanan uji coba.',
            'is_active' => '1',
            'sort_order' => 10,
        ])->assertRedirect('/admin/services');

        $this->assertDatabaseHas('services', ['name' => 'Layanan KB Uji Coba']);

        // Update settings
        $this->actingAs($admin)->put('/admin/settings', [
            'site_name' => 'Silake Be',
            'site_subtitle' => 'Sistem Informasi Layanan Keluarga Berencana',
            'footer_slogan' => 'Keluarga Berencana, Untuk Tanjab Timur Merata',
            'hero_title' => 'Keluarga Sehat, Masa Depan Lebih Terencana.',
            'hero_description' => 'Bersama Silake Be, wujudkan keluarga sehat, sejahtera dan berkualitas.',
            'registration_banner_title' => 'Pendaftaran Layanan KB',
            'registration_banner_description' => 'Mudah, cepat, dan praktis!',
            'google_form_url' => 'https://forms.gle/test-link-baru',
            'office_address' => 'Komplek Perkantoran Bukit Menderang Muara Sabak',
            'whatsapp_number' => '0812-9999-0000',
            'service_hours' => 'Senin – Jumat, 08.00 – 16.00 WIB',
        ])->assertRedirect('/admin/settings');

        $this->assertDatabaseHas('settings', [
            'key' => 'whatsapp_number',
            'value' => '0812-9999-0000',
        ]);
    }
}
