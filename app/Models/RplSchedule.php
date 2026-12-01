<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RplSchedule extends Model
{
    public const STAGES = [
        'registration' => 'Pendaftaran dan pengiriman berkas',
        'verification' => 'Verifikasi administrasi',
        'assessment' => 'Asesmen RPL',
        'plenary' => 'Pleno dan tanggapan pemohon',
        'announcement' => 'Pengumuman hasil akhir',
    ];

    protected $table = 'rpl_schedule';
    protected $primaryKey = 'stage';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = ['opens_on', 'closes_on', 'note'];

    public static function calendar()
    {
        $entries = self::all()->keyBy('stage');
        if (!$entries->has('registration') && config('rpl.registration_opens') && config('rpl.registration_closes')) {
            $entries->put('registration', new self([
                'opens_on' => config('rpl.registration_opens'),
                'closes_on' => config('rpl.registration_closes'),
            ]));
        }

        return $entries;
    }
}
