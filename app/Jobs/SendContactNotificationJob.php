<?php

namespace App\Jobs;

use App\Models\ContactMessage;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SendContactNotificationJob implements ShouldQueue
{
    use Queueable;

    /**
     * Limit attempts to 1 so failed job simulations immediately enter failed_jobs.
     */
    public int $tries = 1;

    public function __construct(public ContactMessage $contactMessage) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Untuk simulasi failed job di Segmen 4, sementara tambahkan:
        // throw new \Exception('Simulasi failed job notifikasi kontak');

        Log::info('Notifikasi pesan kontak baru SIPAD', [
            'message_id' => $this->contactMessage->id,
            'name' => $this->contactMessage->name,
            'email' => $this->contactMessage->email,
            'subject' => $this->contactMessage->subject,
        ]);
    }
}
