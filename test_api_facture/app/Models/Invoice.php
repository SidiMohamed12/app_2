<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invoice extends Model
{
    protected $fillable = [
        'school_id',
        'invoice_reference',
        'nom_ecole',
        'date',
        'montant',
        'services',
        'status',
        'sent_at',
    ];

    protected $casts = [
        'date' => 'date',
        'montant' => 'decimal:2',
        'services' => 'array',
        'sent_at' => 'datetime',
    ];

    /**
     * Get the school that owns the invoice.
     */
    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    /**
     * Get the payment for the invoice.
     */
    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    /**
     * Get the API logs for the invoice.
     */
    public function apiLogs(): HasMany
    {
        return $this->hasMany(ApiLog::class);
    }

    /**
     * Generate a unique invoice reference.
     */
    public static function generateReference(): string
    {
        $year = date('Y');
        $lastInvoice = self::whereYear('created_at', $year)
            ->orderBy('id', 'desc')
            ->first();

        $number = $lastInvoice ? ((int) substr($lastInvoice->invoice_reference, -3)) + 1 : 1;

        return sprintf('INV-%s-%03d', $year, $number);
    }
}
