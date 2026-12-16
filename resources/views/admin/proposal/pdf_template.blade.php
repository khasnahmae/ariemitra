<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Katalog Paket Wisata - Arie Mitra Tour & Travel</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 12mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
            padding: 0;
            color: #111;
            font-size: 11px;
        }

        .page-wrapper {
            border: 4px double #1a2a4a;
            padding: 6px;
            page-break-after: always;
            position: relative;
        }

        .page-wrapper:last-child {
            page-break-after: auto;
        }

        .inner-border {
            border: 1.5px solid #1a2a4a;
            padding: 12px 16px;
            min-height: 256mm;
            position: relative;
        }

        /* KOP SURAT */
        .kop-table {
            width: 100%;
            border-bottom: 2.5px solid #0077b6;
            padding-bottom: 6px;
            margin-bottom: 12px;
        }

        .kop-table td {
            vertical-align: middle;
        }

        .logo-cell {
            width: 75px;
            text-align: center;
        }

        .logo-cell img {
            width: 68px;
            height: auto;
        }

        .kop-center {
            text-align: center;
            padding: 0 6px;
        }

        .kop-title-top {
            font-size: 13px;
            font-weight: bold;
            color: #0077b6;
            letter-spacing: 0.5px;
            margin: 0;
        }

        .kop-brand {
            font-family: Georgia, "Times New Roman", serif;
            font-size: 20px;
            font-weight: bold;
            font-style: italic;
            color: #d9534f;
            margin: 2px 0;
        }

        .kop-address {
            font-size: 9.5px;
            font-weight: bold;
            font-style: italic;
            color: #005f99;
            margin: 2px 0;
        }

        .kop-contact {
            font-size: 9.5px;
            font-weight: bold;
            color: #111;
            margin-top: 3px;
        }

        .kop-contact span {
            color: #005f99;
        }

        /* JUDUL KATEGORI PAKET */
        .kategori-header {
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
            margin: 10px 0 14px 0;
            letter-spacing: 0.5px;
        }

        .kategori-header .tujuan {
            text-decoration: underline;
        }

        /* KOTAK SUB PAKET (1A, 1B) */
        .subpaket-box {
            border: 1.5px solid #222;
            padding: 10px 14px;
            margin-bottom: 14px;
        }

        .subpaket-table {
            width: 100%;
            border-collapse: collapse;
        }

        .subpaket-table td {
            vertical-align: top;
        }

        .col-left {
            width: 58%;
            padding-right: 12px;
        }

        .col-right {
            width: 42%;
            padding-left: 8px;
        }

        .subpaket-title {
            font-size: 13px;
            font-weight: bold;
            text-align: center;
            margin: 0 0 6px 0;
            text-transform: uppercase;
        }

        .section-badge {
            display: inline-block;
            border: 1px solid #222;
            padding: 2px 10px;
            font-weight: bold;
            font-size: 10.5px;
            margin-bottom: 6px;
            text-transform: uppercase;
        }

        .item-list {
            margin: 0 0 12px 0;
            padding-left: 18px;
            font-size: 11px;
            line-height: 1.45;
        }

        .harga-box {
            font-size: 13px;
            font-weight: bold;
            margin-top: 8px;
        }

        .harga-label {
            text-decoration: underline;
        }

        /* CATATAN KAKI (NB) */
        .nb-footer {
            position: absolute;
            bottom: 16px;
            left: 24px;
            right: 24px;
            font-size: 10.5px;
            font-weight: bold;
        }

        .nb-table td {
            vertical-align: top;
        }
    </style>
</head>

