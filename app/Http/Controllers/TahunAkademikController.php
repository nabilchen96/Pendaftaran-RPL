<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\Models\User;
use Auth;

class TahunAkademikController extends Controller
{
    public function index()
    {
        return view('backend.tahun.index');        
    }

    public function data()
    {
        $data = DB::table('tahun_akademiks')->get();
        
        return response()->json(['data' => $data]);
    }

    public function store(Request $request)
    {
        if($request->status == 'Aktif'){
            DB::table('tahun_akademiks')->update(['status' => 'Tidak Aktif']);
        }

        DB::table('tahun_akademiks')->insert([

            'tahun'     => $request->tahun,
            'status'    => $request->status, 
            'status_pendaftaran'    => $request->status_pendaftaran
            
        ]);

        $data = [
            'responCode' => 1,
            'respon'     => 'Berhasil'
        ];

        return response()->json($data);
    }

    public function delete(Request $request)
    {

        $hapus = DB::table('tahun_akademiks')->where('id', $request->id)->delete();   

        $data = [
            'responCode' => 1,
            'respon'     => 'Berhasil'
        ];

        return response()->json($data);
    }

    public function update(Request $request)
    {
        $data = [
            'responCode' => 0,
            'respon'    => ''
        ];


        if($request->status == 'Aktif'){
            DB::table('tahun_akademiks')->update(['status' => 'Tidak Aktif']);
        }

        $update = DB::table('tahun_akademiks')->where('id', $request->id)->update([
            'tahun'     => $request->tahun,
            'status'    => $request->status, 
            'status_pendaftaran'    => $request->status_pendaftaran
        ]);        

        if($update){
            $data = [
                'responCode' => 1,
                'respon'    => 'Berhasil update data'
            ];    
        }            

        return response()->json($data);
    }
}
