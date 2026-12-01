<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use App\Models\Catar;
use Illuminate\Support\Facades\Hash;
use DB;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\UploadTXTController;


class AuthController extends Controller
{
    public function login()
    {
        if (Auth::check() == true) {
            return Auth::user()->canUseSipencatar() ? redirect('dashboard') : redirect()->route('rpl.dashboard');
        } else {
            return view('frontend.auth.login');
        }

    }

    public function loginProses(Request $request)
    {

        $response_data = [
            'responCode' => 0,
            'respon' => ''
        ];

        $data = [
            'email' => $request->input('email'),
            'password' => $request->input('password'),
        ];

        Auth::attempt($data);
        if (Auth::check() && !Auth::user()->canUseSipencatar()) {
            Auth::logout();
        }

        if (Auth::check()) { // true sekalian session field di users nanti bisa dipanggil via Auth
            //Login Success
            $role = Auth::user()->role;

            $response_data = [
                'responCode' => 1,
                'respon' => $role
            ];

        } else {

            $response_data['respon'] = 'Username atau password salah!';

        }

        return response()->json($response_data);

    }

    public function register()
    {

        // dd();

        return view('frontend.auth.register');
    }

    public function generateNomor()
    {
        // $no_terakhir = DB::table('catars as a')
        //     ->join('tahun_akademiks as b', 'a.tahun_akademik_id', 'b.id')
        //     ->select(DB::raw('MAX(a.no_pendaftaran) as nomor'))
        //     ->where('b.status', 'Aktif')
        //     ->first();

        // $nomor = (int) $no_terakhir->nomor;
        // $nomor++;

        // //jadikan format 00x
        // $nomor = sprintf("%04s", $nomor);

        // return $nomor;

        $no_terakhir = DB::table('catars as a')
            ->join('tahun_akademiks as b', 'a.tahun_akademik_id', 'b.id')
            ->select(DB::raw('MAX(CAST(a.no_pendaftaran AS UNSIGNED)) as nomor'))
            ->where('b.status', 'Aktif')
            ->first();

        $nomor = (int) $no_terakhir->nomor;
        $nomor++;

        $nomor = sprintf("%04s", $nomor);

        return $nomor;
    }

    public function generateVa()
    {

        $thn = substr(date('Y'), 2, 2);


        $no_va = '89684' . $thn . '9' . $this->generateNomor();
        return $no_va;
    }


    public function registerProses(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'password' => 'required|min:8',
            'email' => 'unique:users',
            'password_confirmation' => 'required_with:password|same:password',
        ]);

        $response_data = [
            'responCode' => 0,
            'respon' => ''
        ];

        if ($validator->fails()) {

            $data['respon'] = 'Ada kesalahan silahkan ulangi!';

        } else {

            DB::beginTransaction();

            try {

                //INSERT INTO USER TABLE
                $user = User::create([
                    'name' => $request->name,
                    'role' => 'Pendaftar',
                    'email' => $request->email,
                    'password' => Hash::make($request->password),
                    'created_at' => date('Y-m-d h:i:s')
                ]);

                //GET TAHAPAN
                //BERDASARKAN GELOMBANG ATAU TAHAPAN YANG DIPILIH
                $tahapan = DB::table('jadwals as a')
                    ->join('tahun_akademiks as ta', 'ta.id', '=', 'a.tahun_akademik_id')
                    ->join('gelombangs as g', 'g.id', '=', 'a.gelombang_id')
                    ->where('ta.status', 'Aktif')
                    ->select(
                        'a.id',
                        'a.tahun_akademik_id',
                        'a.jadwal',
                        'a.biaya',
                        'a.tanggal_selesai',
                        'g.gelombang',
                        'a.gelombang_id'
                    )
                    ->where('a.gelombang_id', $request->gelombang_id)
                    ->first();

                //INSERT CATAR
                $catar = Catar::create([
                    'user_id' => $user->id,
                    'nik' => $request->nik,
                    'tahun_akademik_id' => $tahapan->tahun_akademik_id,
                    'tanggal_lahir' => $request->tanggal_lahir,
                    'no_pendaftaran' => $this->generateNomor(),
                    'no_va' => $this->generateVa(),
                    'tahapan_id' => $tahapan->id,
                    'prodi_id' => $request->prodi_id,
                    'status_berkas' => 'Belum Dicek',
                    'no_hp' => $request->no_hp,
                    'gelombang_id' => $request->gelombang_id
                ]);

                //GET PRODI
                $prodi = DB::table('prodis')->where('id', $request->prodi_id)->first();

                // CREATE VA TXT
                $nama_file = "89684" . time() . $catar->no_pendaftaran . ".txt";
                $isi_file = "" . $catar->no_va . "|||IDR|" . $user->name . "|-|" . $prodi->nama_prodi . "|" . $tahapan->jadwal . "||||||||||||||||||||||" . date('Ymd') . "|" . date('Ymd', strtotime($tahapan->tanggal_selesai)) . "|01\NOMINAL\NOMINAL\\$tahapan->biaya|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|\\\\\\|~";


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
                    'catar_id' => $catar->id,
                    'tahapan_id' => $tahapan->id,
                    'va_txt' => $nama_file,
                    'created_at' => date('Y-m-d h:i:s')
                ]);


                //SIMPAN SEMUANYA
                DB::commit();

                $response_data = [
                    'responCode' => 1,
                    'respon' => 'Terimakasih, anda telah terdaftar pada Sipencatar Mandiri Poltekbang Palembang!'
                ];

                Auth::attempt([
                    'email' => $request->email,
                    'password' => $request->password,
                ]);

            } catch (\Exception $e) {

                DB::rollback();

                $response_data = [
                    'responCode' => 0,
                    'respon' => 'Gagal Daftar! ' . $e
                ];
            }

        }

        return response()->json($response_data);
    }
}
