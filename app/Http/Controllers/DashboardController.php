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
                            'va.kurang_bayar'
                        )
                        ->first();

                        // dd($pembayaran);

        return view('backend.dashboard', [
            'pembayaran' => $pembayaran
        ]);
    }

    public function pilihanProdi(){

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

    public function statusPendaftar(){

        $data = DB::table('catars as c')
                ->leftjoin('tahun_akademiks as ta', 'ta.id', '=', 'c.tahun_akademik_id')
                ->leftjoin('jadwals as j', 'j.id', '=', 'c.tahapan_id')
                ->select(
                    'j.jadwal',
                    DB::raw('count(c.id) as total_catar'),
                )
                ->where('ta.status', 'Aktif')
                ->groupBy('c.tahapan_id')
                ->get();

        return response()->json($data);
    }

    public function statistikPendaftar(){

        $year = Carbon::now()->year;

        $data = DB::table('users')
                ->join('catars', 'catars.user_id', '=', 'users.id')
                ->join('tahun_akademiks', 'tahun_akademiks.id', '=', 'catars.tahun_akademik_id')
                ->select(
                    DB::raw('DATE_FORMAT(users.created_at, "%d-%m") as created_date'),
                    DB::raw('COUNT(*) as total_pendaftar')
                )
                ->where('role', 'Pendaftar')
                ->where('tahun_akademiks.status', 'Aktif')
                ->groupBy('created_date')
                ->get();

        return response()->json($data);
    }
}
