<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Cetak Data | {{ config('app.name') }}</title>
    <style>
        body {
            font-family: "Times New Roman", Times, serif !important;
            color: black !important;
            margin: 0;
            padding: 0;
        }

        .print-doc {
            padding: 20px;
        }

        .kop-surat {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid black;
            padding-bottom: 10px;
        }

        .kop-surat h2 {
            margin: 0;
            font-size: 22px;
        }

        .kop-surat p {
            margin: 0;
            font-size: 16px;
        }

        .header {
            font-weight: bold;
            text-align: center;
            text-decoration: underline;
            margin: 25px 0;
        }

        table {
            width: 100%;
            border-spacing: 0px;
            border-collapse: collapse;
            margin: auto;
            font-size: 14px;
        }

        th,
        td {
            border: thin solid black;
            text-align: center;
            padding: 8px;
        }

        th {
            background-color: #f0f0f0;
        }

        @page {
            size: A4 portrait;
            /* Memastikan orientasi vertikal */
            margin: 20mm;
        }
    </style>
</head>

<body>
    <div class="print-doc">
        <!-- Kop Surat -->
        <div class="kop-surat">
            <h2>SDN Blimbing</h2>
            <p>Kecamatan Gudo, Kabupaten Jombang</p>
            <p>Jalan Raya Blimbing No. 123, Gudo, Jombang, Jawa Timur</p>
            <p>Telp: (0321) 123456</p>
        </div>

        <!-- Header Tabel Normalisasi Data Alternatif -->
        <h4 class="header">Perangkingan Guru Terbaik</h4>
        <div class="table-responsive px-3 pb-3 mt-3">
            <table class="table align-items-center table-hover table-bordered">
                <thead class="thead-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Lengkap</th>
                        <th>Nilai Akhir</th>
                        <th>Ranking</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $a = 1;
                    @endphp
                    @foreach ($nilaiAkhir as $i)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $i['nama_lengkap'] }} (A{{ $a++ }})</td>
                            <td>{{ $i['nilai_akhir'] }}</td>
                            @foreach ($ranking as $r)
                                @if ($r['nama_lengkap'] == $i['nama_lengkap'])
                                    <td>{{ $r['ranking'] }}</td>
                                @endif
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>
