<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Auth;
use App\Models\Catar;
use Illuminate\Support\Facades\Validator;

class VerifikasiBerkasController extends Controller
{
    public function index(){

        $catar = DB::table('catars')
                ->leftjoin('users', 'users.id', '=', 'catars.user_id')
                ->leftjoin('dokumens', 'dokumens.catar_id', '=', 'catars.id')
                ->leftjoin('prodis', 'prodis.id', '=', 'catars.prodi_id')
                ->leftjoin('tahun_akademiks', 'tahun_akademiks.id', '=', 'catars.tahun_akademik_id')
                ->select(
                    'dokumens.*',
                    'users.foto',
                    'users.name',
                    'users.email',
                    'catars.*',
                    'nama_prodi'
                )
                ->where('tahun_akademiks.status', 'Aktif')
                ->where('catars.status_berkas', Request('p') ?? 'Belum Dicek')
                ->get();

                // dd($catar);

        return view('backend.verifikasi_berkas.index',[
            'catar'  => $catar
        ]);
    }

    public function detail($id){

        $data = DB::table('catars')
                    ->leftjoin('users', 'users.id', '=', 'catars.user_id')
                    ->leftjoin('prodis', 'prodis.id', '=', 'catars.prodi_id')
                    ->select(
                        'catars.*',
                        'users.name',
                        'users.email',
                        'prodis.nama_prodi',
                    )
                    ->where('catars.id', $id)->first();

        if(Request('p') == 'contact'){

            $dokumen = DB::table('catars')
                    ->leftjoin('users', 'users.id', '=', 'catars.user_id')
                    ->leftjoin('dokumens', 'dokumens.catar_id', '=', 'catars.id')
                    ->select(
                        'dokumens.*',
                        'users.foto',
                        'catars.status_berkas'
                    )
                    ->where('catars.id', $id)->first();

        }

        //info pembayaran
        $pembayaran = DB::table('virtual_accounts as va')
                        ->leftjoin('catars as c', 'c.id', '=', 'va.catar_id')
                        ->leftjoin('users as u', 'u.id', '=', 'c.user_id')
                        ->orderBy('va.created_at', 'desc')
                        ->where('c.user_id', Auth::id())
                        ->where('va.status', 0)
                        ->count();


        return view('backend.verifikasi_berkas.detail', [
            'data'          => $data ?? [],
            'dokumen'       => $dokumen ?? [],
            'pembayaran'    => $pembayaran
        ]);
    }

    public function update(Request $request){

        $validator = Validator::make($request->all(), [
            'id'            => 'required',
            'status_berkas' => 'required'
        ]);

        if($validator->fails()){
            $data = [
                'responCode'    => 0,
                'respon'        => $validator->errors()
            ];
        }else{
            
            //update berkas pendaftar
            $catar = Catar::find($request->id);

            //get data jadwal
            $jadwal = DB::table('jadwals as j')
                        ->leftjoin('tahun_akademiks as ta', 'ta.id', '=', 'j.tahun_akademik_id')
                        ->where('ta.status', 'Aktif')
                        ->where('j.Kategori', 'Seleksi')
                        ->where('j.id', '>', $catar->tahapan_id)
                        ->select(
                            'j.id',
                            'j.biaya'
                        )
                        ->first();

                        // dd($jadwal);

            if($request->status_berkas == 'Lolos Berkas'){
                $tahapan_id = @$jadwal->id;
                
                //update tahapan catar
                $data = $catar->update([
                   'status_berkas'  => $request->status_berkas, 
                   'alasan_ditolak' => $request->alasan_ditolak,
                   'tahapan_id'     => $tahapan_id ?? $catar->tahapan_id
                ]);
    
                //create va jika tahapan seleksi memiliki biaya
                if($jadwal->biaya != '0' || $jadwal->biaya != null){
    
                    //CREATE VA
                    DB::table('virtual_accounts')->insert([
                        'catar_id'      => $request->id,
                        'tahapan_id'    => $tahapan_id,
                        'created_at'    => date('Y-m-d h:i:s')
                    ]);
                }
            }else{

                //update tahapan catar jika tidak lolos berkas
                $data = $catar->update([
                    'status_berkas'  => $request->status_berkas, 
                    'alasan_ditolak' => $request->alasan_ditolak,
                 ]);
            }

            $data = [
                'responCode'    => 1,
                'respon'        => 'Data Sukses Disimpan'
            ];
        }

        return response()->json($data);
    }

    public function verifikasiUlang(Request $request){

        $catar = Catar::where('user_id', Auth::id())->update([
            'status_berkas'  => 'Minta Tinjau Ulang', 
            'alasan_ditolak' => ''
        ]);

        return back();
    }
}
