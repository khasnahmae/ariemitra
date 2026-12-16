<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>BUKTI SEWA - {{ $booking->no_invoice }}</title>
    <style>
        body {
            font-family: 'Times New Roman', serif;
            margin: 30px;
            color: #000;
            position: relative;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 5px;
            margin-bottom: 15px;
        }

        .logo-title {
            font-size: 20px;
            font-weight: bold;
            color: #1A2171;
            text-transform: uppercase;
        }

        .sub-header {
            font-size: 13px;
            margin-top: -3px;
        }

        .title {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            text-decoration: underline;
            margin: 15px 0;
        }

        table.content {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        table.content td {
            padding: 5px 0;
            vertical-align: top;
        }

        .riwayat-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 13px;
        }

        .riwayat-table th,
        .riwayat-table td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }

        .footer-table {
            width: 100%;
            margin-top: 40px;
            text-align: center;
            font-size: 13px;
            border-collapse: collapse;
        }

        .footer-table td {
            vertical-align: top;
        }

        /* AREA TANDA TANGAN & STEMPEL PETUGAS */
        .ttd-wrapper {
            position: relative;
            height: 85px;
            width: 220px;
            margin: 5px auto;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .svg-ttd {
            width: 190px;
            height: 85px;
            position: relative;
            z-index: 2;
            transform: rotate(-3deg);
        }

        .stamp-company {
            position: absolute;
            left: 10px;
            top: 5px;
            width: 78px;
            height: 78px;
            border: 2.5px double rgba(26, 33, 113, 0.55);
            border-radius: 50%;
            color: rgba(26, 33, 113, 0.6);
            font-family: Arial, sans-serif;
            font-size: 8px;
            font-weight: bold;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            transform: rotate(-12deg);
            pointer-events: none;
            z-index: 1;
            line-height: 1.15;
            padding: 4px;
            box-sizing: border-box;
        }

        .stamp-company span.brand-stamp {
            font-size: 9px;
            border-top: 1px solid rgba(26, 33, 113, 0.5);
            border-bottom: 1px solid rgba(26, 33, 113, 0.5);
            padding: 2px 0;
            margin: 2px 0;
            width: 90%;
        }

        /* STYLES UNTUK STEMPEL LUNAS */
        .stamp-lunas {
            position: absolute;
            top: 45%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-15deg);
            color: rgba(220, 53, 69, 0.45);
            border: 5px double rgba(220, 53, 69, 0.45);
            font-size: 42px;
            font-weight: bold;
            font-family: 'Courier New', Courier, monospace;
            text-transform: uppercase;
            padding: 8px 25px;
            letter-spacing: 12px;
            border-radius: 12px;
            pointer-events: none;
            z-index: 9999;
            user-select: none;
            white-space: nowrap;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body onload="window.print()">

    <div class="no-print" style="margin-bottom: 20px;">
        <button onclick="window.print()">Cetak Dokumen</button>
    </div>

    <!-- STEMPEL WATERMARK LUNAS (Tampil Hanya Jika Status Lunas atau Sisa Bayar <= 0) -->
    @if (strtolower($booking->status) == 'lunas' || $booking->sisa_pembayaran <= 0)
        <div class="stamp-lunas">LUNAS</div>
    @endif

    <div class="header">
        <div style="font-size: 13px; font-weight: bold;">BIRO PERJALANAN TOUR & TRAVEL</div>
        <div class="logo-title">ARIE MITRA SEJATI</div>
        <div class="sub-header">Jl. Perintis Kemerdekaan No. 20 Taman - Pemalang (Depan Texmaco)</div>
        <div class="sub-header">HP. 0823 2400 8886 Fax. (0284) 5859370</div>
    </div>

    <div class="title">BUKTI SEWA KENDARAAN / PAKET WISATA</div>

    <table class="content">
        <tr>
            <td width="25%">Kepada Yth.</td>
            <td width="2%">:</td>
            <td width="43%"><strong>{{ $booking->nama_pemesan }}</strong></td>
            <td width="10%">No. Inv</td>
            <td width="20%">: {{ $booking->no_invoice }}</td>
        </tr>
        <tr>
            <td>Alamat Penjemputan</td>
            <td>:</td>
            <td>{{ $booking->alamat_penjemputan }}</td>
            <td>Telp</td>
            <td>: {{ $booking->telepon_pemesan }}</td>
        </tr>
        <tr>
            <td>Guna Membayar</td>
            <td>:</td>
            <td colspan="3">Pemesanan Paket Wisata {{ $booking->tujuan_wisata }}</td>
        </tr>
        <tr>
            <td>Hari / Tgl Keberangkatan</td>
            <td>:</td>
            <td colspan="3">{{ \Carbon\Carbon::parse($booking->tanggal_keberangkatan)->isoFormat('dddd, D MMMM Y') }}
            </td>
        </tr>
    </table>

    <div style="font-weight: bold; margin-top: 15px;">Riwayat Pembayaran:</div>
    <table class="riwayat-table">
        <thead>
            <tr style="background-color: #f0f0f0;">
                <th>Keterangan</th>
                <th>Metode Pembayaran</th>
                <th>Jumlah Masuk</th>
            </tr>
        </thead>
        <tbody>
            @if ($booking->dp_1 > 0)
                <tr>
                    <td>Pembayaran I / Uang Muka</td>
                    <td>{{ strtoupper($booking->metode_dp_1 ?? ($booking->metode_pembayaran ?? 'TUNAI')) }}</td>
                    <td>Rp {{ number_format($booking->dp_1, 0, ',', '.') }}</td>
                </tr>
            @endif

            @if ($booking->dp_2 > 0 && in_array($booking->status, ['lunas', 'booked']))
                <tr>
                    <td>Pembayaran Pelunasan / DP II</td>
                    <td>{{ strtoupper($booking->metode_dp_2 ?? ($booking->metode_pembayaran ?? 'TRANSFER')) }}</td>
                    <td>Rp {{ number_format($booking->dp_2, 0, ',', '.') }}</td>
                </tr>
            @endif
        </tbody>
    </table>

    <table class="content" style="margin-top: 15px;">
        <tr>
            <td width="30%">Total Biaya Sewa</td>
            <td width="2%">:</td>
            <td><strong>Rp {{ number_format($booking->biaya_sewa, 0, ',', '.') }}</strong></td>
        </tr>
        <tr>
            <td>Total Sudah Dibayar</td>
            <td>:</td>
            <td style="color: green;"><strong>Rp
                    {{ number_format($booking->dp_1 + $booking->dp_2, 0, ',', '.') }}</strong></td>
        </tr>

        @if (strtolower($booking->status) != 'lunas' && $booking->sisa_pembayaran > 0)
            <tr>
                <td>Sisa Pembayaran Tagihan</td>
                <td>:</td>
                <td style="color: red;"><strong>Rp {{ number_format($booking->sisa_pembayaran, 0, ',', '.') }}</strong>
                </td>
            </tr>
        @endif

        <tr>
            <td>Status Transaksi</td>
            <td>:</td>
            <td><strong>{{ strtoupper($booking->status) }}</strong></td>
        </tr>
    </table>

    <table class="footer-table">
        <tr>
            <td width="50%">
                <br>
                Penyewa / Client
            </td>
            <td width="50%">
                Pemalang, {{ \Carbon\Carbon::now()->isoFormat('D MMMM Y') }}<br>
                BIRO PERJALANAN<br>
                <strong>ARIE MITRA SEJATI</strong>
            </td>
        </tr>
        <tr>
            <td>
                <!-- Ruang kosong untuk TTD Penyewa -->
                <div class="ttd-wrapper"></div>
                <div>( {{ $booking->nama_pemesan }} )</div>
            </td>
            <td>
                <!-- Tanda Tangan SVG & Stempel Resmi Admin / Petugas -->
                <div class="ttd-wrapper">
                    <div class="stamp-company">
                        <span>TOUR &amp; TRAVEL</span>
                        <span class="brand-stamp">ARIE MITRA<br>SEJATI</span>
                        <span>PEMALANG</span>
                    </div>
                    <svg class="svg-ttd" viewBox="0 0 260 110" xmlns="http://www.w3.org/2000/svg">
                        <!-- Goresan utama kaligrafi tanda tangan -->
                        <path
                            d="M46,64 C32,58 28,36 48,25 C68,14 96,15 92,31 C88,45 55,66 36,88 C30,94 42,84 62,62 C78,45 94,26 102,22 C106,20 92,55 95,62 C98,68 112,48 119,49 C124,50 118,62 124,62 C131,62 141,47 147,48 C152,49 146,60 153,60 C161,60 172,46 179,48 C184,49 178,59 186,59 C195,59 208,49 224,48"
                            fill="none" stroke="#141E61" stroke-width="2.3" stroke-linecap="round"
                            stroke-linejoin="round" />
                        <!-- Tarikan garis bawah menyilang (flourish) khas tanda tangan -->
                        <path d="M68,78 C105,71 162,67 215,69 C185,73 142,79 118,86" fill="none" stroke="#141E61"
                            stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
                        <!-- Titik/aksen ujung pena -->
                        <circle cx="151" cy="39" r="1.4" fill="#141E61" />
                    </svg>
                </div>
                <div>( <strong>{{ auth()->user()->name ?? 'Petugas' }}</strong> )</div>
            </td>
        </tr>
    </table>
</body>

</html>
