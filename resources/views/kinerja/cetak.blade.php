<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Kinerja - {{ $namaBulan }} {{ $tahun }}</title>
    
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
        .sub-judul { text-align: center; margin-bottom: 20px; font-size: 12pt; text-transform: uppercase; }

        /* DATA DIRI */
        .info-table { width: 100%; margin-bottom: 20px; }
        .info-table td { padding: 2px 0; vertical-align: top; border: none; }
        .label { width: 150px; font-weight: bold; }
        .sep { width: 10px; }

        /* TABEL DATA */
        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .data-table th, .data-table td { border: 1px solid #000; padding: 6px 8px; text-align: left; vertical-align: top; font-size: 11pt; }
        .data-table th { background-color: #e0e0e0; text-align: center; font-weight: bold; }
        
        /* TANDA TANGAN (KIRI & KANAN) */
        .ttd-wrapper { 
            display: flex; 
            justify-content: space-between; 
            margin-top: 50px; 
            page-break-inside: avoid;
        }
        .ttd-box { width: 300px; text-align: center; }
        .ttd-tanggal { margin-bottom: 80px; } 
        .ttd-nama { font-weight: bold; text-decoration: underline; margin-bottom: 2px;}

        .text-center { text-align: center; }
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

        <div class="judul-laporan">LAPORAN KINERJA HARIAN PEGAWAI</div>
        <div class="sub-judul">PERIODE: {{ strtoupper($namaBulan) }} {{ $tahun }}</div>

        <table class="info-table">
            <tr>
                <td class="label">Nama Pegawai</td><td class="sep">:</td>
                <td>{{ $user->name }}</td>
            </tr>
            <tr>
                <td class="label">NIP</td><td class="sep">:</td>
                <td>{{ $user->nip }}</td>
            </tr>
            <tr>
                <td class="label">Pangkat/Gol.</td><td class="sep">:</td>
                <td>{{ $user->golongan->nama_pangkat ?? '-' }} ({{ $user->golongan->kode ?? '-' }})</td>
            </tr>
            <tr>
                <td class="label">Jabatan</td><td class="sep">:</td>
                <td>{{ $user->jabatan->nama_jabatan ?? '-' }}</td>
            </tr>
        </table>

        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 5%">No</th>
                    <th style="width: 15%">Tanggal</th>
                    <th style="width: 45%">Uraian Kegiatan</th>
                    <th style="width: 20%">Hasil / Output</th>
                    <th style="width: 15%">Paraf</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kinerja as $index => $k)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ $k->tanggal->format('d/m/Y') }}</td>
                    <td>{{ $k->kegiatan }}</td>
                    <td>{{ $k->hasil }}</td>
                    <td class="text-center">
                        @if($k->status == 'disetujui')
                            <span style="font-size: 16pt;">&#10003;</span> @else
                            -
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center" style="padding: 20px;">
                        Tidak ada laporan kinerja pada periode ini.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="ttd-wrapper">
            <div class="ttd-box">
                <div class="ttd-tanggal">
                    Mengetahui,<br>
                    Atasan Langsung
                </div>
                <div class="ttd-nama">( ............................................ )</div>
                <div>NIP. ............................................</div>
            </div>

            <div class="ttd-box">
                <div class="ttd-tanggal">
                    Banjarmasin, {{ date('t', mktime(0,0,0,$bulan, 1, $tahun)) }} {{ $namaBulan }} {{ $tahun }} <br>
                    Pegawai Yang Bersangkutan,
                </div>
                <div class="ttd-nama">{{ $user->name }}</div>
                <div>NIP. {{ $user->nip }}</div>
            </div>
        </div>
    </div>

</body>
</html>