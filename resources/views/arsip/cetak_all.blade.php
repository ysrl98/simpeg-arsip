<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekap Arsip - {{ $user->name }}</title>
    
    <style>
        @page { size: A4; margin: 1.5cm 2cm; }
        body { 
            font-family: "Times New Roman", Times, serif; 
            font-size: 12pt; 
            color: #000;
            -webkit-print-color-adjust: exact; 
        }
        
        .container { width: 100%; margin: 0 auto; }

        /* KOP SURAT */
        .kop-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            border-bottom: 5px double #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .logo-box { flex: 0 0 110px; text-align: left; }
        .logo-img { width: 90px; height: auto; }
        .text-box { flex: 1; text-align: center; padding-right: 20px; font-family: Arial, sans-serif; }
        
        .kop-line-1 { font-size: 12pt; font-weight: bold; }
        .kop-line-2 { font-size: 12pt; font-weight: bold; }
        .kop-line-3 { font-size: 20pt; font-weight: bold; margin: 2px 0; }
        .kop-address { font-size: 10pt; line-height: 1.3; }

        /* JUDUL */
        .judul-laporan { text-align: center; font-weight: bold; text-decoration: underline; margin-bottom: 5px; font-size: 14pt; margin-top: 20px; }
        .sub-judul { text-align: center; margin-bottom: 20px; font-size: 11pt; }

        /* INFO PEGAWAI */
        .info-box { margin-bottom: 15px; width: 100%; }
        .info-box td { padding: 2px; vertical-align: top; border: none; }

        /* TABEL */
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table.data th, table.data td { border: 1px solid #000; padding: 6px 8px; text-align: left; vertical-align: top; font-size: 10pt; }
        table.data th { background-color: #e0e0e0; text-align: center; font-weight: bold; }
        
        /* TANDA TANGAN */
        .ttd-wrapper { float: right; width: 300px; text-align: center; margin-top: 30px; }
        .ttd-nama { font-weight: bold; text-decoration: underline; margin-top: 70px; }
    </style>
</head>
<body onload="window.print()"> 

    <div class="container">
        
        <div class="kop-wrapper">
            <div class="logo-box">
                <img src="{{ asset('img/logo.png') }}" class="logo-img" alt="Logo">
            </div>
            <div class="text-box">
                <div class="kop-line-1">KEJAKSAAN REPUBLIK INDONESIA</div>
                <div class="kop-line-2">KEJAKSAAN TINGGI KALIMANTAN SELATAN</div>
                <div class="kop-line-3">KEJAKSAAN NEGERI BANJARMASIN</div>
                <div class="kop-address">
                    Jl. Brig Jend. Hasan Basri No.3, Rw.02, Pangeran, Kec. Banjarmasin Utara,<br>
                    Kota Banjarmasin, Kalimantan Selatan 70124
                </div>
            </div>
        </div>

        <div class="judul-laporan">REKAPITULASI ARSIP PEGAWAI</div>
        <div class="sub-judul">Tanggal Cetak: {{ date('d F Y') }}</div>

        <table class="info-box">
            <tr>
                <td style="width: 120px; font-weight: bold;">Nama Pegawai</td>
                <td>: {{ $user->name }}</td>
            </tr>
            <tr>
                <td style="font-weight: bold;">NIP</td>
                <td>: {{ $user->nip }}</td>
            </tr>
            <tr>
                <td style="font-weight: bold;">Jabatan</td>
                <td>: {{ $user->jabatan->nama_jabatan ?? '-' }}</td>
            </tr>
        </table>

        <table class="data">
            <thead>
                <tr>
                    <th style="width: 5%">No</th>
                    <th style="width: 15%">Tanggal Upload</th>
                    <th style="width: 25%">Kategori Map</th>
                    <th style="width: 30%">Judul Dokumen</th>
                    <th style="width: 25%">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $mapNames = [
                        1 => 'Surat Pengakuan',
                        2 => 'Kepangkatan',
                        3 => 'Kenaikan Gaji Berkala',
                        4 => 'Mutasi Wilayah',
                        5 => 'Hukuman & DP-3',
                        6 => 'Lain-lain'
                    ];
                @endphp

                @forelse($archives as $index => $file)
                <tr>
                    <td style="text-align: center">{{ $index + 1 }}</td>
                    <td style="text-align: center">{{ $file->created_at->format('d/m/Y') }}</td>
                    <td>
                        <b>Map {{ $file->kategori }}</b><br>
                        {{ $mapNames[$file->kategori] ?? '-' }}
                    </td>
                    <td>{{ $file->judul }}</td>
                    <td>{{ $file->keterangan ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 20px;">
                        Belum ada dokumen yang diunggah.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="ttd-wrapper">
            <div>Banjarmasin, {{ date('d F Y') }}</div>
            <div>Pegawai Yang Bersangkutan,</div>
            <div class="ttd-nama">{{ $user->name }}</div>
            <div>NIP. {{ $user->nip }}</div>
        </div>
    </div>

</body>
</html>