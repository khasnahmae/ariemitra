@extends('layouts.admin')

@section('content')

    @if (auth()->check() && in_array(auth()->user()->role, ['admin', 'owner']))
        <style>
            .stat-card {
                border: 1px solid rgba(0, 0, 0, 0.05);
                transition: transform 0.2s ease, box-shadow 0.2s ease;
            }

            .stat-card:hover {
                transform: translateY(-3px);
                box-shadow: 0 0.5rem 1.25rem rgba(0, 0, 0, 0.08) !important;
            }

            .quick-action-card {
                border: 1px solid #f1f3f5;
                background-color: #ffffff;
                transition: all 0.2s ease-in-out;
                text-decoration: none !important;
            }

            .quick-action-card:hover {
                border-color: #0d6efd;
                background-color: #f8f9fa;
                transform: translateY(-2px);
            }

            .quick-action-card .icon-wrapper {
                width: 42px;
                height: 42px;
                border-radius: 10px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 1.1rem;
            }

            .table-custom th {
                font-size: 0.75rem;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                font-weight: 700;
                color: #6c757d;
                background-color: #f8f9fa;
                border-bottom: 1px solid #dee2e6;
                padding: 0.85rem 1rem;
            }

            .table-custom td {
                padding: 1rem;
                vertical-align: middle;
            }
        </style>

        <div class="page-inner py-4">
            <!-- Page Header -->
            <div class="d-flex align-items-md-center flex-column flex-md-row pb-4 border-bottom mb-4">
                <div>
                    <h3 class="fw-bold mb-1 text-dark">
                        Dashboard {{ auth()->user()->role === 'owner' ? 'Owner / Pimpinan' : 'Administrator' }}
                    </h3>
                    <p class="text-muted small mb-0">Ringkasan statistik sistem & aktivitas proposal terbaru</p>
                </div>
                @if (auth()->check() && auth()->user()->role === 'admin')
                    <div class="ms-md-auto mt-3 mt-md-0">
                        <a href="{{ route('admin.proposal.create') }}" class="btn btn-primary btn-round px-3 shadow-sm">
                            <i class="fa fa-plus me-1"></i> Buat Katalog Baru
                        </a>
                    </div>
                @endif
            </div>

            <!-- Card Stats Row -->
            <div class="row g-3 mb-3">
                <!-- Total Omset Approved -->
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card card-round stat-card shadow-sm h-100 mb-0">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center">
                                <div class="overflow-hidden">
                                    <span class="text-muted fw-semibold small d-block mb-1">Estimasi Omset</span>
                                    <h4 class="fw-bold text-success mb-0 text-truncate">
                                        Rp {{ number_format($totalEstimasiOmset ?? 0, 0, ',', '.') }}
                                    </h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Proposal -->
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card card-round stat-card shadow-sm h-100 mb-0">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center">
                                <div>
                                    <span class="text-muted fw-semibold small d-block mb-1">Total Katalog</span>
                                    <h4 class="fw-bold text-dark mb-0">{{ $totalProposal ?? 0 }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Master Destinasi & Armada -->
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card card-round stat-card shadow-sm h-100 mb-0">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center">
                                <div>
                                    <span class="text-muted fw-semibold small d-block mb-1">Destinasi / Bus</span>
                                    <h4 class="fw-bold text-dark mb-0">{{ $totalDestinasi ?? 0 }} <span
                                            class="text-muted fs-6 font-normal">/ {{ $totalArmada ?? 0 }}</span></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kategori Paket Wisata -->
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card card-round stat-card shadow-sm h-100 mb-0">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center">
                                <div>
                                    <span class="text-muted fw-semibold small d-block mb-1">Kategori Paket</span>
                                    <h4 class="fw-bold text-dark mb-0">{{ $totalPaketWisata ?? 0 }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Access Navigation -->
            <div class="mb-4">
                <div class="card card-round shadow-sm">
                    <div class="card-header bg-transparent py-3">
                        <h6 class="card-title fw-bold mb-0 text-dark">
                            Akses Cepat Manajemen Data
                        </h6>
                    </div>
                    <div class="card-body p-3">
                        <div class="row g-2">
                            <div class="col-6 col-md-4 col-lg-2">
                                <a href="{{ route('admin.proposal.create') }}"
                                    class="card quick-action-card h-100 p-3 text-center rounded-3">
                                    <div class="icon-wrapper bg-primary-subtle text-primary mx-auto mb-2">
                                        <i class="fas fa-calculator"></i>
                                    </div>
                                    <span class="fw-semibold small text-dark">Buat Katalog</span>
                                </a>
                            </div>
                            <div class="col-6 col-md-4 col-lg-2">
                                <a href="{{ route('admin.destinasi.index') }}"
                                    class="card quick-action-card h-100 p-3 text-center rounded-3">
                                    <div class="icon-wrapper bg-danger-subtle text-danger mx-auto mb-2">
                                        <i class="fas fa-map-marker-alt"></i>
                                    </div>
                                    <span class="fw-semibold small text-dark">Destinasi</span>
                                </a>
                            </div>
                            <div class="col-6 col-md-4 col-lg-2">
                                <a href="{{ route('admin.armada.index') }}"
                                    class="card quick-action-card h-100 p-3 text-center rounded-3">
                                    <div class="icon-wrapper bg-info-subtle text-info mx-auto mb-2">
                                        <i class="fas fa-bus"></i>
                                    </div>
                                    <span class="fw-semibold small text-dark">Armada Bus</span>
                                </a>
                            </div>
                            <div class="col-6 col-md-4 col-lg-2">
                                <a href="{{ route('admin.rute-tol.index') }}"
                                    class="card quick-action-card h-100 p-3 text-center rounded-3">
                                    <div class="icon-wrapper bg-warning-subtle text-warning mx-auto mb-2">
                                        <i class="fas fa-road"></i>
                                    </div>
                                    <span class="fw-semibold small text-dark">Rute Tol</span>
                                </a>
                            </div>
                            <div class="col-6 col-md-4 col-lg-2">
                                <a href="{{ route('admin.paket-wisata.index') }}"
                                    class="card quick-action-card h-100 p-3 text-center rounded-3">
                                    <div class="icon-wrapper bg-secondary-subtle text-secondary mx-auto mb-2">
                                        <i class="fas fa-box"></i>
                                    </div>
                                    <span class="fw-semibold small text-dark">Kategori</span>
                                </a>
                            </div>
                            <div class="col-6 col-md-4 col-lg-2">
                                <a href="{{ route('admin.galeri.index') }}"
                                    class="card quick-action-card h-100 p-3 text-center rounded-3">
                                    <div class="icon-wrapper bg-success-subtle text-success mx-auto mb-2">
                                        <i class="fas fa-camera"></i>
                                    </div>
                                    <span class="fw-semibold small text-dark">Galeri Foto</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Proposals Table -->
            <div class="row">
                <div class="col-12">
                    <div class="card card-round shadow-sm">
                        <div class="card-header bg-transparent py-3 d-flex align-items-center justify-content-between">
                            <h6 class="card-title fw-bold mb-0 text-dark">
                                <i class="fas fa-clock-rotate-left text-primary me-2"></i>Katalog Terbaru
                            </h6>
                            @if (auth()->check() && auth()->user()->role === 'admin')
                                <a href="{{ route('admin.proposal.index') }}"
                                    class="btn btn-outline-primary btn-sm btn-round px-3">
                                    Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            @endif
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-custom align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>Sub Paket</th>
                                            <th>Paket Utama</th>
                                            <th class="text-center">Peserta</th>
                                            <th>Harga / Pax</th>
                                            <th>Total Nilai</th>
                                            <th class="text-center">Status</th>
                                            <th class="text-end">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($recentProposals ?? [] as $proposal)
                                            <tr>
                                                <td>
                                                    <span class="badge bg-primary-subtle text-primary fw-bold px-2 py-1">
                                                        Sub {{ $proposal->nama_sub_paket }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="fw-bold text-dark">
                                                        Paket {{ $proposal->PaketWisata->nomor_paket ?? '-' }} -
                                                        {{ $proposal->PaketWisata->nama_paket ?? '-' }}
                                                    </div>
                                                    <small class="text-muted">
                                                        <i class="far fa-calendar-alt me-1"></i>
                                                        {{ $proposal->created_at ? $proposal->created_at->format('d M Y') : '-' }}
                                                    </small>
                                                </td>
                                                <td class="text-center">
                                                    <span
                                                        class="badge bg-light text-dark border">{{ $proposal->jumlah_peserta }}
                                                        Pax</span>
                                                </td>
                                                <td class="text-success fw-bold">
                                                    Rp {{ number_format($proposal->harga_akhir_per_pax, 0, ',', '.') }}
                                                </td>
                                                <td class="fw-bold text-dark">
                                                    Rp
                                                    {{ number_format($proposal->harga_akhir_per_pax * $proposal->jumlah_peserta, 0, ',', '.') }}
                                                </td>
                                                <td class="text-center">
                                                    @if ($proposal->status == 'publish')
                                                        <span class="badge badge-success">Publish</span>
                                                    @else
                                                        <span class="badge badge-count">Draft</span>
                                                    @endif
                                                </td>
                                                <td class="text-end">
                                                    <div class="d-flex justify-content-end gap-1">
                                                        <a href="{{ route('admin.proposal.edit', $proposal->uuid) }}"
                                                            class="btn btn-icon btn-sm btn-link text-warning"
                                                            title="Edit Proposal">
                                                            <i class="fa fa-edit fs-6"></i>
                                                        </a>
                                                        <a href="{{ route('admin.proposal.export-pdf', $proposal->uuid) }}"
                                                            class="btn btn-icon btn-sm btn-link text-info"
                                                            title="Cetak PDF">
                                                            <i class="fa fa-file-pdf fs-6"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center py-5 text-muted">
                                                    <i class="fas fa-folder-open fa-2x mb-2 d-block opacity-50"></i>
                                                    Belum ada data proposal penawaran.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @elseif (auth()->check() && auth()->user()->role === 'client')
        <div class="page-inner py-4">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
                <div>
                    <h3 class="fw-bold mb-1">Selamat Datang, {{ Auth::user()->nama }}! 👋</h3>
                    <h6 class="op-7 mb-0">Kelola pemesanan paket wisata dan informasi akun Anda di sini.</h6>
                </div>
                <div class="ms-md-auto py-2 py-md-0">
                    <a href="{{ route('client.paket.index') }}" class="btn btn-primary btn-round">
                        <i class="fa fa-search me-1"></i> Jelajahi Paket Wisata
                    </a>
                </div>
            </div>

            <!-- Info Cards / Ringkasan -->
            <div class="row">
                <div class="col-sm-6 col-md-4">
                    <div class="card card-stats card-round">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-icon">
                                    <div class="icon-big text-center icon-primary bubble-shadow-small">
                                        <i class="fas fa-shopping-cart"></i>
                                    </div>
                                </div>
                                <div class="col col-stats ms-3 ms-sm-0">
                                    <div class="numbers">
                                        <p class="card-category">Total Pemesanan</p>
                                        <h4 class="card-title">{{ $totalPemesanan ?? 0 }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-md-4">
                    <div class="card card-stats card-round">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-icon">
                                    <div class="icon-big text-center icon-warning bubble-shadow-small">
                                        <i class="fas fa-clock"></i>
                                    </div>
                                </div>
                                <div class="col col-stats ms-3 ms-sm-0">
                                    <div class="numbers">
                                        <p class="card-category">Pemesanan Aktif</p>
                                        <h4 class="card-title">{{ $bookingAktif ?? 0 }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-md-4">
                    <div class="card card-stats card-round">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-icon">
                                    <div class="icon-big text-center icon-success bubble-shadow-small">
                                        <i class="fas fa-check-circle"></i>
                                    </div>
                                </div>
                                <div class="col col-stats ms-3 ms-sm-0">
                                    <div class="numbers">
                                        <p class="card-category">Perjalanan Selesai</p>
                                        <h4 class="card-title">{{ $totalSelesai ?? 0 }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Riwayat Pemesanan Terakhir -->
                <div class="col-md-8">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">Pemesanan Terakhir Saya</div>
                                <div class="card-tools">
                                    <a href="{{ route('client.riwayat') }}" class="btn btn-label-info btn-round btn-sm">
                                        Lihat Semua
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table align-middle">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>No Invoice</th>
                                            <th>Paket</th>
                                            <th>Tgl Keberangkatan</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($recentBookings ?? [] as $b)
                                            <tr>
                                                <td><span class="fw-bold text-primary">{{ $b->no_invoice }}</span></td>
                                                <td>{{ $b->tujuan_wisata }}</td>
                                                <td>{{ \Carbon\Carbon::parse($b->tanggal_keberangkatan)->format('d M Y') }}
                                                </td>
                                                <td>
                                                    @if ($b->status == 'pending')
                                                        <span class="badge bg-warning text-dark">Pending</span>
                                                    @elseif($b->status == 'pending_verification')
                                                        <span class="badge bg-info">Menunggu Verifikasi Admin</span>
                                                    @elseif($b->status == 'booked')
                                                        <span class="badge bg-success">Booked (DP Diterima)</span>
                                                    @elseif($b->status == 'lunas')
                                                        <span class="badge bg-primary">Lunas</span>
                                                    @elseif($b->status == 'rejected')
                                                        <span class="badge bg-danger">Ditolak / Kedaluwarsa</span>
                                                    @elseif($b->status == 'cancelled')
                                                        <span class="badge bg-secondary">Dibatalkan</span>
                                                    @else
                                                        <span class="badge bg-danger">Batal</span>
                                                    @endif
                                                    @php
                                                        $tglBerangkat = \Carbon\Carbon::parse(
                                                            $b->tanggal_keberangkatan,
                                                        );
                                                        $sisaHari = \Carbon\Carbon::today()->diffInDays(
                                                            $tglBerangkat,
                                                            false,
                                                        );
                                                    @endphp

                                                    <!-- Warning Pelunasan H-7 s/d H-3 -->
                                                    @if ($b->status == 'booked' && $b->sisa_pembayaran > 0 && $sisaHari <= 7 && $sisaHari >= 3)
                                                        <div class="alert alert-warning py-2 mb-2 small mt-2">
                                                            <i class="fa fa-exclamation-triangle me-1"></i>
                                                            <strong>Pengingat Pelunasan:</strong> Tanggal keberangkatan
                                                            tinggal
                                                            {{ $sisaHari }} hari lagi. Harap lakukan pelunasan maksimal
                                                            H-3
                                                            sebelum pesanan otomatis dibatalkan sistem.
                                                        </div>
                                                    @endif

                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center text-muted py-3">Belum ada transaksi
                                                    pemesanan.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Rekomendasi Paket Wisata -->
                <div class="col-md-4">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-title">Rekomendasi Paket</div>
                        </div>
                        <div class="card-body">
                            @forelse($paketRekomendasi ?? [] as $p)
                                <div class="d-flex align-items-center mb-3 pb-2 border-bottom">
                                    <div class="flex-1">
                                        <h6 class="fw-bold mb-1">{{ $p->nama_sub_paket }}</h6>
                                        <small
                                            class="text-muted block d-block mb-1">{{ $p->PaketWisata->nama_paket ?? 'Paket Wisata' }}</small>
                                        <span class="text-success fw-bold">Rp
                                            {{ number_format($p->harga_akhir_per_pax, 0, ',', '.') }} /pax</span>
                                    </div>
                                    <a href="{{ route('client.paket.show', $p->uuid) }}"
                                        class="btn btn-sm btn-outline-primary btn-round ms-2">
                                        Detail
                                    </a>
                                </div>
                            @empty
                                <p class="text-muted text-center py-2">Belum ada paket wisata.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

@endsection
