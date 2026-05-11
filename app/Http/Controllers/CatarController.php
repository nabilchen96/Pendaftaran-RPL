<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\Models\Catar;
use App\Models\Dokumen;
use App\Models\User;
use Auth;
use File;
use Illuminate\Support\Facades\Validator;
use PDF; //library pdf



class CatarController extends Controller
{
    public function index(){

        $data = DB::table('catars')
                    ->leftjoin('users', 'users.id', '=', 'catars.user_id')
                    ->leftjoin('prodis', 'prodis.id', '=', 'catars.prodi_id')
                    ->select(
                        'catars.*',
                        'users.name',
                        'users.email',
                        'prodis.nama_prodi',
                    )
                    ->where('catars.user_id', Auth::id())->first();

        if(Request('p') == 'contact'){

            $dokumen = DB::table('catars')
                    ->leftjoin('users', 'users.id', '=', 'catars.user_id')
                    ->leftjoin('dokumens', 'dokumens.catar_id', '=', 'catars.id')
                    ->select(
                        'dokumens.*',
                        'users.foto'
                    )
                    ->where('catars.user_id', Auth::id())->first();

        }

        // dd($dokumen);

        //info pembayaran
        $pembayaran = DB::table('virtual_accounts as va')
                        ->leftjoin('catars as c', 'c.id', '=', 'va.catar_id')
                        ->leftjoin('users as u', 'u.id', '=', 'c.user_id')
                        ->orderBy('va.created_at', 'desc')
                        ->where('c.user_id', Auth::id())
                        ->whereIn('va.status', [0, 1, 3])
                        ->count();

                        // dd($pembayaran);

        return view('backend.catar.index', [
            'data'          => $data ?? [],
            'dokumen'       => $dokumen ?? [],
            'pembayaran'    => $pembayaran
        ]);
    }

    public function storeBiodata(Request $request){

        // dd($request->all());

        DB::beginTransaction();

        try{

            Catar::updateOrCreate(
                [
                    'user_id'   => Auth::id()
                ],
                [
                    'nik'           => $request->nik,
                    'tempat_lahir'  => $request->tempat_lahir,
                    'tanggal_lahir' => $request->tanggal_lahir,
                    'jenis_kelamin' => $request->jenis_kelamin,
                    'agama'         => $request->agama,
                    'provinsi'      => $request->provinsi, 
                    'kota'          => $request->kota,
                    'kelurahan'     => $request->kelurahan,
                    'RT'            => $request->RT,
                    'RW'            => $request->RW,
                    'jalan'         => $request->jalan,
                    'no_hp'         => $request->no_hp,
                    'tinggi_badan'  => $request->tinggi_badan, 
                    'berat_badan'   => $request->berat_badan

                ]
            );

            $update_user = DB::table('users')
                            ->where('id', Auth::id())
                            ->update(['name' => $request->name]);

            DB::commit();

            $data = [
                'responCode'    => 1,
                'respon'        => 'Data Sukses Diupdate'
            ];

        }catch(\Exception $e){
            DB::rollback();

            $data = [
                'responCode' => 0,
                'respon'     => 'Gagal Update Data! '.$e
            ];
        }

        
        return response()->json($data);
    }

    public function storePendidikan(Request $request){

        // dd($request->all());

        Catar::updateOrCreate(
            [
                'user_id'   => Auth::id()
            ],
            [
                'jenis_sekolah'         => $request->jenis_sekolah,
                'asal_sekolah'          => $request->asal_sekolah,
                'asal_jurusan'          => $request->asal_jurusan,
                'kota_sekolah'          => $request->kota_sekolah,
                'tahun_lulus'           => $request->tahun_lulus,
                'nomor_ijazah'          => $request->nomor_ijazah,
                'nilai_bhs_inggris'     => $request->nilai_bhs_inggris,
                'nilai_mtk'             => $request->nilai_mtk,
                'nilai_fisika'          => $request->nilai_fisika,
                'prodi_id'              => $request->prodi_id,
                'alasan_memilih_prodi'  => $request->alasan_memilih_prodi,
                'nilai_ijazah_rapot'    => $request->nilai_ijazah_rapot
            ]
        );

        $data = [
            'responCode'    => 1,
            'respon'        => 'Data Sukses Diupdate'
        ];

        
        return response()->json($data);
    }

