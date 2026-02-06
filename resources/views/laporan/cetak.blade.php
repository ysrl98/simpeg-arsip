<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Data Pegawai</title>
    
    <style>
        /* Reset & Page Settings */
        @page { size: A4; margin: 1.5cm 2cm; }
        body { 
            font-family: "Times New Roman", Times, serif; 
            font-size: 12pt; 
            color: #000;
            -webkit-print-color-adjust: exact; 
        }
        
        .container { width: 100%; margin: 0 auto; }

        /* ================= KOP SURAT (FLEXBOX FIX) ================= */
        .kop-wrapper {
            display: flex;              /* Aktifkan mode berdampingan */
            align-items: center;        /* Rata tengah secara vertikal */
            justify-content: center;    /* Rata tengah secara horizontal */
            border-bottom: 5px double #000; /* Garis ganda di bawah */
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .logo-box {
            flex: 0 0 110px;            /* Area logo dikunci selebar 110px */
            text-align: left;
        }

        .logo-img {
            width: 90px;                /* Lebar gambar logo */
            height: auto;
        }

        .text-box {
            flex: 1;                    /* Area teks mengambil sisa ruang */
            text-align: center;         /* Teks rata tengah */
            font-family: Arial, Helvetica, sans-serif;
            padding-right: 20px;        /* Penyeimbang agar terlihat pas di tengah */
        }

        /* Hierarki Teks Kop */
        .kop-line-1 { font-size: 12pt; font-weight: bold; }
        .kop-line-2 { font-size: 12pt; font-weight: bold; }
        .kop-line-3 { font-size: 20pt; font-weight: bold; margin: 2px 0; }
        .kop-address { font-size: 10pt; font-style: normal; line-height: 1.3; }
        /* ========================================================== */

        /* JUDUL & ISI */
        .judul-laporan { text-align: center; font-weight: bold; text-decoration: underline; margin-bottom: 5px; font-size: 14pt; margin-top: 20px; }
        .sub-judul { text-align: center; margin-bottom: 20px; font-size: 11pt; }

        /* TABEL DATA */
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #000; padding: 6px 8px; text-align: left; vertical-align: middle; font-size: 11pt; }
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

        <div class="judul-laporan">DAFTAR NOMINATIF PEGAWAI</div>
        <div class="sub-judul">
            Filter Status: <b>{{ $filterKet['status'] }}</b> | Filter Golongan: <b>{{ $filterKet['golongan'] }}</b>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width: 5%">No</th>
                    <th style="width: 20%">NIP / NIK</th>
                    <th style="width: 30%">Nama Pegawai</th>
                    <th style="width: 10%">Gol.</th>
                    <th style="width: 20%">Jabatan</th>
                    <th style="width: 15%">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pegawai as $p) <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    
                    <td>
                        <b>{{ $p->nip }}</b><br>
                        <span style="font-size: 9pt;">NIK: {{ $p->nik ?? '-' }}</span>
                    </td>
                    <td>{{ $p->name }}</td>
                    <td class="text-center">{{ $p->golongan->kode ?? '-' }}</td>
                    <td>{{ $p->jabatan->nama_jabatan ?? '-' }}</td>
                    <td class="text-center">{{ ucfirst($p->status_pegawai) }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center" style="padding: 20px;">
                        Data tidak ditemukan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="ttd-wrapper">
            <div class="ttd-container">
                <div class="ttd-tanggal">
                    Banjarmasin, {{ date('d F Y') }} <br>
                    Kepala Sub Bagian Pembinaan
                </div>
                <div class="ttd-nama">CRISCANARCO IWAN T, A.Md</div>
                <div>NIP. 198212152009121000</div>
            </div>
        </div>
    </div>

</body>
</html>