<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Proposal;
use App\Models\Destinasi;
use App\Models\RuteTol;
use App\Models\Armada;
use App\Models\PaketWisata;
use App\Models\ProposalDestinasi;
use App\Models\ProposalTol;
use App\Models\ProposalArmada;
use App\Models\ProposalBiayaKomponen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class ProposalController extends Controller
{
    private function roundUpTo5000($number)
    {
        if ($number <= 0) return 0;
        return ceil($number / 5000) * 5000;
    }

    private function normalizeDurasi(string $isMenginap, int $jumlahHari, int $jumlahMalam): array
    {
        if ($isMenginap === 'tidak') {
            return [
                'jumlah_hari'  => 1,
                'jumlah_malam' => 0,
            ];
        }

        return [
            'jumlah_hari'  => max($jumlahHari, 1),
            'jumlah_malam' => max($jumlahMalam, 1),
        ];
    }

    public function index(Request $request)
    {
        $query = Proposal::with([
            'user',
            'PaketWisata',
            'proposalArmada.armada',
            'proposalTol.ruteTol',
            'proposalDestinasi.destinasi',
            'proposalBiayaKomponen',
        ]);

        if ($request->filled('search')) {
            $query->where('nama_sub_paket', 'like', "%{$request->search}%");
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $proposalList = $query->latest()->get();

        return view('admin.proposal.index', compact('proposalList'));
    }

    private function generateSubPaketCode($PaketId)
    {
        $kategori = PaketWisata::findOrFail($PaketId);
        $nomorPaket = $kategori->nomor_paket;

        $count = Proposal::where('paket_wisata_id', $PaketId)->count();

        $suffix = '';
        $n = $count;
        while ($n >= 0) {
            $suffix = chr(65 + ($n % 26)) . $suffix;
            $n = floor($n / 26) - 1;
        }

        return $nomorPaket . $suffix;
    }

    public function create()
    {
        $paketList     = PaketWisata::orderByRaw('CAST(nomor_paket AS UNSIGNED) ASC')->get();
        $destinasiList = Destinasi::orderBy('nama_destinasi')->get();
        $ruteTolList   = RuteTol::orderBy('nama_rute')->get();
        $armadaList    = Armada::orderBy('jenis_armada')->orderBy('nama_po')->get();

        return view('admin.proposal.create', compact('paketList', 'destinasiList', 'ruteTolList', 'armadaList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'paket_wisata_id'     => 'required|exists:paket_wisata,id',
            'is_menginap'         => 'required|in:ya,tidak',
            'waktu_berangkat'     => 'required|in:pagi,malam',
            'jumlah_hari'         => 'required|integer|min:1',
            'jumlah_malam'        => 'required|integer|min:0',
            'jumlah_peserta'      => 'required|integer|min:1',
            'armada_id'           => 'required|exists:armada,id',
            'jumlah_unit_armada'  => 'required|integer|min:1',
            'destinasi_ids'       => 'required|array|min:1',
            'destinasi_ids.*'     => 'exists:destinasi,id',
            'rute_tol_ids'        => 'nullable|array',
            'rute_tol_ids.*'      => 'exists:rute_tol,id',

            'biaya_sewa_tambahan' => 'nullable|numeric|min:0',
            'biaya_bbm'           => 'nullable|numeric|min:0',
            'biaya_penginapan'    => 'nullable|numeric|min:0',
            'biaya_tip_driver'    => 'nullable|numeric|min:0',
            'biaya_tour_leader'   => 'nullable|numeric|min:0',
            'biaya_parkir'        => 'nullable|numeric|min:0',

            'harga_snack'         => 'nullable|numeric|min:0',
            'jumlah_snack'        => 'nullable|integer|min:0',
            'harga_makan'         => 'nullable|numeric|min:0',
            'jumlah_makan'        => 'nullable|integer|min:0',
            'biaya_asuransi'      => 'nullable|numeric|min:0',

            'komponen_fixed'           => 'nullable|array',
            'komponen_fixed.*.nama'    => 'required|string',
            'komponen_fixed.*.nominal' => 'required|numeric|min:0',
            'komponen_var'             => 'nullable|array',
            'komponen_var.*.nama'      => 'required|string',
            'komponen_var.*.nominal'   => 'required|numeric|min:0',
            'margin_per_pax'           => 'required|numeric|min:0',

            'rundown'                  => 'nullable|array',
            'rundown.*.jam'            => 'required_with:rundown.*.kegiatan|nullable|string|max:100',
            'rundown.*.kegiatan'       => 'required_with:rundown.*.jam|nullable|string',
        ]);

        if ($validated['is_menginap'] === 'ya' && (int) $validated['jumlah_malam'] < 1) {
            return back()->withInput()->with('error', 'Untuk opsi menginap, jumlah malam minimal 1 malam.');
        }

        $durasi = $this->normalizeDurasi(
            $validated['is_menginap'],
            (int) $validated['jumlah_hari'],
            (int) $validated['jumlah_malam']
        );
        $validated['jumlah_hari']  = $durasi['jumlah_hari'];
        $validated['jumlah_malam'] = $durasi['jumlah_malam'];

        $armada = Armada::findOrFail($validated['armada_id']);
        $totalKapasitas = $armada->kapasitas * $validated['jumlah_unit_armada'];
        if ($totalKapasitas < $validated['jumlah_peserta']) {
            return back()->withInput()->with('error', "Kapasitas unit armada ({$totalKapasitas} seat) tidak mencukupi untuk jumlah peserta ({$validated['jumlah_peserta']} pax).");
        }

        DB::beginTransaction();
        try {
            $peserta         = (int) $validated['jumlah_peserta'];
            $jumlahUnit      = (int) $validated['jumlah_unit_armada'];
            $hargaSewaSatuan = (float) $armada->harga_sewa;

            $totalArmada        = $hargaSewaSatuan * $jumlahUnit;
            $sewaTambahanArmada = ($validated['is_menginap'] === 'ya')
                ? (float) ($validated['biaya_sewa_tambahan'] ?? 0)
                : 0;

            $totalTol = 0;
            if (!empty($validated['rute_tol_ids'])) {
                $totalTol = RuteTol::whereIn('id', $validated['rute_tol_ids'])->sum('tarif_total');
            }

            $biayaBbm        = ($armada->is_include_solar === 'tidak') ? ($validated['biaya_bbm'] ?? 0) : 0;
            $biayaPenginapan = ($validated['is_menginap'] === 'ya') ? ($validated['biaya_penginapan'] ?? 0) : 0;

            $stdFixedLainnya = $sewaTambahanArmada + $biayaBbm + $biayaPenginapan +
                ($validated['biaya_tip_driver'] ?? 0) +
                ($validated['biaya_tour_leader'] ?? 0) +
                ($validated['biaya_parkir'] ?? 0);

            $customFixed = 0;
            if (!empty($validated['komponen_fixed'])) {
                foreach ($validated['komponen_fixed'] as $item) {
                    $customFixed += $item['nominal'];
                }
            }

            $totalBiayaFixed  = $totalArmada + $totalTol + $stdFixedLainnya + $customFixed;
            $biayaFixedPerPax = $totalBiayaFixed / $peserta;

            $htmPerPax = Destinasi::whereIn('id', $validated['destinasi_ids'])->sum('htm_per_orang');

            $totalSnackPerPax = ($validated['harga_snack'] ?? 0) * ($validated['jumlah_snack'] ?? 0);
            $totalMakanPerPax = ($validated['harga_makan'] ?? 0) * ($validated['jumlah_makan'] ?? 0);
            $stdVar           = $totalSnackPerPax + $totalMakanPerPax + ($validated['biaya_asuransi'] ?? 0);

            $customVar = 0;
            if (!empty($validated['komponen_var'])) {
                foreach ($validated['komponen_var'] as $item) {
                    $customVar += $item['nominal'];
                }
            }

            $biayaVarPerPax   = $htmPerPax + $stdVar + $customVar;
            $modalPerPax      = $biayaFixedPerPax + $biayaVarPerPax;
            $marginPerPax     = $validated['margin_per_pax'];
            $hargaAkhirPerPax = $this->roundUpTo5000($modalPerPax + $marginPerPax);

            $fasilitasArr = ['Dokumentasi', 'P3K'];
            if ($armada) array_unshift($fasilitasArr, 'Bus Pariwisata');
            if (!empty($validated['destinasi_ids'])) $fasilitasArr[] = 'Tiket Masuk';
            if (!empty($validated['biaya_tour_leader']) && $validated['biaya_tour_leader'] > 0) $fasilitasArr[] = 'Tour leader/guide';
            if (!empty($validated['jumlah_makan']) && $validated['jumlah_makan'] > 0 && ($validated['harga_makan'] ?? 0) > 0) $fasilitasArr[] = 'Makan ' . $validated['jumlah_makan'] . 'x';
            if (!empty($validated['jumlah_snack']) && $validated['jumlah_snack'] > 0 && ($validated['harga_snack'] ?? 0) > 0) $fasilitasArr[] = 'Snack ' . $validated['jumlah_snack'] . 'x';
            if (!empty($validated['biaya_asuransi']) && $validated['biaya_asuransi'] > 0) $fasilitasArr[] = 'Asuransi Perjalanan';
            $fasilitasStr = implode("\n", array_unique($fasilitasArr));

            $rundownData = [];
            if (!empty($validated['rundown'])) {
                foreach ($validated['rundown'] as $row) {
                    if (!empty($row['jam']) || !empty($row['kegiatan'])) {
                        $rundownData[] = [
                            'jam'      => $row['jam'] ?? '',
                            'kegiatan' => $row['kegiatan'] ?? '',
                        ];
                    }
                }
            }

            $namaSubPaket = $this->generateSubPaketCode($validated['paket_wisata_id']);

            $proposal = Proposal::create([
                'paket_wisata_id'     => $validated['paket_wisata_id'],
                'nama_sub_paket'      => $namaSubPaket,
                'user_id'             => Auth::id() ?? 1,
                'jumlah_hari'         => $validated['jumlah_hari'],
                'jumlah_malam'        => $validated['jumlah_malam'],
                'is_menginap'         => $validated['is_menginap'],
                'waktu_berangkat'     => $validated['waktu_berangkat'],
                'jumlah_peserta'      => $peserta,
                'fasilitas'           => $fasilitasStr,
                'rundown'             => $rundownData,
                'total_biaya_fixed'   => $totalBiayaFixed,
                'biaya_fixed_per_pax' => $biayaFixedPerPax,
                'biaya_var_per_pax'   => $biayaVarPerPax,
                'margin_per_pax'      => $marginPerPax,
                'harga_akhir_per_pax' => $hargaAkhirPerPax,
                'status'              => 'publish',
            ]);

            // Simpan relasi master tanpa snapshot harga (selalu ambil harga terbaru dari tabel master)
            foreach ($validated['destinasi_ids'] as $destId) {
                ProposalDestinasi::create([
                    'proposal_id'  => $proposal->id,
                    'destinasi_id' => $destId,
                    'htm_snapshot' => 0,
                ]);
            }

            if (!empty($validated['rute_tol_ids'])) {
                foreach ($validated['rute_tol_ids'] as $tolId) {
                    ProposalTol::create([
                        'proposal_id'    => $proposal->id,
                        'rute_tol_id'    => $tolId,
                        'tarif_snapshot' => 0,
                    ]);
                }
            }

            ProposalArmada::create([
                'proposal_id'   => $proposal->id,
                'armada_id'     => $armada->id,
                'jumlah_unit'   => $jumlahUnit,
                'sewa_snapshot' => 0,
            ]);

            if ($validated['is_menginap'] === 'ya') {
                ProposalBiayaKomponen::create([
                    'proposal_id'    => $proposal->id,
                    'nama_komponen'  => 'Tambahan Sewa Armada',
                    'kategori'       => 'fixed',
                    'nominal_satuan' => $sewaTambahanArmada,
                ]);
            }

            $stdFixedList = [
                'BBM / Solar'              => $biayaBbm,
                'Biaya Penginapan / Hotel' => $biayaPenginapan,
                'Tip Supir & Co-Driver'    => $validated['biaya_tip_driver'] ?? 0,
                'Tour Leader / Guide'      => $validated['biaya_tour_leader'] ?? 0,
                'Biaya Parkir & Retribusi' => $validated['biaya_parkir'] ?? 0,
            ];
            foreach ($stdFixedList as $nama => $nom) {
                if ($nom > 0) {
                    ProposalBiayaKomponen::create([
                        'proposal_id'    => $proposal->id,
                        'nama_komponen'  => $nama,
                        'kategori'       => 'fixed',
                        'nominal_satuan' => $nom,
                    ]);
                }
            }

            if (!empty($validated['komponen_fixed'])) {
                foreach ($validated['komponen_fixed'] as $item) {
                    ProposalBiayaKomponen::create([
                        'proposal_id'    => $proposal->id,
                        'nama_komponen'  => $item['nama'],
                        'kategori'       => 'fixed',
                        'nominal_satuan' => $item['nominal'],
                    ]);
                }
            }

            $stdVarList = [
                'Harga Snack'         => $validated['harga_snack'] ?? 0,
                'Jumlah Snack'        => $validated['jumlah_snack'] ?? 0,
                'Harga Makan'         => $validated['harga_makan'] ?? 0,
                'Jumlah Makan'        => $validated['jumlah_makan'] ?? 0,
                'Asuransi Perjalanan' => $validated['biaya_asuransi'] ?? 0,
            ];
            foreach ($stdVarList as $nama => $nom) {
                if ($nom > 0) {
                    ProposalBiayaKomponen::create([
                        'proposal_id'    => $proposal->id,
                        'nama_komponen'  => $nama,
                        'kategori'       => 'variable',
                        'nominal_satuan' => $nom,
                    ]);
                }
            }

            if (!empty($validated['komponen_var'])) {
                foreach ($validated['komponen_var'] as $item) {
                    ProposalBiayaKomponen::create([
                        'proposal_id'    => $proposal->id,
                        'nama_komponen'  => $item['nama'],
                        'kategori'       => 'variable',
                        'nominal_satuan' => $item['nominal'],
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('admin.proposal.index')
                ->with('success', 'Proposal paket wisata berhasil dibuat dengan Sub Paket ' . $namaSubPaket);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Gagal membuat proposal: ' . $e->getMessage());
        }
    }

    public function edit(Proposal $proposal)
    {
        $proposal->load([
            'PaketWisata',
            'proposalDestinasi',
            'proposalTol',
            'proposalArmada',
            'proposalBiayaKomponen'
        ]);

        $paketList     = PaketWisata::orderBy('nomor_paket')->get();
        $destinasiList = Destinasi::orderBy('nama_destinasi')->get();
        $ruteTolList   = RuteTol::orderBy('nama_rute')->get();
        $armadaList    = Armada::orderBy('jenis_armada')->orderBy('nama_po')->get();

        $selectedDestinasi = $proposal->proposalDestinasi->pluck('destinasi_id')->toArray();
        $selectedTol       = $proposal->proposalTol->pluck('rute_tol_id')->toArray();
        $selectedArmada    = $proposal->proposalArmada->first();

        return view('admin.proposal.edit', compact(
            'proposal',
            'paketList',
            'destinasiList',
            'ruteTolList',
            'armadaList',
            'selectedDestinasi',
            'selectedTol',
            'selectedArmada'
        ));
    }

    public function update(Request $request, Proposal $proposal)
    {
        $validated = $request->validate([
            'paket_wisata_id'     => 'required|exists:paket_wisata,id',
            'is_menginap'         => 'required|in:ya,tidak',
            'waktu_berangkat'     => 'required|in:pagi,malam',
            'jumlah_hari'         => 'required|integer|min:1',
            'jumlah_malam'        => 'required|integer|min:0',
            'jumlah_peserta'      => 'required|integer|min:1',
            'armada_id'           => 'required|exists:armada,id',
            'jumlah_unit_armada'  => 'required|integer|min:1',
            'destinasi_ids'       => 'required|array|min:1',
            'destinasi_ids.*'     => 'exists:destinasi,id',
            'rute_tol_ids'        => 'nullable|array',
            'rute_tol_ids.*'      => 'exists:rute_tol,id',

            'biaya_sewa_tambahan' => 'nullable|numeric|min:0',
            'biaya_bbm'           => 'nullable|numeric|min:0',
            'biaya_penginapan'    => 'nullable|numeric|min:0',
            'biaya_tip_driver'    => 'nullable|numeric|min:0',
            'biaya_tour_leader'   => 'nullable|numeric|min:0',
            'biaya_parkir'        => 'nullable|numeric|min:0',

            'harga_snack'         => 'nullable|numeric|min:0',
            'jumlah_snack'        => 'nullable|integer|min:0',
            'harga_makan'         => 'nullable|numeric|min:0',
            'jumlah_makan'        => 'nullable|integer|min:0',
            'biaya_asuransi'      => 'nullable|numeric|min:0',

            'komponen_fixed'           => 'nullable|array',
            'komponen_fixed.*.nama'    => 'required|string',
            'komponen_fixed.*.nominal' => 'required|numeric|min:0',
            'komponen_var'             => 'nullable|array',
            'komponen_var.*.nama'      => 'required|string',
            'komponen_var.*.nominal'   => 'required|numeric|min:0',
            'margin_per_pax'           => 'required|numeric|min:0',
            'status'                   => 'required|in:draft,publish',

            'rundown'                  => 'nullable|array',
            'rundown.*.jam'            => 'required_with:rundown.*.kegiatan|nullable|string|max:100',
            'rundown.*.kegiatan'       => 'required_with:rundown.*.jam|nullable|string',
        ]);

        if ($validated['is_menginap'] === 'ya' && (int) $validated['jumlah_malam'] < 1) {
            return back()->withInput()->with('error', 'Untuk opsi menginap, jumlah malam minimal 1 malam.');
        }

        $durasi = $this->normalizeDurasi(
            $validated['is_menginap'],
            (int) $validated['jumlah_hari'],
            (int) $validated['jumlah_malam']
        );
        $validated['jumlah_hari']  = $durasi['jumlah_hari'];
        $validated['jumlah_malam'] = $durasi['jumlah_malam'];

        $armada = Armada::findOrFail($validated['armada_id']);
        $totalKapasitas = $armada->kapasitas * $validated['jumlah_unit_armada'];
        if ($totalKapasitas < $validated['jumlah_peserta']) {
            return back()->withInput()->with('error', "Kapasitas unit armada ({$totalKapasitas} seat) tidak mencukupi untuk jumlah peserta ({$validated['jumlah_peserta']} pax).");
        }

        DB::beginTransaction();
        try {
            $peserta         = (int) $validated['jumlah_peserta'];
            $jumlahUnit      = (int) $validated['jumlah_unit_armada'];
            $hargaSewaSatuan = (float) $armada->harga_sewa;

            $totalArmada        = $hargaSewaSatuan * $jumlahUnit;
            $sewaTambahanArmada = ($validated['is_menginap'] === 'ya')
                ? (float) ($validated['biaya_sewa_tambahan'] ?? 0)
                : 0;

            $totalTol = 0;
            if (!empty($validated['rute_tol_ids'])) {
                $totalTol = RuteTol::whereIn('id', $validated['rute_tol_ids'])->sum('tarif_total');
            }

            $biayaBbm        = ($armada->is_include_solar === 'tidak') ? ($validated['biaya_bbm'] ?? 0) : 0;
            $biayaPenginapan = ($validated['is_menginap'] === 'ya') ? ($validated['biaya_penginapan'] ?? 0) : 0;

            $stdFixedLainnya = $sewaTambahanArmada + $biayaBbm + $biayaPenginapan +
                ($validated['biaya_tip_driver'] ?? 0) +
                ($validated['biaya_tour_leader'] ?? 0) +
                ($validated['biaya_parkir'] ?? 0);

            $customFixed = 0;
            if (!empty($validated['komponen_fixed'])) {
                foreach ($validated['komponen_fixed'] as $item) {
                    $customFixed += $item['nominal'];
                }
            }

            $totalBiayaFixed  = $totalArmada + $totalTol + $stdFixedLainnya + $customFixed;
            $biayaFixedPerPax = $totalBiayaFixed / $peserta;

            $htmPerPax = Destinasi::whereIn('id', $validated['destinasi_ids'])->sum('htm_per_orang');

            $totalSnackPerPax = ($validated['harga_snack'] ?? 0) * ($validated['jumlah_snack'] ?? 0);
            $totalMakanPerPax = ($validated['harga_makan'] ?? 0) * ($validated['jumlah_makan'] ?? 0);
            $stdVar           = $totalSnackPerPax + $totalMakanPerPax + ($validated['biaya_asuransi'] ?? 0);

            $customVar = 0;
            if (!empty($validated['komponen_var'])) {
                foreach ($validated['komponen_var'] as $item) {
                    $customVar += $item['nominal'];
                }
            }

            $biayaVarPerPax   = $htmPerPax + $stdVar + $customVar;
            $modalPerPax      = $biayaFixedPerPax + $biayaVarPerPax;
            $marginPerPax     = $validated['margin_per_pax'];
            $hargaAkhirPerPax = $this->roundUpTo5000($modalPerPax + $marginPerPax);

            $namaSubPaket = $proposal->nama_sub_paket;
            if ($proposal->paket_wisata_id != $validated['paket_wisata_id']) {
                $namaSubPaket = $this->generateSubPaketCode($validated['paket_wisata_id']);
            }

            $fasilitasArr = ['Dokumentasi', 'P3K'];
            if ($armada) array_unshift($fasilitasArr, 'Bus Pariwisata');
            if (!empty($validated['destinasi_ids'])) $fasilitasArr[] = 'Tiket Masuk';
            if (!empty($validated['biaya_tour_leader']) && $validated['biaya_tour_leader'] > 0) $fasilitasArr[] = 'Tour leader/guide';
            if (!empty($validated['jumlah_makan']) && $validated['jumlah_makan'] > 0 && ($validated['harga_makan'] ?? 0) > 0) $fasilitasArr[] = 'Makan ' . $validated['jumlah_makan'] . 'x';
            if (!empty($validated['jumlah_snack']) && $validated['jumlah_snack'] > 0 && ($validated['harga_snack'] ?? 0) > 0) $fasilitasArr[] = 'Snack ' . $validated['jumlah_snack'] . 'x';
            if (!empty($validated['biaya_asuransi']) && $validated['biaya_asuransi'] > 0) $fasilitasArr[] = 'Asuransi Perjalanan';
            $fasilitasStr = implode("\n", array_unique($fasilitasArr));

            $rundownData = [];
            if (!empty($validated['rundown'])) {
                foreach ($validated['rundown'] as $row) {
                    if (!empty($row['jam']) || !empty($row['kegiatan'])) {
                        $rundownData[] = [
                            'jam'      => $row['jam'] ?? '',
                            'kegiatan' => $row['kegiatan'] ?? '',
                        ];
                    }
                }
            }

            $proposal->update([
                'paket_wisata_id'     => $validated['paket_wisata_id'],
                'nama_sub_paket'      => $namaSubPaket,
                'jumlah_hari'         => $validated['jumlah_hari'],
                'jumlah_malam'        => $validated['jumlah_malam'],
                'is_menginap'         => $validated['is_menginap'],
                'waktu_berangkat'     => $validated['waktu_berangkat'],
                'jumlah_peserta'      => $peserta,
                'fasilitas'           => $fasilitasStr,
                'rundown'             => $rundownData,
                'total_biaya_fixed'   => $totalBiayaFixed,
                'biaya_fixed_per_pax' => $biayaFixedPerPax,
                'biaya_var_per_pax'   => $biayaVarPerPax,
                'margin_per_pax'      => $marginPerPax,
                'harga_akhir_per_pax' => $hargaAkhirPerPax,
                'status'              => $validated['status'],
            ]);

            $proposal->proposalDestinasi()->delete();
            $proposal->proposalTol()->delete();
            $proposal->proposalArmada()->delete();
            $proposal->proposalBiayaKomponen()->delete();

            foreach ($validated['destinasi_ids'] as $destId) {
                ProposalDestinasi::create([
                    'proposal_id'  => $proposal->id,
                    'destinasi_id' => $destId,
                    'htm_snapshot' => 0,
                ]);
            }

            if (!empty($validated['rute_tol_ids'])) {
                foreach ($validated['rute_tol_ids'] as $tolId) {
                    ProposalTol::create([
                        'proposal_id'    => $proposal->id,
                        'rute_tol_id'    => $tolId,
                        'tarif_snapshot' => 0,
                    ]);
                }
            }

            ProposalArmada::create([
                'proposal_id'   => $proposal->id,
                'armada_id'     => $armada->id,
                'jumlah_unit'   => $jumlahUnit,
                'sewa_snapshot' => 0,
            ]);

            if ($validated['is_menginap'] === 'ya') {
                ProposalBiayaKomponen::create([
                    'proposal_id'    => $proposal->id,
                    'nama_komponen'  => 'Tambahan Sewa Armada',
                    'kategori'       => 'fixed',
                    'nominal_satuan' => $sewaTambahanArmada,
                ]);
            }

            $stdFixedList = [
                'BBM / Solar'              => $biayaBbm,
                'Biaya Penginapan / Hotel' => $biayaPenginapan,
                'Tip Supir & Co-Driver'    => $validated['biaya_tip_driver'] ?? 0,
                'Tour Leader / Guide'      => $validated['biaya_tour_leader'] ?? 0,
                'Biaya Parkir & Retribusi' => $validated['biaya_parkir'] ?? 0,
            ];
            foreach ($stdFixedList as $nama => $nom) {
                if ($nom > 0) {
                    ProposalBiayaKomponen::create([
                        'proposal_id'    => $proposal->id,
                        'nama_komponen'  => $nama,
                        'kategori'       => 'fixed',
                        'nominal_satuan' => $nom,
                    ]);
                }
            }

            if (!empty($validated['komponen_fixed'])) {
                foreach ($validated['komponen_fixed'] as $item) {
                    ProposalBiayaKomponen::create([
                        'proposal_id'    => $proposal->id,
                        'nama_komponen'  => $item['nama'],
                        'kategori'       => 'fixed',
                        'nominal_satuan' => $item['nominal'],
                    ]);
                }
            }

            $stdVarList = [
                'Harga Snack'         => $validated['harga_snack'] ?? 0,
                'Jumlah Snack'        => $validated['jumlah_snack'] ?? 0,
                'Harga Makan'         => $validated['harga_makan'] ?? 0,
                'Jumlah Makan'        => $validated['jumlah_makan'] ?? 0,
                'Asuransi Perjalanan' => $validated['biaya_asuransi'] ?? 0,
            ];
            foreach ($stdVarList as $nama => $nom) {
                if ($nom > 0) {
                    ProposalBiayaKomponen::create([
                        'proposal_id'    => $proposal->id,
                        'nama_komponen'  => $nama,
                        'kategori'       => 'variable',
                        'nominal_satuan' => $nom,
                    ]);
                }
            }

            if (!empty($validated['komponen_var'])) {
                foreach ($validated['komponen_var'] as $item) {
                    ProposalBiayaKomponen::create([
                        'proposal_id'    => $proposal->id,
                        'nama_komponen'  => $item['nama'],
                        'kategori'       => 'variable',
                        'nominal_satuan' => $item['nominal'],
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('admin.proposal.index')
                ->with('success', 'Proposal paket wisata berhasil diperbarui!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui proposal: ' . $e->getMessage());
        }
    }

    public function destroy(Proposal $proposal)
    {
        if ($proposal->status === 'publish') {
            return redirect()->route('admin.proposal.index')
                ->with('error', 'Proposal yang sedang publish tidak dapat dihapus!');
        }

        $proposal->delete();

        return redirect()->route('admin.proposal.index')
            ->with('success', 'Proposal berhasil dihapus!');
    }

    public function exportPdf()
    {
        $proposals = Proposal::with([
            'PaketWisata',
            'proposalDestinasi.destinasi',
            'proposalArmada.armada',
        ])
            ->where('status', 'publish')
            ->get()
            ->sortBy([
                fn($a, $b) => ((int) ($a->PaketWisata->nomor_paket ?? 0)) <=> ((int) ($b->PaketWisata->nomor_paket ?? 0)),
                fn($a, $b) => strcmp($a->nama_sub_paket, $b->nama_sub_paket),
            ]);

        if ($proposals->isEmpty()) {
            return redirect()->route('admin.proposal.index')
                ->with('error', 'Belum ada data proposal berstatus Publish untuk diunduh.');
        }

        // Susun menjadi array halaman: setiap Kategori Paket dipecah per 2 Sub-Paket (1A & 1B) per halaman
        $pages = [];
        $groupedByKategori = $proposals->groupBy('paket_wisata_id');

        foreach ($groupedByKategori as $kategoriItems) {
            $kategori = $kategoriItems->first()->PaketWisata;
            foreach ($kategoriItems->chunk(2) as $chunk) {
                $pages[] = [
                    'kategori' => $kategori,
                    'items'    => $chunk,
                ];
            }
        }

        $pdf = Pdf::loadView('admin.proposal.pdf_template', compact('pages'))
            ->setPaper('A4', 'portrait');

        $fileName = 'Katalog_Paket_Wisata_Arie_Mitra_' . date('Ymd') . '.pdf';

        return $pdf->download($fileName);
    }
}
