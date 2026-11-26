<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaymentType extends Model
{
    use LogsActivity;

    public const KINDS = [
        'registration' => 'Biaya Pendaftaran PPDB',
        'reregistration' => 'Biaya Daftar Ulang',
        'tuition' => 'SPP / Iuran Bulanan',
        'other' => 'Lainnya',
    ];

    protected $guarded = [];

    protected string $logLabelText = 'jenis pembayaran';

    protected function casts(): array
    {
        return ['amount' => 'decimal:2', 'is_active' => 'boolean'];
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public static function ofKind(string $kind): ?self
    {
        return static::where('kind', $kind)->where('is_active', true)->first();
    }
}
