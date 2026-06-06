<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\SensorData;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PzemEnergyMonitorTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test registrasi user baru.
     */
    public function test_user_can_register()
    {
        $response = $this->post('/register', [
            'nama_user' => 'johndoe',
            'sandi' => 'secret123',
            'confirm_sandi' => 'secret123',
        ]);

        $response->assertRedirect('/login');
        $this->assertDatabaseHas('users', [
            'nama_user' => 'johndoe',
        ]);
    }

    /**
     * Test registrasi dengan validasi error.
     */
    public function test_user_cannot_register_with_mismatched_password()
    {
        $response = $this->post('/register', [
            'nama_user' => 'johndoe',
            'sandi' => 'secret123',
            'confirm_sandi' => 'different123',
        ]);

        $response->assertSessionHasErrors(['confirm_sandi']);
        $this->assertDatabaseMissing('users', [
            'nama_user' => 'johndoe',
        ]);
    }

    /**
     * Test login user.
     */
    public function test_user_can_login_with_correct_credentials()
    {
        $user = User::create([
            'nama_user' => 'johndoe',
            'password' => bcrypt('secret123'),
        ]);

        $response = $this->post('/login', [
            'nama_user' => 'johndoe',
            'sandi' => 'secret123',
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test login gagal dengan password salah.
     */
    public function test_user_cannot_login_with_incorrect_password()
    {
        User::create([
            'nama_user' => 'johndoe',
            'password' => bcrypt('secret123'),
        ]);

        $response = $this->post('/login', [
            'nama_user' => 'johndoe',
            'sandi' => 'wrongpassword',
        ]);

        $response->assertSessionHasErrors(['error']);
        $this->assertGuest();
    }

    /**
     * Test proteksi dashboard (harus login).
     */
    public function test_dashboard_is_protected()
    {
        $response = $this->get('/');
        $response->assertRedirect('/login');
    }

    /**
     * Test akses dashboard setelah login.
     */
    public function test_dashboard_accessible_when_logged_in()
    {
        $user = User::create([
            'nama_user' => 'johndoe',
            'password' => bcrypt('secret123'),
        ]);

        $response = $this->actingAs($user)->get('/');
        $response->assertStatus(200);
    }

    /**
     * Test API: Menyimpan data dari ESP32 (POST /api/sensor-data).
     */
    public function test_api_can_store_sensor_data()
    {
        $response = $this->postJson('/api/sensor-data', [
            'device_id' => 'ESP32_MOCK',
            'voltage' => 220.5,
            'current' => 1.5,
            'power' => 330.75,
            'energy' => 12.34,
            'frequency' => 50.0,
            'power_factor' => 0.99,
            'status' => '1'
        ]);

        $response->assertStatus(200);
        $response->assertJsonPath('status', 'success');

        $this->assertDatabaseHas('sensor_data', [
            'device_id' => 'ESP32_MOCK',
            'voltage' => 220.5,
            'status' => '1'
        ]);
    }

    /**
     * Test API: Mendapatkan status relay ter-update (GET /api/get-status).
     */
    public function test_api_returns_latest_relay_status()
    {
        // 1. Jika data kosong, default status '0'
        $response = $this->getJson('/api/get-status');
        $response->assertStatus(200);
        $response->assertExactJson(['status' => '0']);

        // 2. Insert record dengan status '1'
        SensorData::create([
            'device_id' => 'ESP32_MOCK',
            'voltage' => 220.0,
            'status' => '1',
            'created_at' => now(),
        ]);

        $response = $this->getJson('/api/get-status');
        $response->assertStatus(200);
        $response->assertExactJson(['status' => '1']);
    }

    /**
     * Test API: Mengambil list data sensor (GET /api/sensor-data).
     */
    public function test_api_can_retrieve_sensor_data_list()
    {
        SensorData::create([
            'device_id' => 'ESP32_MOCK',
            'voltage' => 220.0,
            'status' => '1',
            'created_at' => now(),
        ]);

        $response = $this->getJson('/api/sensor-data?limit=5');
        $response->assertStatus(200);
        $response->assertJsonPath('status', 'success');
        $this->assertCount(1, $response->json('data'));
    }

    /**
     * Test API: Menghapus data sensor (DELETE /api/sensor-data/{id}).
     */
    public function test_api_can_delete_sensor_data()
    {
        $sensor = SensorData::create([
            'device_id' => 'ESP32_MOCK',
            'voltage' => 220.0,
            'status' => '1',
            'created_at' => now(),
        ]);

        $response = $this->deleteJson('/api/sensor-data/' . $sensor->id);
        $response->assertStatus(200);
        $response->assertJsonPath('status', 'success');

        $this->assertDatabaseMissing('sensor_data', [
            'id' => $sensor->id,
        ]);
    }
}
