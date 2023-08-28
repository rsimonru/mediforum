<?php

namespace App\Classes;

use App\Models\Company;
use App\Models\Menu;
use App\Models\User;

class UserSession
{

    public static function session_update($update_login = false, $company_id = null)
    {
        if ($update_login) {
            $bd_user = User::emtGet(auth()->user()->id, -1, [], [], []);
            $bd_user->last_login = now();
            $bd_user->save();
        }

        $menus = Menu::emtGetUser(auth()->user()->id, 0);
        session(['menus' => $menus]);
        session(['working_year' => today()->year]);

        if (empty(session('company', null)) || !empty($company_id)) {
            $company_id = empty($company_id) ? auth()->user()->company_id : $company_id;
            $company = Company::emtGet($company_id);

            // dd($company_id, $company);
            session(['company' => $company]);
        }
    }

}
