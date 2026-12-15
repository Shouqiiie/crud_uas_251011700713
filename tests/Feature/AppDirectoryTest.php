<?php

namespace Tests\Feature;

use App\Models\AplikasiMobile;
use App\Models\User;
use Database\Seeders\AplikasiMobileSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AppDirectoryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    private function createAdmin(string $username = 'admin', string $password = 'rahasia123'): User
    {
        return User::create([
            'username' => $username,
            'password' => $password,
        ]);
    }

    private function fakePng(string $name = 'icon.png'): UploadedFile
    {
        // Minimal valid 1x1 RGB PNG (non-alpha, works without GD extension)
        $png = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAIAAACQd1PeAAAADElEQVR4nGP4z8AAAAMBAQDJ/pLvAAAAAElFTkSuQmCC'
        );

        return UploadedFile::fake()->createWithContent($name, $png);
    }

    private function createApp(array $overrides = []): AplikasiMobile
    {
        $path = 'aplikasi/'.uniqid('app_', true).'.png';
        Storage::disk('public')->put(
            $path,
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAIAAACQd1PeAAAADElEQVR4nGP4z8AAAAMBAQDJ/pLvAAAAAElFTkSuQmCC')
        );

        return AplikasiMobile::create(array_merge([
            'gambar' => $path,
            'nama_aplikasi' => 'NoteNest',
            'developer' => 'Studio Nusa',
            'versi' => '1.2.0',
            'deskripsi' => 'Aplikasi catatan harian ringan.',
        ], $overrides));
    }

    public function test_t01_guest_can_view_public_catalog_and_detail(): void
    {
        $app = $this->createApp();

        $this->get('/')
            ->assertOk()
            ->assertSee('NoteNest')
            ->assertSee('Studio Nusa')
            ->assertSee('v1.2.0');

        $this->get('/aplikasi/'.$app->id_aplikasi)
            ->assertOk()
            ->assertSee('NoteNest')
            ->assertSee('Aplikasi catatan harian ringan.');
    }

    public function test_t01_empty_catalog_shows_empty_state(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Belum ada aplikasi yang terdaftar');
    }

    public function test_t02_t03_guest_is_blocked_from_admin_and_pdf(): void
    {
        $app = $this->createApp();

        $this->get('/admin')->assertRedirect(route('login'));
        $this->get('/admin/aplikasi')->assertRedirect(route('login'));
        $this->get('/admin/aplikasi/create')->assertRedirect(route('login'));
        $this->get('/admin/aplikasi/'.$app->id_aplikasi.'/edit')->assertRedirect(route('login'));
        $this->get('/admin/laporan/aplikasi/pdf')->assertRedirect(route('login'));

        $this->post('/admin/aplikasi', [])->assertRedirect(route('login'));
        $this->put('/admin/aplikasi/'.$app->id_aplikasi, [])->assertRedirect(route('login'));
        $this->delete('/admin/aplikasi/'.$app->id_aplikasi)->assertRedirect(route('login'));

        $this->assertDatabaseCount('aplikasi_mobile', 1);
    }

    public function test_t04_t05_t18_login_logout_and_invalid_credentials(): void
    {
        $this->createAdmin('admin', 'secret1234');

        $this->get('/login')->assertOk()
            ->assertSee('name="_token"', false)
            ->assertSee('id="toggle-password"', false)
            ->assertSee('autocomplete="current-password"', false);

        // Empty fields
        $this->post('/login', ['username' => '', 'password' => ''])
            ->assertSessionHasErrors(['username', 'password']);
        $this->assertGuest();

        // Wrong password
        $this->post('/login', ['username' => 'admin', 'password' => 'salah'])
            ->assertSessionHasErrors(['username']);
        $this->assertGuest();
        $this->get('/login')->assertOk()
            ->assertSee('Username atau password tidak valid.')
            ->assertSee('value="admin"', false)
            ->assertDontSee('value="salah"', false);

        // Valid login
        $this->post('/login', ['username' => 'admin', 'password' => 'secret1234'])
            ->assertRedirect(route('admin.aplikasi.index'));
        $this->assertAuthenticated();

        // Logout
        $this->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();

        // Protected again after logout
        $this->get('/admin/aplikasi')->assertRedirect(route('login'));
    }

    public function test_t06_t07_t08_create_validation_and_valid_upload(): void
    {
        $admin = $this->createAdmin();

        // Empty input rejected
        $this->actingAs($admin)
            ->post('/admin/aplikasi', [])
            ->assertSessionHasErrors(['nama_aplikasi', 'developer', 'versi', 'deskripsi', 'gambar']);
        $this->assertDatabaseCount('aplikasi_mobile', 0);

        // Invalid file type rejected
        $badFile = UploadedFile::fake()->create('malware.txt', 10, 'text/plain');
        $this->actingAs($admin)
            ->post('/admin/aplikasi', [
                'nama_aplikasi' => 'BadApp',
                'developer' => 'Dev',
                'versi' => '1.0',
                'deskripsi' => 'Desc',
                'gambar' => $badFile,
            ])
            ->assertSessionHasErrors(['gambar']);
        $this->assertDatabaseCount('aplikasi_mobile', 0);

        // Valid create
        $this->actingAs($admin)
            ->post('/admin/aplikasi', [
                'nama_aplikasi' => 'StudyFlow',
                'developer' => 'EduLab',
                'versi' => '2.0.1',
                'deskripsi' => 'Jadwal kuliah mahasiswa.',
                'gambar' => $this->fakePng('study.png'),
            ])
            ->assertRedirect(route('admin.aplikasi.index'))
            ->assertSessionHas('success');

        $created = AplikasiMobile::firstOrFail();
        $this->assertSame('StudyFlow', $created->nama_aplikasi);
        Storage::disk('public')->assertExists($created->gambar);
        $this->get($created->gambar_url)->assertOk()->assertHeader('Content-Type', 'image/png')
            ->assertContent(Storage::disk('public')->get($created->gambar));

        // Reflected in public catalog
        $this->get('/')->assertOk()->assertSee('StudyFlow');
    }

    public function test_t09_t10_t11_t12_update_with_and_without_new_image(): void
    {
        $admin = $this->createAdmin();
        $app = $this->createApp();
        $oldPath = $app->gambar;

        // Edit page loads existing data
        $this->actingAs($admin)
            ->get('/admin/aplikasi/'.$app->id_aplikasi.'/edit')
            ->assertOk()
            ->assertSee('NoteNest');

        // Invalid update keeps old data and file
        $this->actingAs($admin)
            ->put('/admin/aplikasi/'.$app->id_aplikasi, [
                'nama_aplikasi' => '',
                'developer' => 'Studio Nusa',
                'versi' => '1.2.0',
                'deskripsi' => 'Desc',
            ])
            ->assertSessionHasErrors(['nama_aplikasi']);
        $this->assertSame('NoteNest', $app->fresh()->nama_aplikasi);
        Storage::disk('public')->assertExists($oldPath);

        // Update without image preserves old image
        $this->actingAs($admin)
            ->put('/admin/aplikasi/'.$app->id_aplikasi, [
                'nama_aplikasi' => 'NoteNest Pro',
                'developer' => 'Studio Nusa',
                'versi' => '1.3.0',
                'deskripsi' => 'Catatan diperbarui.',
            ])
            ->assertRedirect(route('admin.aplikasi.index'));
        $app->refresh();
        $this->assertSame('NoteNest Pro', $app->nama_aplikasi);
        $this->assertSame($oldPath, $app->gambar);
        Storage::disk('public')->assertExists($oldPath);

        // Update with new image replaces and cleans old image
        $this->actingAs($admin)
            ->put('/admin/aplikasi/'.$app->id_aplikasi, [
                'nama_aplikasi' => 'NoteNest Ultra',
                'developer' => 'Studio Nusa',
                'versi' => '2.0.0',
                'deskripsi' => 'Ikon baru.',
                'gambar' => $this->fakePng('new.png'),
            ])
            ->assertRedirect(route('admin.aplikasi.index'));
        $app->refresh();
        $this->assertNotSame($oldPath, $app->gambar);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($app->gambar);
    }

    public function test_t13_destroy_deletes_record_and_image(): void
    {
        $admin = $this->createAdmin();
        $app = $this->createApp();
        $oldPath = $app->gambar;

        $this->actingAs($admin)
            ->delete('/admin/aplikasi/'.$app->id_aplikasi)
            ->assertRedirect(route('admin.aplikasi.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseCount('aplikasi_mobile', 0);
        Storage::disk('public')->assertMissing($oldPath);
    }

    public function test_t14_missing_id_returns_404(): void
    {
        $admin = $this->createAdmin();

        $this->get('/aplikasi/999999')->assertNotFound();
        $this->actingAs($admin)->get('/admin/aplikasi/999999/edit')->assertNotFound();
    }

    public function test_t16_t17_pdf_export_returns_valid_pdf_with_data_and_empty(): void
    {
        $admin = $this->createAdmin();

        // Empty PDF
        $emptyResponse = $this->actingAs($admin)->get('/admin/laporan/aplikasi/pdf');
        $emptyResponse->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $emptyResponse->headers->get('Content-Type'));
        $this->assertStringStartsWith('%PDF', $emptyResponse->getContent());

        // PDF with data and local image
        $this->createApp(['nama_aplikasi' => 'BudgetMate']);
        $dataResponse = $this->actingAs($admin)->get('/admin/laporan/aplikasi/pdf');
        $dataResponse->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $dataResponse->headers->get('Content-Type'));
        $this->assertStringStartsWith('%PDF', $dataResponse->getContent());
        $this->assertGreaterThan(1000, strlen($dataResponse->getContent()));
        $this->assertMatchesRegularExpression('~/Subtype\s*/Image\b~', $dataResponse->getContent());
    }

    public function test_pdf_embeds_transparent_png_even_when_another_icon_is_missing(): void
    {
        $admin = $this->createAdmin();
        $app = $this->createApp();
        // Two RGBA pixels, one opaque and one semi-transparent.
        Storage::disk('public')->put($app->gambar, base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAIAAAABCAYAAAD0In+KAAAAEUlEQVR4nGP4z8Dwn+E/Qz0AEHgDfYd7oN0AAAAASUVORK5CYII='
        ));
        $this->createApp(['gambar' => 'aplikasi/missing.png']);

        $pdf = $this->actingAs($admin)->get(route('admin.aplikasi.pdf'))
            ->assertOk()->getContent();

        $this->assertMatchesRegularExpression('~/Subtype\s*/Image\b~', $pdf);
        $this->assertMatchesRegularExpression('~/SMask\s+\d+ 0 R~', $pdf);
    }

    public function test_pdf_includes_all_six_demo_icons_after_seeding_empty_storage(): void
    {
        $this->seed(AplikasiMobileSeeder::class);
        $this->assertDatabaseCount('aplikasi_mobile', 6);
        $pdf = $this->actingAs($this->createAdmin())->get(route('admin.aplikasi.pdf'))
            ->assertOk()->getContent();

        $this->assertSame(6, preg_match_all('~/Subtype\s*/Image\b~', $pdf));
    }

    public function test_t19_xss_payload_is_escaped_in_public_view(): void
    {
        $app = $this->createApp([
            'nama_aplikasi' => '<script>alert("xss")</script>',
        ]);

        $this->get('/aplikasi/'.$app->id_aplikasi)
            ->assertOk()
            ->assertDontSee('<script>alert("xss")</script>', false)
            ->assertSee('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', false);
    }

    public function test_t23_login_is_rate_limited(): void
    {
        $this->createAdmin('admin', 'secret1234');

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['username' => 'admin', 'password' => 'wrong']);
        }

        $this->post('/login', ['username' => 'admin', 'password' => 'wrong'])
            ->assertStatus(429);
    }

    public function test_t24_public_search_filters_results(): void
    {
        $this->createApp(['nama_aplikasi' => 'AlphaNote', 'developer' => 'DevA']);
        $this->createApp(['nama_aplikasi' => 'BetaFit', 'developer' => 'DevB']);

        $this->get('/?q=Alpha')
            ->assertOk()
            ->assertSee('AlphaNote')
            ->assertDontSee('BetaFit');

        $this->get('/?q=TidakAdaYangCocok')
            ->assertOk()
            ->assertSee('Tidak ada hasil untuk');
    }
}
