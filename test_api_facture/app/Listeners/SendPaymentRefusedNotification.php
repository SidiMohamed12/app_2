<?php

namespace App\Listeners;

use App\Events\PaymentRefused;
use App\Services\WebhookService;

class SendPaymentRefusedNotification
{
    public function __construct(
        private WebhookService $webhookService
    ) {}

    public function handle(PaymentRefused $event): void
    {
        $this->webhookService->sendPaymentNotification($event->payment, 'refused');
    }
}
