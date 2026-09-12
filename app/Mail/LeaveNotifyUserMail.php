<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class LeaveNotifyUserMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data; // Truyền dữ liệu vào view

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function build()
    {
        return $this->subject('Thông báo từ hệ thống')
            ->view('emails.leave-status')
            ->with($this->data);
    }
}
