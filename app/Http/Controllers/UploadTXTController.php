<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use RuntimeException;
use phpseclib3\Net\SFTP;
use DB;


class UploadTXTController extends Controller
{
    public function UploadVA($nama_file){
        //send to ftp
        $dataFile      = 'va_txt/'.$nama_file;
        $sftpServer    = 'mft.bankmandiri.co.id';
        $sftpUsername  = 'SFTP.BPLM684.MAKER';
        $sftpPassword  = 'BD35507C';
        $sftpPort      = '2226';
        $sftpRemoteDir = '/Upload/Users/UBP/'.$nama_file;

        // $ch = curl_init('sftp://' . $sftpServer . ':' . $sftpPort . $sftpRemoteDir . '/' . basename($dataFile));

        // $fh = fopen($dataFile, 'r');

        // if ($fh) {
        //     curl_setopt($ch, CURLOPT_USERPWD, $sftpUsername . ':' . $sftpPassword);
        //     curl_setopt($ch, CURLOPT_UPLOAD, true);
        //     curl_setopt($ch, CURLOPT_PROTOCOLS, CURLPROTO_SFTP);
        //     curl_setopt($ch, CURLOPT_INFILE, $fh);
        //     curl_setopt($ch, CURLOPT_INFILESIZE, filesize($dataFile));
        //     curl_setopt($ch, CURLOPT_VERBOSE, true);

        //     $verbose = fopen('php://temp', 'w+');
        //     curl_setopt($ch, CURLOPT_STDERR, $verbose);

        //     $response = curl_exec($ch);
        //     $error = curl_error($ch);
        //     curl_close($ch);

        //     if ($response) {
        //         //echo "Success";
        //     } else {
        //         echo "Failure";
        //         rewind($verbose);
        //         $verboseLog = stream_get_contents($verbose);
        //         echo "Verbose information:\n" . $verboseLog . "\n";

        //         dd($verboseLog);
        //     }

        // }

        $sftp = new SFTP($sftpServer, $sftpPort, 60);
        if (!$sftp->login($sftpUsername, $sftpPassword)) {
            // exit('Login Failed');
            dd('error login');
        }

        // $localFilePath = '/path/to/local/file.txt';
        // $remoteFilePath = '/path/on/sftp/file.txt';

        // dd(basename($dataFile));

        if (!$sftp->put($sftpRemoteDir, $dataFile, SFTP::SOURCE_LOCAL_FILE)) {
            // exit('File Upload Failed');
            dd('error upload '.$nama_file);
        }
    }


    private function downloadSftpFile($sftpHost, $sftpPort, $sftpUsername, $sftpPassword, $remoteFilePath)
    {
        if (empty($remoteFilePath)) {
            throw new RuntimeException("Remote file path is empty.");
        }

        $sftp = new SFTP($sftpHost, $sftpPort, 60);
        if (!$sftp->login($sftpUsername, $sftpPassword)) {
            throw new RuntimeException("Could not authenticate with the SFTP server.");
        }

        //$localFilePath = public_path(basename('va-notif/'.$remoteFilePath));
        // $localFilePath = public_path('va-notif\\' . basename($remoteFilePath));
        // $fileContent = file_get_contents($remoteFilePath);
        // file_put_contents($localFilePath, $fileContent);

        $localFilePath = public_path('va-notif' . DIRECTORY_SEPARATOR . basename($remoteFilePath));

        // Menyesuaikan jalur penyimpanan di lingkungan Windows
        if (DIRECTORY_SEPARATOR === '\\') {
            $localFilePath = public_path('va-notif\\' . basename($remoteFilePath));
        }

        // $fileContent = file_get_contents($remoteFilePath);
        file_put_contents($localFilePath, $remoteFilePath);


        if (!$sftp->get($remoteFilePath, $localFilePath)) {
            throw new RuntimeException("Failed to download file from the SFTP server.");
        }

        return $localFilePath;
    }

    public function getNotif(){


        $sftpHost = 'mft.bankmandiri.co.id';
        $sftpPort = 2226;
        $sftpUsername = 'SFTP.BPLM684.MAKER';
        $sftpPassword = 'BD35507C';
        $remoteFilePath = '/My Subscriptions/BPLM684#AccountStatement/1130011724238MT940'.date('Ymd', strtotime("-1 day")).'.txt';
        $localFilePath = '';

        try {
            $localFilePath = $this->downloadSftpFile($sftpHost, $sftpPort, $sftpUsername, $sftpPassword, $remoteFilePath, $localFilePath);
            // echo "File downloaded successfully to: $localFilePath";
             $this->bacaFile($localFilePath);

        } catch (RuntimeException $e) {
            echo "An error occurred: " . $e->getMessage();
        }

        return back();

    }

