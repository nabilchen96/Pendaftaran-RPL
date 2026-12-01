<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RplKelengkapan extends Model
{
    public const PROGRAMS = [
        'tlb' => 'D-III Teknik Listrik Bandara',
        'mekanikal' => 'D-III Mekanikal',
        'bangunan' => 'D-III Teknik Bangunan dan Landasan',
        'tbu' => 'D-III Teknologi Bandar Udara',
        'teknik' => 'D-III Teknik Sipil, Elektro, Mesin, atau Dirgantara',
    ];

    public const DOCUMENTS = [
        'ktp' => 'KTP atau identitas resmi',
        'ijazah' => 'Ijazah D-III',
        'transkrip_nilai' => 'Transkrip atau bukti kelulusan mata kuliah',
        'cv' => 'Daftar Riwayat Hidup F07 yang ditandatangani',
        'rps' => 'Silabus atau RPS mata kuliah asal',
        'fed' => 'Formulir Evaluasi Diri (FED) TRBU yang telah diisi',
        'portofolio' => 'Portofolio pendukung beserta daftar kode bukti',
        'pengalaman_kerja' => 'Surat keterangan pengalaman kerja',
    ];

    protected $table = 'rpl_kelengkapan';
    protected $primaryKey = 'catar_id';
    public $incrementing = false;

    protected $fillable = ['catar_id', 'biodata', 'pendidikan', 'dokumen'];
    protected $casts = ['biodata' => 'array', 'pendidikan' => 'array', 'dokumen' => 'array'];

    public function requiredDocuments(): array
    {
        $claims = $this->pendidikan['mata_kuliah'] ?? [];
        $required = ['ktp', 'ijazah', 'transkrip_nilai', 'cv'];
        if (in_array('transfer', $claims, true)) {
            $required[] = 'rps';
        }
        if (in_array('perolehan', $claims, true)) {
            $required[] = 'fed';
            $required[] = 'portofolio';
        }
        if (($this->pendidikan['kelompok_asal'] ?? null) === 'teknik') {
            $required[] = 'pengalaman_kerja';
        }
        return $required;
    }
}