    public function storeDokumen(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ijazah'            => 'nullable|mimes:pdf,jpg,jpeg,png|max:1024',
            'foto'              => 'nullable|mimes:pdf,jpg,jpeg,png|max:1024',
            'akte_kelahiran'    => 'nullable|mimes:pdf,jpg,jpeg,png|max:1024',
            'ktp'               => 'nullable|mimes:pdf,jpg,jpeg,png|max:1024',
            'kartu_keluarga'    => 'nullable|mimes:pdf,jpg,jpeg,png|max:1024',
            'transkrip_nilai'   => 'nullable|mimes:pdf,jpg,jpeg,png|max:1024',
            'sk_belum_menikah'  => 'nullable|mimes:pdf,jpg,jpeg,png|max:1024',
            'sp_taruna'         => 'nullable|mimes:pdf,jpg,jpeg,png|max:1024',
            'surat_pernyataan_pembayaran_seleksi'         => 'nullable|mimes:pdf,jpg,jpeg,png|max:1024',
        ]);

        if($validator->fails()){
            $data = [
                'responCode'    => 0,
                'respon'        => $validator->errors()
            ];

        }else{

            //IJAZAH
            if($request->ijazah){
                $ijazah = time().'.'.$request->ijazah->extension();  
                $request->ijazah->move(public_path('ijazah'), $ijazah);
            }

            //AKTE KELAHIRAN
            if($request->akte_kelahiran){
                $akte_kelahiran = time().'.'.$request->akte_kelahiran->extension();  
                $request->akte_kelahiran->move(public_path('akte_kelahiran'), $akte_kelahiran);
            }

            //KTP
            if($request->ktp){
                $ktp = time().'.'.$request->ktp->extension();  
                $request->ktp->move(public_path('ktp'), $ktp);
            }

            //KARTU KELUARGA
            if($request->kartu_keluarga){
                $kartu_keluarga = time().'.'.$request->kartu_keluarga->extension();  
                $request->kartu_keluarga->move(public_path('kartu_keluarga'), $kartu_keluarga);
            }

            //TRANSKRIP NILAI
            if($request->transkrip_nilai){
                $transkrip_nilai = time().'.'.$request->transkrip_nilai->extension();  
                $request->transkrip_nilai->move(public_path('transkrip_nilai'), $transkrip_nilai);
            }

            //SK BELUM MENIKAH
            if($request->sk_belum_menikah){
                $sk_belum_menikah = time().'.'.$request->sk_belum_menikah->extension();  
                $request->sk_belum_menikah->move(public_path('sk_belum_menikah'), $sk_belum_menikah);
            }

            //SP TARUNA
            if($request->sp_taruna){
                $sp_taruna = time().'.'.$request->sp_taruna->extension();  
                $request->sp_taruna->move(public_path('sp_taruna'), $sp_taruna);
            }

            //SP MENYETUJUI HASIL SIPENCATAR
            if($request->sp_menyetujui_hasil_sipencatar){
                $sp_menyetujui_hasil_sipencatar = time().'.'.$request->sp_menyetujui_hasil_sipencatar->extension();  
                $request->sp_menyetujui_hasil_sipencatar->move(public_path('sp_menyetujui_hasil_sipencatar'), $sp_menyetujui_hasil_sipencatar);
            }

            //SPTJM TIDAK BUTA WARNA
            if($request->sptjm_tidak_buta_warna){
                $sptjm_tidak_buta_warna = time().'.'.$request->sptjm_tidak_buta_warna->extension();  
                $request->sptjm_tidak_buta_warna->move(public_path('sptjm_tidak_buta_warna'), $sptjm_tidak_buta_warna);
            }

            //SURAT PERNYATAAN PEMBAYARAN SELEKSI
            if($request->surat_pernyataan_pembayaran_seleksi){
                $surat_pernyataan_pembayaran_seleksi = time().'.'.$request->surat_pernyataan_pembayaran_seleksi->extension();  
                $request->surat_pernyataan_pembayaran_seleksi->move(public_path('surat_pernyataan_pembayaran_seleksi'), $surat_pernyataan_pembayaran_seleksi);
            }

            //FOTO
            if($request->foto){
                $foto = time().'.'.$request->foto->extension();  
                $request->foto->move(public_path('foto'), $foto);
            }
            

            $dokumen = DB::table('catars')
                    ->leftjoin('users', 'users.id', '=', 'catars.user_id')
                    ->leftjoin('dokumens', 'dokumens.catar_id', '=', 'catars.id')
                    ->select(
                        'dokumens.*',
                        'users.foto',
                        'catars.id as catar_id'
                    )
                    ->where('catars.user_id', Auth::id())->first();

                    // dd($dokumen->catar_id);

            Dokumen::updateOrCreate(
                [
                    'catar_id'           => $dokumen->catar_id
                ],
                [
                    'ijazah'            => $ijazah ?? $dokumen->ijazah, 
                    'akte_kelahiran'    => $akte_kelahiran ?? $dokumen->akte_kelahiran,
                    'ktp'               => $ktp ?? $dokumen->ktp, 
                    'kartu_keluarga'    => $kartu_keluarga ?? $dokumen->kartu_keluarga, 
                    'transkrip_nilai'   => $transkrip_nilai ?? $dokumen->transkrip_nilai,
                    'sk_belum_menikah'  => $sk_belum_menikah ?? $dokumen->sk_belum_menikah,
                    'sp_taruna'         => $sp_taruna ?? $dokumen->sp_taruna,
                    'sptjm_tidak_buta_warna'    => $sptjm_tidak_buta_warna ?? $dokumen->sptjm_tidak_buta_warna,
                    'sp_menyetujui_hasil_sipencatar'    => $sp_menyetujui_hasil_sipencatar ?? $dokumen->sp_menyetujui_hasil_sipencatar,
                    'surat_pernyataan_pembayaran_seleksi'    => $surat_pernyataan_pembayaran_seleksi ?? $dokumen->surat_pernyataan_pembayaran_seleksi
                ]
            );

            User::updateOrCreate(
                [
                    'id'    => Auth::id()
                ],
                [
                    'foto'  => $foto ?? $dokumen->foto
                ]
            );

            $data = [
                'responCode'    => 1,
                'respon'        => 'Data Sukses Ditambah'
            ];

        }

        return response()->json($data);
    }

    public function kartuPeserta($id){

        $data = DB::table('users as u')
                ->join('catars as c', 'c.user_id', '=', 'u.id')
                ->join('prodis as p', 'p.id', '=', 'c.prodi_id')
                ->where('u.id', $id)
                ->select(
                    'u.name', 
                    'c.*', 
                    'p.nama_prodi', 
                    'u.foto'
                )
                ->first();

                // dd($data);

        $data = PDF::loadview('backend.catar.kartu_peserta', ['data' => $data]);
        // $panitia = PDF::loadview('backend.catar.kartu_peserta', ['data' => $data, 'salinan' => 'Panitia']);

        // $peserta->addPage($panitia->output());
        
        //mendownload laporan.pdf
    	return $data->download('Kartu Peserta.pdf');
        // return $peserta->stream('Kartu Peserta.pdf');

    }
}