<body>
    @foreach ($pages as $page)
        @php
            $kategori = $page['kategori'];
        @endphp
        <div class="page-wrapper">
            <div class="inner-border">
                {{-- KOP SURAT --}}
                <table class="kop-table">
                    <tr>
                        <td class="logo-cell">
                            @if (file_exists(public_path('assets/img/logo-amt.png')))
                                <img src="{{ public_path('assets/img/logo-amt.png') }}" alt="Logo AMT">
                            @endif
                        </td>
                        <td class="kop-center">
                            <p class="kop-title-top">BIRO PERJALANAN TOUR &amp; TRAVEL</p>
                            <p class="kop-brand">Arie Mitra Sejati</p>
                            <p class="kop-address">Jl. Perintis Kemerdekaan No.20 Taman - Pemalang (Depan Texmaco)</p>
                            <p class="kop-contact">
                                HP./WA 0877 2208 2751 &nbsp;&nbsp;
                                <span>Email : selfianamiftahuljanah@gmail.com</span>
                            </p>
                        </td>
                        <td class="logo-cell">
                            @if (file_exists(public_path('assets/img/logo-pemalang.png')))
                                <img src="{{ public_path('assets/img/logo-pemalang.png') }}" alt="Logo">
                            @endif
                        </td>
                    </tr>
                </table>

                {{-- JUDUL KATEGORI PAKET --}}
                <div class="kategori-header">
                    PAKET {{ $kategori->nomor_paket ?? '-' }} :
                    <span class="tujuan">{{ strtoupper($kategori->nama_paket ?? '') }}</span>
                </div>

                {{-- DAFTAR SUB PAKET (MAKSIMAL 2 PER HALAMAN: 1A, 1B) --}}
                @foreach ($page['items'] as $proposal)
                    @php
                        // Susun daftar fasilitas termasuk info seat armada
                        $armadaRel = $proposal->proposalArmada->first();
                        $kapasitasSeat = $armadaRel && $armadaRel->armada ? $armadaRel->armada->kapasitas : null;

                        $rawFasilitas = array_filter(array_map('trim', explode("\n", $proposal->fasilitas ?? '')));
                        $fasilitasList = [];

                        foreach ($rawFasilitas as $fas) {
                            $fasilitasList[] = $fas;
                            if (stripos($fas, 'Bus Pariwisata') !== false && $kapasitasSeat) {
                                $fasilitasList[] = 'Set 2-2 isi ' . $kapasitasSeat;
                            }
                        }
                    @endphp

                    <div class="subpaket-box">
                        <table class="subpaket-table">
                            <tr>
                                {{-- KOLOM KIRI: JUDUL SUB PAKET, OBYEK WISATA, HARGA --}}
                                <td class="col-left">
                                    <div class="subpaket-title">PAKET {{ strtoupper($proposal->nama_sub_paket) }}</div>
                                    <div style="text-align: center;">
                                        <span class="section-badge">OBYEK WISATA :</span>
                                    </div>

                                    <ol class="item-list">
                                        @foreach ($proposal->proposalDestinasi as $pDest)
                                            <li>{{ $pDest->destinasi->nama_destinasi ?? '-' }}</li>
                                        @endforeach
                                    </ol>

                                    <div class="harga-box">
                                        <span class="harga-label">HARGA</span> :
                                        Rp.{{ number_format($proposal->harga_akhir_per_pax, 0, ',', '.') }}
                                    </div>
                                </td>

                                {{-- KOLOM KANAN: FASILITAS --}}
                                <td class="col-right">
                                    <div style="height: 21px;"></div>
                                    <div style="text-align: center;">
                                        <span class="section-badge">FASILITAS :</span>
                                    </div>

                                    <ol class="item-list">
                                        @foreach ($fasilitasList as $fasItem)
                                            <li>{{ $fasItem }}</li>
                                        @endforeach
                                    </ol>
                                </td>
                            </tr>
                        </table>
                    </div>
                @endforeach

                {{-- CATATAN KAKI NB --}}
                <div class="nb-footer">
                    <table class="nb-table">
                        <tr>
                            <td style="width: 35px;">NB</td>
                            <td style="width: 12px;">:</td>
                            <td>
                                Apabila ada kenaikan BBM / Tiket Obyek,<br>
                                kita musyawarahkan secara mufakat
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    @endforeach
</body>

</html>
