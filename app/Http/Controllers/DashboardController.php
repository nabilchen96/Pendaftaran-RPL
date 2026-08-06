<?php

namespace App\Http\Controllers;

use App\Models\AnalisaSaringanHalus;
use App\Models\GradasiKasar;
use App\Models\PengujianBeratIsi;
use App\Models\PengujianBeratIsiKasar;
use App\Models\PengujianKadarLumpur;
use App\Models\PengujianLosAngeles;
use App\Models\PengujianSsdAgregateKasar;
use Illuminate\Http\Request;
use Carbon\Carbon;
use DB;
use Auth;

class DashboardController extends Controller
{
    public function index()
    {

        //CATAR
        $pembayaran = DB::table('virtual_accounts as va')
            ->join('jadwals as j', 'j.id', '=', 'va.tahapan_id')
            ->join('catars as c', 'c.id', 'va.catar_id')
            ->where('c.user_id', Auth::id())
            ->latest('va.id')
            ->select(
                'j.jadwal',
                'j.biaya',
                'c.no_va',
                'va.status',
                'c.tahapan_id',
                'c.id as catar_id',
                'j.tanggal_mulai',
                'j.tanggal_selesai',
                'va.kurang_bayar',
                'c.status_berkas',
                'c.alasan_ditolak',
                'c.gelombang_id'
            )
            ->first();

        // dd($pembayaran);

        return view('backend.dashboard', [
            'pembayaran' => $pembayaran
        ]);
    }

    public function pilihanProdi()
    {

        $data = DB::table('catars as c')
            ->leftjoin('tahun_akademiks as ta', 'ta.id', '=', 'c.tahun_akademik_id')
            ->leftjoin('prodis as p', 'p.id', '=', 'c.prodi_id')
            ->select(
                'p.nama_prodi',
                DB::raw('count(c.id) as total_catar'),
            )
            ->where('ta.status', 'Aktif')
            ->groupBy('c.prodi_id')
            ->get();

        return response()->json($data);
    }

    public function statusPendaftar()
    {

        $data = DB::table('catars as c')
            ->leftjoin('tahun_akademiks as ta', 'ta.id', '=', 'c.tahun_akademik_id')
            ->leftjoin('jadwals as j', 'j.id', '=', 'c.tahapan_id')
            ->leftjoin('gelombangs as g', 'g.id', '=', 'j.gelombang_id')
            ->select(
                'j.jadwal',
                'g.gelombang',
                DB::raw('count(c.id) as total_catar'),
            )
            ->where('ta.status', 'Aktif')
            ->groupBy('c.gelombang_id')
            ->get();

        return response()->json($data);
    }

    public function statistikPendaftar()
    {

        $year = Carbon::now()->year;

        $data = DB::table('users')
            ->join('catars', 'catars.user_id', '=', 'users.id')
            ->join('tahun_akademiks', 'tahun_akademiks.id', '=', 'catars.tahun_akademik_id')
            ->select(
                DB::raw('DATE_FORMAT(users.created_at, "%m-%d") as created_date'),
                DB::raw('COUNT(*) as total_pendaftar')
            )
            ->where('role', 'Pendaftar')
            ->where('tahun_akademiks.status', 'Aktif')
            ->groupBy('created_date')
            ->get();

        return response()->json($data);
    }

    public function statistikPendaftarTahunan()
    {

        $year = Carbon::now()->year;

        // Mendapatkan data dari query
        $data = DB::table('users')
            ->join('catars', 'catars.user_id', '=', 'users.id')
            ->join('prodis', 'prodis.id', '=', 'catars.prodi_id')
            ->select(
                DB::raw('YEAR(users.created_at) as created_year'), // Mengambil tahun dari created_at
                DB::raw('prodis.nama_prodi'),
                DB::raw('COUNT(*) as total_pendaftar')
            )
            ->where('role', 'Pendaftar')
            ->groupBy('created_year', 'catars.prodi_id') // Grouping berdasarkan tahun
            ->get();

        // // Array untuk menyimpan hasil transformasi
        // $result = [];

        // // Memproses data hasil query
        // foreach ($data as $item) {
        // $created_year = $item->created_year;
        // $nama_prodi = $item->nama_prodi;
        // $total_pendaftar = $item->total_pendaftar;

        // // Jika belum ada tahun ini dalam hasil transformasi, buat array baru untuk tahun ini
        // if (!isset($result[$created_year])) {
        //     $result[$created_year] = [
        //         'created_year' => $created_year,
        //         'pendaftar' => []
        //     ];
        // }

        // // Menambahkan data pendaftar untuk prodi tertentu ke dalam array pendaftar tahun ini
        // $result[$created_year]['pendaftar'][] = [
        //     'nama_prodi' => $nama_prodi,
        //     'total_pendaftar' => $total_pendaftar
        // ];
        // }

        // // Mengonversi array asosiatif menjadi array indeks
        // $result = array_values($result);

        // // Outputkan hasil transformasi
        // // echo json_encode($result, JSON_UNESCAPED_UNICODE);



        return response()->json($data);
    }

