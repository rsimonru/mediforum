<?php

namespace App\Classes;

use App\Models\Company;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf;

class PdfInvoice
{
    static public function generatePDF($invoice)
	{
        $pdf_config = config('pdf');
        $file_name = 'Factura-'.$invoice->number.'.pdf';
        $company = $invoice->company;
        $pdf = LaravelMpdf::loadView('pdf.invoice', ['invoice' => $invoice, 'company' => $company], [], [
            'margin_left'=> $pdf_config['margin_left'],
            'margin_top'=> $pdf_config['margin_top'],
            'margin_bottom'=> $pdf_config['margin_bottom'],
            'author'=> 'Grupo Mediforum',
        ]);
        $pdf_data = $pdf->output($file_name);
        return $pdf_data;
	}
}
