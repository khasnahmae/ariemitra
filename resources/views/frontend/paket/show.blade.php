@extends('layouts.app')

@section('content')
    <style>
        /* Design Tokens: Typography, Spacing, Radius & Elevation */
        .paket-detail-section {
            --surface-bg: #ffffff;
            --surface-subtle: #f8f9fa;
            --border-color: #e9ecef;
            --text-primary: #1a202c;
            --text-secondary: #4a5568;
            --text-muted: #718096;
            --radius-lg: 16px;
            --radius-md: 12px;
            --radius-sm: 8px;
        }

        .paket-title {
            font-size: 1.75rem;
            line-height: 1.3;
            font-weight: 700;
            color: var(--text-primary);
            letter-spacing: -0.01em;
        }

        .section-heading {
            font-size: 1.15rem;
            line-height: 1.4;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .content-block {
            padding-bottom: 2rem;
            margin-bottom: 2rem;
            border-bottom: 1px solid var(--border-color);
        }

        .content-block:last-child {
            padding-bottom: 0;
            margin-bottom: 0;
            border-bottom: none;
        }

        .surface-box {
            background-color: var(--surface-subtle);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            padding: 1.25rem 1.5rem;
            color: var(--text-secondary);
            font-size: 0.95rem;
            line-height: 1.75;
        }

        /* Bento Gallery */
        .bento-gallery {
            display: grid;
            gap: 12px;
            border-radius: var(--radius-lg);
            overflow: hidden;
            margin-bottom: 2.5rem;
        }

        .bento-item {
            position: relative;
            background-size: cover;
            background-position: center;
            border-radius: var(--radius-md);
            overflow: hidden;
            cursor: pointer;
            transition: transform 0.3s ease, filter 0.3s ease;
        }

        .bento-item:hover {
            transform: scale(1.01);
            filter: brightness(0.95);
        }

        .bento-item .overlay-more {
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.55);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
            font-weight: 700;
            backdrop-filter: blur(2px);
        }

        /* Layout Grid Variants */
        .bento-grid-1 {
            grid-template-columns: 1fr;
            height: 420px;
        }

        .bento-grid-2 {
            grid-template-columns: 1fr 1fr;
            height: 400px;
        }

        .bento-grid-3 {
            grid-template-columns: 1.2fr 0.8fr;
            grid-template-rows: 1fr 1fr;
            height: 420px;
        }

        .bento-grid-3 .bento-item-0 {
            grid-row: span 2;
        }

        .bento-grid-4 {
            grid-template-columns: 1.2fr 0.8fr;
            grid-template-rows: repeat(3, 1fr);
            height: 450px;
        }

        .bento-grid-4 .bento-item-0 {
            grid-row: span 3;
        }

        .bento-grid-5 {
            grid-template-columns: 1.2fr 0.8fr 0.8fr;
            grid-template-rows: 1fr 1fr;
            height: 450px;
        }

        .bento-grid-5 .bento-item-0 {
            grid-row: span 2;
        }

        /* Destinasi List */
        .destinasi-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 0.75rem;
        }

        .destinasi-item {
            display: flex;
            align-items: center;
            gap: 0.625rem;
            padding: 0.75rem 1rem;
            background-color: var(--surface-subtle);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-sm);
            color: var(--text-primary);
            font-size: 0.95rem;
            font-weight: 500;
        }

        /* Table Rundown */
        .rundown-table th {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--text-primary);
            background-color: var(--surface-subtle);
            padding: 0.85rem 1rem;
        }

        .rundown-table td {
            font-size: 0.95rem;
            padding: 0.85rem 1rem;
            line-height: 1.5;
        }

        /* Sidebar Booking Card */
        .sidebar-booking-card {
            background: var(--surface-bg);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            padding: 1.75rem;
            position: sticky;
            top: 100px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }

        .price-display {
            font-size: 1.65rem;
            line-height: 1.2;
            font-weight: 700;
            color: #28a745;
        }

        @media (max-width: 768px) {
            .paket-title {
                font-size: 1.4rem;
            }

            .bento-gallery {
                display: flex !important;
                flex-direction: column;
                height: auto !important;
                margin-bottom: 2rem;
            }

            .bento-item {
                height: 220px !important;
            }
        }

        /* Testimoni Interactive Slider */
        .testimoni-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .testimoni-nav {
            display: flex;
            gap: 0.5rem;
        }

        .testimoni-nav-btn {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: 1px solid var(--border-color);
            background: var(--surface-bg);
            color: var(--text-primary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .testimoni-nav-btn:hover {
            background: #007bff;
            border-color: #007bff;
            color: #ffffff;
        }

        .testimoni-track {
            position: relative;
            display: flex;
            gap: 1rem;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            scrollbar-width: none;
            -ms-overflow-style: none;
            padding-bottom: 0.25rem;
        }

        .testimoni-track::-webkit-scrollbar {
            display: none;
            /* Chrome/Safari */
        }

        .testimoni-card {
            flex: 0 0 calc(50% - 0.5rem);
            scroll-snap-align: start;
            background-color: var(--surface-subtle);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            padding: 1.25rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .testimoni-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.05);
        }

        .testimoni-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e3f2fd;
            color: #0d6efd;
            font-weight: 700;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .testimoni-dots {
            display: flex;
            justify-content: center;
            gap: 6px;
            margin-top: 1rem;
        }

        .testimoni-dot {
            width: 8px;
            height: 8px;
            border-radius: 999px;
            background: #cbd5e0;
            border: none;
            padding: 0;
            cursor: pointer;
            transition: all 0.25s ease;
        }

        .testimoni-dot.active {
            width: 22px;
            background: #007bff;
        }

        @media (max-width: 768px) {
            .testimoni-card {
                flex: 0 0 100%;
            }
        }
    </style>

    @php
        $fotoDestinasiList = [];
        foreach ($paket->proposalDestinasi->reverse() as $pDest) {
            if ($pDest->destinasi && $pDest->destinasi->foto) {
                $url = \Illuminate\Support\Str::startsWith($pDest->destinasi->foto, ['http://', 'https://'])
                    ? $pDest->destinasi->foto
                    : asset('storage/' . $pDest->destinasi->foto);
                $fotoDestinasiList[] = [
                    'url' => $url,
                    'nama' => $pDest->destinasi->nama_destinasi,
                ];
            }
        }

        if (empty($fotoDestinasiList)) {
            $fotoDestinasiList[] = [
                'url' => asset('frontend/images/destination-1.jpg'),
                'nama' => $paket->PaketWisata->nama_paket ?? 'Destinasi',
            ];
        }

        $totalFoto = count($fotoDestinasiList);
        $gridClass = 'bento-grid-' . min($totalFoto, 5);
    @endphp

    <!-- DETAIL CONTENT SECTION -->
    <section class="ftco-section bg-white add-space paket-detail-section">
        <div class="container">

            <!-- HEADER TITLE & METADATA -->
            <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between mb-4">
                <div>
                    <span class="text-uppercase text-primary font-weight-bold d-block mb-1"
                        style="font-size: 0.8rem; letter-spacing: 0.05em;">
                        Paket Perjalanan Wisata
                    </span>
                    <h1 class="paket-title mb-0">
                        {{ $paket->PaketWisata->nama_paket ?? 'Paket Wisata' }} — Paket {{ $paket->nama_sub_paket }}
                    </h1>
                </div>
                <div class="mt-3 mt-md-0">
                    <span class="badge badge-light border text-dark px-3 py-2 font-weight-semibold"
                        style="font-size: 0.875rem; border-radius: 8px;">
                        <i class="fa fa-clock-o text-primary mr-1"></i>
                        {{ $paket->jumlah_hari }} Hari
                        @if ($paket->jumlah_malam > 0)
                            {{ $paket->jumlah_malam }} Malam
                        @endif
                    </span>
                </div>
            </div>

            <!-- BENTO GRID GALLERY -->
            <div class="bento-gallery {{ $gridClass }}">
                @php
                    $displayLimit = min($totalFoto, 5);
                @endphp
                @for ($i = 0; $i < $displayLimit; $i++)
                    @php
                        $foto = $fotoDestinasiList[$i];
                        $isLast = $i === $displayLimit - 1 && $totalFoto > $displayLimit;
                        $remaining = $totalFoto - $displayLimit;
                    @endphp
                    <div class="bento-item bento-item-{{ $i }}"
                        style="background-image: url('{{ $foto['url'] }}');" title="{{ $foto['nama'] }}">
                        @if ($isLast)
                            <div class="overlay-more">
                                +{{ $remaining }}
                            </div>
                        @endif
                    </div>
                @endfor
            </div>

            <div class="row">
                <!-- KOLOM KIRI: DETAIL CONTENT -->
                <div class="col-lg-8 pr-lg-4">

                    <!-- DESTINASI YANG DIKUNJUNGI -->
                    <div id="destinasi" class="content-block">
                        <h2 class="section-heading">
                            <i class="fa fa-map-marker text-primary"></i> Destinasi Wisata yang Dikunjungi
                        </h2>
                        <div class="destinasi-list">
                            @foreach ($paket->proposalDestinasi as $pDest)
                                <div class="destinasi-item">
                                    <span>{{ $pDest->destinasi->nama_destinasi ?? '-' }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- FASILITAS & LAYANAN -->
                    <div id="fasilitas" class="content-block">
                        <h2 class="section-heading">
                            <i class="fa fa-suitcase text-primary"></i> Fasilitas & Layanan
                        </h2>
                        <div class="surface-box" style="white-space: pre-line;">
                            {{ trim($paket->fasilitas ?? 'Fasilitas menyesuaikan standar layanan tour.') }}</div>
                    </div>

                    <!-- RUNDOWN PERJALANAN -->
                    @if (!empty($paket->rundown) && count($paket->rundown) > 0)
                        <div id="rundown" class="content-block">
                            <h2 class="section-heading">
                                <i class="fa fa-calendar text-primary"></i> Rundown Perjalanan (Susunan Acara)
                            </h2>
                            <div class="table-responsive border" style="border-radius: var(--radius-md); overflow: hidden;">
                                <table class="table table-bordered table-hover rundown-table mb-0">
                                    <thead>
                                        <tr>
                                            <th class="text-center" style="width: 28%;">Jam</th>
                                            <th style="width: 72%;">Kegiatan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($paket->rundown as $item)
                                            <tr>
                                                <td class="text-center font-weight-bold text-dark align-middle">
                                                    {{ $item['jam'] ?? '-' }}
                                                </td>
                                                <td class="text-secondary align-middle">
                                                    {{ $item['kegiatan'] ?? '-' }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                    <!-- SYARAT & KETENTUAN -->
                    <div id="ketentuan" class="content-block">
                        <h2 class="section-heading">
                            <i class="fa fa-info-circle text-primary"></i> Syarat & Ketentuan
                        </h2>
                        <div class="surface-box">
                            <ul class="mb-0 pl-3">
                                <li class="mb-2">Harga sewaktu-waktu dapat berubah mengikuti kebijakan tarif tol atau HTM
                                    objek wisata.</li>
                                <li class="mb-2">Total biaya penawaran akhir disesuaikan kembali dengan jumlah kuota
                                    peserta riil dan opsi kustomisasi rute.</li>
                                <li class="mb-0">Pemesanan dan konfirmasi jadwal dapat dilakukan langsung melalui layanan
                                    Customer Service WhatsApp kami.</li>
                            </ul>
                        </div>
                    </div>
                    <!-- TESTIMONI & ULASAN PESERTA -->
                    @php
                        $realTestimonials = collect($testimonials ?? ($paket->testimonials ?? []))->map(function ($t) {
                            return [
                                'nama' => $t->booking->nama_pemesan ?? ($t->user->nama ?? 'Pelanggan'),
                                'jabatan' => $t->jabatan_profesi ?? 'Client Rombongan',
                                'rating' => (int) ($t->rating ?? 5),
                                'pesan' => $t->pesan_testimoni ?? '',
                                'tanggal' => isset($t->created_at)
                                    ? \Carbon\Carbon::parse($t->created_at)->isoFormat('MMMM Y')
                                    : 'Baru saja',
                            ];
                        });

                        $dummyTestimonials = collect([
                            [
                                'nama' => 'Bpk. Hendra Wijaya',
                                'jabatan' => 'Ketua Panitia Study Tour SMP',
                                'rating' => 5,
                                'pesan' =>
                                    'Bus pariwisatanya bersih, AC dingin, dan kru sangat ramah. Rundown perjalanan berjalan tepat waktu dari keberangkatan sampai pulang kembali ke Pemalang.',
                                'tanggal' => 'November 2026',
                            ],
                            [
                                'nama' => 'Ibu Siti Nurjanah',
                                'jabatan' => 'Koordinator Rombongan PKK',
                                'rating' => 5,
                                'pesan' =>
                                    'Pelayanan Arie Mitra Sejati sangat memuaskan! Makan siang dan snack sesuai jadwal, tour leader-nya juga sabar mendampingi peserta ibu-ibu.',
                                'tanggal' => 'Oktober 2026',
                            ],
                            [
                                'nama' => 'Mas Dimas Pratama',
                                'jabatan' => 'HRD / Panitia Family Gathering',
                                'rating' => 5,
                                'pesan' =>
                                    'Harga paket sudah all-in tanpa biaya tersembunyi. Proses pemesanan sampai pelunasan transparan dan sangat membantu panitia acara kantor kami.',
                                'tanggal' => 'Oktober 2026',
                            ],
                            [
                                'nama' => 'Ibu Ratna Kusuma',
                                'jabatan' => 'Wali Kelas / Guru Pendamping',
                                'rating' => 5,
                                'pesan' =>
                                    'Anak-anak senang sekali karena tiket masuk objek wisata sudah diurus semua oleh tim travel, jadi tidak perlu antre lama di loket.',
                                'tanggal' => 'September 2026',
                            ],
                            [
                                'nama' => 'Bpk. Agus Santoso',
                                'jabatan' => 'Ketua Karang Taruna',
                                'rating' => 5,
                                'pesan' =>
                                    'Supir berpengalaman dan menguasai rute wisata maupun jalur tol dengan aman. InsyaAllah trip rombongan berikutnya pakai jasa Arie Mitra lagi.',
                                'tanggal' => 'Agustus 2026',
                            ],
                        ]);

                        // Prioritaskan testimoni real di urutan pertama; lengkapi dengan dummy jika jumlahnya masih kurang dari 5
                        $sisaDummy = max(0, 5 - $realTestimonials->count());
                        $displayTestimonials = $realTestimonials->concat($dummyTestimonials->take($sisaDummy));
                    @endphp

                    <div id="testimoni" class="content-block">
                        <div class="d-flex align-items-center justify-content-between mb-3" style="gap: 1rem;">
                            <div>
                                <h2 class="section-heading mb-1">
                                    <i class="fa fa-star text-warning"></i> Ulasan &amp; Testimoni Peserta
                                </h2>
                                <p class="text-muted mb-0" style="font-size: 0.85rem;">
                                    Pengalaman rombongan yang telah menggunakan layanan Arie Mitra Sejati
                                </p>
                            </div>

                            <div class="d-flex" style="gap: 0.5rem; position: relative; z-index: 10;">
                                <button type="button" class="testimoni-nav-btn" id="testiPrev" aria-label="Sebelumnya">
                                    <i class="fa fa-chevron-left"></i>
                                </button>
                                <button type="button" class="testimoni-nav-btn" id="testiNext" aria-label="Berikutnya">
                                    <i class="fa fa-chevron-right"></i>
                                </button>
                            </div>
                        </div>

                        <div class="owl-carousel owl-theme" id="carouselTestimoniPaket">
                            @foreach ($displayTestimonials as $testi)
                                @php
                                    $words = explode(
                                        ' ',
                                        preg_replace('/^(Bpk\.|Ibu|Mas|Mba)\s+/i', '', $testi['nama']),
                                    );
                                    $initials = strtoupper(
                                        substr($words[0] ?? 'A', 0, 1) . substr($words[1] ?? '', 0, 1),
                                    );
                                @endphp
                                <div class="item h-100">
                                    <div class="surface-box h-100 d-flex flex-column justify-content-between"
                                        style="min-height: 215px;">
                                        <div>
                                            <div class="d-flex align-items-center justify-content-between mb-2">
                                                <div class="text-warning" style="font-size: 0.85rem;">
                                                    @for ($s = 1; $s <= 5; $s++)
                                                        <i
                                                            class="fa {{ $s <= $testi['rating'] ? 'fa-star' : 'fa-star-o' }}"></i>
                                                    @endfor
                                                </div>
                                                <span class="text-muted" style="font-size: 0.78rem;">
                                                    {{ $testi['tanggal'] }}
                                                </span>
                                            </div>
                                            <p class="text-secondary mb-3"
                                                style="font-size: 0.9rem; line-height: 1.65; font-style: italic;">
                                                "{{ $testi['pesan'] }}"
                                            </p>
                                        </div>

                                        <div class="d-flex align-items-center pt-2 border-top" style="gap: 0.75rem;">
                                            <div class="testimoni-avatar">{{ $initials }}</div>
                                            <div>
                                                <div class="font-weight-bold text-dark"
                                                    style="font-size: 0.9rem; line-height: 1.2;">
                                                    {{ $testi['nama'] }}
                                                </div>
                                                <small class="text-muted">{{ $testi['jabatan'] }}</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- KOLOM KANAN: SIDEBAR BOOKING CARD -->
                <div class="col-lg-4 mt-4 mt-lg-0">
                    <div class="sidebar-booking-card">
                        <span class="text-uppercase text-muted font-weight-bold d-block mb-1"
                            style="font-size: 0.75rem; letter-spacing: 0.05em;">
                            Harga Mulai Dari
                        </span>
                        <div class="price-display mb-3">
                            Rp {{ number_format($paket->harga_akhir_per_pax, 0, ',', '.') }}
                            <span class="text-muted font-weight-normal" style="font-size: 0.875rem;">/ pax</span>
                        </div>

                        <div class="surface-box p-3 mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-2"
                                style="font-size: 0.875rem;">
                                <span class="text-muted"><i class="fa fa-clock-o mr-1"></i> Durasi</span>
                                <span class="font-weight-bold text-dark">
                                    {{ $paket->jumlah_hari }} Hari
                                    @if ($paket->jumlah_malam > 0)
                                        {{ $paket->jumlah_malam }} Malam
                                    @endif
                                </span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center" style="font-size: 0.875rem;">
                                <span class="text-muted"><i class="fa fa-users mr-1"></i> Minimal Peserta</span>
                                <span class="font-weight-bold text-dark">{{ $paket->jumlah_peserta }} Pax</span>
                            </div>
                        </div>

                        <a href="{{ route('client.paket.show', $paket->uuid) }}"
                            class="btn btn-primary btn-block py-3 font-weight-bold shadow-sm"
                            style="border-radius: var(--radius-sm); font-size: 0.95rem;">
                            <i class="fa fa-calendar-check-o fa-lg mr-2"></i> Pesan Paket Sekarang
                        </a>

                        <a href="{{ route('frontend.paket.index') }}"
                            class="btn btn-outline-secondary btn-block mt-2 py-2"
                            style="border-radius: var(--radius-sm); font-size: 0.875rem;">
                            <i class="fa fa-arrow-left mr-1"></i> Kembali ke Katalog
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>
    @push('scripts')
        <script>
            $(document).ready(function() {
                var owlTesti = $('#carouselTestimoniPaket');
                owlTesti.owlCarousel({
                    loop: true,
                    margin: 16,
                    nav: false,
                    dots: true,
                    autoplay: true,
                    autoplayTimeout: 5000,
                    autoplayHoverPause: true,
                    responsive: {
                        0: {
                            items: 1
                        },
                        768: {
                            items: 2
                        }
                    }
                });

                $('#testiPrev').on('click', function(e) {
                    e.preventDefault();
                    owlTesti.trigger('prev.owl.carousel');
                });

                $('#testiNext').on('click', function(e) {
                    e.preventDefault();
                    owlTesti.trigger('next.owl.carousel');
                });
            });
        </script>
    @endpush
@endsection
