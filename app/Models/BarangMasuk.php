<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class BarangMasuk extends Model
{
    use HasFactory;

    public const STATUS_MENUNGGU = 'Menunggu';
    public const STATUS_DIPROSES = 'Diproses';
    public const STATUS_DITERIMA = 'Diterima';
    public const STATUS_DIBATALKAN = 'Dibatalkan';

    protected $table = 'barang_masuk';

    protected $fillable = [
        'item_id',
        'quantity',
        'supplier',
        'description',
        'status',
        'status_changed_at',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'status_changed_at' => 'datetime',
        ];
    }

    public static function statuses(): array
    {
        return [
            self::STATUS_MENUNGGU,
            self::STATUS_DIPROSES,
            self::STATUS_DITERIMA,
            self::STATUS_DIBATALKAN,
        ];
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function activityLogs(): MorphMany
    {
        return $this->morphMany(ActivityLog::class, 'loggable')->latest();
    }
}
