<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Auth;
use App\Models\VirtualAccount;
use File;
use Illuminate\Support\Facades\Validator;


class PembayaranController extends Controller
{
    public function index()
    {

        if (Request('p') == '1') {

            $status = ['2'];

        } elseif (Request('p') == null || Request('p') == '0' || Request('p') == '0') {

            $status = ['0', '1', '3'];
        }

        $data = DB::table('virtual_accounts as va')
            ->leftjoin('catars as c', 'c.id', '=', 'va.catar_id')
            ->leftjoin('users as u', 'u.id', '=', 'c.user_id')
            ->leftjoin('jadwals as j', 'j.id', '=', 'va.tahapan_id')
            ->leftjoin('gelombangs as g', 'g.id', '=', 'j.gelombang_id')
            ->leftjoin('prodis as p', 'p.id', '=', 'c.prodi_id')
            ->leftjoin('tahun_akademiks as ta', 'ta.id', '=', 'c.tahun_akademik_id')
            ->where('ta.status', 'Aktif')
            ->select(
                'c.*',
                'u.name',
                'u.email',
                'va.status',
                'p.nama_prodi',
                'j.jadwal',
                'j.biaya',
                'va.id as va_id',
                'va.bukti_bayar',
                'va.kurang_bayar',
                'g.gelombang'
            )->whereIn('va.status', $status);

        if (Auth::user()->role == 'Pendaftar') {

            $data = $data->where('u.id', Auth::id())->get();

        } else {

            $data = $data->get();
        }

        $grafikData = DB::table('virtual_accounts as va')
            ->leftJoin('catars as c', 'c.id', '=', 'va.catar_id')
            ->leftJoin('jadwals as j', 'j.id', '=', 'va.tahapan_id')
            ->leftJoin('gelombangs as g', 'g.id', '=', 'j.gelombang_id')
            ->leftJoin('prodis as p', 'p.id', '=', 'c.prodi_id')
            ->leftJoin('tahun_akademiks as ta', 'ta.id', '=', 'c.tahun_akademik_id')
            ->where('ta.status', 'Aktif')
            ->selectRaw('
                g.gelombang as tahap,
                SUM(CASE WHEN p.nama_prodi = "Manajemen Bandar Udara (DIII)" AND va.status = 2 THEN 1 ELSE 0 END) as mbu_sudah_bayar,
                SUM(CASE WHEN p.nama_prodi = "Manajemen Bandar Udara (DIII)" AND va.status != 2 THEN 1 ELSE 0 END) as mbu_belum_bayar,
                SUM(CASE WHEN p.nama_prodi = "Teknik Rekayasa Bandar Udara (DIV)" AND va.status = 2 THEN 1 ELSE 0 END) as trbu_sudah_bayar,
                SUM(CASE WHEN p.nama_prodi = "Teknik Rekayasa Bandar Udara (DIV)" AND va.status != 2 THEN 1 ELSE 0 END) as trbu_belum_bayar,
                SUM(CASE WHEN p.nama_prodi = "Penyelamat dan Pemadam Kebakaran Penerbangan (DIII)" AND va.status = 2 THEN 1 ELSE 0 END) as ppkp_sudah_bayar,
                SUM(CASE WHEN p.nama_prodi = "Penyelamat dan Pemadam Kebakaran Penerbangan (DIII)" AND va.status != 2 THEN 1 ELSE 0 END) as ppkp_belum_bayar
            ')
            ->groupBy('g.gelombang')
            ->get();

        return view('backend.pembayaran.index', [
            'data' => $data,
            'grafikData' => $grafikData
        ]);
    }

    public function storeBuktiBayar(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'jumlah_pembayaran' => 'required',
            // 'bukti_bayar'       => 'required|file|mimes:jpg,jpeg,png,JPG',
        ]);

        // dd($request->bukti_bayar);

