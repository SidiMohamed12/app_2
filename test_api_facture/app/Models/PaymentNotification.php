<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentNotification extends Model
{
    protected $fillable = [
        'payment_id',
        'school_id',
        'status',
        'sent_at',
        'response_code',
        'is_delivered',
        'retry_count',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
        'is_delivered' => 'boolean',
    ];

    /**
     * Get the payment.
     */
    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }

    /**
     * Get the school.
     */
    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }
}
