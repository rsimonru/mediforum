<?php

namespace App\Notifications;

use App\Classes\PdfProposal;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SendProposal extends Notification
{
    protected $proposal;
    protected $from;
    protected $bcc;
    protected $extra_text;

    public function __construct($proposal, $from = null, $bcc = null, $extra_text = '')
    {
        $this->proposal = $proposal;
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
        $pdf = PdfProposal::generatePDF($this->proposal);

        $mail_text = str_replace('[##NUM_PROPUESTA##]', $this->proposal->number, $this->proposal->company->email_proposal_template);
        $mail_text = str_replace('[##FECHA_PROPUESTA##]', $this->proposal->created_at->format('d-m-Y'), $mail_text);
        $mail_text = str_replace('[##INFO_EXTRA##]', $this->extra_text, $mail_text);

        $message = (new MailMessage)
            ->from($this->from)
            ->subject('Propuesta '.$this->proposal->company->name)
            ->view('mail.send_proposal', ['proposal' => $this->proposal, 'mail_text' => $mail_text])
            ->attachData($pdf, 'Propuesta-'.$this->proposal->number.'.pdf', [
                'mime' => 'application/pdf',
            ]);
        if ($this->bcc) {
            $message->bcc($this->bcc);
        }
        return $message;
    }
}