        if ($request->bukti_bayar) {
            $file = $request->file('bukti_bayar');

            // Validasi ekstensi file
            $allowedExtensions = ['jpg', 'jpeg', 'png'];
            $extension = $file->getClientOriginalExtension();

            if (!in_array(strtolower($extension), $allowedExtensions)) {
                $data = [
                    'responCode' => 0,
                    'respon' => 'Bukti pembayaran harus berupa file gambar dengan ekstensi JPG, JPEG, atau PNG.'
                ];
                return response()->json($data);
            }

            // Lakukan validasi ukuran file
            $maxSize = 2048; // Ukuran maksimum dalam KB
            $fileSize = $file->getSize();

            if ($fileSize > $maxSize * 1024) {
                $data = [
                    'responCode' => 0,
                    'respon' => 'Ukuran bukti pembayaran tidak boleh melebihi 2 MB.'
                ];
                return response()->json($data);
            }

            $bukti_bayar = time() . '.' . $request->bukti_bayar->extension();
            $request->bukti_bayar->move(public_path('bukti_bayar'), $bukti_bayar);
        }

        // dd($bukti_bayar);

        if ($validator->fails()) {
            $data = [
                'responCode' => 0,
                'respon' => 'ERROR COK ' . $validator->errors()
            ];

        } else {

            VirtualAccount::updateOrCreate(
                [
                    'catar_id' => $request->catar_id,
                    'tahapan_id' => $request->tahapan_id,
                ],
                [
                    'jumlah_pembayaran' => $request->jumlah_pembayaran,
                    'channel_pembayaran' => $request->channel_pembayaran,
                    'tanggal_bayar' => $request->tanggal_bayar,
                    'tanggal_konfirmasi' => $request->tanggal_konfirmasi,
                    'bukti_bayar' => $bukti_bayar,
                    'status' => 1
                ]
            );

            $data = [
                'responCode' => 1,
                'respon' => 'Data Sukses Disimpan'
            ];

        }

        return response()->json($data);
    }

    public function storeKonfirmasiPembayaran(Request $request)
    {

        VirtualAccount::updateOrCreate(
            [
                'id' => $request->id
            ],
            [
                'status' => 2
            ]
        );

        $data = [
            'responCode' => 1,
            'respon' => 'Data Sukses Disimpan'
        ];

        return response()->json($data);

    }

    public function aktivasiVA($id)
    {

        $data = DB::table('virtual_accounts as va')
            ->leftjoin('catars as c', 'c.id', '=', 'va.catar_id')
            ->leftjoin('prodis as p', 'p.id', '=', 'prodi_id')
            ->leftjoin('users as u', 'u.id', '=', 'c.user_id')
            // ->leftjoin('jadwals as j', 'j.id', '=', 'c.tahapan_id')
            ->leftjoin('tahun_akademiks as ta', 'ta.id', '=', 'c.tahun_akademik_id')
            ->leftjoin('jadwals as j', 'j.tahun_akademik_id', '=', 'ta.id')
            ->where('ta.status', 'Aktif')
            ->select(
                'c.no_pendaftaran',
                'c.no_va',
                'u.name',
                'p.nama_prodi',
                'c.tahapan_id',
                // 'j.tanggal_mulai',
                // 'j.tanggal_selesai', 
                // 'j.biaya',
                // 'j.jadwal'
            )
            ->where('va.id', $id)
            ->first();

        $jadwal = DB::table('jadwals')->where('id', $data->tahapan_id)->first();

        // dd($jadwal);

        //CREATE VA TXT
        $nama_file = "89684" . time() . $data->no_pendaftaran . ".txt";
        $isi_file = "" . $data->no_va . "|||IDR|" . $data->name . "|-|" . $data->nama_prodi . "|" . @$jadwal->jadwal . "||||||||||||||||||||||" . date('Ymd', strtotime($jadwal->tanggal_mulai)) . "|" . date('Ymd', strtotime($jadwal->tanggal_selesai)) . "|01\NOMINAL\NOMINAL\\$jadwal->biaya|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|~";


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

        return back();
    }
}
