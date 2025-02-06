<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\Models\Gelombang;
use Auth;

class GelombangController extends Controller
{
    public function index()
    {
        return view('backend.gelombang.index');        
    }

    public function data()
    {
        $data = DB::table('gelombangs')
                ->leftJoin('tahun_akademiks', 'tahun_akademiks.id', '=', 'gelombangs.tahun_akademik_id')
                ->select(
                    'tahun_akademiks.tahun',
                    'gelombangs.*'
                )
                ->get();
        
        return response()->json(['data' => $data]);
    }

    public function store(Request $request)
    {

        Gelombang::create($request->all());

        $data = [
            'responCode' => 1,
            'respon'     => 'Berhasil'
        ];

        return response()->json($data);
    }

    public function delete(Request $request)
    {

        $hapus = DB::table('gelombangs')->where('id', $request->id)->delete();   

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

        $update = DB::table('gelombangs')->where('id', $request->id)->update($request->all());        

        if($update){
            $data = [
                'responCode' => 1,
                'respon'    => 'Berhasil update data'
            ];    
        }            

        return response()->json($data);
    }
}
