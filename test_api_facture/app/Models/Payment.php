<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Payment extends Model
{
    protected $fillable = [
        'invoice_id',
        'montant_payement',
        'banque',
        'code_transaction',
        'status',
        'date',
        'confirmed_at',
        'refused_at',
        'refusal_reason',
    ];

    protected $casts = [
        'montant_payement' => 'decimal:2',
        'date' => 'datetime',
        'confirmed_at' => 'datetime',
        'refused_at' => 'datetime',
    ];

    /**
     * Get the invoice that owns the payment.
     */
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    /**
     * Get the payment notifications.
     */
    public function notifications(): HasMany
    {
        return $this->hasMany(PaymentNotification::class);
    }

    /**
     * Generate a unique transaction code.
     */
    public static function generateTransactionCode(): string
    {
        return 'TRX-' . strtoupper(substr(md5(uniqid(rand(), true)), 0, 12));
    }

    /**
     * Get a random bank.
     */
    public static function getRandomBank(): string
    {
        $banks = ['bankily', 'sedad', 'masrivi'];
        return $banks[array_rand($banks)];
    }
}
