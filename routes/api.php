<?php

declare(strict_types=1);

use App\Http\Controllers\Webhook\PembayaranWebhookController;
use Illuminate\Support\Facades\Route;

Route::post('/webhooks/pembayaran', [PembayaranWebhookController::class, 'tangani'])
    ->name('api.webhook.pembayaran');
