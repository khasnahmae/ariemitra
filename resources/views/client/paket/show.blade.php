@extends('layouts.admin')

@section('content')
    <div class="page-inner">

        <div class="row">
            <!-- Informasi Paket -->
            <div class="col-md-7 mb-4">
                <div class="card card-round">
                    <div class="card-header bg-secondary text-white">
                        <h4 class="card-title text-white mb-0">{{ $paket->PaketWisata->nama_paket ?? 'Paket Wisata' }}
                            ({{ $paket->nama_sub_paket }})</h4>
                    </div>
                    <div class="card-body">
                        <h5 class="fw-bold text-success mb-3">Rp
                            {{ number_format($paket->harga_akhir_per_pax, 0, ',', '.') }} / Pax</h5>

                        <h6 class="fw-bold mb-2">Durasi Tour</h6>
                        <p class="text-muted">{{ $paket->jumlah_hari }} Hari @if ($paket->jumlah_malam > 0)
                                {{ $paket->jumlah_malam }} Malam
                            @endif
                        </p>

                        <h6 class="fw-bold mb-2">Minimal Peserta</h6>
                        <p class="text-muted">{{ $paket->jumlah_peserta }} Pax</p>

                        <hr>
                        <h6 class="fw-bold mb-2">Destinasi Wisata</h6>
                        <ul class="ps-3">
                            @foreach ($paket->proposalDestinasi as $pd)
                                <li>{{ $pd->destinasi->nama_destinasi ?? '-' }}</li>
                            @endforeach
                        </ul>

                        @if ($paket->fasilitas)
                            <hr>
                            <h6 class="fw-bold mb-2">Fasilitas</h6>
                            <p class="text-muted">{!! nl2br(e($paket->fasilitas)) !!}</p>
                        @endif

                        @if (!empty($paket->rundown) && count($paket->rundown) > 0)
                            <div id="rundown" class="mb-5">
                                <h4 class="font-weight-bold text-dark mb-3">Rundown Perjalanan (Susunan Acara)</h4>
                                <div class="table-responsive rounded border">
                                    <table class="table table-bordered table-hover mb-0">
                                        <thead class="thead-light">
                                            <tr>
                                                <th class="text-center font-weight-bold text-dark" style="width: 30%;">JAM
                                                </th>
                                                <th class="text-center font-weight-bold text-dark" style="width: 70%;">
                                                    KEGIATAN</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($paket->rundown as $item)
                                                <tr>
                                                    <td class="font-weight-bold text-dark align-middle">
                                                        {{ $item['jam'] ?? '-' }}</td>
                                                    <td class="text-secondary align-middle">{{ $item['kegiatan'] ?? '-' }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Form Pemesanan Langsung -->
            <div class="col-md-5">
                <div class="card card-round border-secondary">
                    <div class="card-header">
                        <h4 class="card-title fw-bold">Form Permintaan Booking</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('client.booking.store', $paket->uuid) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Nama Pemesan</label>
                                <input type="text" class="form-control" value="{{ Auth::user()->nama }}" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Nomor WhatsApp / Telepon</label>
                                <input type="text" name="telepon_pemesan" class="form-control" required
                                    placeholder="08xxxxxxxxxx">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Tanggal Keberangkatan (Min. H-7)</label>
                                <input type="date" id="tanggal_keberangkatan" name="tanggal_keberangkatan"
                                    class="form-control @error('tanggal_keberangkatan') is-invalid @enderror"
                                    min="{{ now()->addDays(7)->format('Y-m-d') }}" required>
                                @error('tanggal_keberangkatan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Jam Penjemputan</label>
                                <input type="time" name="jam_penjemputan" class="form-control" required
                                    placeholder="Waktu penjemputan rombongan">
                            </div>

                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Alamat Penjemputan</label>
                                <textarea name="alamat_penjemputan" class="form-control" rows="3" required
                                    placeholder="Alamat lengkap lokasi penjemputan rombongan"></textarea>
                            </div>
                            <div class="alert alert-secondary border-start border-4 border-warning small my-3">
                                <h6 class="fw-bold text-dark mb-3"><i class="fa fa-file-contract me-1"></i> Syarat &
                                    Ketentuan Pemesanan:</h6>
                                <ul class="ps-3 mb-0 text-muted">
                                    <li>DP minimal <strong>Rp 2.000.000</strong>
                                        sebagai komitmen pemesanan</li>
                                    <li>DP yang sudah dibayarkan <strong>tidak dapat dikembalikan (Non-Refundable)</strong>
                                        jika terjadi pembatalan.</li>
                                    <li>Pelunasan dilakukan <strong>maksimal H-3 sebelum hari
                                            keberangkatan</strong>. Apabila sampai H-3 belum melakukan pelunasan maka
                                        pemesanan otomatis dibatalkan sistem.</li>
                                    <li>Perubahan jadwal (Reschedule) dapat diajukan selama ketersediaan PO Bus pada tanggal
                                        baru masih ada.</li>
                                    <li>Harga paket wisata bersifat <strong>NET (Fixed Price)</strong>.</li>
                                </ul>
                            </div>

                            <button type="submit" class="btn btn-secondary btn-round w-100 fw-bold mb-3">
                                <i class="fa fa-paper-plane me-1"></i> Ajukan Booking Sekarang
                            </button>
                            <a href="{{ route('client.paket.index') }}" class="btn btn-outline-secondary btn-round w-100">
                                <i class="fa fa-arrow-left me-1"></i> Kembali ke Daftar Paket
                            </a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        const bookedDates = @json($bookedDates ?? []);
        const inputDate = document.getElementById('tanggal_keberangkatan');

        inputDate.addEventListener('input', function() {
            if (bookedDates.includes(this.value)) {
                alert(
                    'Tanggal ini sudah dipesan oleh rombongan lain untuk tujuan wisata ini. Silakan pilih tanggal lain.'
                );
                this.value = '';
            }
        });
    </script>
@endsection
