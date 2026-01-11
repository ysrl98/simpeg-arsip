<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekap {{ $mapName }}</title>
    <style>
        @page { size: A4 landscape; margin: 1.5cm; } /* Landscape agar muat banyak */
        body { font-family: "Times New Roman", Times, serif; font-size: 11pt; }
        .container { width: 100%; margin: 0 auto; }
        
        /* KOP SURAT */
        .kop-wrapper { display: flex; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 20px; }
        .logo-box { flex: 0 0 100px; }
        .logo-img { width: 80px; }
        .text-box { flex: 1; text-align: center; }
        .kop-1 { font-size: 14pt; font-weight: bold; }
        .kop-2 { font-size: 16pt; font-weight: bold; }
        .kop-addr { font-size: 10pt; }

        /* JUDUL */
        .judul { text-align: center; font-weight: bold; text-decoration: underline; margin-bottom: 5px; font-size: 14pt; }
        .sub-judul { text-align: center; margin-bottom: 20px; }

        /* TABEL */
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #000; padding: 5px 8px; vertical-align: top; }
        th { background-color: #f0f0f0; text-align: center; }
        
        .status-ada { color: green; font-weight: bold; }
        .status-kosong { color: red; font-style: italic; }
    </style>
</head>
<body onload="window.print()">

    <div class="container">
        <div class="kop-wrapper">
            <div class="logo-box">
                <img src="{{ asset('img/logo.png') }}" class="logo-img" alt="Logo">
            </div>
            <div class="text-box">
                <div class="kop-1">KEJAKSAAN NEGERI BANJARMASIN</div>
                <div class="kop-2">REKAPITULASI ARSIP DIGITAL</div>
                <div class="kop-addr">Jl. Brig Jend. Hasan Basri No.3, Banjarmasin</div>
            </div>
        </div>

        <div class="judul">LAPORAN DOKUMEN: {{ strtoupper($mapName) }}</div>
        <div class="sub-judul">Tanggal Cetak: {{ date('d F Y') }}</div>

        <table>
            <thead>
                <tr>
                    <th style="width: 5%">No</th>
                    <th style="width: 25%">Nama Pegawai / NIP</th>
                    <th style="width: 35%">Judul Dokumen ({{ $mapName }})</th>
                    <th style="width: 15%">Tanggal Upload</th>
                    <th style="width: 20%">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $index => $pegawai)
                    @php
                        // Cek apakah pegawai ini punya arsip di kategori ini
                        $docs = $pegawai->archives;
                        $rowCount = $docs->count() > 0 ? $docs->count() : 1;
                    @endphp

                    @if($docs->count() > 0)
                        {{-- Jika ada dokumen, loop dokumennya --}}
                        @foreach($docs as $key => $doc)
                        <tr>
                            {{-- Kolom Nama & No hanya muncul di baris pertama --}}
                            @if($key == 0)
                                <td rowspan="{{ $rowCount }}" style="text-align: center">{{ $index + 1 }}</td>
                                <td rowspan="{{ $rowCount }}">
                                    <b>{{ $pegawai->name }}</b><br>
                                    NIP. {{ $pegawai->nip }}
                                </td>
                            @endif
                            
                            <td>{{ $doc->judul }}</td>
                            <td style="text-align: center">{{ $doc->created_at->format('d/m/Y') }}</td>
                            <td>{{ $doc->keterangan ?? '-' }}</td>
                        </tr>
                        @endforeach
                    @else
                        {{-- Jika TIDAK ADA dokumen (Kosong) --}}
                        <tr>
                            <td style="text-align: center">{{ $index + 1 }}</td>
                            <td>
                                <b>{{ $pegawai->name }}</b><br>
                                NIP. {{ $pegawai->nip }}
                            </td>
                            <td class="status-kosong" colspan="3" style="text-align: center; background-color: #fff0f0;">
                                -- Belum ada dokumen di Map ini --
                            </td>
                        </tr>
                    @endif
                @endforeach
            </tbody>
        </table>
        
        <div style="float: right; text-align: center; margin-top: 20px;">
            Mengetahui,<br>
            Kepala Sub Bagian Pembinaan<br><br><br><br>
            <b>CRISCANARCO IWAN T, A.Md</b><br>
            NIP. 198212152009121000
        </div>
    </div>

</body>
</html>