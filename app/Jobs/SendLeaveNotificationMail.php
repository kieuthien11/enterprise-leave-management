<?php

namespace App\Jobs;

use App\Mail\LeaveNotifyUserMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendLeaveNotificationMail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        private array $dataSend,
        private string $email
    ) {
    }

    public function handle(): void
    {
        Mail::to($this->email)
            ->send(new LeaveNotifyUserMail($this->dataSend));
    }

    public function failed(Throwable $exception): void
    {
        report($exception);
    }
}