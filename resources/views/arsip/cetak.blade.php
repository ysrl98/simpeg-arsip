<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Arsip - {{ $mapName }}</title>
    
    <style>
        /* Pengaturan Kertas A4 */
        @page { size: A4; margin: 1.5cm 2cm; }
        body { 
            font-family: "Times New Roman", Times, serif; 
            font-size: 12pt; 
            color: #000;
            -webkit-print-color-adjust: exact; 
        }
        
        .container { width: 100%; margin: 0 auto; }

        /* KOP SURAT (Konsisten dengan Laporan Pegawai) */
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

        /* TABEL */
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #000; padding: 6px 8px; text-align: left; vertical-align: top; font-size: 11pt; }
        th { background-color: #e0e0e0; text-align: center; font-weight: bold; }
        
        /* TANDA TANGAN */
        .ttd-wrapper { width: 100%; overflow: hidden; margin-top: 30px; }
        .ttd-container { float: right; width: 300px; text-align: center; }
        .ttd-tanggal { margin-bottom: 80px; } 
        .ttd-nama { font-weight: bold; text-decoration: underline; }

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
                    Kota Banjarmasin, Kalimantan Selatan 70124<br>
                    Telp. (0511)-3300402 www.kejari-banjarmasin.go.id
                </div>
            </div>
        </div>

        <div class="judul-laporan">DAFTAR ARSIP DOKUMEN</div>
        <div class="sub-judul">
            Kategori: <b>{{ $mapName }}</b> <br>
            Dicetak oleh: {{ Auth::user()->name }} ({{ Auth::user()->role == 'admin' ? 'Administrator' : 'Pegawai' }})
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width: 5%">No</th>
                    <th style="width: 15%">Tanggal Upload</th>
                    <th style="width: 25%">Identitas Pegawai</th>
                    <th style="width: 30%">Judul Dokumen / Nomor Surat</th>
                    <th style="width: 25%">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($archives as $index => $file)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ $file->created_at->format('d/m/Y') }}</td>
                    <td>
                        <b>{{ $file->user->name }}</b><br>
                        NIP: {{ $file->user->nip }}
                    </td>
                    <td>{{ $file->judul }}</td>
                    <td>{{ $file->keterangan ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center" style="padding: 20px;">
                        Tidak ada dokumen arsip pada kategori ini.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="ttd-wrapper">
            <div class="ttd-container">
                <div class="ttd-tanggal">
                    Banjarmasin, {{ date('d F Y') }} <br>
                    Mengetahui,<br>
                    Kepala Sub Bagian Pembinaan
                </div>
                <div class="ttd-nama">( ............................................ )</div>
                <div>NIP. ............................................</div>
            </div>
        </div>
    </div>

</body>
</html>