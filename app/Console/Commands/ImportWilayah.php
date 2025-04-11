<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ImportWilayah extends Command
{
    protected $signature = 'import:wilayah'; // <- pastikan ini sesuai
    protected $description = 'Import data wilayah dari CSV';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $file = public_path('wilayah.csv');
        $rows = array_map('str_getcsv', file($file));

        foreach ($rows as $row) {
            $kode = trim($row[0]);
            $nama = trim($row[1]);

            // Mengganti match dengan switch
            switch (substr_count($kode, '.')) {
                case 0:
                    $level = 'provinsi';
                    break;
                case 1:
                    $level = 'kabupaten';
                    break;
                case 2:
                    $level = 'kecamatan';
                    break;
                case 3:
                    $level = 'desa';
                    break;
                default:
                    $level = 'unknown'; // Menangani kemungkinan level yang tidak terduga
                    break;
            }

            // Mengganti match dengan switch
            switch ($level) {
                case 'provinsi':
                    $parent_kode = null;
                    break;
                case 'kabupaten':
                    $parent_kode = explode('.', $kode)[0];
                    break;
                case 'kecamatan':
                    $parent_kode = implode('.', array_slice(explode('.', $kode), 0, 2));
                    break;
                case 'desa':
                    $parent_kode = implode('.', array_slice(explode('.', $kode), 0, 3));
                    break;
                default:
                    $parent_kode = null; // Menangani kasus jika level tidak dikenali
                    break;
            }

            \App\Models\Wilayah::updateOrCreate(
                ['kode' => $kode],
                ['nama' => $nama, 'level' => $level, 'parent_kode' => $parent_kode]
            );
        }

        $this->info('Data wilayah berhasil diimport.');
    }
}
