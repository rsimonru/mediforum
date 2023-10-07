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
    protected $extra_text;

    public function __construct($budget, $from = null, $bcc = null, $extra_text = '')
    {
        $this->budget = $budget;
        $this->from = empty($from) ? env('MAIL_FROM_ADDRESS') : $from;
        $this->bcc = $bcc;
        $this->extra_text = $extra_text;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $pdf = PdfBudget::generatePDF($this->budget);

        $mail_text = str_replace('[##NUM_PRESUPUESTO##]', $this->budget->number, $this->budget->company->email_budget_template);
        $mail_text = str_replace('[##FECHA_PRESUPUESTO##]', $this->budget->created_at->format('d-m-Y'), $mail_text);
        $mail_text = str_replace('[##INFO_EXTRA##]', $this->extra_text, $mail_text);

        $message = (new MailMessage)
            ->from($this->from)
            ->subject('Presupuesto '.$this->budget->company->name)
            ->view('mail.send_budget', ['budget' => $this->budget, 'mail_text' => $mail_text])
            ->attachData($pdf, 'Presupuesto-'.$this->budget->number.'.pdf', [
                'mime' => 'application/pdf',
            ]);
        if ($this->bcc) {
            $message->bcc($this->bcc);
        }
        return $message;
    }
}
