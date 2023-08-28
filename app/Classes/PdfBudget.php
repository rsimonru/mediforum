<?php

namespace App\Classes;

use App\Models\Company;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf;

class PdfBudget
{
    static public function generatePDF($budget)
	{
        $pdf_config = config('pdf');
        $company = $budget->company;
        $pdf = LaravelMpdf::loadView('pdf.budget', ['budget' => $budget, 'company' => $company], [], [
            'margin_left'=> $pdf_config['margin_left'],
            'margin_top'=> $pdf_config['margin_top'],
            'margin_bottom'=> $pdf_config['margin_bottom'],
            'author'=> 'Grupo Mediforum',
        ]);
        $pdf_data = $pdf->output();
        return $pdf_data;
	}
}
