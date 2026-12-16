<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proposal extends Model
{
    use HasFactory, HasUuid;

    protected $table = 'proposal';

    protected $fillable = [
        'uuid',
        'paket_wisata_id',
        'nama_sub_paket',
        'user_id',
        'jumlah_hari',
        'jumlah_malam',
        'is_menginap',
        'jumlah_peserta',
        'fasilitas',
        'total_biaya_fixed',
        'biaya_fixed_per_pax',
        'biaya_var_per_pax',
        'margin_per_pax',
        'harga_akhir_per_pax',
        'status',
        'rundown',
        'waktu_berangkat',
    ];

    protected $casts = [
        'rundown' => 'array',
    ];

    public function PaketWisata()
    {
        return $this->belongsTo(PaketWisata::class, 'paket_wisata_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function proposalDestinasi()
    {
        return $this->hasMany(ProposalDestinasi::class, 'proposal_id');
    }

    public function proposalTol()
    {
        return $this->hasMany(ProposalTol::class, 'proposal_id');
    }

    public function proposalArmada()
    {
        return $this->hasMany(ProposalArmada::class, 'proposal_id');
    }

    public function proposalBiayaKomponen()
    {
        return $this->hasMany(ProposalBiayaKomponen::class, 'proposal_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'proposal_id');
    }

    public function booking()
    {
        return $this->hasOne(Booking::class, 'proposal_id');
    }

    public function testimonials()
    {
        return $this->hasManyThrough(
            Testimonial::class,
            Booking::class,
            'proposal_id', // Foreign key di tabel bookings
            'booking_id',  // Foreign key di tabel testimonials
            'id',          // Local key di tabel proposal
            'id'           // Local key di tabel bookings
        )->where('testimonials.is_published', true);
    }

    public function getKodeProposalAttribute(): string
    {
        return $this->nama_sub_paket ?? ('PROP-' . $this->id);
    }

    /**
     * Hitung rincian harga terkini langsung dari tabel master (Armada, RuteTol, Destinasi)
     */
    public function calculateLivePricing(): array
    {
        // Pastikan relasi master termuat
        $this->loadMissing([
            'proposalArmada.armada',
            'proposalTol.ruteTol',
            'proposalDestinasi.destinasi',
            'proposalBiayaKomponen',
        ]);

        $peserta = max((int) $this->jumlah_peserta, 1);

        // 1. Biaya Sewa Dasar Armada dari Master Armada terbaru
        $totalArmada = 0;
        $hargaSewaTerbaru = 0;
        $totalUnitArmada = 1;
        $isIncludeSolar = 'ya';

        foreach ($this->proposalArmada as $pArmada) {
            if ($pArmada->armada) {
                $hargaSewaTerbaru = (float) $pArmada->armada->harga_sewa;
                $totalUnitArmada  = (int) $pArmada->jumlah_unit;
                $isIncludeSolar   = $pArmada->armada->is_include_solar;
                $totalArmada     += $hargaSewaTerbaru * $totalUnitArmada;
            }
        }

        // 2. Biaya Rute Tol dari Master RuteTol terbaru
        $totalTol = 0;
        foreach ($this->proposalTol as $pTol) {
            if ($pTol->ruteTol) {
                $totalTol += (float) $pTol->ruteTol->tarif_total;
            }
        }

        // 3. Komponen Biaya Fixed (Operasional Kelompok)
        $totalFixedLainnya = 0;
        foreach ($this->proposalBiayaKomponen->where('kategori', 'fixed') as $comp) {
            if ($comp->nama_komponen === 'Tambahan Sewa Armada') {
                if ($this->is_menginap === 'ya') {
                    // Ikut tarif sewa 1 hari terbaru × hari tambahan × jumlah unit
                    $extraDays = max((int) $this->jumlah_hari - 1, 1);
                    $totalFixedLainnya += $hargaSewaTerbaru * $extraDays * $totalUnitArmada;
                }
            } elseif ($comp->nama_komponen === 'BBM / Solar') {
                if ($isIncludeSolar === 'tidak') {
                    $totalFixedLainnya += (float) $comp->nominal_satuan;
                }
            } else {
                $totalFixedLainnya += (float) $comp->nominal_satuan;
            }
        }

        $totalBiayaFixed  = $totalArmada + $totalTol + $totalFixedLainnya;
        $biayaFixedPerPax = $totalBiayaFixed / $peserta;

        // 4. Biaya HTM Destinasi dari Master Destinasi terbaru
        $htmPerPax = 0;
        foreach ($this->proposalDestinasi as $pDest) {
            if ($pDest->destinasi) {
                $htmPerPax += (float) $pDest->destinasi->htm_per_orang;
            }
        }

        // 5. Komponen Biaya Variable (Per Pax)
        $varMap = $this->proposalBiayaKomponen
            ->where('kategori', 'variable')
            ->pluck('nominal_satuan', 'nama_komponen')
            ->toArray();

        $stdVarKeys = [
            'Harga Snack',
            'Jumlah Snack',
            'Harga Makan',
            'Jumlah Makan',
            'Asuransi Perjalanan',
        ];

        $totalSnackPerPax = ((float) ($varMap['Harga Snack'] ?? 0)) * ((int) ($varMap['Jumlah Snack'] ?? 0));
        $totalMakanPerPax = ((float) ($varMap['Harga Makan'] ?? 0)) * ((int) ($varMap['Jumlah Makan'] ?? 0));
        $asuransiPerPax   = (float) ($varMap['Asuransi Perjalanan'] ?? 0);

        $customVarPerPax = $this->proposalBiayaKomponen
            ->where('kategori', 'variable')
            ->reject(fn($item) => in_array($item->nama_komponen, $stdVarKeys))
            ->sum('nominal_satuan');

        $biayaVarPerPax = $htmPerPax + $totalSnackPerPax + $totalMakanPerPax + $asuransiPerPax + $customVarPerPax;

        // 6. Modal + Margin -> Pembulatan ke atas kelipatan 5.000
        $modalPerPax    = $biayaFixedPerPax + $biayaVarPerPax;
        $marginPerPax   = (float) $this->margin_per_pax;
        $rawHargaPerPax = $modalPerPax + $marginPerPax;
        $hargaAkhir     = $rawHargaPerPax > 0 ? ceil($rawHargaPerPax / 5000) * 5000 : 0;

        return [
            'total_biaya_fixed'   => $totalBiayaFixed,
            'biaya_fixed_per_pax' => $biayaFixedPerPax,
            'biaya_var_per_pax'   => $biayaVarPerPax,
            'harga_akhir_per_pax' => $hargaAkhir,
        ];
    }

    public function getTotalBiayaFixedAttribute($value)
    {
        return $this->calculateLivePricing()['total_biaya_fixed'];
    }

    public function getBiayaFixedPerPaxAttribute($value)
    {
        return $this->calculateLivePricing()['biaya_fixed_per_pax'];
    }

    public function getBiayaVarPerPaxAttribute($value)
    {
        return $this->calculateLivePricing()['biaya_var_per_pax'];
    }

    public function getHargaAkhirPerPaxAttribute($value)
    {
        return $this->calculateLivePricing()['harga_akhir_per_pax'];
    }
}
