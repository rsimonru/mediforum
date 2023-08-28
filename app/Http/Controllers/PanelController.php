<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Classes\UserSession;
use App\Models\Menu;

class PanelController extends Controller
{

    function show()
    {
        UserSession::session_update();
        $favorites = Menu::emtGetUser(auth()->user()->id, 1);

        return view('dashboard',[
            'favorites' => $favorites
        ]);
    }

}
