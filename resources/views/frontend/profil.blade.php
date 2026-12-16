@extends('layouts.app')

@section('content')
    <!-- Services / Key Advantages -->
    <style>
        .adv-section {
            background-color: #f8fafc;
            margin-top: 24px
        }

        .adv-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            overflow: hidden;
            width: 100%;
            display: flex;
            flex-direction: column;
            transition: transform 0.28s ease, box-shadow 0.28s ease, border-color 0.28s ease;
            cursor: pointer;
        }

        .adv-card:hover,
        .adv-card.is-active {
            transform: translateY(-6px);
            box-shadow: 0 14px 30px rgba(15, 23, 42, 0.08);
            border-color: #1A2171;
        }

        .adv-card-media {
            position: relative;
            height: 200px;
            background-size: cover;
            background-position: center;
            overflow: hidden;
        }

        .adv-card-media::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, rgba(15, 23, 42, 0.1), rgba(15, 23, 42, 0.45));
            transition: opacity 0.28s ease;
        }

        .adv-card:hover .adv-card-media::after {
            opacity: 0.7;
        }

        .adv-badge-icon {
            position: absolute;
            bottom: 12px;
            left: 16px;
            z-index: 2;
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: #ffffff;
            color: #1A2171;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
            transition: background 0.25s ease, color 0.25s ease, transform 0.25s ease;
        }

        .adv-card:hover .adv-badge-icon,
        .adv-card.is-active .adv-badge-icon {
            background: #1A2171;
            color: #ffffff;
            transform: scale(1.06);
        }

        .adv-card-body {
            padding: 1.25rem 1.35rem 1.4rem;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .adv-card-title {
            font-size: 1.05rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 0.5rem;
            line-height: 1.35;
        }

        .adv-card-text {
            font-size: 0.9rem;
            color: #475569;
            line-height: 1.65;
            margin-bottom: 0;
        }

        .adv-detail-banner {
            background: #ffffff;
            border-left: 4px solid #1A2171;
            border-radius: 10px;
            padding: 0.9rem 1.15rem;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
            font-size: 0.9rem;
            color: #334155;
            transition: all 0.25s ease;
        }
    </style>
    <section class="ftco-section adv-section ">
        <div class="container">
            <div class="row align-items-center">
                <!-- KOLOM KANAN (DESKTOP): NARASI & CTA -->
                <div class="col-lg-5 order-lg-last heading-section pl-lg-5 mb-5 mb-lg-0 ftco-animate">
                    <span class="subheading">Keunggulan Layanan</span>
                    <p class="text-muted mb-4" style="line-height: 1.75;">
                        Kami hadir memberikan kemudahan perencanaan tur rombongan dengan perhitungan biaya yang terbuka,
                        transparan, dan dapat disesuaikan dengan anggaran kebutuhan Anda.
                    </p>

                    <!-- Kotak Info Interaktif saat Kartu Diklik -->
                    <div class="adv-detail-banner mb-4" id="advHighlightBox">
                        <div class="font-weight-bold text-dark mb-1" id="advHighlightTitle">
                            <i class="fa fa-bus text-primary mr-1"></i> Armada Executive
                        </div>
                        <div id="advHighlightDesc" class="text-muted">
                            Klik salah satu kartu keunggulan di samping untuk melihat detail standar fasilitas tur kami.
                        </div>
                    </div>

                    <a href="{{ route('frontend.paket.index') }}"
                        class="btn btn-primary py-3 px-4 font-weight-bold shadow-sm" style="border-radius: 10px;">
                        Jelajahi Paket Wisata <i class="fa fa-arrow-right ml-2"></i>
                    </a>
                </div>

                <!-- KOLOM KIRI (DESKTOP): 4 KARTU KEUNGGULAN -->
                <div class="col-lg-7">
                    <div class="row">
                        <!-- Card 1 -->
                        <div class="col-md-6 d-flex align-self-stretch mb-4 ftco-animate">
                            <div class="adv-card is-active" data-title="Armada Executive" data-icon="fa-bus"
                                data-detail="Menggunakan bus pariwisata tahun muda konfigurasi Seat 2-2 (kapasitas 50 seat) dengan Full AC, Multimedia Karaoke, Audio Premium, dan Reclining Seat nyaman.">
                                <div class="adv-card-media"
                                    style="background-image: url('{{ asset('images/armada.jpeg') }}');">
                                    <div class="adv-badge-icon"><span class="fa fa-bus"></span></div>
                                </div>
                                {{-- <div class="adv-card-body">
                                    <h3 class="adv-card-title">Armada Executive</h3>
                                    <p class="adv-card-text">
                                        Format Seat 2-2, Full AC, Multimedia Karaoke, Audio Premium, serta Reclining Seat
                                        yang nyaman.
                                    </p>
                                </div> --}}
                            </div>
                        </div>

                        <!-- Card 2 -->
                        <div class="col-md-6 d-flex align-self-stretch mb-4 ftco-animate">
                            <div class="adv-card" data-title="Tiket & Konsumsi Berkualitas" data-icon="fa-ticket"
                                data-detail="Tiket masuk seluruh destinasi wisata sudah diurus panitia travel tanpa antre loket, ditambah konsumsi makan prasmanan/box higienis, snack, dan air mineral.">
                                <div class="adv-card-media"
                                    style="background-image: url('{{ asset('frontend/images/img6.png') }}');">
                                    <div class="adv-badge-icon"><span class="fa fa-ticket"></span></div>
                                </div>
                                {{-- <div class="adv-card-body">
                                    <h3 class="adv-card-title">Tiket &amp; Konsumsi Berkualitas</h3>
                                    <p class="adv-card-text">
                                        Tiket masuk semua lokasi wisata terintegrasi tanpa antre, makan prasmanan/box
                                        higienis, snack perjalanan, dan air mineral.
                                    </p>
                                </div> --}}
                            </div>
                        </div>

                        <!-- Card 3 -->
                        <div class="col-md-6 d-flex align-self-stretch mb-4 mb-md-0 ftco-animate">
                            <div class="adv-card" data-title="Terlindungi Asuransi" data-icon="fa-shield"
                                data-detail="Setiap peserta rombongan terdaftar dalam perlindungan asuransi perjalanan wisata resmi sejak keberangkatan hingga tiba kembali di titik penjemputan.">
                                <div class="adv-card-media"
                                    style="background-image: url('{{ asset('frontend/images/img8.png') }}');">
                                    <div class="adv-badge-icon"><span class="fa fa-shield"></span></div>
                                </div>
                                {{-- <div class="adv-card-body">
                                    <h3 class="adv-card-title">Terlindungi Asuransi</h3>
                                    <p class="adv-card-text">
                                        Seluruh peserta terlindungi jaminan asuransi keselamatan perjalanan wisata.
                                    </p>
                                </div> --}}
                            </div>
                        </div>

                        <!-- Card 4 -->
                        <div class="col-md-6 d-flex align-self-stretch ftco-animate">
                            <div class="adv-card" data-title="Biaya Transparan" data-icon="fa-calculator"
                                data-detail="Rincian anggaran disusun berbasis komponen biaya fixed (sewa armada, tol, kru) dan variable per pax (HTM, makan, snack, asuransi) tanpa biaya tersembunyi.">
                                <div class="adv-card-media" style="background-image: url('{{ asset('images/fun.jpg') }}');">
                                    <div class="adv-badge-icon"><span class="fa fa-calculator"></span></div>
                                </div>
                                {{-- <div class="adv-card-body">
                                    <h3 class="adv-card-title">Biaya Transparan</h3>
                                    <p class="adv-card-text">
                                        Sistem kalkulasi biaya fixed &amp; variable secara akurat untuk sekolah maupun
                                        instansi.
                                    </p>
                                </div> --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- VIDEO BANNER SECTION -->
    <section class="ftco-section ftco-about img" style="background-image: url('{{ asset('images/vd.jpg') }}');">
        <div class="overlay"></div>
        <div class="container py-md-5">
            <div class="row py-md-5">
                <div class="col-md d-flex align-items-center justify-content-center">
                    <a href="https://vimeo.com/1253244099?fl=tl&fe=ec"
                        class="icon-video popup-vimeo d-flex align-items-center justify-content-center mb-4">
                        <span class="fa fa-play"></span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ABOUT INTRO SECTION -->
    <section class="ftco-section ftco-about ftco-no-pt img">
        <div class="container">
            <div class="row d-flex">
                <div class="col-md-12 about-intro">
                    <div class="row">
                        <div class="col-md-6 d-flex align-items-stretch">
                            <div class="img d-flex w-100 align-items-center justify-content-center"
                                style="background-image:url('{{ asset('images/celosia.jpeg') }}');">
                            </div>
                        </div>
                        <div class="col-md-6 pl-md-5 py-5">
                            <div class="row justify-content-start pb-3">
                                <div class="col-md-12 heading-section ftco-animate">
                                    <span class="subheading">Tentang Kami</span>
                                    <h2 class="mb-4">Buat Perjalanan Anda Berkesan dan Aman Bersama Kami</h2>
                                    <p>Kami mengutamakan keselamatan, ketepatan waktu, serta kenyamanan peserta dari awal
                                        hingga kembali ke titik asal. Percayakan agenda liburan instansi atau sekolah Anda
                                        kepada tim profesional kami.</p>
                                    <p><a href="{{ route('frontend.kontak') }}" class="btn btn-primary">Konsultasikan Rute
                                            Anda</a></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @push('scripts')
        <script>
            $(document).ready(function() {
                $('.adv-card').on('click mouseenter', function() {
                    $('.adv-card').removeClass('is-active');
                    $(this).addClass('is-active');

                    var title = $(this).data('title');
                    var icon = $(this).data('icon');
                    var detail = $(this).data('detail');

                    $('#advHighlightTitle').html('<i class="fa ' + icon + ' text-primary mr-1"></i> ' + title);
                    $('#advHighlightDesc').text(detail);
                });
            });
        </script>
    @endpush
@endsection
