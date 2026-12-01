<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Kartu Peserta</title>
    {{--
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    --}}
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #172b4b;
        }

        .table-wrapper > tbody > tr:first-child,
        .table-wrapper > tr:first-child {
            background-color: #edf2ff;
        }

        .page_break {
            page-break-before: always;
        }

        .table-wrapper th,
        .table-wrapper td {
            border: 1px solid #8194b5;
            padding: 8px;
        }

        .second-table td {
            border: 1px solid white;
        }

        .table-wrapper {
            width: 100%;
            border-collapse: collapse;
        }

        ul {
            list-style: none;
            padding-left: 0;
        }
    </style>
</head>

<body>
    <div class="">
        <table class="table-wrapper">
            <tr>
                <td style="vertical-align: middle;">
                    {{-- <div style="margin-right: 10px; width: 50px; height: 50px; background: black;">

                    </div> --}}
                    <img src="logo_kemenhub.png" style="width: 100px;" alt="">
                </td>
                <td colspan="3">
                    <?php
                    $tahun_sekarang = date('Y'); // Misal: 2025
                    $tahun_ajaran = $tahun_sekarang . '/' . ($tahun_sekarang + 1);
                    ?>
                    KEMENTERIAN PERHUBUNGAN REPUBLIK INDONESIA
                    BADAN PENGEMBANGAN SUMBER DAYA MANUSIA PERHUBUNGAN
                    SELEKSI PENERIMAAN CALON TARUNA/TARUNI JALUR NON REGULER (MANDIRI)
                    TAHUN AKADEMIK <?= $tahun_ajaran ?>
                </td>
            </tr>
            <tr>
                <td style="vertical-align: middle;" colspan="2">
                    <div
                        @if ($data->foto) style="
                            background-image: url('{{ public_path('foto/' . $data->foto) }}');
                            background-size: cover;
                            background-position: center;
                            text-align: center;
                            margin-left: auto;
                            margin-right: auto;
                            width: 160px;
                            height: 180px;
                            border: 1px solid black;
                        "
                    @else
                        style="
                            text-align: center;
                            margin-left: auto;
                            margin-right: auto;
                            width: 80px;
                            height: 100px;
                            border: 1px solid black;
                        " @endif>
                        @if (!$data->foto)
                            <br> PAS <br> POTO
                        @endif
                    </div>
                </td>
                <td colspan="2">
                    <div>
                        <div style="float: left;"></div>
                        <div style="float: right; width: 150px; border: 1px solid black">
                            UNTUK PESERTA
                        </div>
                    </div>
                    <br>
                    <br>
                    <table class="second-table" style="border-collapse: collapse;">
                        <tr>
                            <td style="vertical-align: top;">No. Formulir</td>
                            <td>:</td>
                            <td>{{ @$data->no_pendaftaran }}</td>
                        </tr>
                        <tr>
                            <td style="vertical-align: top;">No. KTP/NIK</td>
                            <td>:</td>
                            <td>{{ @$data->nik }}</td>
                        </tr>
                        <tr>
                            <td style="vertical-align: top;">Nama Peserta</td>
                            <td>:</td>
                            <td>{{ @$data->name }}</td>
                        </tr>
                        <tr>
                            <td style="vertical-align: top;">Jenis Kelamin</td>
                            <td>:</td>
                            <td>{{ @$data->jenis_kelamin }}</td>
                        </tr>
                        <tr>
                            <td style="vertical-align: top;">Sekolah Tujuan</td>
                            <td>:</td>
                            <td>Politeknik Penerbangan Palembang</td>
                        </tr>
                        <tr>
                            <td style="vertical-align: top;">Program Studi Tujuan</td>
                            <td>:</td>
                            <td>{{ @$data->nama_prodi }}</td>
                        </tr>
                        <tr>
                            <td style="vertical-align: top;">Jalur</td>
                            <td>:</td>
                            <td>Mandiri</td>
                        </tr>
                        <tr>
                            <td style="vertical-align: top;">Lokasi Ujian</td>
                            <td>:</td>
                            <td>Politeknik Penerbangan Palembang</td>
                        </tr>
                    </table>
                </td>

            </tr>
        </table>
        * Detail jadwal tes pesera dapat di akses di Website https://poltekbangplg.ac.id
    </div>
    <div class="page_break">
        <table class="table-wrapper">
            <tr>
                <td style="vertical-align: middle;">
                    {{-- <div style="margin-right: 10px; width: 50px; height: 50px; background: black;">

                    </div> --}}
                    <img src="logo_kemenhub.png" style="width: 100px;" alt="">
                </td>
                <td colspan="3">
                    KEMENTERIAN PERHUBUNGAN REPUBLIK INDONESIA
                    BADAN PENGEMBANGAN SUMBER DAYA MANUSIA PERHUBUNGAN
                    SELEKSI PENERIMAAN CALON TARUNA/TARUNI JALUR NON REGULER (MANDIRI)
                    TAHUN AKADEMIK <?= $tahun_ajaran ?>
                </td>
            </tr>
            <tr>
                <td style="vertical-align: middle;" colspan="2">
                    <div
                        @if ($data->foto) style="
                            background-image: url('{{ public_path('foto/' . $data->foto) }}');
                            background-size: cover;
                            background-position: center;
                            text-align: center;
                            margin-left: auto;
                            margin-right: auto;
                            width: 160px;
                            height: 180px;
                            border: 1px solid black;
                        "
                    @else
                        style="
                            text-align: center;
                            margin-left: auto;
                            margin-right: auto;
                            width: 80px;
                            height: 100px;
                            border: 1px solid black;
                        " @endif>
                        @if (!$data->foto)
                            <br> PAS <br> POTO
                        @endif
                    </div>
                </td>

                <td colspan="2">
                    <div>
                        <div style="float: left;"></div>
                        <div style="float: right; width: 150px; border: 1px solid black">
                            UNTUK PANITIA
                        </div>
                    </div>
                    <br>
                    <br>
                    <table class="second-table" style="border-collapse: collapse;">
                        <tr>
                            <td style="vertical-align: top;">No. Formulir</td>
                            <td>:</td>
                            <td>{{ @$data->no_pendaftaran }}</td>
                        </tr>
                        <tr>
                            <td style="vertical-align: top;">No. KTP/NIK</td>
                            <td>:</td>
                            <td>{{ @$data->nik }}</td>
                        </tr>
                        <tr>
                            <td style="vertical-align: top;">Nama Peserta</td>
                            <td>:</td>
                            <td>{{ @$data->name }}</td>
                        </tr>
                        <tr>
                            <td style="vertical-align: top;">Jenis Kelamin</td>
                            <td>:</td>
                            <td>{{ @$data->jenis_kelamin }}</td>
                        </tr>
                        <tr>
                            <td style="vertical-align: top;">Sekolah Tujuan</td>
                            <td>:</td>
                            <td>Politeknik Penerbangan Palembang</td>
                        </tr>
                        <tr>
                            <td style="vertical-align: top;">Program Studi Tujuan</td>
                            <td>:</td>
                            <td>{{ @$data->nama_prodi }}</td>
                        </tr>
                        <tr>
                            <td style="vertical-align: top;">Jalur</td>
                            <td>:</td>
                            <td>Mandiri</td>
                        </tr>
                        <tr>
                            <td style="vertical-align: top;">Lokasi Ujian</td>
                            <td>:</td>
                            <td>Politeknik Penerbangan Palembang</td>
                        </tr>
                    </table>
                </td>

            </tr>
        </table>
        * Detail jadwal tes pesera dapat di akses di Website https://poltekbangplg.ac.id
    </div>
</body>

</html>
