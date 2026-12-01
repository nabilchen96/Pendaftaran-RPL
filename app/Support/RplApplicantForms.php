<?php

namespace App\Support;

use Illuminate\Validation\ValidationException;

class RplApplicantForms
{
    public const CV = [
        'religion' => ['Agama', 100],
        'employment_status' => ['Status pekerjaan', 120],
        'work_address' => ['Alamat tempat bekerja', 1000],
        'work_fax' => ['Faks kantor', 32],
        'education' => ['Riwayat pendidikan', 3000],
        'training' => ['Pelatihan profesional', 3000],
        'conferences' => ['Konferensi, seminar, lokakarya, atau simposium', 3000],
        'awards' => ['Penghargaan', 3000],
        'memberships' => ['Organisasi profesi atau ilmiah', 3000],
        'employment' => ['Riwayat pekerjaan, mulai dari yang terbaru', 5000],
    ];

    public static function evidenceIndex(?string $input): array
    {
        $index = [];
        foreach (preg_split('/\R+/', trim($input ?? ''), -1, PREG_SPLIT_NO_EMPTY) as $line) {
            if (trim($line) === '') {
                continue;
            }
            $columns = array_map('trim', explode('|', $line, 4));
            $code = strtoupper($columns[0]);
            if (count($columns) !== 4 || in_array('', $columns, true) || !preg_match('/^B\d{2,4}$/D', $code) || isset($index[$code])) {
                throw ValidationException::withMessages([
                    'evidence_index' => 'Gunakan kode unik dan empat kolom: kode | dokumen | kompetensi | lokasi.',
                ]);
            }
            $index[$code] = $columns;
        }
        return $index;
    }
}
