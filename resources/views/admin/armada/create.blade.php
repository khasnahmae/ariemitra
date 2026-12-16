@extends('layouts.admin')

@section('content')
    <div class="container py-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="card-title mb-0">Tambah Data Tarif Armada Baru</h4>
            <a href="{{ route('admin.armada.index') }}" class="btn btn-outline-secondary btn-round">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.armada.store') }}" method="POST">
            @csrf
            <div class="container-fluid">
                <div class="col">
                    <div class="form-group mb-3">
                        <label for="jenis_armada" class="fw-bold">Jenis Armada <span class="text-danger">*</span></label>
                        <input type="text" name="jenis_armada" class="form-control" id="jenis_armada"
                            value="{{ old('jenis_armada') }}" placeholder="Contoh: Big Bus / Medium Bus / Hiace" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="nama_po" class="fw-bold">Nama PO Bus <span class="text-danger">*</span></label>
                        <input type="text" name="nama_po" class="form-control" id="nama_po"
                            value="{{ old('nama_po') }}" placeholder="Contoh: PO Pangeran / PO Pandawa" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="kapasitas" class="fw-bold">Kapasitas Kursi (Seat) <span
                                class="text-danger">*</span></label>
                        <input type="number" name="kapasitas" class="form-control" id="kapasitas" min="1"
                            value="{{ old('kapasitas') }}" placeholder="Contoh: 50" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="rute_tujuan" class="fw-bold">Rute Tujuan <span class="text-danger">*</span></label>
                        <input type="text" name="rute_tujuan" class="form-control" id="rute_tujuan"
                            value="{{ old('rute_tujuan') }}"
                            placeholder="Contoh: Luar Kota (Dekat) / Luar Kota (Jauh) / Dalam Kota" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="is_include_solar" class="fw-bold">Status BBM / Solar <span
                                class="text-danger">*</span></label>
                        <select name="is_include_solar" id="is_include_solar" class="form-select" required>
                            <option value="ya" {{ old('is_include_solar', 'ya') == 'ya' ? 'selected' : '' }}>Include BBM
                                / Solar</option>
                            <option value="tidak" {{ old('is_include_solar') == 'tidak' ? 'selected' : '' }}>Exclude BBM /
                                Solar (Tanpa Solar)</option>
                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label for="harga_sewa" class="fw-bold">Tarif Sewa 1 Hari (Rp) <span
                                class="text-danger">*</span></label>
                        <input type="number" name="harga_sewa" class="form-control" id="harga_sewa" min="0"
                            value="{{ old('harga_sewa') }}" placeholder="Contoh: 4000000" required>
                    </div>
                </div>
            </div>

            <div class="form-group d-flex gap-2 pt-3">
                <button type="submit" class="btn btn-secondary btn-round">
                    <i class="fas fa-save me-1"></i> Simpan Data Armada
                </button>
                <a href="{{ route('admin.armada.index') }}" class="btn btn-outline-secondary btn-round">Batal</a>
            </div>
        </form>
    </div>
@endsection
