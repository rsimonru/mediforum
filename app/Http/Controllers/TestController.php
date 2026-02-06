<?php

namespace App\Http\Controllers;

use App\Classes\AeatAPI;
use App\Classes\PdfInvoice;
use App\Classes\Verifactu;
use App\Models\Budget;
use App\Models\Menu;
use App\Models\SalesInvoice;
use App\Models\User;
use App\Models\VerifactuLog;
use App\Notifications\SendBudget;
use App\Notifications\SendInvoice;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\PermissionRegistrar;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class TestController extends Controller
{
    //
    public function test()
    {

        // $response = VerifactuLog::find(4)->response;
        // $lines_response = collect($response[0]['RespuestaRegFactuSistemaFacturacion']['RespuestaLinea'])->keyBy('IDFactura.NumSerieFactura');
        // dd($lines_response);

        // $invoice = SalesInvoice::emtGet(8324);

        // dd(Verifactu::xmlToJson($invoice->verifactu_data['result']));

        // $result = Verifactu::registerInvoice($invoice);
        // dd($invoice, $result);
        $result = Verifactu::registerInvoices(null, 2024);

        dd($result);

        // Notification::route('mail', 'rsimonru@gmail.com')->notify(new SendInvoice($invoice));
        $budget = Budget::emtGet(1);
        Notification::route('mail', ['rsimonru@gmail.com', 'roberto.simon@euromatica.es'])->notify(new SendBudget($budget));
        dd('enviado');



        $oMenus = Menu::emtGet(0, 10,
            [
                'menus.order' => 'asc',
                'menus.deep' => 'asc',
                'menus.description' => 'asc',
            ],
            [
                'iUsers_id' => 1,
                'bFavorites' => 0,
                'iTownHalls_id' => 1,
                'iLevel' => 100,
            ], ['submenus']
        );
        dd($oMenus);

        $aFilters['bFavorites'] = 0;
        $permissions = User::find(1)->getAllPermissions()
        ->where('model', Menu::class)
        ->when($aFilters['bFavorites'] == 1, function($coll) {
            return $coll->where('pivot.favorite', 1);
        })
        ->keys()->all()
        ;
        dd($permissions);
    }
}
