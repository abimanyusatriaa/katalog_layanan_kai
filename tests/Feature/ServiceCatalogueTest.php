<?php

namespace Tests\Feature;

use Tests\TestCase;

class ServiceCatalogueTest extends TestCase
{
    public function test_login_page_renders_successfully(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Sistem Katalog Layanan');
        $response->assertSee('Username / NIPP');
    }

    public function test_dashboard_renders_with_summary_cards(): void
    {
        $response = $this->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Total Layanan');
        $response->assertSee('Production');
        $response->assertSee('Development');
        $response->assertSee('Archived');
        $response->assertSee('Layanan Terbaru Diubah');
    }

    public function test_services_index_renders_with_dummy_data(): void
    {
        $response = $this->get('/layanan');
        $response->assertStatus(200);
        $response->assertSee('Daftar Layanan TI');
        $response->assertSee('Access by KAI');
        $response->assertSee('IT Care 121');
        $response->assertSee('Service Owner');
        $response->assertSee('Person In Charge');
    }

    public function test_service_detail_displays_all_required_fields(): void
    {
        $response = $this->get('/layanan/1');
        $response->assertStatus(200);
        // All 10 required fields
        $response->assertSee('Service (Nama Layanan)');
        $response->assertSee('Status');
        $response->assertSee('Description');
        $response->assertSee('Customer');
        $response->assertSee('Output');
        $response->assertSee('Service Hour');
        $response->assertSee('Performance Standard (SLA)');
        $response->assertSee('Service Owner');
        $response->assertSee('Person In Charge (PIC)');
        $response->assertSee('Interested Parties');
    }

    public function test_create_service_page_renders(): void
    {
        $response = $this->get('/layanan/tambah');
        $response->assertStatus(200);
        $response->assertSee('Formulir Registrasi Layanan Baru');
    }

    public function test_edit_service_page_renders(): void
    {
        $response = $this->get('/layanan/1/edit');
        $response->assertStatus(200);
        $response->assertSee('Formulir Perubahan Data Layanan');
        $response->assertSee('Access by KAI');
    }

    public function test_changelogs_page_renders(): void
    {
        $response = $this->get('/riwayat-perubahan');
        $response->assertStatus(200);
        $response->assertSee('Riwayat Perubahan Layanan');
        $response->assertSee('Audit Trail Terverifikasi');
    }

    public function test_users_page_renders(): void
    {
        $response = $this->get('/pengguna');
        $response->assertStatus(200);
        $response->assertSee('Daftar Pengguna Berwenang');
        $response->assertSee('Rian Ardianto');
        $response->assertSee('Tambah Pengguna');
    }

    public function test_can_add_new_service(): void
    {
        $payload = [
            'name' => 'Layanan Monitoring Suhu Gerbong Dingin',
            'status' => 'Development',
            'description' => 'Sistem IoT pemantauan temperatur kontainer kargo beku.',
            'customer' => 'Unit Angkutan Barang & Logistik KAI',
            'output' => 'Data telemetry suhu realtime dan peringatan batas dingin',
            'service_hour' => '24 Jam 7 Hari (24/7)',
            'performance_standard' => 'Akurasi sensor > 99%, delay update < 10 detik',
            'service_owner' => 'Divisi Sistem Informasi - Departemen IoT & Sarana',
            'person_in_charge' => 'Tim Telemetri Kargo',
            'interested_parties' => 'Mitra Sensor IoT PT Industri Kereta Api (INKA)',
        ];

        $response = $this->post('/layanan', $payload);
        $response->assertRedirect();
        
        // Assert service exists in list
        $listResponse = $this->get('/layanan');
        $listResponse->assertSee('Layanan Monitoring Suhu Gerbong Dingin');
    }
}
