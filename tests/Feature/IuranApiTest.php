<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Warga;
use App\Models\Iuran;
use Tests\TestCase;
class IuranApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Seed initial data
        $this->seed();
    }

    public function test_create_iuran_successfully(): void
    {
        $payload = [
            'id_warga' => 1, // John Doe seeded by DatabaseSeeder
            'bulan' => '2024-04',
            'jumlah_iuran' => 50000,
            'status' => 'pending'
        ];

        $response = $this->postJson('/api/iuran', $payload);

        $response->assertStatus(201)
                 ->assertJsonFragment([
                     'message' => 'Data iuran berhasil ditambahkan',
                     'bulan' => '2024-04',
                     'jumlah_iuran' => 50000,
                     'status' => 'pending'
                 ]);

        $this->assertDatabaseHas('iuran', [
            'id_warga' => 1,
            'bulan' => '2024-04',
            'jumlah_iuran' => 50000,
            'status' => 'pending'
        ]);
    }

    public function test_update_iuran_status_to_selesai(): void
    {
        // Iuran 1 is seeded by DatabaseSeeder for Warga 1 (pending)
        $payload = [
            'status' => 'selesai'
        ];

        $response = $this->putJson('/api/iuran/1', $payload);

        $response->assertStatus(200)
                 ->assertJsonFragment([
                     'message' => 'Data iuran berhasil diperbarui',
                     'status' => 'selesai'
                 ]);

        $this->assertDatabaseHas('iuran', [
            'id' => 1,
            'status' => 'selesai'
        ]);
    }
}
