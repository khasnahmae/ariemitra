<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Kinerja & Keuangan ({{ $startDate }} s.d. {{ $endDate }})</title>
    <style>
        body {
            font-family: 'Times New Roman', serif;
            margin: 25px 35px;
            color: #000;
            font-size: 12px;
            line-height: 1.4;
        }

        .header {
            text-align: center;
            border-bottom: 3px double #000;
            padding-bottom: 8px;
            margin-bottom: 16px;
        }

        .logo-title {
            font-size: 20px;
            font-weight: bold;
            color: #1A2171;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .sub-header {
            font-size: 12px;
        }

        .doc-title {
            text-align: center;
            margin-bottom: 16px;
        }

        .doc-title h2 {
            font-size: 15px;
            margin: 0 0 4px 0;
            text-transform: uppercase;
            text-decoration: underline;
        }

        .doc-title p {
            margin: 0;
            font-size: 12px;
        }

        .kpi-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }

        .kpi-table td {
            width: 25%;
            border: 1px solid #000;
            padding: 8px 10px;
            vertical-align: top;
        }

        .kpi-label {
            font-size: 10px;
            text-transform: uppercase;
            color: #333;
            font-weight: bold;
        }

        .kpi-value {
            font-size: 14px;
            font-weight: bold;
            margin-top: 4px;
        }

        .section-title {
            font-size: 13px;
            font-weight: bold;
            margin: 14px 0 6px 0;
            text-transform: uppercase;
        }

        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
            font-size: 11px;
        }

        table.data-table th,
        table.data-table td {
            border: 1px solid #000;
            padding: 5px 7px;
            vertical-align: top;
        }

        table.data-table th {
            background-color: #efefef;
            font-weight: bold;
            text-align: left;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .fw-bold {
            font-weight: bold;
        }

        .footer-ttd {
            width: 100%;
            margin-top: 30px;
            border-collapse: collapse;
        }

        .footer-ttd td {
            width: 50%;
            text-align: center;
            vertical-align: top;
        }

        .no-print {
            margin-bottom: 15px;
            text-align: right;
        }

        .btn-print {
            padding: 7px 14px;
            background: #1A2171;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
        }

        @media print {
            .no-print {
                display: none;
            }

            @page {
                size: A4 landscape;
                margin: 12mm;
            }
        }
    </style>
</head>

<body onload="window.print()">

    <div class="no-print">
        <button class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <!-- KOP SURAT -->
    <div class="header">
        <div style="font-size: 12px; font-weight: bold;">BIRO PERJALANAN TOUR &amp; TRAVEL</div>
        <div class="logo-title">ARIE MITRA SEJATI</div>
        <div class="sub-header">Jl. Perintis Kemerdekaan No. 20 Taman - Pemalang (Depan Texmaco)</div>
        <div class="sub-header">HP. 0823 2400 8886 | Fax. (0284) 5859370</div>
    </div>

    <!-- JUDUL & PERIODE LAPORAN -->
    <div class="doc-title">
        <h2>Laporan Kinerja Bisnis &amp; Keuangan</h2>
        <p>
            Periode Keberangkatan:
            <strong>{{ \Carbon\Carbon::parse($startDate)->isoFormat('D MMMM Y') }}</strong> s.d.
            <strong>{{ \Carbon\Carbon::parse($endDate)->isoFormat('D MMMM Y') }}</strong>
            @if (!empty($status))
                | Filter Status: <strong>{{ strtoupper($status) }}</strong>
            @endif
        </p>
    </div>

    <!-- RINGKASAN KPI -->
    <table class="kpi-table">
        <tr>
            <td>
                <div class="kpi-label">Pendapatan Masuk (Real)</div>
                <div class="kpi-value">Rp {{ number_format($totalOmset, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="kpi-label">Total Laba Bersih</div>
                <div class="kpi-value">Rp {{ number_format($totalLabaBersih, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="kpi-label">Piutang (Belum Lunas)</div>
                <div class="kpi-value">Rp {{ number_format($totalPiutang, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="kpi-label">Volume &amp; Rasio Pelunasan</div>
                <div class="kpi-value">{{ $totalLunas }}/{{ $totalTransaksi }} Lunas ({{ $rasioPelunasan }}%)</div>
            </td>
        </tr>
    </table>

    <!-- TOP 5 PAKET WISATA UNGGULAN -->
    <div class="section-title">I. 5 Paket Wisata Unggulan (Periode Aktif)</div>
    <table class="data-table">
        <thead>
            <tr>
                <th width="6%" class="text-center">No</th>
                <th width="44%">Nama Paket Wisata</th>
                <th width="16%" class="text-center">Total Pemesanan</th>
                <th width="17%" class="text-right">Total Nilai Sewa</th>
                <th width="17%" class="text-right">Pendapatan Real</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($topPackages as $i => $top)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td class="fw-bold">{{ $top->tujuan_wisata }}</td>
                    <td class="text-center">{{ $top->total_pemesanan }} Rombongan</td>
                    <td class="text-right">Rp {{ number_format($top->total_omset, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($top->total_pendapatan_real, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Tidak ada data paket terkonfirmasi pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- BREAKDOWN RINCIAN PEMESANAN -->
    <div class="section-title">II. Rincian Transaksi Pemesanan Paket</div>
    <table class="data-table">
        <thead>
            <tr>
                <th width="4%" class="text-center">No</th>
                <th width="14%">No. Invoice</th>
                <th width="18%">Client / Pemesan</th>
                <th width="22%">Tujuan Paket</th>
                <th width="10%" class="text-center">Tgl Berangkat</th>
                <th width="11%" class="text-right">Total Sewa</th>
                <th width="11%" class="text-right">Terbayar</th>
                <th width="10%" class="text-right">Sisa Tagihan</th>
                <th width="8%" class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @php
                $sumSewa = 0;
                $sumTerbayar = 0;
                $sumSisa = 0;
            @endphp
            @forelse ($bookings as $idx => $b)
                @php
                    $terbayar = (float) $b->dp_1 + (float) $b->dp_2;
                    if (in_array($b->status, ['booked', 'lunas'])) {
                        $sumSewa += (float) $b->biaya_sewa;
                        $sumTerbayar += $terbayar;
                        $sumSisa += (float) $b->sisa_pembayaran;
                    }
                @endphp
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td class="fw-bold">{{ $b->no_invoice }}</td>
                    <td>{{ $b->nama_pemesan }}<br><small>{{ $b->telepon_pemesan }}</small></td>
                    <td>{{ $b->tujuan_wisata }}</td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($b->tanggal_keberangkatan)->format('d/m/Y') }}
                    </td>
                    <td class="text-right">Rp {{ number_format($b->biaya_sewa, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($terbayar, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($b->sisa_pembayaran, 0, ',', '.') }}</td>
                    <td class="text-center">{{ strtoupper($b->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">Tidak ada data transaksi pada periode yang dipilih.</td>
                </tr>
            @endforelse
        </tbody>
        @if ($bookings->count() > 0)
            <tfoot>
                <tr style="background-color: #efefef; font-weight: bold;">
                    <td colspan="5" class="text-right">TOTAL (TRANSAKSI BOOKED &amp; LUNAS)</td>
                    <td class="text-right">Rp {{ number_format($sumSewa, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($sumTerbayar, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($sumSisa, 0, ',', '.') }}</td>
                    <td></td>
                </tr>
            </tfoot>
        @endif
    </table>

    <!-- TANDA TANGAN -->
    <table class="footer-ttd">
        <tr>
            <td>
                Mengetahui,<br>
                <strong>Pimpinan / Owner</strong>
                <div style="height: 60px;"></div>
                ( ........................................ )
            </td>
            <td>
                Pemalang, {{ \Carbon\Carbon::now()->isoFormat('D MMMM Y') }}<br>
                <strong>Dibuat Oleh,</strong>
                <div style="height: 60px;"></div>
                ( <strong>{{ auth()->user()->nama ?? 'Owner' }}</strong> )
            </td>
        </tr>
    </table>

</body>

</html>