    public function wilayahPendaftar()
    {

        $data = DB::table('users')
            ->leftjoin('catars', 'catars.user_id', '=', 'users.id')
            ->join('tahun_akademiks', 'tahun_akademiks.id', '=', 'catars.tahun_akademik_id')
            ->where('tahun_akademiks.status', 'Aktif')
            // ->selectRaw('SUBSTRING(catars.nik, 1, 2) as kode_provinsi, COUNT(*) as total')
            // ->groupBy('kode_provinsi')
            ->leftjoin('wilayahs', 'wilayahs.kode', '=', DB::raw('SUBSTRING(catars.nik, 1, 2)'))
            ->where('wilayahs.level', 'provinsi')
            ->select(
                'wilayahs.nama as nama_provinsi',
                'wilayahs.kode as kode_provinsi',
                DB::raw('COUNT(*) as total'),
            )
            ->groupBy('wilayahs.nama')
            ->get();

        // return response()->json($data);


        $kodeToMapKey = [
            '11' => 'id-ac',  // Aceh (correct)
            '12' => 'id-su',  // Sumatera Utara (correct)
            '13' => 'id-sb',  // Sumatera Barat (correct)
            '14' => 'id-ri',  // Riau (correct)
            '15' => 'id-ja',  // Jambi (correct)
            '16' => 'id-sl',  // Sumatera Selatan (diperbaiki dari id-ss ke id-sl)
            '17' => 'id-be',  // Bengkulu (correct)
            '18' => 'id-la',  // Lampung (diperbaiki dari id-ls ke id-la)
            '19' => 'id-bb',  // Kepulauan Bangka Belitung (correct)
            '21' => 'id-kr',  // Kepulauan Riau (correct)
            '31' => 'id-jk',  // DKI Jakarta (correct)
            '32' => 'id-jr',  // Jawa Barat (correct)
            '33' => 'id-jt',  // Jawa Tengah (correct)
            '34' => 'id-yo',  // DI Yogyakarta (correct)
            '35' => 'id-ji',  // Jawa Timur (correct)
            '36' => 'id-bt',  // Banten (correct)
            '51' => 'id-ba',  // Bali (correct)
            '52' => 'id-nb',  // Nusa Tenggara Barat (correct)
            '53' => 'id-nt',  // Nusa Tenggara Timur (correct)
            '61' => 'id-kb',  // Kalimantan Barat (correct)
            '62' => 'id-kt',  // Kalimantan Tengah (correct)
            '63' => 'id-ks',  // Kalimantan Selatan (correct)
            '64' => 'id-ki',  // Kalimantan Timur (correct)
            '65' => 'id-ku',  // Kalimantan Utara (correct)
            '71' => 'id-sw',  // Sulawesi Utara (diperbaiki dari id-sa ke id-sw)
            '72' => 'id-st',  // Sulawesi Tengah (correct)
            '73' => 'id-sn',  // Sulawesi Selatan (diperbaiki dari id-sg ke id-sn)
            '74' => 'id-sg',  // Sulawesi Tenggara (diperbaiki dari id-sw ke id-sg)
            '75' => 'id-go',  // Gorontalo (correct)
            '76' => 'id-sr',  // Sulawesi Barat (correct)
            '81' => 'id-ma',  // Maluku (correct)
            '82' => 'id-mu',  // Maluku Utara (diperbaiki dari id-la ke id-mu)
            '91' => 'id-pa',  // Papua (correct)
            '92' => 'id-ib',  // Papua Barat (diperbaiki dari id-pb ke id-ib)
        ];

        $series = [];

        foreach ($data as $item) {
            $mapKey = $kodeToMapKey[$item->kode_provinsi] ?? null;
            if ($mapKey) {
                $series[] = [
                    'nama' => $item->nama_provinsi,
                    'hc-key' => $mapKey,
                    'value' => $item->total,
                ];
            }
        }


        return response()->json($series);
    }
}
