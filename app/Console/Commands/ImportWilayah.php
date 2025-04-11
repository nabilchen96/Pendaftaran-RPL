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
    $file = $file = public_path('wilayah.csv');
    $rows = array_map('str_getcsv', file($file));
    
    foreach ($rows as $row) {
        $kode = trim($row[0]);
        $nama = trim($row[1]);

        $level = match (substr_count($kode, '.')) {
            0 => 'provinsi',
            1 => 'kabupaten',
            2 => 'kecamatan',
            3 => 'desa',
        };

        $parent_kode = match ($level) {
            'provinsi' => null,
            'kabupaten' => explode('.', $kode)[0],
            'kecamatan' => implode('.', array_slice(explode('.', $kode), 0, 2)),
            'desa' => implode('.', array_slice(explode('.', $kode), 0, 3)),
        };

        \App\Models\Wilayah::updateOrCreate(
            ['kode' => $kode],
            ['nama' => $nama, 'level' => $level, 'parent_kode' => $parent_kode]
        );
    }

    $this->info('Data wilayah berhasil diimport.');
}
}
