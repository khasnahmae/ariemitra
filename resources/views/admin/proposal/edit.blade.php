@extends('layouts.admin')

@section('content')
    <style>
        .cursor-pointer {
            cursor: pointer;
        }

        .smart-sticky-active {
            position: fixed !important;
            top: 90px !important;
            z-index: 1020 !important;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15) !important;
            transition: width 0.1s ease, top 0.1s ease;
        }

        .selected-pills-container {
            display: flex !important;
            flex-wrap: wrap !important;
            gap: 0.5rem !important;
            margin-top: 0.5rem !important;
        }

        .selected-pill-item {
            display: inline-flex !important;
            align-items: center !important;
            gap: 0.25rem !important;
            padding: 0.35rem 0.65rem !important;
            font-size: 0.8125rem !important;
            font-weight: 500 !important;
            background-color: #f8f9fa !important;
            color: #212529 !important;
            border: 1px solid #dee2e6 !important;
            border-radius: 50rem !important;
        }

        .selected-pill-item .btn-close {
            font-size: 0.55rem !important;
        }

        .armada-option-item.active {
            background-color: #e9ecef !important;
            color: #000 !important;
            font-weight: 600;
        }
    </style>

    <div class="page-inner">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pb-4 gap-4">
            <div>
                <h4 class="card-title mb-0">Edit Katalog Paket Wisata: {{ $proposal->kode_proposal }}</h4>
            </div>
            <div class="ms-md-auto py-2 py-md-0">
                <a href="{{ route('admin.proposal.index') }}" class="btn btn-outline-secondary btn-round">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-1"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <h6 class="fw-bold mb-1"><i class="fas fa-exclamation-triangle me-1"></i> Terjadi Kesalahan Input:</h6>
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form action="{{ route('admin.proposal.update', $proposal->uuid ?? $proposal->id) }}" method="POST"
            id="form-proposal">
            @csrf
            @method('PUT')

            <div class="row align-items-start">
                <div class="col-lg-8">
                    <div class="card mb-3 border">
                        <div class="card-body">
                            <h6 class="fw-bold text-dark mb-3">Kategori Paket Wisata & Status</h6>
                            <div class="row g-3">
                                <div class="col-md-5">
                                    <label for="paket_wisata_id" class="form-label fw-bold">Pilih Kategori Paket Wisata
                                        <span class="text-danger">*</span></label>
                                    <select name="paket_wisata_id" id="paket_wisata_id" class="form-select" required>
                                        <option value="">-- Pilih Kategori Paket Wisata --</option>
                                        @foreach ($paketList as $pkt)
                                            <option value="{{ $pkt->id }}"
                                                {{ old('paket_wisata_id', $proposal->paket_wisata_id) == $pkt->id ? 'selected' : '' }}>
                                                Paket {{ $pkt->nomor_paket }} - {{ $pkt->nama_paket }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-bold">Sub Paket</label>
                                    <input type="text" class="form-control bg-light fw-bold"
                                        value="{{ $proposal->nama_sub_paket }}" readonly>
                                </div>
                                <div class="col-md-4">
                                    <label for="status" class="form-label fw-bold">Status Proposal <span
                                            class="text-danger">*</span></label>
                                    <select name="status" id="status" class="form-select fw-bold" required>
                                        <option value="draft"
                                            {{ old('status', $proposal->status) == 'draft' ? 'selected' : '' }}>Draft
                                        </option>
                                        <option value="publish"
                                            {{ old('status', $proposal->status) == 'publish' ? 'selected' : '' }}>publish
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- BLOCK DURASI & JADWAL BERANGKAT -->
                    <div class="card mb-3 border">
                        <div class="card-body">
                            <h6 class="fw-bold text-dark mb-3">Durasi & Jadwal Keberangkatan</h6>
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label for="waktu_berangkat" class="form-label fw-bold">Berangkat<span
                                            class="text-danger">*</span></label>
                                    <select name="waktu_berangkat" id="waktu_berangkat" class="form-select" required>
                                        <option value="pagi"
                                            {{ old('waktu_berangkat', $proposal->waktu_berangkat ?? 'pagi') == 'pagi' ? 'selected' : '' }}>
                                            Pagi</option>
                                        <option value="malam"
                                            {{ old('waktu_berangkat', $proposal->waktu_berangkat ?? 'pagi') == 'malam' ? 'selected' : '' }}>
                                            Malam</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="is_menginap" class="form-label fw-bold">Opsi Menginap<span
                                            class="text-danger">*</span></label>
                                    <select name="is_menginap" id="is_menginap" class="form-select" required>
                                        <option value="tidak"
                                            {{ old('is_menginap', $proposal->is_menginap ?? 'tidak') == 'tidak' ? 'selected' : '' }}>
                                            Tidak Menginap (1H)</option>
                                        <option value="ya"
                                            {{ old('is_menginap', $proposal->is_menginap ?? 'tidak') == 'ya' ? 'selected' : '' }}>
                                            Menginap (Multi-Hari)</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="jumlah_hari" class="form-label fw-bold">Jumlah Hari <span
                                            class="text-danger">*</span></label>
                                    <input type="number" name="jumlah_hari" id="jumlah_hari" class="form-control"
                                        min="1" value="{{ old('jumlah_hari', $proposal->jumlah_hari ?? 1) }}"
                                        required>
                                </div>
                                <div class="col-md-3">
                                    <label for="jumlah_malam" class="form-label fw-bold">Jumlah Malam <span
                                            class="text-danger">*</span></label>
                                    <input type="number" name="jumlah_malam" id="jumlah_malam" class="form-control"
                                        min="0" value="{{ old('jumlah_malam', $proposal->jumlah_malam ?? 0) }}"
                                        required>
                                    <small class="text-primary fw-semibold" id="durasi-helper-text"
                                        style="font-size: 11px;"></small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- BLOCK PESERTA & ARMADA -->
                    @php
                        $selectedArmada = $proposal->proposalArmada->first();
                        $currentArmadaId = old('armada_id', $selectedArmada->armada_id ?? '');
                        $initialArmada = $armadaList->firstWhere('id', $currentArmadaId);
                        $initialSewa = (int) ($initialArmada->harga_sewa ?? ($selectedArmada->sewa_snapshot ?? 0));
                    @endphp
                    <div class="card mb-3 border">
                        <div class="card-body">
                            <h6 class="fw-bold text-dark mb-3">Peserta & Unit Bus</h6>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label for="jumlah_peserta" class="form-label fw-bold">Jumlah Peserta <span
                                            class="text-danger">*</span></label>
                                    <input type="number" name="jumlah_peserta" id="jumlah_peserta"
                                        class="form-control calc-trigger" min="1"
                                        value="{{ old('jumlah_peserta', $proposal->jumlah_peserta) }}" required>
                                </div>

                                <!-- SEARCHABLE DROPDOWN ARMADA -->
                                <div class="col-md-8">
                                    <label class="form-label fw-bold">Pilih Jenis Armada & Rute Bus <span
                                            class="text-danger">*</span></label>
                                    <input type="hidden" name="armada_id" id="armada_id"
                                        value="{{ $currentArmadaId }}" data-sewa="{{ $initialSewa }}"
                                        data-seat="{{ $initialArmada->kapasitas ?? 0 }}"
                                        data-solar="{{ $initialArmada->is_include_solar ?? 'ya' }}">

                                    <div class="dropdown w-100" id="armadaDropdownWrapper">
                                        <button type="button"
                                            class="form-select text-start d-flex align-items-center justify-content-between"
                                            data-bs-toggle="dropdown" id="armadaDropdownBtn">
                                            <span id="armadaPlaceholder"
                                                class="{{ $initialArmada ? 'text-dark fw-semibold' : 'text-muted' }} text-truncate pe-2">
                                                @if ($initialArmada)
                                                    {{ $initialArmada->jenis_armada }} - {{ $initialArmada->nama_po }}
                                                    ({{ $initialArmada->kapasitas }} Seat) •
                                                    {{ $initialArmada->rute_tujuan }}
                                                @else
                                                    -- Pilih Unit Armada & Rute --
                                                @endif
                                            </span>
                                        </button>
                                        <div class="dropdown-menu w-100 p-2 shadow"
                                            style="max-height: 360px; overflow-y: auto;">
                                            <div class="mb-2 position-relative">
                                                <i
                                                    class="fa fa-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                                                <input type="text" class="form-control ps-5" id="searchArmada"
                                                    placeholder="Cari jenis bus, PO, seat, atau rute tujuan..."
                                                    autocomplete="off">
                                            </div>
                                            <div id="armadaOptions">
                                                @foreach ($armadaList as $arm)
                                                    @php
                                                        $labelArmada = "{$arm->jenis_armada} - {$arm->nama_po} ({$arm->kapasitas} Seat) • {$arm->rute_tujuan}";
                                                        $searchKey = strtolower(
                                                            "{$arm->jenis_armada} {$arm->nama_po} {$arm->kapasitas} {$arm->rute_tujuan}",
                                                        );
                                                    @endphp
                                                    <div class="dropdown-item rounded py-2 px-2 cursor-pointer armada-option-item {{ $currentArmadaId == $arm->id ? 'active' : '' }}"
                                                        data-id="{{ $arm->id }}" data-name="{{ $searchKey }}"
                                                        data-label="{{ $labelArmada }}"
                                                        data-sewa="{{ $arm->harga_sewa }}"
                                                        data-seat="{{ $arm->kapasitas }}"
                                                        data-solar="{{ $arm->is_include_solar }}">
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <span class="fw-bold text-dark">
                                                                {{ $arm->jenis_armada }} - {{ $arm->nama_po }}
                                                                ({{ $arm->kapasitas }} Seat)
                                                            </span>
                                                            <span
                                                                class="badge {{ $arm->is_include_solar === 'ya' ? 'bg-success' : 'bg-warning text-dark' }}"
                                                                style="font-size: 10px;">
                                                                {{ $arm->is_include_solar === 'ya' ? 'Inc. Solar' : 'Non-Solar' }}
                                                            </span>
                                                        </div>
                                                        <div class="small text-muted mt-1">
                                                            Rute: <strong
                                                                class="text-primary">{{ $arm->rute_tujuan }}</strong>
                                                            {{-- &bull; Tarif 1 Hari: <strong class="text-dark">Rp
                                                                {{ number_format($arm->harga_sewa, 0, ',', '.') }}</strong> --}}
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                            <div id="emptyArmada" class="text-center text-muted py-3 d-none">
                                                <small>Armada tidak ditemukan.</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <label for="jumlah_unit_armada" class="form-label fw-bold">Jumlah Unit <span
                                            class="text-danger">*</span></label>
                                    <input type="number" name="jumlah_unit_armada" id="jumlah_unit_armada"
                                        class="form-control calc-trigger" min="1"
                                        value="{{ old('jumlah_unit_armada', $selectedArmada->jumlah_unit ?? 1) }}"
                                        required>
                                </div>

                                <div class="col-md-8">
                                    <label for="harga_sewa_armada" class="form-label fw-bold">
                                        Tarif Sewa Dasar / Unit (1 Hari)
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text">Rp</span>
                                        <input type="number" id="harga_sewa_armada"
                                            class="form-control bg-light fw-bold" value="{{ $initialSewa }}" disabled>
                                    </div>
                                    {{-- <small class="text-muted d-block mt-1" style="font-size: 11px;">
                                        Otomatis mengikuti tarif master armada & rute yang dipilih (terkunci).
                                    </small> --}}
                                </div>

                                <div class="col-12 d-none" id="capacity-error-wrapper">
                                    <div class="alert alert-danger py-2 mb-0 d-flex align-items-center gap-2">
                                        <i class="fas fa-exclamation-circle fa-lg"></i>
                                        <span id="capacity-error-msg" class="fw-bold small"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- RUTE TOL & DESTINASI -->
                    <div class="card mb-3 border">
                        <div class="card-body">
                            @php $selectedTol = $proposal->proposalTol->pluck('rute_tol_id')->toArray(); @endphp
                            <div class="mb-3">
                                <label class="form-label fw-bold mb-1">Pilih Rute Jalur Tol PP</label>
                                <div class="dropdown w-100">
                                    <button type="button"
                                        class="form-select text-start d-flex align-items-center justify-content-between"
                                        data-bs-toggle="dropdown" data-bs-auto-close="outside" id="ruteTolDropdown">
                                        <span id="ruteTolPlaceholder" class="text-muted">Pilih rute tol...</span>
                                        <span id="ruteTolCount" class="badge bg-success d-none">0</span>
                                    </button>
                                    <div class="dropdown-menu w-100 p-2 shadow"
                                        style="max-height: 380px; overflow-y: auto;">
                                        <div class="mb-2 position-relative">
                                            <i
                                                class="fa fa-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                                            <input type="text" class="form-control ps-5" id="searchRuteTol"
                                                placeholder="Cari rute tol..." autocomplete="off">
                                        </div>
                                        <div id="ruteTolOptions">
                                            @foreach ($ruteTolList as $tol)
                                                <div class="dropdown-item rounded d-flex align-items-center justify-content-between py-2 px-2 cursor-pointer select-option"
                                                    data-name="{{ strtolower($tol->nama_rute) }}">
                                                    <div class="d-flex align-items-center gap-2 flex-grow-1">
                                                        <input type="checkbox"
                                                            class="form-check-input m-0 calc-trigger tol-checkbox"
                                                            name="rute_tol_ids[]" value="{{ $tol->id }}"
                                                            data-tarif="{{ $tol->tarif_total }}"
                                                            id="tol_{{ $tol->id }}"
                                                            {{ in_array($tol->id, old('rute_tol_ids', $selectedTol)) ? 'checked' : '' }}>
                                                        <label for="tol_{{ $tol->id }}"
                                                            class="text-dark option-label-text mb-0 cursor-pointer">{{ $tol->nama_rute }}</label>
                                                    </div>
                                                    <small class="text-success fw-bold text-nowrap ms-2">Rp
                                                        {{ number_format($tol->tarif_total, 0, ',', '.') }}</small>
                                                </div>
                                            @endforeach
                                        </div>
                                        <div id="emptyRuteTol" class="text-center text-muted py-3 d-none"><small>Rute tol
                                                tidak ditemukan.</small></div>
                                    </div>
                                </div>
                                <div id="selectedRuteTol" class="selected-pills-container"></div>
                            </div>

                            @php $selectedDestinasi = $proposal->proposalDestinasi->pluck('destinasi_id')->toArray(); @endphp
                            <div class="mb-3">
                                <label class="form-label fw-bold mb-1">Pilih Destinasi Wisata <span
                                        class="text-danger">*</span></label>
                                <div class="dropdown w-100">
                                    <button type="button"
                                        class="form-select text-start d-flex align-items-center justify-content-between"
                                        data-bs-toggle="dropdown" data-bs-auto-close="outside" id="destinasiDropdown">
                                        <span id="destinasiPlaceholder" class="text-muted">Pilih destinasi
                                            wisata...</span>
                                        <span id="destinasiCount" class="badge bg-secondary d-none">0</span>
                                    </button>
                                    <div class="dropdown-menu w-100 p-2 shadow"
                                        style="max-height: 350px; overflow-y: auto;">
                                        <div class="mb-2 position-relative">
                                            <i
                                                class="fa fa-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                                            <input type="text" class="form-control ps-5" id="searchDestinasi"
                                                placeholder="Cari destinasi wisata..." autocomplete="off">
                                        </div>
                                        <div id="destinasiOptions">
                                            @foreach ($destinasiList as $dest)
                                                <label
                                                    class="dropdown-item rounded d-flex align-items-center justify-content-between py-2 px-2 cursor-pointer select-option"
                                                    data-name="{{ strtolower($dest->nama_destinasi) }}">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <input type="checkbox" class="form-check-input m-0 calc-trigger"
                                                            name="destinasi_ids[]" value="{{ $dest->id }}"
                                                            id="dest_{{ $dest->id }}"
                                                            data-htm="{{ $dest->htm_per_orang }}"
                                                            {{ in_array($dest->id, old('destinasi_ids', $selectedDestinasi)) ? 'checked' : '' }}>
                                                        <span
                                                            class="text-dark option-label-text">{{ $dest->nama_destinasi }}
                                                            ({{ $dest->lokasi }})
                                                        </span>
                                                    </div>
                                                    <small class="text-muted text-nowrap ms-2">HTM: <span
                                                            class="text-secondary fw-bold">Rp
                                                            {{ number_format($dest->htm_per_orang, 0, ',', '.') }}</span>/pax</small>
                                                </label>
                                            @endforeach
                                        </div>
                                        <div id="emptyDestinasi" class="text-center text-muted py-3 d-none">
                                            <div class="small">Destinasi tidak ditemukan.</div>
                                        </div>
                                    </div>
                                </div>
                                <div id="selectedDestinasi" class="selected-pills-container"></div>
                            </div>
                        </div>
                    </div>

                    <!-- STANDAR FIXED COSTS FIELD -->
                    @php
                        $compFixed = $proposal->proposalBiayaKomponen
                            ->where('kategori', 'fixed')
                            ->pluck('nominal_satuan', 'nama_komponen')
                            ->toArray();
                        $compVar = $proposal->proposalBiayaKomponen
                            ->where('kategori', 'variable')
                            ->pluck('nominal_satuan', 'nama_komponen')
                            ->toArray();
                    @endphp
                    <div class="card mb-3 border">
                        <div class="card-body">
                            <h6 class="fw-bold text-dark mb-3">Biaya Operasional Per Group</h6>
                            <div class="col g-2">
                                <div class="col-md-12 mb-3 d-none" id="field-sewa-tambahan-wrapper">
                                    <label class="small text-danger mb-1 fw-bold">
                                        Biaya Tambahan Sewa Armada Karena Lebih dari 1 Hari
                                        <span class="text-muted fw-normal" id="info-sewa-tambahan"></span>
                                    </label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text">Rp</span>
                                        <input type="number" name="biaya_sewa_tambahan" id="biaya_sewa_tambahan"
                                            class="form-control fw-bold calc-trigger fixed-nominal" min="0"
                                            value="{{ old('biaya_sewa_tambahan', (int) ($compFixed['Tambahan Sewa Armada'] ?? 0)) }}">
                                    </div>
                                    {{-- <small class="text-muted" style="font-size: 11px;">
                                        Default terisi otomatis dari tarif sewa 1 hari × hari tambahan, dapat disesuaikan
                                        manual.
                                    </small> --}}
                                </div>
                                <div class="col-md-12 mb-3 d-none" id="field-bbm-wrapper">
                                    <label class="small text-danger mb-1 fw-bold">Biaya BBM / Solar (Bus Non-Inc)</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text">Rp</span>
                                        <input type="number" name="biaya_bbm" id="biaya_bbm"
                                            class="form-control calc-trigger fixed-nominal"
                                            value="{{ old('biaya_bbm', (int) ($compFixed['BBM / Solar'] ?? 0)) }}">
                                    </div>
                                </div>
                                <div class="col-md-12 mb-3 d-none" id="field-penginapan-wrapper">
                                    <label class="small text-danger mb-1 fw-bold">Biaya Penginapan / Hotel</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text">Rp</span>
                                        <input type="number" name="biaya_penginapan" id="biaya_penginapan"
                                            class="form-control calc-trigger fixed-nominal"
                                            value="{{ old('biaya_penginapan', (int) ($compFixed['Biaya Penginapan / Hotel'] ?? 0)) }}">
                                    </div>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label class="small text-muted mb-1 fw-bold">Tip Supir & Co-Driver</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text">Rp</span>
                                        <input type="number" name="biaya_tip_driver"
                                            class="form-control calc-trigger fixed-nominal"
                                            value="{{ old('biaya_tip_driver', (int) ($compFixed['Tip Supir & Co-Driver'] ?? 400000)) }}">
                                    </div>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label class="small text-muted mb-1 fw-bold">Tour Leader / Guide</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text">Rp</span>
                                        <input type="number" name="biaya_tour_leader" id="biaya_tour_leader"
                                            class="form-control calc-trigger fixed-nominal"
                                            value="{{ old('biaya_tour_leader', (int) ($compFixed['Tour Leader / Guide'] ?? 400000)) }}">
                                    </div>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label class="small text-muted mb-1 fw-bold">Biaya Parkir & Retribusi</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text">Rp</span>
                                        <input type="number" name="biaya_parkir"
                                            class="form-control calc-trigger fixed-nominal"
                                            value="{{ old('biaya_parkir', (int) ($compFixed['Biaya Parkir & Retribusi'] ?? 200000)) }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- STANDAR VARIABLE COSTS FIELD -->
                    <div class="card mb-3 border">
                        <div class="card-body">
                            <h6 class="fw-bold text-dark mb-3">Biaya Operasioanl Per Pax</h6>
                            <div class="row g-2">
                                <div class="col-md-4">
                                    <label class="small text-muted mb-1 fw-bold">Biaya Snack</label>
                                    <div class="input-group input-group-sm mb-1">
                                        <span class="input-group-text">Rp</span>
                                        <input type="number" name="harga_snack" id="harga_snack"
                                            class="form-control calc-trigger"
                                            value="{{ old('harga_snack', (int) ($compVar['Harga Snack'] ?? 10000)) }}">
                                    </div>
                                    <div class="input-group input-group-sm">
                                        <input type="number" name="jumlah_snack" id="jumlah_snack"
                                            class="form-control calc-trigger"
                                            value="{{ old('jumlah_snack', (int) ($compVar['Jumlah Snack'] ?? 1)) }}"
                                            min="0">
                                        <span class="input-group-text">x Snack</span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="small text-muted mb-1 fw-bold">Biaya Makan</label>
                                    <div class="input-group input-group-sm mb-1">
                                        <span class="input-group-text">Rp</span>
                                        <input type="number" name="harga_makan" id="harga_makan"
                                            class="form-control calc-trigger"
                                            value="{{ old('harga_makan', (int) ($compVar['Harga Makan'] ?? 35000)) }}">
                                    </div>
                                    <div class="input-group input-group-sm">
                                        <input type="number" name="jumlah_makan" id="jumlah_makan"
                                            class="form-control calc-trigger"
                                            value="{{ old('jumlah_makan', (int) ($compVar['Jumlah Makan'] ?? 1)) }}"
                                            min="0">
                                        <span class="input-group-text">x Makan</span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="small text-muted mb-1 fw-bold">Asuransi Perjalanan</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text">Rp</span>
                                        <input type="number" name="biaya_asuransi" id="biaya_asuransi"
                                            class="form-control calc-trigger var-nominal"
                                            value="{{ old('biaya_asuransi', (int) ($compVar['Asuransi Perjalanan'] ?? 5000)) }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- DYNAMIC ADDITIONAL COSTS -->
                    <div class="card mb-3 border">
                        <div class="card-body">
                            <div class="mb-3">
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <label class="form-label fw-bold mb-0">Biaya lain-lain Per Group</label>
                                        <button type="button" class="btn btn-xs btn-outline-secondary btn-round"
                                            id="add-fixed-btn">
                                            <i class="fas fa-plus me-1"></i>Tambah Baris
                                        </button>
                                    </div>
                                    <div id="wrapper-fixed-cost">
                                        @php
                                            $stdFixedKeys = [
                                                'Tambahan Sewa Armada',
                                                'BBM / Solar',
                                                'Biaya Penginapan / Hotel',
                                                'Tip Supir & Co-Driver',
                                                'Tour Leader / Guide',
                                                'Biaya Parkir & Retribusi',
                                            ];
                                            $customFixedList = $proposal->proposalBiayaKomponen
                                                ->where('kategori', 'fixed')
                                                ->reject(fn($i) => in_array($i->nama_komponen, $stdFixedKeys))
                                                ->values();
                                        @endphp
                                        @foreach ($customFixedList as $index => $item)
                                            <div class="row g-2 mb-2 fixed-item align-items-center">
                                                <div class="col-md-6">
                                                    <input type="text"
                                                        name="komponen_fixed[{{ $index }}][nama]"
                                                        class="form-control form-control-sm"
                                                        value="{{ $item->nama_komponen }}">
                                                </div>
                                                <div class="col-md-5">
                                                    <div class="input-group input-group-sm">
                                                        <span class="input-group-text">Rp</span>
                                                        <input type="number"
                                                            name="komponen_fixed[{{ $index }}][nominal]"
                                                            class="form-control calc-trigger fixed-nominal"
                                                            value="{{ (int) $item->nominal_satuan }}">
                                                    </div>
                                                </div>
                                                <div class="col-md-1 text-end">
                                                    <button type="button"
                                                        class="btn btn-xs btn-link text-danger remove-row-btn"><i
                                                            class="fas fa-trash"></i></button>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <hr>

                                <div>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <label class="form-label fw-bold mb-0">Biaya lain-lain Per Pax</label>
                                        <button type="button" class="btn btn-xs btn-outline-secondary btn-round"
                                            id="add-var-btn">
                                            <i class="fas fa-plus me-1"></i>Tambah Baris
                                        </button>
                                    </div>
                                    <div id="wrapper-var-cost">
                                        @php
                                            $stdVarKeys = [
                                                'Harga Snack',
                                                'Jumlah Snack',
                                                'Harga Makan',
                                                'Jumlah Makan',
                                                'Asuransi Perjalanan',
                                            ];
                                            $customVarList = $proposal->proposalBiayaKomponen
                                                ->where('kategori', 'variable')
                                                ->reject(fn($i) => in_array($i->nama_komponen, $stdVarKeys))
                                                ->values();
                                        @endphp
                                        @foreach ($customVarList as $index => $item)
                                            <div class="row g-2 mb-2 var-item align-items-center">
                                                <div class="col-md-6">
                                                    <input type="text" name="komponen_var[{{ $index }}][nama]"
                                                        class="form-control form-control-sm"
                                                        value="{{ $item->nama_komponen }}">
                                                </div>
                                                <div class="col-md-5">
                                                    <div class="input-group input-group-sm">
                                                        <span class="input-group-text">Rp</span>
                                                        <input type="number"
                                                            name="komponen_var[{{ $index }}][nominal]"
                                                            class="form-control calc-trigger var-nominal"
                                                            value="{{ (int) $item->nominal_satuan }}">
                                                    </div>
                                                </div>
                                                <div class="col-md-1 text-end">
                                                    <button type="button"
                                                        class="btn btn-xs btn-link text-danger remove-row-btn"><i
                                                            class="fas fa-trash"></i></button>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- RUNDOWN ACARA / SUSUNAN KEGIATAN -->
                    @php
                        $rundownList = old('rundown', $proposal->rundown ?? []);
                    @endphp
                    <div class="card mb-3 border">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <h6 class="fw-bold text-dark mb-0">Rundown Perjalanan</h6>
                                    {{-- <small class="text-muted">Susunan jadwal jam dan kegiatan selama perjalanan
                                        wisata.</small> --}}
                                </div>
                                <button type="button" class="btn btn-xs btn-outline-primary btn-round"
                                    id="add-rundown-btn">
                                    <i class="fas fa-plus me-1"></i>Tambah Jadwal
                                </button>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width: 30%;">JAM</th>
                                            <th style="width: 62%;">KEGIATAN</th>
                                            <th style="width: 8%;" class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="wrapper-rundown">
                                        @forelse ($rundownList as $rIndex => $item)
                                            <tr class="rundown-item">
                                                <td>
                                                    <input type="text" name="rundown[{{ $rIndex }}][jam]"
                                                        class="form-control form-control-sm"
                                                        value="{{ $item['jam'] ?? '' }}"
                                                        placeholder="Contoh: 06.00 - 06.30 WIB">
                                                </td>
                                                <td>
                                                    <input type="text" name="rundown[{{ $rIndex }}][kegiatan]"
                                                        class="form-control form-control-sm"
                                                        value="{{ $item['kegiatan'] ?? '' }}"
                                                        placeholder="Contoh: Persiapan pemberangkatan">
                                                </td>
                                                <td class="text-center">
                                                    <button type="button"
                                                        class="btn btn-xs btn-link text-danger remove-rundown-btn">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr class="rundown-item">
                                                <td>
                                                    <input type="text" name="rundown[0][jam]"
                                                        class="form-control form-control-sm"
                                                        placeholder="Contoh: 06.00 - 06.30 WIB">
                                                </td>
                                                <td>
                                                    <input type="text" name="rundown[0][kegiatan]"
                                                        class="form-control form-control-sm"
                                                        placeholder="Contoh: Persiapan pemberangkatan">
                                                </td>
                                                <td class="text-center">
                                                    <button type="button"
                                                        class="btn btn-xs btn-link text-danger remove-rundown-btn">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Profit Margin -->
                    <div class="card mb-3 border-success">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-7">
                                    <h6 class="fw-bold text-success mb-1">Target Profit Margin Per Pax <span
                                            class="text-danger">*</span></h6>
                                    <p class="text-muted small mb-0">Nominal keuntungan bersih yang diambil per peserta.
                                    </p>
                                </div>
                                <div class="col-md-5">
                                    <div class="input-group">
                                        <span class="input-group-text bg-success text-white fw-bold">Rp</span>
                                        <input type="number" name="margin_per_pax" id="margin_per_pax"
                                            class="form-control form-control-lg fw-bold text-success calc-trigger"
                                            min="0"
                                            value="{{ old('margin_per_pax', (int) $proposal->margin_per_pax) }}" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- PREVIEW HASIL SINKRONISASI FASILITAS -->
                    <div class="mb-3">
                        <label for="fasilitas" class="form-label fw-bold">Fasilitas</label>
                        <textarea name="fasilitas" id="fasilitas" class="form-control bg-light" rows="5" readonly>{{ old('fasilitas', $proposal->fasilitas) }}</textarea>
                    </div>
                </div>

                <!-- STICKY SIMULATION CARD CONTAINER -->
                <div class="col-lg-4" id="sticky-column-parent">
                    <div class="card border-secondary shadow" id="sticky-calculator">
                        <div class="card-header bg-secondary text-white rounded-top">
                            <div class="card-title text-white mb-0 d-flex align-items-center justify-content-between"
                                style="font-size: 15px;">
                                <span><i class="fas fa-calculator me-2"></i>Simulasi Penawaran</span>
                                <span class="badge bg-white text-secondary fw-bold" style="font-size: 9px;">LIVE
                                    EDIT</span>
                            </div>
                        </div>
                        <div class="card-body p-3">
                            <div class="mb-3 pb-2 border-bottom">
                                <span class="text-muted small">Peserta & Jadwal:</span>
                                <div class="d-flex justify-content-between align-items-center mt-1">
                                    <h6 class="fw-bold text-dark mb-0" id="disp-total-peserta">
                                        {{ $proposal->jumlah_peserta }} Pax</h6>
                                    <span class="badge bg-light text-dark border"
                                        id="disp-durasi-badge">{{ $proposal->jumlah_hari }}H
                                        {{ $proposal->jumlah_malam }}M •
                                        {{ strtoupper($proposal->waktu_berangkat ?? 'PAGI') }}</span>
                                </div>
                            </div>

                            <div class="mb-3 pb-2 border-bottom">
                                <div class="mb-1">
                                    <span class="text-muted small">Total Biaya Operasional:</span>
                                    <h6 class="fw-bold text-dark mb-0" id="disp-total-biaya">Rp 0</h6>
                                </div>
                                <small class="text-muted font-italic d-block text-start" id="disp-biaya-per-pax"
                                    style="font-size: 11px;">(Modal/Pax: Rp 0)</small>
                            </div>

                            <div class="mb-3 pb-2 border-bottom">
                                <span class="text-muted d-block small">Target Profit Margin / Pax:</span>
                                <h6 class="fw-bold text-success mb-0" id="disp-margin-pax">Rp 0</h6>
                            </div>

                            <div class="p-3 bg-light rounded border mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="text-muted small fw-bold text-uppercase" style="font-size: 11px;">Harga /
                                        Pax:</span>
                                    <h3 class="fw-extrabold text-secondary mb-0" id="disp-final-pax">Rp 0</h3>
                                </div>
                            </div>

                            <button type="submit" id="submit-btn"
                                class="btn btn-secondary btn-round w-100 font-weight-bold shadow-sm mb-2">
                                <i class="fas fa-save me-1"></i> Perbarui Proposal
                            </button>
                            <a href="{{ route('admin.proposal.index') }}"
                                class="btn btn-outline-secondary btn-round w-100">
                                Batal
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- SCRIPT REAL-TIME TRIGGERS & DYNAMIC STICKY LISTENER -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            let fixedIndex = {{ count($customFixedList ?? []) }};
            let varIndex = {{ count($customVarList ?? []) }};
            // Saat edit dibuka, pertahankan nilai sewa tambahan tersimpan sampai user mengubah durasi/armada
            let isSewaTambahanManual = true;

            const waktuBerangkatSelect = document.getElementById('waktu_berangkat');
            const isMenginapSelect = document.getElementById('is_menginap');
            const jumlahHariInput = document.getElementById('jumlah_hari');
            const jumlahMalamInput = document.getElementById('jumlah_malam');
            const armadaInput = document.getElementById('armada_id');
            const hargaSewaArmadaInput = document.getElementById('harga_sewa_armada');
            const inputSewaTambahan = document.getElementById('biaya_sewa_tambahan');
            const submitBtn = document.getElementById('submit-btn');

            const stickyCard = document.getElementById('sticky-calculator');
            const stickyParent = document.getElementById('sticky-column-parent');

            function handleStickyPosition() {
                if (window.innerWidth < 992) {
                    stickyCard.classList.remove('smart-sticky-active');
                    stickyCard.style.width = '100%';
                    return;
                }

                const parentRect = stickyParent.getBoundingClientRect();

                if (parentRect.top <= 90) {
                    if (!stickyCard.classList.contains('smart-sticky-active')) {
                        stickyCard.style.width = parentRect.width + 'px';
                        stickyCard.classList.add('smart-sticky-active');
                    } else {
                        stickyCard.style.width = parentRect.width + 'px';
                    }
                } else {
                    stickyCard.classList.remove('smart-sticky-active');
                    stickyCard.style.width = '100%';
                }
            }

            window.addEventListener('scroll', handleStickyPosition, {
                passive: true
            });
            window.addEventListener('resize', handleStickyPosition);

            let scrollableParent = stickyParent.parentElement;
            while (scrollableParent && scrollableParent !== document.body) {
                const computedStyle = window.getComputedStyle(scrollableParent);
                if (computedStyle.overflowY === 'auto' || computedStyle.overflowY === 'scroll') {
                    scrollableParent.addEventListener('scroll', handleStickyPosition, {
                        passive: true
                    });
                }
                scrollableParent = scrollableParent.parentElement;
            }

            function formatRupiah(number) {
                return new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    maximumFractionDigits: 0
                }).format(number);
            }

            // --- SINKRONISASI DURASI HARI & MALAM YANG FLEKSIBEL ---
            function updateDurasiState(isModeChanged = false) {
                const isMenginap = isMenginapSelect.value === 'ya';
                const helperText = document.getElementById('durasi-helper-text');

                if (!isMenginap) {
                    jumlahHariInput.value = 1;
                    jumlahMalamInput.value = 0;
                    jumlahHariInput.readOnly = true;
                    jumlahMalamInput.readOnly = true;
                    jumlahMalamInput.min = 0;
                    helperText.innerText = 'Paket 1 Hari (PP)';
                    return;
                }

                jumlahHariInput.readOnly = false;
                jumlahMalamInput.readOnly = false;
                jumlahHariInput.min = 1;
                jumlahMalamInput.min = 1;

                if (isModeChanged) {
                    if ((parseInt(jumlahHariInput.value) || 1) < 2) {
                        jumlahHariInput.value = 2;
                    }
                    if ((parseInt(jumlahMalamInput.value) || 0) < 1) {
                        jumlahMalamInput.value = 1;
                    }
                }

                const hari = Math.max(parseInt(jumlahHariInput.value) || 1, 1);
                const malam = Math.max(parseInt(jumlahMalamInput.value) || 1, 1);
                helperText.innerText = `Format: ${hari} Hari ${malam} Malam`;
            }

            waktuBerangkatSelect.addEventListener('change', recalculate);

            isMenginapSelect.addEventListener('change', function() {
                isSewaTambahanManual = false;
                updateDurasiState(true);
                recalculate();
            });

            jumlahHariInput.addEventListener('input', function() {
                if (this.value !== '') {
                    isSewaTambahanManual = false;
                    updateDurasiState(false);
                    recalculate();
                }
            });
            jumlahHariInput.addEventListener('change', function() {
                if ((parseInt(this.value) || 0) < 1) this.value = 1;
                isSewaTambahanManual = false;
                updateDurasiState(false);
                recalculate();
            });

            jumlahMalamInput.addEventListener('input', function() {
                if (this.value !== '') {
                    updateDurasiState(false);
                    recalculate();
                }
            });
            jumlahMalamInput.addEventListener('change', function() {
                if (isMenginapSelect.value === 'ya' && (parseInt(this.value) || 0) < 1) {
                    this.value = 1;
                }
                updateDurasiState(false);
                recalculate();
            });

            inputSewaTambahan.addEventListener('input', function() {
                isSewaTambahanManual = true;
            });

            // --- LOGIKA MENGINAP & DEFAULT TARIF SEWA / 1 HARI ---
            function handleMenginapLogic() {
                const isMenginap = isMenginapSelect.value === 'ya';
                const fieldPenginapan = document.getElementById('field-penginapan-wrapper');
                const fieldSewaTambahan = document.getElementById('field-sewa-tambahan-wrapper');
                const infoSewaTambahan = document.getElementById('info-sewa-tambahan');

                if (isMenginap) {
                    fieldPenginapan.classList.remove('d-none');
                    fieldSewaTambahan.classList.remove('d-none');

                    const hari = Math.max(parseInt(jumlahHariInput.value) || 1, 1);
                    const extraDays = Math.max(hari - 1, 1);
                    const unit = parseInt(document.getElementById('jumlah_unit_armada').value) || 1;
                    const tarif1Hari = parseFloat(armadaInput.getAttribute('data-sewa') || 0);

                    if (!isSewaTambahanManual) {
                        inputSewaTambahan.value = tarif1Hari * extraDays * unit;
                    }
                    infoSewaTambahan.innerText =
                        `(Default: ${extraDays} hari × ${formatRupiah(tarif1Hari)} × ${unit} unit)`;
                } else {
                    fieldPenginapan.classList.add('d-none');
                    fieldSewaTambahan.classList.add('d-none');
                    document.getElementById('biaya_penginapan').value = 0;
                    inputSewaTambahan.value = 0;
                    infoSewaTambahan.innerText = '';
                }
            }

            function handleArmadaSolarLogic() {
                const isIncludeSolar = armadaInput.getAttribute('data-solar') || 'ya';
                const fieldBbm = document.getElementById('field-bbm-wrapper');

                if (armadaInput.value !== '' && isIncludeSolar === 'tidak') {
                    fieldBbm.classList.remove('d-none');
                } else {
                    fieldBbm.classList.add('d-none');
                    document.getElementById('biaya_bbm').value = 0;
                }
            }

            function syncFasilitas() {
                let items = ['Dokumentasi', 'P3K'];

                if (armadaInput.value !== '') {
                    items.unshift('Bus Pariwisata');
                }

                const checkedDestinasi = document.querySelectorAll('input[name="destinasi_ids[]"]:checked');
                if (checkedDestinasi.length > 0) {
                    items.push('Tiket Masuk');
                }

                const tourLeaderVal = parseFloat(document.getElementById('biaya_tour_leader').value) || 0;
                if (tourLeaderVal > 0) {
                    items.push('Tour leader/guide');
                }

                const hargaMakan = parseFloat(document.getElementById('harga_makan').value) || 0;
                const jumlahMakan = parseInt(document.getElementById('jumlah_makan').value) || 0;
                if (hargaMakan > 0 && jumlahMakan > 0) {
                    items.push(`Makan ${jumlahMakan}x`);
                }

                const hargaSnack = parseFloat(document.getElementById('harga_snack').value) || 0;
                const jumlahSnack = parseInt(document.getElementById('jumlah_snack').value) || 0;
                if (hargaSnack > 0 && jumlahSnack > 0) {
                    items.push(`Snack ${jumlahSnack}x`);
                }

                const asuransiVal = parseFloat(document.getElementById('biaya_asuransi').value) || 0;
                if (asuransiVal > 0) {
                    items.push('Asuransi Perjalanan');
                }

                document.getElementById('fasilitas').value = items.join('\n');
            }

            function validateCapacity() {
                const peserta = parseInt(document.getElementById('jumlah_peserta').value) || 0;
                const unit = parseInt(document.getElementById('jumlah_unit_armada').value) || 1;
                const seatPerUnit = parseInt(armadaInput.getAttribute('data-seat') || 0);

                const totalKapasitas = seatPerUnit * unit;
                const wrapper = document.getElementById('capacity-error-wrapper');
                const msg = document.getElementById('capacity-error-msg');

                if (armadaInput.value !== '' && peserta > totalKapasitas) {
                    wrapper.classList.remove('d-none');
                    msg.innerText =
                        `Kapasitas tidak mencukupi! Peserta (${peserta} pax) melebihi batas kapasitas total armada (${totalKapasitas} seat dari ${unit} unit).`;
                    submitBtn.disabled = true;
                } else {
                    wrapper.classList.add('d-none');
                    submitBtn.disabled = false;
                }
            }

            function recalculate() {
                handleMenginapLogic();
                handleArmadaSolarLogic();
                validateCapacity();
                syncFasilitas();

                let peserta = parseInt(document.getElementById('jumlah_peserta').value) || 1;
                let hari = parseInt(jumlahHariInput.value) || 1;
                let malam = parseInt(jumlahMalamInput.value) || 0;
                let waktu = waktuBerangkatSelect.value.toUpperCase();
                let sewaBase = parseFloat(armadaInput.getAttribute('data-sewa') || 0);
                let unit = parseInt(document.getElementById('jumlah_unit_armada').value) || 1;

                let totalArmadaDasar = sewaBase * unit;
                let biayaSewaTambahan = parseFloat(inputSewaTambahan.value || 0);

                let totalTol = 0;
                document.querySelectorAll('input[name="rute_tol_ids[]"]:checked').forEach(cb => {
                    totalTol += parseFloat(cb.getAttribute('data-tarif') || 0);
                });

                let totalFixedLainnya = 0;
                document.querySelectorAll('.fixed-nominal').forEach(inp => {
                    if (inp.offsetParent !== null) {
                        totalFixedLainnya += parseFloat(inp.value || 0);
                    }
                });

                let totalBiayaFixed = totalArmadaDasar + totalTol + totalFixedLainnya;
                let biayaFixedPerPax = totalBiayaFixed / peserta;

                let totalHTM = 0;
                document.querySelectorAll('input[name="destinasi_ids[]"]:checked').forEach(cb => {
                    totalHTM += parseFloat(cb.getAttribute('data-htm') || 0);
                });

                let hargaSnack = parseFloat(document.getElementById('harga_snack').value) || 0;
                let jumlahSnack = parseInt(document.getElementById('jumlah_snack').value) || 0;
                let hargaMakan = parseFloat(document.getElementById('harga_makan').value) || 0;
                let jumlahMakan = parseInt(document.getElementById('jumlah_makan').value) || 0;

                let totalSnackPerPax = hargaSnack * jumlahSnack;
                let totalMakanPerPax = hargaMakan * jumlahMakan;

                let customVarPerPax = 0;
                document.querySelectorAll('.var-nominal').forEach(inp => {
                    customVarPerPax += parseFloat(inp.value || 0);
                });

                let biayaVarPerPax = totalHTM + totalSnackPerPax + totalMakanPerPax + customVarPerPax;

                let modalPerPax = biayaFixedPerPax + biayaVarPerPax;
                let marginPerPax = parseFloat(document.getElementById('margin_per_pax').value || 0);
                let finalPerPaxMurni = modalPerPax + marginPerPax;

                let totalBiayaOperasional = totalBiayaFixed + (biayaVarPerPax * peserta);
                let grandTotal = finalPerPaxMurni * peserta;

                document.getElementById('disp-total-peserta').innerText = peserta + ' Pax';
                document.getElementById('disp-durasi-badge').innerText = `${hari}H ${malam}M • ${waktu}`;
                document.getElementById('disp-total-biaya').innerText = formatRupiah(totalBiayaOperasional);

                document.getElementById('disp-biaya-per-pax').innerText = '(Modal/Pax: ' + formatRupiah(
                    modalPerPax) + ')';
                document.getElementById('disp-margin-pax').innerText = formatRupiah(marginPerPax);
                document.getElementById('disp-final-pax').innerText = formatRupiah(finalPerPaxMurni);
            }

            // --- SEARCHABLE DROPDOWN ARMADA ---
            const searchArmadaInput = document.getElementById('searchArmada');
            const armadaOptions = document.querySelectorAll('.armada-option-item');
            const emptyArmadaState = document.getElementById('emptyArmada');
            const armadaPlaceholder = document.getElementById('armadaPlaceholder');
            const armadaDropdownWrapper = document.getElementById('armadaDropdownWrapper');

            armadaDropdownWrapper.addEventListener('shown.bs.dropdown', function() {
                searchArmadaInput.focus();
            });

            searchArmadaInput.addEventListener('input', function() {
                const keyword = this.value.toLowerCase().trim();
                let visible = 0;
                armadaOptions.forEach(opt => {
                    if (opt.dataset.name.includes(keyword)) {
                        opt.classList.remove('d-none');
                        visible++;
                    } else {
                        opt.classList.add('d-none');
                    }
                });
                emptyArmadaState.classList.toggle('d-none', visible > 0);
            });

            armadaOptions.forEach(opt => {
                opt.addEventListener('click', function() {
                    armadaOptions.forEach(item => item.classList.remove('active'));
                    this.classList.add('active');

                    armadaInput.value = this.dataset.id;
                    armadaInput.setAttribute('data-sewa', this.dataset.sewa);
                    armadaInput.setAttribute('data-seat', this.dataset.seat);
                    armadaInput.setAttribute('data-solar', this.dataset.solar);

                    hargaSewaArmadaInput.value = this.dataset.sewa;
                    isSewaTambahanManual = false;

                    armadaPlaceholder.textContent = this.dataset.label;
                    armadaPlaceholder.classList.remove('text-muted');
                    armadaPlaceholder.classList.add('text-dark', 'fw-semibold');

                    recalculate();
                });
            });

            document.getElementById('jumlah_unit_armada').addEventListener('input', function() {
                isSewaTambahanManual = false;
            });

            document.addEventListener('input', function(e) {
                if (e.target.classList.contains('calc-trigger')) recalculate();
            });
            document.addEventListener('change', function(e) {
                if (e.target.classList.contains('calc-trigger')) recalculate();
            });

            document.getElementById('add-fixed-btn').addEventListener('click', function() {
                let wrapper = document.getElementById('wrapper-fixed-cost');
                let html = `
                <div class="row g-2 mb-2 fixed-item align-items-center">
                    <div class="col-md-6">
                        <input type="text" name="komponen_fixed[${fixedIndex}][nama]" class="form-control form-control-sm" placeholder="Nama Biaya Kelompok">
                    </div>
                    <div class="col-md-5">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="komponen_fixed[${fixedIndex}][nominal]" class="form-control calc-trigger fixed-nominal" placeholder="0">
                        </div>
                    </div>
                    <div class="col-md-1 text-end">
                        <button type="button" class="btn btn-xs btn-link text-danger remove-row-btn"><i class="fas fa-trash"></i></button>
                    </div>
                </div>`;
                wrapper.insertAdjacentHTML('beforeend', html);
                fixedIndex++;
                recalculate();
            });

            document.getElementById('add-var-btn').addEventListener('click', function() {
                let wrapper = document.getElementById('wrapper-var-cost');
                let html = `
                <div class="row g-2 mb-2 var-item align-items-center">
                    <div class="col-md-6">
                        <input type="text" name="komponen_var[${varIndex}][nama]" class="form-control form-control-sm" placeholder="Nama Biaya Per Pax">
                    </div>
                    <div class="col-md-5">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="komponen_var[${varIndex}][nominal]" class="form-control calc-trigger var-nominal" placeholder="0">
                        </div>
                    </div>
                    <div class="col-md-1 text-end">
                        <button type="button" class="btn btn-xs btn-link text-danger remove-row-btn"><i class="fas fa-trash"></i></button>
                    </div>
                </div>`;
                wrapper.insertAdjacentHTML('beforeend', html);
                varIndex++;
                recalculate();
            });

            document.addEventListener('click', function(e) {
                if (e.target.closest('.remove-row-btn')) {
                    e.target.closest('.row').remove();
                    recalculate();
                }
            });

            function setupCustomSelect(config) {
                const searchInput = document.getElementById(config.searchInputId);
                const optionsContainer = document.getElementById(config.optionsContainerId);
                const options = optionsContainer.querySelectorAll('.select-option');
                const countBadge = document.getElementById(config.countBadgeId);
                const placeholder = document.getElementById(config.placeholderId);
                const selectedContainer = document.getElementById(config.selectedContainerId);
                const emptyState = document.getElementById(config.emptyStateId);

                function updateSelection() {
                    const selected = optionsContainer.querySelectorAll('input[type="checkbox"]:checked');
                    const count = selected.length;
                    countBadge.textContent = count;
                    countBadge.classList.toggle('d-none', count === 0);

                    if (count === 0) {
                        placeholder.textContent = config.defaultPlaceholderText;
                        placeholder.classList.add('text-muted');
                    } else {
                        placeholder.textContent = `${count} ${config.unitName} dipilih`;
                        placeholder.classList.remove('text-muted');
                    }

                    selectedContainer.innerHTML = '';
                    selected.forEach(function(checkbox) {
                        const option = checkbox.closest('.select-option');
                        const name = option.querySelector('.option-label-text').textContent.trim();
                        const pill = document.createElement('span');
                        pill.className = 'selected-pill-item';
                        pill.innerHTML =
                            `<span>${name}</span><button type="button" class="btn-close" data-id="${checkbox.id}"></button>`;
                        selectedContainer.appendChild(pill);
                    });

                    selectedContainer.querySelectorAll('[data-id]').forEach(function(button) {
                        button.addEventListener('click', function() {
                            const checkbox = document.getElementById(button.dataset.id);
                            if (checkbox) {
                                checkbox.checked = false;
                                checkbox.dispatchEvent(new Event('change', {
                                    bubbles: true
                                }));
                            }
                        });
                    });
                }

                searchInput.addEventListener('input', function() {
                    const keyword = this.value.toLowerCase().trim();
                    let visible = 0;
                    options.forEach(function(option) {
                        const name = option.dataset.name;
                        if (name.includes(keyword)) {
                            option.classList.remove('d-none');
                            visible++;
                        } else {
                            option.classList.add('d-none');
                        }
                    });
                    emptyState.classList.toggle('d-none', visible > 0);
                });

                optionsContainer.querySelectorAll('input[type="checkbox"]').forEach(function(checkbox) {
                    checkbox.addEventListener('change', updateSelection);
                });

                updateSelection();
            }

            setupCustomSelect({
                searchInputId: 'searchRuteTol',
                optionsContainerId: 'ruteTolOptions',
                countBadgeId: 'ruteTolCount',
                placeholderId: 'ruteTolPlaceholder',
                selectedContainerId: 'selectedRuteTol',
                emptyStateId: 'emptyRuteTol',
                defaultPlaceholderText: 'Pilih rute tol...',
                unitName: 'rute'
            });

            setupCustomSelect({
                searchInputId: 'searchDestinasi',
                optionsContainerId: 'destinasiOptions',
                countBadgeId: 'destinasiCount',
                placeholderId: 'destinasiPlaceholder',
                selectedContainerId: 'selectedDestinasi',
                emptyStateId: 'emptyDestinasi',
                defaultPlaceholderText: 'Pilih destinasi wisata...',
                unitName: 'destinasi'
            });

            // --- RUNDOWN DYNAMIC ROWS ---
            let rundownIndex = {{ max(count($rundownList ?? []), 1) }};
            document.getElementById('add-rundown-btn').addEventListener('click', function() {
                const wrapper = document.getElementById('wrapper-rundown');
                const rowHtml = `
                    <tr class="rundown-item">
                        <td>
                            <input type="text" name="rundown[${rundownIndex}][jam]" class="form-control form-control-sm"
                                placeholder="Contoh: 06.30 - 07.00 WIB">
                        </td>
                        <td>
                            <input type="text" name="rundown[${rundownIndex}][kegiatan]" class="form-control form-control-sm"
                                placeholder="Contoh: Perjalanan menuju lokasi wisata">
                        </td>
                        <td class="text-center">
                            <button type="button" class="btn btn-xs btn-link text-danger remove-rundown-btn">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>`;
                wrapper.insertAdjacentHTML('beforeend', rowHtml);
                rundownIndex++;
            });

            document.addEventListener('click', function(e) {
                if (e.target.closest('.remove-rundown-btn')) {
                    const rows = document.querySelectorAll('.rundown-item');
                    if (rows.length > 1) {
                        e.target.closest('tr').remove();
                    } else {
                        e.target.closest('tr').querySelectorAll('input').forEach(inp => inp.value = '');
                    }
                }
            });

            updateDurasiState(false);
            recalculate();
            handleStickyPosition();
        });
    </script>
@endsection
