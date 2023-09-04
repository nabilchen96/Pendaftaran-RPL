<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

class SeleksiController extends Controller
{
    public function index(){

        $data = DB::table('jadwals as j')
                    ->leftjoin('tahun_akademiks as ta', 'ta.id', '=', 'j.tahun_akademik_id')
                    ->where('j.kategori', 'Seleksi')
                    ->select(
                        'j.jadwal',
                        'j.id as jadwal_id'
                    )
                    ->where('ta.status', 'Aktif')
                    ->where('j.biaya', '==', 0)
                    ->get();

        // dd($data);

        $tahapan_id = Request('p') ?? $data[0]->jadwal_id ?? '';   
        
        // dd($tahapan_id);

        $catar = DB::table('catars as c')
                    ->leftjoin('tahun_akademiks as ta', 'ta.id', '=', 'c.tahun_akademik_id')
                    ->leftjoin('users as u', 'u.id', '=', 'c.user_id')
                    ->leftjoin('prodis as p', 'p.id', '=', 'c.prodi_id')
                    // ->leftjoin('jadwals as j', 'j.id', '=', 'c.tahapan_id')
                    // ->leftjoin('virtual_accounts as va', 'va.tahapan_id', '=', 'j.id')
                    ->where('ta.status', 'Aktif')
                    ->select(
                        'c.*',
                        'u.name',
                        'u.email',
                        'p.nama_prodi',
                        'u.foto',
                        // 'j.jadwal'
                        // 'va.status'
                    )
                    ->where('c.tahapan_id', $tahapan_id)
                    // ->groupBy('c.user_id')
                    ->get();

        // dd($catar);

        return view('backend.seleksi.index', [
            'data'  => $data,
            'catar' => $catar
        ]);
    }
}