    private function bacaFile($localFilePath){

        // echo $localFilePath;
        // die;

        $file_content = file_get_contents($localFilePath);

        // Menggunakan regex untuk mengambil data
        $pattern = '/:61:(.*?)\n:86:(.*?)\n/s';
        preg_match_all($pattern, $file_content, $matches, PREG_SET_ORDER);

        // Menyimpan data yang sesuai dengan pola
        $filtered_data = array();

        foreach ($matches as $match) {
            if (strpos($match[2], 'UBP') !== false) {
                $filtered_data[] = array($match[1], $match[2]);
            }
        }

        $detail_va = array();
        // $no_va = array();

        foreach ($filtered_data as $data) {

            $data_array = [
                "NTRF", 
                "NMSC"
            ];
            
            $text = str_replace($data_array, "", $data[0]);
            $pos_c = strpos($text, 'C');

            if ($pos_c !== false) {
                // Memisahkan tanggal dan nominal transfer
                $tanggal = substr($text, 0, 6);
                
                // Mencari posisi awal nominal setelah huruf 'C'
                $pos_nominal = $pos_c + 1;
                
                // Mencari posisi akhir nominal sebelum huruf 'C' berikutnya (jika ada)
                $pos_c_next = strpos($text, 'C', $pos_c + 1);
                if ($pos_c_next !== false) {
                    $panjang_nominal = $pos_c_next - $pos_nominal;
                } else {
                    // Jika tidak ada huruf 'C' berikutnya, artinya nominal berakhir di akhir teks
                    $panjang_nominal = strlen($text) - $pos_nominal;
                }
                
                // Mengambil nominal dari teks menggunakan panjang nominal yang sudah didapatkan
                $nominal = substr($text, $pos_nominal, $panjang_nominal);
                
                // Jika panjang nominal kurang dari 6, tambahkan nol di depannya
                if (strlen($nominal) < 6) {
                    $nominal = str_pad($nominal, 6, '0', STR_PAD_LEFT);
                }
            } else {
                echo "Format teks tidak sesuai.";
                exit();
            }

            $pos_f = strrpos($data[1], 'F');

            if ($pos_f !== false) {
                // Mendapatkan karakter setelah 'F' terakhir pada teks 2
                $result = substr($data[1], $pos_f + 1);
            
            } else {
                echo "Karakter 'F' tidak ditemukan pada teks 2.";
                exit();
            }

            // Menampilkan hasil
            // echo "Tanggal: " . $tanggal . "<br>";
            // echo "Nominal Transfer: " .@number_format($nominal). "<br>";
            // echo "Virtual Number: " . $result . "<br><br>";
            $detail_va[] = [
                'tanggal'   => $tanggal, 
                'nominal'   => str_replace("\r", "", $nominal),
                'no_va'     => str_replace("\r", "", $result)
            ];
        }

        // die;

        $data = DB::table('catars as c')
            ->leftjoin('tahun_akademiks as ta', 'ta.id', '=', 'c.tahun_akademik_id')
            ->leftjoin('virtual_accounts as va', 'va.catar_id', '=', 'c.id')
            ->leftjoin('jadwals as j', 'j.id', '=', 'va.tahapan_id')
            ->select(
                'c.no_va',
                'j.biaya',
                'va.id as va_id',
                'va.updated_at',
                'va.kurang_bayar'
            )
            ->where('ta.status', 'Aktif')
            ->whereIn('va.status', ['0', '1', '3'])
            ->get();

            // dd($detail_va);

        foreach ($detail_va as $key => $value) {
            
            foreach ($data as $key => $item) {
                
                if($value['no_va'] == $item->no_va){

                    if($value['nominal'] == $item->biaya){

                        if(date('d-m-Y', strtotime($item->updated_at)) != date('d-m-Y', strtotime(now()))){

                            //jika jumlah bayar sama
                            DB::table('virtual_accounts as va')
                            ->where('va.id', $item->va_id)
                            ->update([
                                'status'        => '2',
                                'kurang_bayar'  => 0,
                                'updated_at'    => now(),
    
                            ]);
                        }else{

                            echo $value['no_va'].'<br>';
                            echo $value['nominal'].'<br>';
                            echo $item->updated_at.'<br>';
                        }

                    }elseif($value['nominal'] > $item->biaya){

                        if(date('d-m-Y', strtotime($item->updated_at)) != date('d-m-Y', strtotime(now()))){

                            //jika jumlah bayar lebih
                            DB::table('virtual_accounts as va')
                            ->where('va.id', $item->va_id)
                            ->update([
                                'status'        => '2',
                                'kurang_bayar'  => 0,
                                'updated_at'    => now(),
    
                            ]);
                        }else{
                            echo $value['no_va'].'<br>';
                            echo $value['nominal'].'<br>';
                            echo $item->updated_at.'<br>';
                        }


                    }elseif($value['nominal'] < $item->biaya){

                        if($item->kurang_bayar){

                            if(date('d-m-Y', strtotime($item->updated_at)) != date('d-m-Y', strtotime(now()))){
    
                                $total_kurang = $item->kurang_bayar - $value['nominal'];

                                //jika jumlah bayar kurang
                                DB::table('virtual_accounts as va')
                                ->where('va.id', $item->va_id)
                                ->update([
                                    'kurang_bayar'  => $total_kurang,
                                    'status'        => $total_kurang <= 0 ? '2' : '3',
                                    'updated_at'    => now()
        
                                ]);
                            }else{
                                echo $value['no_va'].'<br>';
                                echo $value['nominal'].'<br>';
                                echo $item->updated_at.'<br>';
                            }

                        }else{

                            if(date('d-m-Y', strtotime($item->updated_at)) != date('d-m-Y', strtotime(now()))){
    
                                //jika jumlah bayar kurang
                                DB::table('virtual_accounts as va')
                                ->where('va.id', $item->va_id)
                                ->update([
                                    'kurang_bayar'  => $item->biaya - $value['nominal'],
                                    'status'        => "3",
                                    'updated_at'    => now()
        
                                ]);
                            }else{
                                echo $value['no_va'].'<br>';
                                echo $value['nominal'].'<br>';
                                echo $item->updated_at.'<br>';
                            }
                        }


                    }

                    // echo $item->no_va.'<br>';
                }

            }
        }

    }
}
