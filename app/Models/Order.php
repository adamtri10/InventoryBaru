<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';
    public const STATUS_PAID = 'paid';
    public const STATUS_FAILED = 'failed';
    public const STATUS_EXPIRED = 'expired';
    public const STATUS_CANCELLED = 'cancelled';

    public const PAYMENT_METHOD_DOKU = 'doku_checkout';

    public const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_PAID,
        self::STATUS_FAILED,
        self::STATUS_EXPIRED,
        self::STATUS_CANCELLED,
    ];

    protected $fillable = [
        'invoice_number',
        'user_id',
        'total',
        'payment_method',
        'status',
        'payment_reference',
        'doku_request_id',
        'doku_session_id',
        'doku_token_id',
        'doku_payment_url',
        'doku_expired_at',
        'doku_notification_id',
        'doku_response',
        'doku_notification_payload',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'total' => 'integer',
            'doku_expired_at' => 'datetime',
            'doku_response' => 'array',
            'doku_notification_payload' => 'array',
            'paid_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
