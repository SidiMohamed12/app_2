<?php

namespace App\Listeners;

use App\Events\PaymentConfirmed;
use App\Services\WebhookService;

class SendPaymentConfirmedNotification
{
    public function __construct(
        private WebhookService $webhookService
    ) {}

    public function handle(PaymentConfirmed $event): void
    {
        $this->webhookService->sendPaymentNotification($event->payment, 'confirmed');
    }
}
