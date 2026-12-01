<?php

namespace Tests\Feature;

use App\Models\Catar;
use App\Models\RplKelengkapan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RplKelengkapanTest extends TestCase
{
    use RefreshDatabase;

    public function test_kelengkapan_saves_rpl_data_without_replacing_registration_and_limits_access()
    {
        Storage::fake('local');
        $owner = $this->user('Pendaftar', 'owner@example.test');
        $admin = $this->user('Admin', 'admin@example.test');
        $panitia = $this->user('Panitia', 'panitia@example.test');
        $other = $this->user('Pendaftar', 'other@example.test');
        $year = DB::table('tahun_akademiks')->insertGetId(['tahun' => '2026/2027', 'status' => 'Aktif']);
        $catar = Catar::create([
            'user_id' => $owner->id, 'tahun_akademik_id' => $year, 'nik' => '1600000000000001',
            'no_pendaftaran' => '0001', 'no_va' => '123456789', 'prodi_id' => 1, 'tahapan_id' => 1,
            'status_berkas' => 'Belum Dicek', 'tinggi_badan' => 170,
        ]);

        $this->get('/rpl')->assertNotFound();
        $this->actingAs($owner)->get('/catar')->assertOk()->assertSee('Identitas pemohon (F02)');
        $this->post(route('rpl.kelengkapan.save', [$catar, 'home']), [
            'name' => 'Pemohon RPL', 'nik' => '1600000000000001', 'tempat_lahir' => 'Palembang',
            'tanggal_lahir' => '1998-06-10', 'jenis_kelamin' => 'Perempuan', 'status_perkawinan' => 'Lajang',
            'kebangsaan' => 'Indonesia', 'no_hp' => '081200000001', 'jalan' => 'Jalan Contoh',
            'provinsi' => 'Sumatera Selatan', 'kota' => 'Palembang', 'kode_pos' => '30123',
        ])->assertRedirect('/catar?p=home');
        $education = [
            'kelompok_asal' => 'teknik', 'asal_sekolah' => 'Politeknik Uji', 'asal_jurusan' => 'Teknik Sipil',
            'tahun_lulus' => 2020, 'lama_kerja' => 12, 'pengalaman' => 'Pemeliharaan fasilitas.',
            'mata_kuliah' => ['6TRBUA101' => 'transfer', '6TRBUA102' => 'perolehan'], 'pernyataan' => 1,
        ];

        $this->get('/catar?p=profile')->assertOk()->assertSee('Semester 8')->assertDontSee('6TRBUA849');
        $this->post(route('rpl.kelengkapan.save', [$catar, 'profile']), array_replace($education, [
            'mata_kuliah' => ['6TRBUA849' => 'transfer'],
        ]))->assertSessionHasErrors('mata_kuliah');
        $this->post(route('rpl.kelengkapan.save', [$catar, 'profile']), array_replace($education, [
            'lama_kerja' => 11,
        ]))->assertSessionHasErrors('lama_kerja');
        $this->post(route('rpl.kelengkapan.save', [$catar, 'profile']), $education)->assertRedirect('/catar?p=profile');
        $this->get('/catar?p=contact')->assertOk()->assertSee('Formulir Evaluasi Diri')->assertSee('Surat keterangan pengalaman kerja');
        $this->post(route('rpl.kelengkapan.save', [$catar, 'contact']), [
            'dokumen' => ['fed' => UploadedFile::fake()->create('fed.pdf', 10, 'application/pdf')],
        ])->assertRedirect('/catar?p=contact');

        $form = RplKelengkapan::findOrFail($catar->id);
        Storage::disk('local')->assertExists($form->dokumen['fed']);
        $this->assertSame(['6TRBUA101' => 'transfer', '6TRBUA102' => 'perolehan'], $form->pendidikan['mata_kuliah']);
        $this->assertSame('30123', $form->biodata['kode_pos']);
        $this->assertSame('123456789', $catar->refresh()->no_va);
        $this->assertSame('Belum Dicek', $catar->status_berkas);
        $this->assertEquals(170, $catar->tinggi_badan);

        $review = route('rpl.kelengkapan.review', $catar);
        $download = route('rpl.kelengkapan.download', [$catar, 'fed']);
        $this->actingAs($other)->get($review)->assertForbidden();
        $this->get($download)->assertForbidden();
        $this->actingAs($panitia)->get($review)->assertOk()->assertSee('Akses lihat saja.');
        $detail = route('rpl.kelengkapan.detail', $catar);
        $this->get($detail)->assertOk()->assertSee('Kelengkapan Data RPL')->assertSee('Verifikasi berkas');
        $this->get($detail . '?p=contact')->assertOk()->assertSee('Formulir Evaluasi Diri');
        $this->actingAs($owner)->post('/update-verifikasi-berkas', [
            'id' => $catar->id, 'status_berkas' => 'Lolos Berkas',
        ])->assertRedirect('/');
        $this->actingAs($panitia);
        $this->get($download)->assertOk();
        $this->actingAs($panitia)->post(route('rpl.kelengkapan.save', [$catar, 'profile']), $education)->assertForbidden();
        $catar->update(['status_berkas' => 'Lolos Berkas']);
        $this->actingAs($owner)->post(route('rpl.kelengkapan.save', [$catar, 'profile']), $education)->assertForbidden();
        $this->actingAs($admin)->post(route('rpl.kelengkapan.save', [$catar, 'profile']), $education)->assertRedirect($review . '?p=profile');
    }

    private function user(string $role, string $email): User
    {
        return User::create(['name' => $role, 'email' => $email, 'role' => $role, 'password' => 'unused']);
    }
}
