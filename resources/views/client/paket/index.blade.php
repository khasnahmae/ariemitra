@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4 gap-3">
            <div>
                <h3 class="fw-bold mb-1">Daftar Paket Wisata</h3>
            </div>
            <div class="ms-md-auto py-2 py-md-0" style="min-width: 340px;">
                <form action="{{ route('client.paket.index') }}" method="GET" class="d-flex gap-2">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control"
                            placeholder="Cari berdasarkan nama paket, destinasi, harga..." value="{{ request('search') }}">
                        @if (request('search'))
                            <a href="{{ route('client.paket.index') }}" class="btn btn-outline-secondary"
                                title="Reset pencarian">
                                <i class="fa fa-times"></i>
                            </a>
                        @endif
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-search"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        @if (request('search'))
            <div class="mb-3">
                <span class="text-muted small">
                    Menampilkan hasil pencarian untuk: <strong class="text-dark">"{{ request('search') }}"</strong>
                    ({{ $proposalList->total() }} paket ditemukan)
                </span>
            </div>
        @endif

        <div class="row">
            @forelse($proposalList as $p)
                @php
                    // Logika Mengambil Gambar dari Destinasi Pertama
                    $lastDestinasi = $p->proposalDestinasi->last()?->destinasi;
                    if ($lastDestinasi && $lastDestinasi->foto) {
                        $paketImg = \Illuminate\Support\Str::startsWith($lastDestinasi->foto, ['http://', 'https://'])
                            ? $lastDestinasi->foto
                            : asset('storage/' . $lastDestinasi->foto);
                    } else {
                        $paketImg = asset('frontend/images/destination-1.jpg');
                    }

                    $isPopuler = in_array($p->id, $topPopularIds ?? []) && ($p->bookings_count ?? 0) > 0;
                @endphp

                <div class="col-md-4 mb-4">
                    <div
                        class="card card-round h-100 shadow-sm {{ $isPopuler ? 'border-warning' : 'border' }} overflow-hidden">
                        <!-- Thumbnail Gambar Paket -->
                        <div class="position-relative"
                            style="height: 180px; background-image: url('{{ $paketImg }}'); background-size: cover; background-position: center;">

                            <!-- Badge Durasi (Kiri Atas) -->
                            <div class="position-absolute top-0 start-0 m-3">
                                <span class="badge bg-secondary shadow-sm">
                                    <i class="fa fa-clock me-1"></i> {{ $p->jumlah_hari }} Hari
                                    @if ($p->jumlah_malam > 0)
                                        {{ $p->jumlah_malam }} Malam
                                    @endif
                                </span>
                            </div>

                            <!-- Badge Populer (Kanan Atas) -->
                            @if ($isPopuler)
                                <div class="position-absolute top-0 end-0 m-3">
                                    <span class="badge bg-warning text-dark fw-bold shadow-sm">
                                        <i class="fas fa-fire text-danger me-1"></i> Populer
                                    </span>
                                </div>
                            @endif
                        </div>

                        <!-- Body Card -->
                        <div class="card-body d-flex flex-column p-3">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                <h5 class="card-title fw-bold text-secondary mb-0">
                                    {{ $p->PaketWisata->nama_paket ?? 'Paket Wisata' }} - {{ $p->nama_sub_paket }}
                                </h5>
                            </div>

                            <!-- Lokasi Destinasi -->
                            <p class="fw-bold text-muted mb-2">
                                @foreach ($p->proposalDestinasi->take(2) as $pDest)
                                    {{ $pDest->destinasi->nama_destinasi ?? '' }}{{ !$loop->last ? ', ' : '' }}
                                @endforeach
                                @if ($p->proposalDestinasi->count() > 2)
                                    <span class="fw-semibold text-muted">+{{ $p->proposalDestinasi->count() - 2 }}
                                        lainnya</span>
                                @endif
                            </p>

                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <small class="text-muted">
                                    {{ $p->jumlah_peserta }} Pax
                                </small>
                                @if (($p->bookings_count ?? 0) > 0)
                                    <small class="text-warning fw-semibold">
                                        <i class="fas fa-star me-1"></i> Dipesan {{ $p->bookings_count }}x
                                    </small>
                                @endif
                            </div>

                            <!-- Bottom Action Section -->
                            <div class="mt-auto pt-2 border-top">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <small class="text-muted">Harga / Pax:</small>
                                    <h5 class="fw-bold text-success mb-0">Rp
                                        {{ number_format($p->harga_akhir_per_pax, 0, ',', '.') }}</h5>
                                </div>

                                <a href="{{ route('client.paket.show', $p->uuid) }}"
                                    class="btn btn-secondary btn-round w-100 fw-bold">
                                    <i class="fa fa-eye me-1"></i> Lihat Detail & Pesan
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">
                        {{ request('search') ? 'Paket wisata yang sesuai dengan pencarian tidak ditemukan.' : 'Belum ada paket wisata yang tersedia.' }}
                    </h5>
                </div>
            @endforelse
        </div>

        <div class="d-flex justify-content-center mt-3">
            {{ $proposalList->links() }}
        </div>
    </div>
@endsection
