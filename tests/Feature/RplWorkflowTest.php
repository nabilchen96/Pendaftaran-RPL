<?php

namespace Tests\Feature;

use App\Models\RplApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RplWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_application_progresses_through_review_and_publishes_only_after_director_approval()
    {
        Storage::fake('local');
        $this->get(route('rpl.home'))->assertOk()->assertSee('Rekognisi Pembelajaran Lampau');
        $this->get(route('rpl.register'))->assertOk()->assertSee('Buat akun RPL');
        $this->post(route('rpl.register.store'), [
            'name' => 'Pemohon Uji',
            'email' => 'pemohon@example.test',
            'password' => 'kata-sandi-uji',
            'password_confirmation' => 'kata-sandi-uji',
        ])->assertRedirect(route('rpl.dashboard'));

        $application = RplApplication::firstOrFail();
        $applicant = $application->user;
        $committee = $this->staff('Komite RPL', 'komite@example.test');
        $director = $this->staff('Direktur', 'direktur@example.test');
        $assessor = $this->staff('Asesor RPL', 'asesor@example.test');
        $panitia = $this->staff('Panitia', 'panitia@example.test');
        $finance = $this->staff('Keuangan', 'keuangan@example.test');
        $other = $this->staff('Pemohon RPL', 'lain@example.test');

        $payment = route('rpl.payment.update', $application);
        $invoice = [
            'action' => 'assign', 'virtual_account' => '000001234567', 'payment_bank' => 'Bank Uji',
            'payment_due_on' => now('Asia/Jakarta')->addDays(3)->toDateString(),
        ];
        $this->post($payment, $invoice)->assertForbidden();
        $this->actingAs($finance)->get(route('rpl.dashboard'))->assertRedirect(route('rpl.payments'));
        $this->get(route('rpl.payments'))->assertOk();
        $this->post($payment, $invoice)->assertRedirect(route('rpl.payment', $application));
        $this->get(route('rpl.payment', $application))->assertSee('000001234567');
        $this->actingAs($applicant)->get(route('rpl.dashboard'))->assertSee('000001234567');
        config(['rpl_courses' => null]);
        $this->get(route('rpl.edit'))->assertOk()
            ->assertSee('Mata kuliah dan evaluasi diri')
            ->assertSee('6TRBUA101')
            ->assertSee('Matematika Teknik')
            ->assertSee('Semester 8')
            ->assertSee('Nomor ijazah')
            ->assertDontSee('Bagian formulir')
            ->assertDontSee('Statistik publik');
        $payload = $this->applicationPayload();
        $badEvidence = array_replace($payload, ['evidence_index' => 'B01 | Sertifikat | Mekanika | Hlm. 1']);
        $this->post(route('rpl.submit'), $badEvidence)->assertSessionHasErrors('courses');
        $this->post(route('rpl.submit'), $payload)->assertSessionHasErrors('documents.identity');
        foreach (['identity', 'diploma', 'transcript', 'cv', 'payment', 'syllabus', 'portfolio'] as $key) {
            $payload['documents'][$key] = UploadedFile::fake()->create("$key.pdf", 10, 'application/pdf');
        }
        $this->post(route('rpl.submit'), $payload)->assertRedirect(route('rpl.dashboard'));
        $this->assertSame('submitted', $application->refresh()->status);
        $this->assertSame('DEMO-2020-09', $application->details['diploma_number']);
        $this->assertStringContainsString('Sertifikasi pengukuran', $application->details['cv']['training']);
        $this->assertStringContainsString('B02 | Laporan', $application->details['evidence_index']);
        Storage::disk('local')->assertExists($application->documents['identity']);
        $this->get(route('rpl.download', [$application, 'identity']))->assertOk();
        $this->actingAs($other)->get(route('rpl.download', [$application, 'identity']))->assertForbidden();
        $this->actingAs($assessor)->get(route('rpl.review', $application))->assertForbidden();
        $this->actingAs($director)->get(route('rpl.review', $application))->assertForbidden();

        $review = route('rpl.review.update', $application);
        $this->actingAs($panitia)->get(route('rpl.review', $application))->assertOk();
        $this->post($review, ['status' => 'revision', 'note' => 'Periksa data.'])->assertRedirect();
        $this->actingAs($applicant)->get(route('rpl.dashboard'))->assertSee('Periksa data.');
        unset($payload['documents']);
        $this->post(route('rpl.submit'), $payload)->assertRedirect(route('rpl.dashboard'));

        $assignment = [
            'status' => 'assessment', 'assessor_id' => $assessor->id, 'note' => 'Berkas lengkap.',
            'assessment_at' => '2026-12-20T10:30', 'assessment_location' => 'Ruang Uji 1',
        ];
        $this->actingAs($panitia)->post($review, $assignment)->assertSessionHasErrors('status');
        $this->actingAs($finance)->get(route('rpl.download', [$application, 'payment']))->assertOk();
        $this->get(route('rpl.download', [$application, 'identity']))->assertForbidden();
        $this->post($payment, ['action' => 'reject', 'payment_note' => 'Bukti belum cocok.'])->assertRedirect();
        $this->actingAs($applicant)->post(route('rpl.submit'), $payload)->assertSessionHasErrors('documents.payment');
        $payload['documents']['payment'] = UploadedFile::fake()->create('pengganti.pdf', 10, 'application/pdf');
        $this->post(route('rpl.submit'), $payload)->assertRedirect(route('rpl.dashboard'));
        $this->actingAs($finance)->post($payment, ['action' => 'confirm', 'payment_note' => 'Sesuai mutasi.'])->assertRedirect();
        $this->actingAs($panitia)->post($review, $assignment)->assertRedirect();
        $this->actingAs($applicant)->get(route('rpl.dashboard'))->assertSee('Ruang Uji 1')->assertSee('Terverifikasi');
        $this->actingAs($panitia);
        $this->get(route('rpl.dashboard'))->assertOk()->assertSee('Pengelolaan permohonan');
        $this->actingAs($assessor)->get(route('rpl.review', $application))->assertOk();
        $checks = array_fill_keys(['V', 'A', 'T', 'M'], 'yes');
        $recommendation = [
            'status' => 'plenary',
            'note' => 'Asesmen selesai.',
            'results' => [
                '6TRBUA101' => ['recognized' => 'yes', 'grade' => 'A', 'note' => 'Setara.'],
                '6TRBUA102' => ['recognized' => 'yes', 'grade' => 'B', 'note' => 'Bukti memadai.', 'vatm' => [$checks, $checks]],
            ],
        ];
        $this->post($review, $recommendation)->assertRedirect();
        $this->actingAs($panitia)->post($review, ['status' => 'participant', 'note' => 'BA-01'])->assertRedirect();
        $this->actingAs($applicant)->get(route('rpl.dashboard'))->assertSee('Hasil pleno');
        $this->post(route('rpl.respond'), [
            'decision' => 'objection',
            'acknowledge' => 1,
            'scope' => '6TRBUA102',
            'note' => 'Mohon periksa bukti tambahan.',
            'evidence' => UploadedFile::fake()->create('tambahan.pdf', 10, 'application/pdf'),
        ])->assertRedirect(route('rpl.dashboard'));
        Storage::disk('local')->assertExists($application->refresh()->documents['objection']);
        $this->actingAs($panitia)->post($review, ['status' => 'assessment', 'note' => 'Asesmen ulang.'])->assertRedirect();
        $this->actingAs($assessor)->post($review, $recommendation)->assertRedirect();
        $this->actingAs($panitia)->post($review, ['status' => 'participant', 'note' => 'BA-02'])->assertRedirect();
        $this->actingAs($applicant)->post(route('rpl.respond'), ['decision' => 'committee', 'acknowledge' => 1])->assertRedirect();
        $this->actingAs($panitia)->post($review, ['status' => 'director', 'note' => 'Lewati komite.'])->assertForbidden();
        $this->actingAs($committee)->post($review, ['status' => 'director', 'note' => 'KOM-01'])->assertRedirect();
        $this->actingAs($director)->post($review, ['status' => 'published', 'note' => 'SK-01'])->assertRedirect();
        $this->actingAs($applicant)->get(route('rpl.dashboard'))->assertOk()
            ->assertSee('Hasil akhir rekognisi')->assertSee('SK-01')->assertSee('4 SKS');
    }

    public function test_schedule_requires_login_and_registration_dates_still_apply()
    {
        $panitia = $this->staff('Panitia', 'jadwal@example.test');
        $draft = $this->staff('Pemohon RPL', 'draf@example.test');
        $dates = [
            'opens_on' => now('Asia/Jakarta')->addDay()->toDateString(),
            'closes_on' => now('Asia/Jakarta')->addDays(5)->toDateString(),
            'note' => 'Gelombang RPL uji',
        ];
        $schedule = route('rpl.schedule.save', 'registration');
        $this->actingAs($draft)->post($schedule, $dates)->assertForbidden();
        $this->actingAs($panitia)->get(route('rpl.schedule'))->assertOk();
        $this->post($schedule, $dates)->assertRedirect(route('rpl.schedule'));
        $this->actingAs($draft)->get(route('rpl.calendar'))->assertOk()->assertSee('Gelombang RPL uji');
        $this->post(route('rpl.logout'))->assertRedirect(route('rpl.home'));
        $this->get(route('rpl.calendar'))->assertRedirect(route('rpl.login'));
        $this->get(route('rpl.home'))->assertOk()->assertDontSee('Gelombang RPL uji')->assertDontSee('Statistik pendaftaran');
        $this->post(route('rpl.register.store'), [])->assertForbidden();
    }

    public function test_admin_can_complete_every_stage_without_changing_identity()
    {
        Storage::fake('local');
        $panitia = $this->staff('Panitia', 'panitia@example.test');
        $admin = $this->staff('Admin', 'admin@example.test');
        $account = [
            'name' => 'Pemohon Dibantu', 'email' => 'dibantu@example.test',
            'password' => 'kata-sandi-uji', 'password_confirmation' => 'kata-sandi-uji',
            'role' => 'Admin',
        ];
        $this->actingAs($panitia)->post(route('rpl.assisted.register.store'), $account)->assertForbidden();
        $this->actingAs($admin)->get(route('rpl.assisted.register'))->assertOk();
        $this->post(route('rpl.assisted.register.store'), $account)->assertRedirect();
        $application = RplApplication::firstOrFail();
        $this->assertSame('Pemohon RPL', $application->user->role);
        $this->assertAuthenticatedAs($admin);
        $this->get(route('rpl.review', $application))->assertOk()->assertSee('Buka dasbor pemohon');
        $this->get(route('rpl.assisted.edit', $application))->assertOk()->assertSee('Anda mengisi formulir atas nama Pemohon Dibantu.');
        $this->get(route('rpl.schedule'))->assertOk();
        $this->get(route('rpl.payments'))->assertOk();
        $payment = route('rpl.payment.update', $application);
        $this->post($payment, [
            'action' => 'assign', 'virtual_account' => '000001234567', 'payment_bank' => 'Bank Uji',
            'payment_due_on' => now('Asia/Jakarta')->addDays(3)->toDateString(),
        ])->assertRedirect();

        $payload = $this->applicationPayload();
        foreach (['identity', 'diploma', 'transcript', 'cv', 'payment', 'syllabus', 'portfolio'] as $key) {
            $payload['documents'][$key] = UploadedFile::fake()->create("$key.pdf", 10, 'application/pdf');
        }
        $this->post(route('rpl.assisted.submit', $application), $payload)
            ->assertRedirect(route('rpl.assisted.dashboard', $application));
        $this->post($payment, ['action' => 'confirm', 'payment_note' => 'Sesuai mutasi.'])->assertRedirect();
        $review = route('rpl.review.update', $application);
        $this->post($review, ['status' => 'published', 'note' => 'Loncat tahap.'])->assertForbidden();
        $this->post($review, [
            'status' => 'assessment', 'assessor_id' => $admin->id, 'note' => 'Berkas lengkap.',
        ])->assertRedirect();
        $checks = array_fill_keys(['V', 'A', 'T', 'M'], 'yes');
        $this->post($review, [
            'status' => 'plenary', 'note' => 'Asesmen selesai.',
            'results' => [
                '6TRBUA101' => ['recognized' => 'yes', 'grade' => 'A', 'note' => 'Setara.'],
                '6TRBUA102' => ['recognized' => 'yes', 'grade' => 'B', 'note' => 'Bukti memadai.', 'vatm' => [$checks, $checks]],
            ],
        ])->assertRedirect();
        $this->post($review, ['status' => 'participant', 'note' => 'BA-01'])->assertRedirect();
        $respond = route('rpl.assisted.respond', $application);
        $this->actingAs($panitia)->post($respond, ['decision' => 'committee', 'acknowledge' => 1])->assertForbidden();
        $this->actingAs($application->user)->post($respond, ['decision' => 'committee', 'acknowledge' => 1])->assertForbidden();
        $this->actingAs($admin)->post($respond, ['decision' => 'committee', 'acknowledge' => 1])
            ->assertRedirect(route('rpl.assisted.dashboard', $application));
        $this->post($review, ['status' => 'director', 'note' => 'KOM-01'])->assertRedirect();
        $this->post($review, ['status' => 'published', 'note' => 'SK-01'])->assertRedirect();
        $this->get(route('rpl.assisted.dashboard', $application))->assertSee('Hasil akhir rekognisi');
        $this->assertSame($admin->id, $application->refresh()->payment_verified_by);
        $this->assertSame([$admin->id], collect($application->history)->pluck('actor')->unique()->values()->all());
        $this->assertAuthenticatedAs($admin);
    }

    public function test_existing_sipencatar_account_can_start_rpl_without_changing_roles()
    {
        $this->get('/')->assertOk()->assertSee('Sipencatar')->assertSee(route('rpl.home'));
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
        $existing = $this->staff('Pendaftar', 'sipencatar@example.test');
        $this->actingAs($existing)->get(route('rpl.dashboard'))->assertSee('Mulai permohonan RPL');
        $this->post(route('rpl.enroll'))->assertRedirect(route('rpl.dashboard'));
        $this->post(route('rpl.enroll'))->assertRedirect(route('rpl.dashboard'));
        $this->assertSame('Pendaftar', $existing->fresh()->role);
        $this->assertSame(1, RplApplication::whereUserId($existing->id)->count());
        $this->get(route('rpl.edit'))->assertOk()->assertSee('Daftar Riwayat Hidup (F07)');
        $rplOnly = $this->staff('Pemohon RPL', 'rpl-only@example.test');
        $this->actingAs($rplOnly)->get('/dashboard')->assertForbidden();
    }

    private function applicationPayload(): array
    {
        return [
            'nik' => '1600000000000001',
            'birthplace' => 'Palembang',
            'birthdate' => '1995-01-01',
            'gender' => 'Perempuan',
            'marital_status' => 'Lajang',
            'nationality' => 'Indonesia',
            'phone' => '081234567890',
            'address' => 'Palembang',
            'institution' => 'Politeknik Uji',
            'origin' => 'tbu',
            'origin_name' => 'Teknologi Bandar Udara',
            'graduation_year' => 2020,
            'diploma_number' => 'DEMO-2020-09',
            'gpa' => '3.45',
            'cv' => ['training' => '2024 | Sertifikasi pengukuran | Lembaga Uji | 20 jam'],
            'evidence_index' => "B01 | Sertifikat | Mekanika | Hlm. 1\nB02 | Laporan | Keselamatan | Hlm. 2",
            'courses' => ['6TRBUA101' => 'transfer', '6TRBUA102' => 'acquisition'],
            'transfer' => ['6TRBUA101' => 'Matematika Dasar, MK101, 2 SKS, A'],
            'fed' => ['6TRBUA102' => [
                ['rating' => 'SB', 'evidence' => 'B01'],
                ['rating' => 'B', 'evidence' => 'B02'],
            ]],
            'declaration' => '1',
            'finalize' => '1',
        ];
    }

    private function staff(string $role, string $email): User
    {
        return User::create(['name' => $role, 'email' => $email, 'password' => 'unused', 'role' => $role]);
    }
}
