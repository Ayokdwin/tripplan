<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BerandaCariPerjalananTest extends TestCase
{
    use RefreshDatabase;

    public function test_beranda_form_mengarahkan_ke_route_perjalanan_preferensi(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('action="'.route('perjalanan.preferensi').'"', false);
    }

    public function test_pengguna_terautentikasi_dapat_mengakses_preferensi_dari_pencarian(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('perjalanan.preferensi', [
            'kota' => 1,
            'tanggal_mulai' => now()->toDateString(),
            'durasi' => 3,
        ]));

        $response->assertOk();
    }
}
