<?php

namespace App\Jobs;

use Illuminate\Foundation\Queue\Queueable;

class SendNotification
{
    use Queueable;

    public function handle(): void
    {
        \Log::info('Transaksi berhasil diproses');
    }
}