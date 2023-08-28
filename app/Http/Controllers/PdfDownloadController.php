<?php

namespace App\Http\Controllers;

use App\Classes\PdfBudget;
use Illuminate\Http\Request;
use App\Classes\PdfInvoice;
use App\Models\Budget;
use App\Models\SalesInvoice;

class PdfDownloadController extends Controller
{
    function download(Request $request, $model, $model_id)
    {
        if (!empty($model_id) && !empty($model)) {
            if ($model=='Budget') {
                $budget = Budget::emtGet($model_id, -1, [], [], ['budgets_lines', 'company', 'thirdparty']);
                $pdf = PdfBudget::generatePDF($budget);
                return response()->streamDownload(
                    fn () => print(
                        $pdf
                    ),
                    'Presupuesto-'.$budget->number.'.pdf',
                    [
                        'Content-Type' => 'application/pdf',
                    ]
                );
            } elseif ($model=='SalesInvoice') {
                $invoice = SalesInvoice::emtGet($model_id, -1, [], [], ['sales_invoices_products', 'company', 'banks_account']);
                $pdf = PdfInvoice::generatePDF($invoice);
                return response()->streamDownload(
                    fn () => print(
                        $pdf
                    ),
                    'Factura-'.$invoice->number.'.pdf',
                    [
                        'Content-Type' => 'application/pdf',
                    ],
                    'inline'
                );
            }
        }

        return response(null);
    }
}
