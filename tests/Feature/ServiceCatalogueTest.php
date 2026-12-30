<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceCatalogueTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $viewer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);

        $this->admin = User::where('email', 'admin@example.com')->firstOrFail();
        $this->viewer = User::where('email', 'viewer@example.com')->firstOrFail();
    }

    public function test_guest_is_redirected_to_login_from_protected_pages(): void
    {
        $service = Service::firstOrFail();

        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/layanan')->assertRedirect('/login');
        $this->get('/layanan/' . $service->id)->assertRedirect('/login');
        $this->get('/layanan/create')->assertRedirect('/login');
        $this->get('/riwayat-perubahan')->assertRedirect('/login');
        $this->get('/pengguna')->assertRedirect('/login');
    }

    public function test_login_page_renders_and_redirects_authenticated_user(): void
    {
        $this->get('/login')
            ->assertStatus(200)
            ->assertSee('Sistem Katalog Layanan');

        $this->actingAs($this->viewer)
            ->get('/login')
            ->assertRedirect('/dashboard');
    }

    public function test_login_with_invalid_credentials_shows_error(): void
    {
        $response = $this->followingRedirects()
            ->from('/login')
            ->post('/login', [
                'email' => 'admin@example.com',
                'password' => 'salah-banget',
            ]);

        $response->assertStatus(200);
        $response->assertSee('Email atau password salah.');
        $this->assertGuest();
    }

    public function test_login_and_logout_flow(): void
    {
        $response = $this->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($this->admin);

        $logoutResponse = $this->post('/logout');
        $logoutResponse->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_login_rate_limiting_blocks_after_five_attempts(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => 'admin@example.com',
                'password' => 'wrong-password',
            ]);
        }

        $response = $this->from('/login')->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString(
            'Terlalu banyak percobaan login',
            session('errors')->first('email')
        );
    }

    public function test_viewer_can_view_allowed_pages_but_cannot_mutate_services_or_access_users(): void
    {
        $service = Service::firstOrFail();

        $this->actingAs($this->viewer)->get('/dashboard')->assertStatus(200);
        $this->actingAs($this->viewer)->get('/layanan')->assertStatus(200)->assertDontSee('Tambah Layanan Baru');
        $this->actingAs($this->viewer)->get('/layanan/' . $service->id)->assertStatus(200)->assertDontSee('Edit Layanan');
        $this->actingAs($this->viewer)->get('/riwayat-perubahan')->assertStatus(200);

        // Viewer ditolak (403) pada endpoint tambah, ubah, hapus layanan & manajemen pengguna
        $this->actingAs($this->viewer)->get('/layanan/create')->assertStatus(403);
        $this->actingAs($this->viewer)->post('/layanan', [
            'name' => 'Layanan Ilegal',
            'status' => 'Development',
        ])->assertStatus(403);
        $this->actingAs($this->viewer)->get('/layanan/' . $service->id . '/edit')->assertStatus(403);
        $this->actingAs($this->viewer)->put('/layanan/' . $service->id, [
            'name' => 'Diubah Viewer',
            'status' => 'Production',
        ])->assertStatus(403);
        $this->actingAs($this->viewer)->delete('/layanan/' . $service->id)->assertStatus(403);
        $this->actingAs($this->viewer)->get('/pengguna')->assertStatus(403);
    }

    public function test_admin_can_crud_services_and_record_user_id_in_history(): void
    {
        // Tambah layanan
        $createResponse = $this->actingAs($this->admin)->post('/layanan', [
            'name' => 'Layanan Monitoring Kargo',
            'status' => 'Development',
            'description' => 'Sistem pemantauan suhu gerbong kargo.',
        ]);
        $createResponse->assertRedirect();

        $service = Service::where('name', 'Layanan Monitoring Kargo')->firstOrFail();
        $this->assertDatabaseHas('service_histories', [
            'service_id' => $service->id,
            'service_name' => 'Layanan Monitoring Kargo',
            'user_id' => $this->admin->id,
            'action' => 'created',
        ]);

        // Ubah layanan
        $updateResponse = $this->actingAs($this->admin)->put('/layanan/' . $service->id, [
            'name' => 'Layanan Monitoring Kargo',
            'status' => 'Production',
            'description' => 'Sistem pemantauan suhu gerbong kargo.',
        ]);
        $updateResponse->assertRedirect();

        $this->assertDatabaseHas('service_histories', [
            'service_id' => $service->id,
            'user_id' => $this->admin->id,
            'action' => 'updated',
        ]);

        // Hapus layanan
        $deleteResponse = $this->actingAs($this->admin)->delete('/layanan/' . $service->id);
        $deleteResponse->assertRedirect('/layanan');

        $this->assertDatabaseMissing('services', ['id' => $service->id]);
        $this->assertDatabaseHas('service_histories', [
            'service_id' => null,
            'service_name' => 'Layanan Monitoring Kargo',
            'user_id' => $this->admin->id,
            'action' => 'deleted',
        ]);
    }

    public function test_admin_can_manage_users_and_cannot_delete_self(): void
    {
        $this->actingAs($this->admin)->get('/pengguna')->assertStatus(200)->assertSee('Administrator');

        // Tambah user baru
        $this->actingAs($this->admin)->post('/pengguna', [
            'name' => 'Staf Baru',
            'email' => 'staf.baru@example.com',
            'role' => 'viewer',
            'password' => 'rahasia123',
        ])->assertRedirect('/pengguna');

        $newUser = User::where('email', 'staf.baru@example.com')->firstOrFail();

        // Edit user tanpa mengganti password
        $this->actingAs($this->admin)->put('/pengguna/' . $newUser->id, [
            'name' => 'Staf Terupdate',
            'email' => 'staf.baru@example.com',
            'role' => 'admin',
            'password' => '',
        ])->assertRedirect('/pengguna');

        $this->assertDatabaseHas('users', [
            'id' => $newUser->id,
            'name' => 'Staf Terupdate',
            'role' => 'admin',
        ]);

        // Admin tidak boleh menghapus akunnya sendiri
        $this->actingAs($this->admin)->delete('/pengguna/' . $this->admin->id)
            ->assertRedirect('/pengguna')
            ->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $this->admin->id]);

        // Hapus user lain berhasil
        $this->actingAs($this->admin)->delete('/pengguna/' . $newUser->id)
            ->assertRedirect('/pengguna')
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('users', ['id' => $newUser->id]);
    }
}
