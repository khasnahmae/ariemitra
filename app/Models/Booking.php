<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Carbon\Carbon;

class Booking extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function proposal()
    {
        return $this->belongsTo(Proposal::class, 'proposal_id');
    }
    public static function autoRejectExpired(?int $userId = null): void
    {
        $today = Carbon::today();
        // Maksimal pelunasan adalah H-3, jadi jika sudah masuk H-2 (kurang dari 3 hari) dan belum lunas -> rejected
        $batasAkhirPelunasan = Carbon::today()->addDays(2);

        $query = static::where(function ($q) use ($today, $batasAkhirPelunasan) {
            // 1. Tanggal keberangkatan sudah lewat hari ini (untuk semua status belum lunas)
            $q->where(function ($sub) use ($today) {
                $sub->whereIn('status', ['pending', 'pending_verification', 'booked'])
                    ->whereDate('tanggal_keberangkatan', '<', $today);
            })
                // 2. Sudah melewati batas H-3 (masuk H-2 s/d H-0) dan belum ada pelunasan yang masuk/diverifikasi
                ->orWhere(function ($sub) use ($batasAkhirPelunasan) {
                    $sub->whereIn('status', ['pending', 'booked'])
                        ->whereDate('tanggal_keberangkatan', '<=', $batasAkhirPelunasan)
                        ->where('sisa_pembayaran', '>', 0);
                });
        });

        if ($userId !== null) {
            $query->where('user_id', $userId);
        }

        $query->update([
            'status' => 'rejected',
            'status_reschedule' => 'none',
            'tanggal_reschedule' => null,
        ]);
    }
    public function testimonial()
    {
        return $this->hasOne(Testimonial::class, 'booking_id');
    }
}
