<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Auth;
use App\Models\Penilaian;
use App\Models\Catar;

class PenilaianController extends Controller
{
    public function index(){

        $daftar = [
            'Seleksi Pendaftaran',
            'Seleksi Berkas',
            'Seleksi Administrasi',
            'Seleksi Dokumen',
            'Pendaftaran (tahap I Seleksi Administrasi)'
        ];

        $data = DB::table('jadwals as j')
                ->leftjoin('tahun_akademiks as ta', 'ta.id', '=', 'j.tahun_akademik_id')
                ->where('j.kategori', 'Seleksi')
                ->select(
                    'j.jadwal',
                    'j.id as jadwal_id',
                )
                ->whereNotIn('j.jadwal', $daftar)
                ->where('ta.status', 'Aktif')
                ->where('j.biaya', '==', 0)
                ->get();

                // dd($data);

        $tahapan_id = Request('p') ?? @$data[0]->jadwal_id;            

        $catar = DB::table('catars as c')
                ->leftjoin('tahun_akademiks as ta', 'ta.id', '=', 'c.tahun_akademik_id')
                ->leftjoin('users as u', 'u.id', '=', 'c.user_id')
                ->leftjoin('prodis as p', 'p.id', '=', 'c.prodi_id')
                ->leftjoin('jadwals as j', 'j.id', '=', 'c.tahapan_id')
                // ->leftjoin('penilaians as pe', 'pe.tahapan_id', '=', 'j.id')
                ->where('ta.status', 'Aktif')
                ->select(
                    'c.*',
                    'u.name',
                    'p.nama_prodi',
                    // 'u.foto',
                    'j.jadwal',
                    'j.id as tahapan_id',
                )
                ->where('c.tahapan_id', $tahapan_id)
                ->groupBy('c.id')
                ->get();


        return view('backend.penilaian.index', [
            'data'  => $data,
            'catar' => $catar
        ]);
    }

    public function store(Request $request){

        
        $catar = Catar::find($request->id_catar);
        $user = DB::table('users')->where('id', $catar->user_id)->first();
        $prodi = DB::table('prodis')->where('id', $catar->prodi_id)->first();

        // dd($user);

        $jadwalLama = $catar->tahapan_id;

        //get data jadwal
        $jadwal = DB::table('jadwals as j')
                    ->leftjoin('tahun_akademiks as ta', 'ta.id', '=', 'j.tahun_akademik_id')
                    ->where('ta.status', 'Aktif')
                    ->where('j.Kategori', 'Seleksi')
                    ->where('j.id', '>', $catar->tahapan_id)
                    ->select(
                        'j.id',
                        'j.biaya', 
                        'j.tanggal_selesai', 
                        'j.jadwal'
                    )
                    // ->where('j.biaya', '==', 0)
                    ->first();

        // dd($jadwal);

        // dd(@$jadwal->id ?? $catar->tahapan_id);
        // dd(@$jadwal->biaya != null);

        DB::beginTransaction();

        try{

            Penilaian::updateOrCreate(
                [
                    'catar_id'   => $request->id_catar,
                    'tahapan_id' => $request->tahapan_id,
                ],
                [
                    'nilai'     => $request->nilai, 
                    'is_passed' => $request->is_passed, 
                    'tahapan_id'=> $request->tahapan_id,
                ]
            );

            //update tahapan catar
            if($request->is_passed == 'Lulus'){
                $catar->update([
                    'tahapan_id'     => @$jadwal->id ?? $catar->tahapan_id
                ]);
            }

            //get data jadwal
            $jadwal2 = DB::table('jadwals as j')
                    ->leftjoin('tahun_akademiks as ta', 'ta.id', '=', 'j.tahun_akademik_id')
                    ->where('ta.status', 'Aktif')
                    ->where('j.Kategori', 'Seleksi')
                    ->where('j.id', '>', $jadwalLama)
                    ->select(
                        'j.id',
                        'j.biaya', 
                        'j.tanggal_selesai', 
                        'j.jadwal'
                    )
                    ->first();

                    // dd($jadwalLama);
                    // dd(@$jadwal2->id);

            //create va jika tahapan seleksi memiliki biaya
            if(@$jadwal2->biaya != null && @$jadwal2->biaya != '0'){

                //CREATE VA TXT
                $nama_file = "89684".time().$catar->no_pendaftaran.".txt";
                $isi_file = "".$catar->no_va."|||IDR|".$user->name."|-|".$prodi->nama_prodi."|".@$jadwal2->jadwal."||||||||||||||||||||||".date('Ymd')."|".date('Ymd', strtotime($jadwal2->tanggal_selesai))."|01\NOMINAL\NOMINAL\\$jadwal2->biaya|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|~";
                
                // Mendapatkan path ke direktori "asset"
                $directory = public_path('va_txt');

                // Membuat direktori jika belum ada
                if (!file_exists($directory)) {
                    mkdir($directory, 0777, true);
                }

                // Mendapatkan path lengkap ke file yang akan dibuat
                $path = $directory . '/' . $nama_file;

                // Menulis isi ke dalam file
                file_put_contents($path, $isi_file);


                $otherController = new UploadTXTController();
                $otherController->uploadVA($nama_file);
        
                //CREATE VA
                DB::table('virtual_accounts')->insert([
                    'catar_id'      => $request->id_catar,
                    'tahapan_id'    => $jadwal2->id,
                    'created_at'    => date('Y-m-d h:i:s')
                ]);
            }

            $data = [
                'responCode'    => 1,
                'respon'        => 'Data Sukses Disimpan'
            ];

            DB::commit();

        }catch(\Exception $e){

            DB::rollback();

            $data = [
                'responCode' => 0,
                'respon'     => 'Gagal Daftar! '.$e
            ];
        }

        return response()->json($data);
    }

    public function detail(){

        $catar = DB::table('catars as c')
                ->leftjoin('tahun_akademiks as ta', 'ta.id', '=', 'c.tahun_akademik_id')
                ->leftjoin('users as u', 'u.id', '=', 'c.user_id')
                ->leftjoin('prodis as p', 'p.id', '=', 'c.prodi_id')
                ->where('ta.status', 'Aktif')
                ->select(
                    'c.*',
                    'u.name',
                    'p.nama_prodi',
                    'u.email',
                    'c.tahun_akademik_id'
                )
                ->groupBy('c.id');

        if(Auth::user()->role == 'Pendaftar'){

            $catar = $catar->where('u.id', Auth::id())->get();

        }else{

            $catar = $catar->get();
        }
        
        return view('backend.penilaian.rekap', [
            'catar' => $catar
        ]);
    }
}
