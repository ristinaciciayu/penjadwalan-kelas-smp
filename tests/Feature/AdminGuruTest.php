<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Guru;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminGuruTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_add_guru()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('admin.data_guru.store'), [
            'nip' => '12345678',
            'nama' => 'Ahmad',
            'jenkel' => 'Laki-laki',
            'tgl_lahir' => '1990-01-01',
            'alamat' => 'Jl. Mawar',
            'email' => 'ahmad@example.com',
            'no_telp' => '08123456789',
            'status' => 'Aktif',
        ]);

        $response->assertRedirect(route('admin.data_guru.index'));
        $this->assertDatabaseHas('gurus', ['nama' => 'Ahmad']);
    }

    public function test_admin_can_edit_guru()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $guru = Guru::factory()->create(['nama' => 'Budi']);

        $response = $this->actingAs($admin)->put(route('admin.data_guru.update', $guru->id), [
            'nip' => $guru->nip,
            'nama' => 'Budi Update',
            'jenkel' => $guru->jenkel,
            'tgl_lahir' => $guru->tgl_lahir,
            'alamat' => $guru->alamat,
            'email' => $guru->email,
            'no_telp' => $guru->no_telp,
            'status' => $guru->status,
        ]);

        $response->assertRedirect(route('admin.data_guru.index'));
        $this->assertDatabaseHas('gurus', ['nama' => 'Budi Update']);
    }

    public function test_admin_can_delete_guru()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $guru = Guru::factory()->create();

        $response = $this->actingAs($admin)->delete(route('admin.data_guru.destroy', $guru->id));

        $response->assertRedirect(route('admin.data_guru.index'));
        $this->assertDatabaseMissing('gurus', ['id' => $guru->id]);
    }
}
