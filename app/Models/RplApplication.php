<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class RplApplication extends Model
{
    public const REGISTRATION_FEE = 200000;
    public const ASSESSMENT_FEE = 500000;

    public const LABELS = [
        'draft' => 'Belum dikirim',
        'submitted' => 'Menunggu verifikasi',
        'revision' => 'Perlu perbaikan',
        'assessment' => 'Dalam asesmen',
        'plenary' => 'Menunggu pleno',
        'participant' => 'Menunggu tanggapan pemohon',
        'objection' => 'Keberatan dalam peninjauan',
        'committee' => 'Menunggu Komite RPL',
        'director' => 'Menunggu penetapan Direktur',
        'published' => 'Hasil akhir tersedia',
    ];

    public const DOCUMENTS = [
        'identity' => 'KTP / identitas resmi',
        'diploma' => 'Ijazah pendidikan asal',
        'transcript' => 'Transkrip / bukti kelulusan mata kuliah',
        'cv' => 'Daftar riwayat hidup (F07)',
        'syllabus' => 'Silabus / RPS mata kuliah asal',
        'portfolio' => 'Portofolio dan daftar bukti (B01, B02, …)',
        'work' => 'Surat keterangan pengalaman kerja',
        'payment' => 'Bukti pembayaran pendaftaran',
    ];

    public const OBJECTION_DOCUMENT = 'objection';

    public static function documentLabel(string $key): ?string
    {
        return self::DOCUMENTS[$key] ?? ($key === self::OBJECTION_DOCUMENT ? 'Bukti tambahan keberatan' : null);
    }

    protected $casts = [
        'user_id' => 'integer',
        'assessor_id' => 'integer',
        'details' => 'array',
        'documents' => 'array',
        'assessment' => 'array',
        'history' => 'array',
        'submitted_at' => 'datetime',
        'payment_verified_at' => 'datetime',
    ];

    public static function registrationOpen(): bool
    {
        $today = Carbon::now('Asia/Jakarta')->toDateString();
        $registration = RplSchedule::find('registration');
        $opens = $registration->opens_on ?? config('rpl.registration_opens');
        $closes = $registration->closes_on ?? config('rpl.registration_closes');

        return (!$opens || $today >= $opens) && (!$closes || $today <= $closes);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function forApplicantAction(User $actor, ?self $application = null): self
    {
        if ($application !== null) {
            abort_unless($actor->isSuperAdmin(), 403);
            return $application;
        }

        abort_unless($actor->role === 'Pemohon RPL', 403);
        return self::whereUserId($actor->id)->firstOrFail();
    }

    public function paymentStatus(): string
    {
        if ($this->payment_verified_at) {
            return 'Terverifikasi';
        }
        if (isset($this->documents['payment'])) {
            return $this->payment_note ? 'Perlu perbaikan bukti' : 'Menunggu pemeriksaan bukti';
        }

        return $this->virtual_account ? 'Menunggu pembayaran' : 'Belum ada bukti pembayaran';
    }

    public function record(string $status, int $actor, ?string $note = null)
    {
        $history = $this->history ?? [];
        $history[] = ['status' => $status, 'actor' => $actor, 'note' => $note, 'at' => now()->toDateTimeString()];
        $this->history = $history;
        $this->status = $status;
        if ($status === 'submitted' && !$this->submitted_at) {
            $this->submitted_at = now();
        }
    }

    public function number(): string
    {
        return sprintf('RPL-%06d', $this->id);
    }
}
