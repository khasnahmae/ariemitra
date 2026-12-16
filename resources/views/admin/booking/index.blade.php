@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <h3 class="fw-bold mb-4">Daftar Permintaan Pemesanan Client</h3>
        <div class="card card-round">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="basic-datatables" class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th>No Invoice</th>
                                <th>Pemesan</th>
                                <th>Paket</th>
                                <th>Tgl Keberangkatan</th>
                                <th>ALAMAT PENJEMPUTAN</th>
                                <th>JAM PENJEMPUTAN</th>
                                <th>Total Tagihan</th>
                                <th>Status</th>
                                <th class="text-end" style="width: 280px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($bookings as $b)
                                <tr>
                                    <td><strong class="text-primary">{{ $b->no_invoice ?? '-' }}</strong></td>
                                    <td>
                                        <strong>{{ $b->nama_pemesan ?? '-' }}</strong><br>
                                        <small class="text-muted">{{ $b->telepon_pemesan ?? '-' }}</small>
                                    </td>
                                    <td>{{ $b->tujuan_wisata ?? '-' }}</td>
                                    <td>{{ !empty($b->tanggal_keberangkatan) ? \Carbon\Carbon::parse($b->tanggal_keberangkatan)->format('d/m/Y') : '-' }}
                                    <td>{{ $b->alamat_penjemputan }}
                                    <td>{{ $b->jam_penjemputan }}
                                    </td>
                                    <td class="fw-bold text-success">
                                        Rp {{ number_format($b->biaya_sewa ?? 0, 0, ',', '.') }}
                                    </td>
                                    <td>
                                        @if (($b->status ?? '') == 'pending')
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @elseif(($b->status ?? '') == 'pending_verification')
                                            <span class="badge bg-info">Verifikasi Pembayaran</span>
                                        @elseif(($b->status ?? '') == 'booked')
                                            <span class="badge bg-success">Booked (DP Diterima)</span>
                                        @elseif(($b->status ?? '') == 'lunas')
                                            <span class="badge bg-primary">Lunas</span>
                                        @else
                                            <span class="badge bg-danger">Batal</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <div class="d-flex justify-content-end gap-1">

                                            <!-- 1. Modal Verifikasi Pembayaran -->
                                            <!-- 1. Modal Verifikasi Pembayaran -->
                                            @if (($b->status ?? '') == 'pending_verification')
                                                <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                                    data-bs-target="#modalVerifikasi{{ $b->id }}"
                                                    title="Verifikasi Pembayaran">
                                                    <i class="fa fa-check-circle me-1"></i> Verifikasi
                                                </button>

                                                @php
                                                    $nominalDraft =
                                                        $b->dp_2 > 0
                                                            ? $b->dp_2
                                                            : ($b->dp_1 > 0
                                                                ? $b->dp_1
                                                                : $b->biaya_sewa);

                                                    $fotoUrl =
                                                        !empty($b->bukti_pembayaran) &&
                                                        \Illuminate\Support\Str::startsWith($b->bukti_pembayaran, [
                                                            'http://',
                                                            'https://',
                                                        ])
                                                            ? $b->bukti_pembayaran
                                                            : asset('storage/' . $b->bukti_pembayaran);

                                                    // Normalisasi nomor telepon client ke format internasional 628xxx untuk WhatsApp
                                                    $rawPhone = preg_replace('/[^0-9]/', '', $b->telepon_pemesan ?? '');
                                                    if (\Illuminate\Support\Str::startsWith($rawPhone, '0')) {
                                                        $waPhone = '62' . substr($rawPhone, 1);
                                                    } elseif (\Illuminate\Support\Str::startsWith($rawPhone, '8')) {
                                                        $waPhone = '62' . $rawPhone;
                                                    } else {
                                                        $waPhone = $rawPhone;
                                                    }

                                                    $pesanWa = urlencode(
                                                        "Halo Kak *{$b->nama_pemesan}*, kami dari Admin *Arie Mitra Tour & Travel* ingin mengonfirmasi bukti pembayaran untuk pemesanan:\n\n" .
                                                            "• No. Invoice: *{$b->no_invoice}*\n" .
                                                            "• Paket Wisata: *{$b->tujuan_wisata}*\n" .
                                                            '• Nominal Tercatat: *Rp ' .
                                                            number_format($nominalDraft, 0, ',', '.') .
                                                            "*\n\n" .
                                                            'Terdapat ketidaksesuaian pada bukti/nominal pembayaran yang dikirim. Mohon konfirmasinya ya Kak, terima kasih.',
                                                    );
                                                    $waClientLink = "https://wa.me/{$waPhone}?text={$pesanWa}";
                                                @endphp

                                                <div class="modal fade" id="modalVerifikasi{{ $b->id }}"
                                                    tabindex="-1">
                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <div class="modal-content">
                                                            <form
                                                                action="{{ route('admin.booking.verifikasi-pembayaran', $b->uuid) }}"
                                                                method="POST">
                                                                @csrf
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title fw-bold">Verifikasi Pembayaran
                                                                    </h5>
                                                                    <button type="button" class="btn-close"
                                                                        data-bs-dismiss="modal"></button>
                                                                </div>
                                                                <div class="modal-body text-start">
                                                                    <p class="mb-1"><strong>Pemesan:</strong>
                                                                        {{ $b->nama_pemesan }}</p>
                                                                    <p class="mb-1"><strong>No. Telepon / WA:</strong>
                                                                        {{ $b->telepon_pemesan }}</p>
                                                                    <p class="mb-1"><strong>Metode:</strong>
                                                                        <span
                                                                            class="badge bg-secondary">{{ strtoupper($b->metode_pembayaran ?? 'TRANSFER') }}</span>
                                                                    </p>

                                                                    @if (!empty($b->bukti_pembayaran) && ($b->metode_pembayaran ?? '') == 'transfer')
                                                                        <div class="mb-3 mt-2">
                                                                            <label class="form-label fw-bold">Bukti
                                                                                Transfer:</label><br>
                                                                            <a href="{{ $fotoUrl }}" target="_blank">
                                                                                <img src="{{ $fotoUrl }}"
                                                                                    class="img-fluid rounded border shadow-sm"
                                                                                    style="max-height: 200px;"
                                                                                    alt="Bukti Transfer">
                                                                            </a>
                                                                        </div>
                                                                    @endif

                                                                    <div class="mb-3 mt-2">
                                                                        <label class="form-label fw-bold">Nominal Pembayaran
                                                                            Diterima (Rp)</label>
                                                                        <input type="number" name="jumlah_bayar"
                                                                            value="{{ (int) $nominalDraft }}"
                                                                            class="form-control" min="1" required>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer justify-content-between">
                                                                    @if (!empty($waPhone))
                                                                        <a href="{{ $waClientLink }}" target="_blank"
                                                                            class="btn btn-outline-danger">
                                                                            <i class="fab fa-whatsapp me-1"></i> Hubungi
                                                                            Client
                                                                        </a>
                                                                    @else
                                                                        <span class="text-muted small">No. WA tidak
                                                                            tersedia</span>
                                                                    @endif

                                                                    <button type="submit" class="btn btn-success">
                                                                        <i class="fa fa-check me-1"></i> Terima Pembayaran
                                                                    </button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif

                                            <!-- 3. Terima Tunai Langsung di Kantor -->
                                            @if (in_array($b->status ?? '', ['pending', 'booked']))
                                                <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal"
                                                    data-bs-target="#modalTunai{{ $b->id }}"
                                                    title="Terima Tunai di Kantor">
                                                    <i class="fa fa-money-bill-wave"></i> Bayar Tunai
                                                </button>

                                                <div class="modal fade" id="modalTunai{{ $b->id }}" tabindex="-1">
                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <form
                                                            action="{{ route('admin.booking.verifikasi-pembayaran', $b->uuid) }}"
                                                            method="POST" class="modal-content">
                                                            @csrf
                                                            <div class="modal-header">
                                                                <h5 class="modal-title fw-bold">Terima Pembayaran Tunai
                                                                    Kantor</h5>
                                                                <button type="button" class="btn-close"
                                                                    data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body text-start">
                                                                <p class="mb-1"><strong>Pemesan:</strong>
                                                                    {{ $b->nama_pemesan }}</p>
                                                                <p class="mb-2"><strong>Sisa Tagihan:</strong> Rp
                                                                    {{ number_format($b->sisa_pembayaran ?? 0, 0, ',', '.') }}
                                                                </p>
                                                                <hr>
                                                                <div class="mb-3">
                                                                    <label class="form-label fw-bold">Jumlah Pembayaran
                                                                        Tunai (Rp)</label>
                                                                    <input type="number" name="jumlah_bayar" min="100000"
                                                                        class="form-control"
                                                                        value="{{ (int) ($b->sisa_pembayaran ?? 0) }}"
                                                                        required>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary"
                                                                    data-bs-dismiss="modal">Batal</button>
                                                                <button type="submit" class="btn btn-success"><i
                                                                        class="fa fa-check me-1"></i> Simpan
                                                                    Pembayaran</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            @endif

                                            <!-- 4. Cetak Bukti Sewa -->
                                            @if (in_array($b->status ?? '', ['booked', 'lunas']))
                                                <a href="{{ route('admin.booking.cetak-bukti-sewa', $b->uuid) }}"
                                                    target="_blank" class="btn btn-secondary btn-sm"
                                                    title="Cetak Bukti Sewa">
                                                    <i class="fa fa-print me-1"></i> Bukti Sewa
                                                </a>
                                            @endif
                                            <!-- Badge Penanda Jika Ada Pengajuan Reschedule -->
                                            @if ($b->status_reschedule == 'pending')
                                                <div class="mt-1">
                                                    <span
                                                        class="badge bg-warning text-dark animate__animated animate__flash">
                                                        <i class="fa fa-exclamation-circle me-1"></i> Ajuan Reschedule ke
                                                        {{ \Carbon\Carbon::parse($b->tanggal_reschedule)->format('d/m/Y') }}
                                                    </span>
                                                </div>
                                            @endif

                                            <!-- Tombol Aksi Verifikasi Reschedule bagi Admin -->
                                            @if ($b->status_reschedule == 'pending')
                                                <button type="button" class="btn btn-sm btn-warning"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalCekReschedule{{ $b->id }}">
                                                    <i class="fa fa-calendar-check me-1"></i> Cek Reschedule
                                                </button>

                                                <!-- Modal Admin Cek Ketersediaan Tanggal & Persetujuan -->
                                                <div class="modal fade" id="modalCekReschedule{{ $b->id }}"
                                                    tabindex="-1">
                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title fw-bold">Pemeriksaan Ketersediaan
                                                                    Reschedule</h5>
                                                                <button type="button" class="btn-close"
                                                                    data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body text-start">
                                                                <p class="mb-1"><strong>Pemesan:</strong>
                                                                    {{ $b->nama_pemesan }}</p>
                                                                <p class="mb-1"><strong>Paket Wisata:</strong>
                                                                    {{ $b->tujuan_wisata }}</p>
                                                                <p class="mb-1"><strong>Jadwal Lama:</strong>
                                                                    {{ \Carbon\Carbon::parse($b->tanggal_keberangkatan)->format('d M Y') }}
                                                                </p>
                                                                <p class="mb-3"><strong>Pengajuan Tanggal Baru:</strong>
                                                                    <span
                                                                        class="badge bg-primary fs-6">{{ \Carbon\Carbon::parse($b->tanggal_reschedule)->format('d M Y') }}</span>
                                                                </p>

                                                                @php
                                                                    // Cek Otomatis Ketersediaan Tanggal di Sistem Admin
                                                                    $isBentrok = \App\Models\Booking::where(
                                                                        'tujuan_wisata',
                                                                        $b->tujuan_wisata,
                                                                    )
                                                                        ->where(
                                                                            'tanggal_keberangkatan',
                                                                            $b->tanggal_reschedule,
                                                                        )
                                                                        ->whereIn('status', ['booked', 'lunas'])
                                                                        ->where('id', '!=', $b->id)
                                                                        ->exists();
                                                                @endphp

                                                                @if ($isBentrok)
                                                                    <div class="alert alert-danger py-2 small">
                                                                        <i class="fa fa-times-circle me-1"></i>
                                                                        <strong>JADWAL BENTROK!</strong> Sudah ada rombongan
                                                                        lain yang memesan paket ini pada tanggal tersebut.
                                                                    </div>
                                                                @else
                                                                    <div class="alert alert-success py-2 small">
                                                                        <i class="fa fa-check-circle me-1"></i>
                                                                        <strong>JADWAL TERSEDIA!</strong> Belum ada
                                                                        pemesanan pada tanggal baru yang diajukan.
                                                                    </div>
                                                                @endif
                                                            </div>
                                                            <div class="modal-footer justify-content-between">
                                                                <!-- Form Tolak Reschedule -->
                                                                <form
                                                                    action="{{ route('admin.booking.approve-reschedule', $b->uuid) }}"
                                                                    method="POST">
                                                                    @csrf
                                                                    <input type="hidden" name="action" value="reject">
                                                                    <button type="submit" class="btn btn-danger"><i
                                                                            class="fa fa-times me-1"></i> Tolak</button>
                                                                </form>

                                                                <!-- Form Setujui Reschedule -->
                                                                <form
                                                                    action="{{ route('admin.booking.approve-reschedule', $b->uuid) }}"
                                                                    method="POST">
                                                                    @csrf
                                                                    <input type="hidden" name="action" value="approve">
                                                                    <button type="submit" class="btn btn-success"
                                                                        {{ $isBentrok ? 'disabled' : '' }}>
                                                                        <i class="fa fa-check me-1"></i> Setujui & Update
                                                                        Jadwal
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">Belum ada data pemesanan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
