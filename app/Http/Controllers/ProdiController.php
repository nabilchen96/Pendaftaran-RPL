<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

class ProdiController extends Controller
{
    public function index(){
        return view('backend.prodi.index');
    }

    public function data(){
        $data = DB::table('prodis')->get();

        return response()->json([
            'data'  => $data
        ]);
    }

    public function store(Request $request){

        DB::table('prodis')->insert([
            'nama_prodi'    => $request->nama_prodi,
            'status'        => $request->status
        ]);


        $data = [
            'responCode' => 1,
            'respon'     => 'Berhasil'
        ];

        return response()->json($data);
    }

    public function update(Request $request){

        $update = DB::table('prodis')->where('id', $request->id)->update([
            'nama_prodi' => $request->nama_prodi,
            'status'     => $request->status
        ]);
    
        $data = [
            'responCode' => 1,
            'respon'     => 'Berhasil'
        ];

        return response()->json($data);
    }

    public function delete(Request $request){

        $hapus = DB::table('prodis')->where('id', $request->id)->delete();   

        $data = [
            'responCode' => 1,
            'respon'     => 'Berhasil'
        ];

        return response()->json($data);
    }
}
