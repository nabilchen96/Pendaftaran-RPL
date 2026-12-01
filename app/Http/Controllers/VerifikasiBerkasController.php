<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Auth;
use App\Models\Catar;
use App\Models\RplKelengkapan;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\UploadTXTController;

class VerifikasiBerkasController extends Controller
{
    public function index()
    {

        $subquery = "
            SELECT catar_id, bukti_bayar FROM (
                SELECT *,
                ROW_NUMBER() OVER (PARTITION BY catar_id ORDER BY id ASC) as rn
                FROM virtual_accounts
            ) as ranked
            WHERE rn = 1
        ";

        $catar = DB::table('catars')
            ->leftJoin('users', 'users.id', '=', 'catars.user_id')
            ->leftJoin('gelombangs', 'gelombangs.id', '=', 'catars.gelombang_id')
            ->leftJoin('dokumens', 'dokumens.catar_id', '=', 'catars.id')
            ->leftJoin('prodis', 'prodis.id', '=', 'catars.prodi_id')
            ->leftJoin('tahun_akademiks', 'tahun_akademiks.id', '=', 'catars.tahun_akademik_id')
            ->leftJoin(DB::raw("($subquery) as virtual_accounts"), function ($join) {
                $join->on('virtual_accounts.catar_id', '=', 'catars.id');
            })
            ->select(
                'dokumens.*',
                'users.foto',
                'users.name',
                'users.email',
                'catars.*',
                'nama_prodi',
                'gelombangs.gelombang',
                'virtual_accounts.bukti_bayar'
            )
            ->where('tahun_akademiks.status', 'Aktif')
            ->where('catars.status_berkas', Request('p') ?? 'Belum Dicek');
        
        if(Request('id_gelombang') != '0'){
            $catar = $catar->where('gelombangs.id', Request('id_gelombang'))->get();
        }else{
            $catar = $catar->get();
        }


        // dd($catar);

        return view('backend.verifikasi_berkas.index', [
            'catar' => $catar,
            'kelengkapanRpl' => RplKelengkapan::whereIn('catar_id', $catar->pluck('id'))->get()->keyBy('catar_id'),
        ]);
    }

    public function detail($id)
    {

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

        if (Request('p') == 'contact') {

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
            'data' => $data ?? [],
            'dokumen' => $dokumen ?? [],
            'pembayaran' => $pembayaran
        ]);
    }

    public function update(Request $request)
    {

        // dd('tes');

        $validator = Validator::make($request->all(), [
            'id' => 'required',
            'status_berkas' => 'required'
        ]);

        if ($validator->fails()) {
            $data = [
                'responCode' => 0,
                'respon' => $validator->errors()
            ];
        } else {

            // dd('tes');

            //update berkas pendaftar
            // $catar = Catar::find($request->id);
            $catar = DB::table('catars as c')
                ->leftjoin('prodis as p', 'p.id', '=', 'c.prodi_id')
                ->leftjoin('users as u', 'u.id', '=', 'c.user_id')
                ->select(
                    'c.*',
                    'p.nama_prodi',
                    'u.name'
                )
                ->where('c.id', $request->id)
                ->first();

            // dd($catar);

            $tahapanLama = $catar->tahapan_id;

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
                ->where('j.biaya', '==', 0)
                ->first();

            // dd($jadwal);

            if ($request->status_berkas == 'Lolos Berkas') {

                DB::beginTransaction();

                try {


                    $tahapan_id = @$jadwal->id;

                    // dd($tahapan_id ?? $catar->tahapan_id);
                    // update tahapan catar
                    $data = DB::table('catars')
                        ->where('id', $catar->id)
                        ->update([
                            'status_berkas' => $request->status_berkas,
                            'alasan_ditolak' => $request->alasan_ditolak,
                            'tahapan_id' => $tahapan_id ?? $catar->tahapan_id
                        ]);

                    $jadwal2 = DB::table('jadwals as j')
                        ->leftjoin('tahun_akademiks as ta', 'ta.id', '=', 'j.tahun_akademik_id')
                        ->where('ta.status', 'Aktif')
                        ->where('j.Kategori', 'Seleksi')
                        ->where('j.id', '>', $tahapanLama)
                        ->select(
                            'j.id',
                            'j.biaya',
                            'j.tanggal_selesai',
                            'j.jadwal'
                        )
                        ->first();

                    // dd($jadwal2);


                    //create va jika tahapan seleksi memiliki biaya
                    if (@$jadwal2->biaya != '0' || @$jadwal2->biaya != null) {

                        // dd($jadwal);

                        //CREATE VA TXT
                        $nama_file = "89684" . time() . $catar->no_pendaftaran . ".txt";
                        $isi_file = "" . $catar->no_va . "|||IDR|" . $catar->name . "|-|" . $catar->nama_prodi . "|" . @$jadwal2->jadwal . "||||||||||||||||||||||" . date('Ymd') . "|" . date('Ymd', strtotime($jadwal2->tanggal_selesai)) . "|01\NOMINAL\NOMINAL\\$jadwal2->biaya|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|~";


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

                        // dd('tes');

                        //CREATE VA
                        DB::table('virtual_accounts')->insert([
                            'catar_id' => $request->id,
                            'tahapan_id' => @$jadwal2->id ?? $catar->tahapan_id,
                            'created_at' => date('Y-m-d h:i:s')
                        ]);


                    }

                    DB::commit();

                    $data = [
                        'responCode' => 1,
                        'respon' => 'Data Sukses Disimpan'
                    ];

                } catch (\Exception $e) {

                    DB::rollback();

                    $data = [
                        'responCode' => 0,
                        'respon' => 'Gagal Daftar! ' . $e
                    ];
                }

            } else {

                //update tahapan catar jika tidak lolos berkas
                $data = DB::table('catars')
                    ->where('id', $catar->id)
                    ->update([
                        'status_berkas' => $request->status_berkas,
                        'alasan_ditolak' => $request->alasan_ditolak,
                    ]);

                $data = [
                    'responCode' => 1,
                    'respon' => 'Data Sukses Disimpan'
                ];
            }
        }

        // dd($data);

        return response()->json($data);
    }

    public function verifikasiUlang(Request $request)
    {

        $catar = Catar::where('user_id', Auth::id())->update([
            'status_berkas' => 'Minta Tinjau Ulang',
            'alasan_ditolak' => ''
        ]);

        return back();
    }
}
