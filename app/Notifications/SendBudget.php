<?php

namespace App\Notifications;

use App\Classes\PdfBudget;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SendBudget extends Notification
{
    protected $budget;
    protected $from;
    protected $bcc;

    public function __construct($budget, $from = null, $bcc = null)
    {
        $this->budget = $budget;
        $this->from = empty($from) ? env('MAIL_FROM_ADDRESS') : $from;
        $this->bcc = $bcc;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $pdf = PdfBudget::generatePDF($this->budget);
        $message = (new MailMessage)
            ->from($this->from)
            ->subject('Presupuesto '.$this->budget->company->name)
            ->view('mail.send_budget', ['budget' => $this->budget])
            ->attachData($pdf, 'Presupuesto-'.$this->budget->number.'.pdf', [
                'mime' => 'application/pdf',
            ]);
        if ($this->bcc) {
            $message->bcc($this->bcc);
        }
        return $message;
    }
}
