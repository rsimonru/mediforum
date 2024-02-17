<?php

namespace App\Classes;

use App\Models\Company;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf;

class PdfProposal
{
    static public function generatePDF($proposal)
	{
        $pdf_config = config('pdf');
        $company = $proposal->company;
        $pdf = LaravelMpdf::loadView('pdf.proposal', ['proposal' => $proposal, 'company' => $company], [], [
            'margin_left'=> $pdf_config['margin_left'],
            'margin_top'=> $pdf_config['margin_top'],
            'margin_bottom'=> $pdf_config['margin_bottom'],
            'author'=> 'Grupo Mediforum',
        ]);
        $pdf_data = $pdf->output();
        return $pdf_data;
	}
}
