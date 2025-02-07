<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

class JadwalController extends Controller
{
    public function index(){

        $data = DB::table('jadwals as j')
                ->join('tahun_akademiks as ta', 'ta.id', '=', 'j.tahun_akademik_id')
                ->join('gelombangs as g', 'g.id', '=', 'j.gelombang_id')
                ->where('ta.status', 'Aktif')
                ->select(
                    'j.id',
                    'j.jadwal',
                    'j.tanggal_mulai',
                    'j.tanggal_selesai',
                    'j.keterangan',
                    'j.biaya',
                    'j.kategori',
                    'g.gelombang',
                    'j.gelombang_id'
                );

        if(Request('id_gelombang')){
            $data = $data->where('gelombang_id', Request('id_gelombang'))->get();
        }else{
            $data = $data->where('gelombang_id', @$data->get()[0]->gelombang_id)->get();
        }


        return view('backend.Jadwal.index', [
            'data'  => $data
        ]);
    }

    public function store(Request $request){

        $tahun = DB::table('tahun_akademiks')->where('status', 'Aktif')->first();

        DB::table('jadwals')->insert([
            'tahun_akademik_id' => $tahun->id,
            'jadwal'            => $request->jadwal,
            'tanggal_mulai'     => $request->tanggal_mulai,
            'tanggal_selesai'   => $request->tanggal_selesai,
            'keterangan'        => $request->keterangan,
            'biaya'             => $request->biaya,
            'kategori'          => $request->kategori,
            'gelombang_id'      => $request->gelombang_id
        ]);

        $data = [
            'responCode' => 1,
            'respon'     => 'Berhasil'
        ];

        return response()->json($data);
    }

    public function update(Request $request){

        $jadwal = DB::table('jadwals')->where('id', $request->id);

        $jadwal->update([
            'jadwal'            => $request->jadwal,
            'tanggal_mulai'     => $request->tanggal_mulai,
            'tanggal_selesai'   => $request->tanggal_selesai,
            'keterangan'        => $request->keterangan,
            'biaya'             => $request->biaya,
            'kategori'          => $request->kategori,
            'gelombang_id'      => $request->gelombang_id
        ]);


        $data = [
            'responCode' => 1,
            'respon'     => 'Berhasil'
        ];

        return response()->json($data);
    }

    public function delete(Request $request){

        $hapus = DB::table('jadwals')->where('id', $request->id)->delete();   

        $data = [
            'responCode' => 1,
            'respon'     => 'Berhasil'
        ];

        return response()->json($data);
    }
}
