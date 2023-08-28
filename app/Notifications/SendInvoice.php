<?php

namespace App\Notifications;

use App\Classes\PdfInvoice;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SendInvoice extends Notification
{
    protected $invoice;
    protected $from;
    protected $bcc;

    public function __construct($invoice, $from = null, $bcc = null)
    {
        $this->invoice = $invoice;
        $this->from = empty($from) ? env('MAIL_FROM_ADDRESS') : $from;
        $this->bcc = $bcc;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $pdf = PdfInvoice::generatePDF($this->invoice);

        $message = (new MailMessage)
            ->from($this->from)
            ->subject('Factura '.$this->invoice->company->name)
            ->view('mail.send_invoice', ['invoice' => $this->invoice])
            ->attachData($pdf, 'Factura-'.$this->invoice->number.'.pdf', [
                'mime' => 'application/pdf',
            ]);
        if ($this->bcc) {
            $message->bcc($this->bcc);
        }
        return $message;
    }
}
