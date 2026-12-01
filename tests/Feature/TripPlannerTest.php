<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class TripPlannerTest extends TestCase
{
    public function test_guest_is_redirected_to_login_from_trip_planner(): void
    {
        $this->get('/perjalanan/buat')->assertRedirect('/login');
    }

    public function test_trip_planner_shows_city_choices_and_preferences(): void
    {
        Auth::login(new User(['name' => 'Planner', 'email' => 'planner@example.test']));
        $cities = collect([(object) ['id' => 1, 'nama_kota' => 'Yogyakarta', 'provinsi' => 'DI Yogyakarta']]);
        $query = $this->createMock(Builder::class);
        $query->method('orderBy')->willReturnSelf();
        $query->method('get')->willReturn($cities);
        DB::shouldReceive('table')->once()->with('kota')->andReturn($query);

        $this->get('/perjalanan/buat')->assertOk()->assertSee('Kota tujuan')->assertSee('Yogyakarta')->assertSee('Alam')->assertSee('Cari rekomendasi');
    }

    public function test_invalid_trip_preferences_return_field_errors(): void
    {
        Auth::login(new User(['name' => 'Planner', 'email' => 'planner@example.test']));

        $this->post('/perjalanan/buat', [
            'id_kota' => '',
            'tanggal_mulai' => now()->subDay()->toDateString(),
            'jumlah_hari' => 8,
            'batas_harga_tiket' => -1,
            'preferensi' => [],
        ])->assertSessionHasErrors(['id_kota', 'tanggal_mulai', 'jumlah_hari', 'batas_harga_tiket', 'preferensi']);
    }
}
