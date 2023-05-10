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
                            'j.tanggal_selesai'
                        )
                        ->first();

        return view('backend.dashboard', [
            'pembayaran' => $pembayaran
        ]);
    }
}
