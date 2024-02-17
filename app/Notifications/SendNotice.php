<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SendNotice extends Notification
{
    protected $message_text;
    protected $subject;
    protected $from;
    protected $bcc;
    protected $proposal;

    public function __construct($proposal = null, $from = null, $bcc = null, $subject = '', $message_text = '')
    {
        $this->from = empty($from) ? env('MAIL_FROM_ADDRESS') : $from;
        $this->bcc = $bcc;
        $this->message_text = $message_text;
        $this->subject = $subject;
        $this->proposal = $proposal;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $message = (new MailMessage)
            ->from($this->from)
            ->subject($this->subject)
            ->view('mail.send_notice', ['mail_text' => $this->message_text, 'proposal' => $this->proposal]);
        if ($this->bcc) {
            $message->bcc($this->bcc);
        }
        return $message;
    }
}
