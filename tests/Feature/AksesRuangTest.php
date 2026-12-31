<?php

namespace Tests\Feature;

use App\Models\Gedung;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AksesRuangTest extends TestCase
{
    use RefreshDatabase;

    private function akun(string $role): User
    {
        return User::create([
            'name' => ucfirst($role),
            'email' => $role.'@example.test',
            'password' => Hash::make('password-uji'),
            'role' => $role,
        ]);
    }

    private function gedung(): Gedung
    {
        return Gedung::create(['nama' => 'Gedung Teknik']);
    }

    public function test_tamu_dialihkan_ke_login(): void
    {
        $this->get('/ruang')->assertRedirect('/login');
    }

    public function test_pembaca_dapat_melihat_daftar(): void
    {
        $this->actingAs($this->akun('pembaca'))
            ->get('/ruang')->assertOk();
    }

    public function test_pembaca_dilarang_membuka_form_tulis(): void
    {
        $this->actingAs($this->akun('pembaca'))
            ->get('/ruang/create')->assertForbidden();
    }

    public function test_admin_dapat_membuka_form_dan_menyimpan_ruang(): void
    {
        $this->actingAs($this->akun('admin'));
        $gedung = $this->gedung();

        $this->get('/ruang/create')->assertOk();
        $this->post('/ruang', [
            'kode' => 'RG003',
            'nama' => 'Ruang Rapat',
            'gedung_id' => $gedung->id,
        ])->assertRedirect('/ruang');

        $this->assertDatabaseHas('ruangs', ['kode' => 'RG003']);
    }

    public function test_form_edit_memakai_update_dan_bukan_store(): void
    {
        $this->actingAs($this->akun('admin'));
        $gedung = $this->gedung();
        $ruang = \App\Models\Ruang::create([
            'kode' => 'RG003',
            'nama' => 'Ruang Rapat',
            'gedung_id' => $gedung->id,
        ]);

        $this->get('/ruang/'.$ruang->id.'/edit')
            ->assertOk()
            ->assertSee('Ubah Ruang')
            ->assertSee('method="POST"', false)
            ->assertSee('name="_method" value="PUT"', false);

        $this->put('/ruang/'.$ruang->id, [
            'kode' => 'RG003',
            'nama' => 'Ruang Rapat Revisi',
            'gedung_id' => $gedung->id,
        ])->assertRedirect('/ruang');

        $this->assertDatabaseHas('ruangs', [
            'id' => $ruang->id,
            'nama' => 'Ruang Rapat Revisi',
        ]);
    }

    public function test_kode_ruang_duplikat_ditolak(): void
    {
        $this->actingAs($this->akun('admin'));
        $gedung = $this->gedung();
        $this->post('/ruang', [
            'kode' => 'RG001',
            'nama' => 'Ruang Pertama',
            'gedung_id' => $gedung->id,
        ]);
        $this->post('/ruang', [
            'kode' => 'RG001',
            'nama' => 'Ruang Duplikat',
            'gedung_id' => $gedung->id,
        ])->assertSessionHasErrors('kode');
    }
}
