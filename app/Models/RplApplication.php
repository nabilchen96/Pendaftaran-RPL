<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class RplApplication extends Model
{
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
    ];

    public static function registrationOpen(): bool
    {
        $today = Carbon::now('Asia/Jakarta')->toDateString();
        $opens = config('rpl.registration_opens');
        $closes = config('rpl.registration_closes');

        return (!$opens || $today >= $opens) && (!$closes || $today <= $closes);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function record(string $status, int $actor, ?string $note = null)
    {
        $history = $this->history ?? [];
        $history[] = ['status' => $status, 'actor' => $actor, 'note' => $note, 'at' => now()->toDateTimeString()];
        $this->history = $history;
        $this->status = $status;
    }

    public function number(): string
    {
        return sprintf('RPL-%06d', $this->id);
    }
}
