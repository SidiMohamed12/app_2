<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class School extends Model
{
    protected $fillable = [
        'nom_ecole',
        'api_url',
        'webhook_url',
        'api_key',
        'contact_email',
        'contact_phone',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the invoices for the school.
     */
    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    /**
     * Get the payment notifications for the school.
     */
    public function paymentNotifications(): HasMany
    {
        return $this->hasMany(PaymentNotification::class);
    }

    /**
     * Get the API logs for the school.
     */
    public function apiLogs(): HasMany
    {
        return $this->hasMany(ApiLog::class);
    }
}
