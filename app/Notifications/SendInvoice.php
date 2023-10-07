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
    protected $extra_text;

    public function __construct($invoice, $from = null, $bcc = null, $extra_text = '')
    {
        $this->invoice = $invoice;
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
        $pdf = PdfInvoice::generatePDF($this->invoice);

        $mail_text = str_replace('[##NUM_FACTURA##]', $this->invoice->number, $this->invoice->company->email_invoice_template);
        $mail_text = str_replace('[##FECHA_FACTURA##]', $this->invoice->invoice_date->format('d-m-Y'), $mail_text);
        $mail_text = str_replace('[##INFO_EXTRA##]', $this->extra_text, $mail_text);

        $message = (new MailMessage)
            ->from($this->from)
            ->subject('Factura '.$this->invoice->company->name)
            ->view('mail.send_invoice', ['invoice' => $this->invoice, 'mail_text' => $mail_text])
            ->attachData($pdf, 'Factura-'.$this->invoice->number.'.pdf', [
                'mime' => 'application/pdf',
            ]);
        if ($this->bcc) {
            $message->bcc($this->bcc);
        }
        return $message;
    }
}
