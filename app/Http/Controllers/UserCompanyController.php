<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Classes\UserSession;

class UserCompanyController extends Controller
{

    function show($company_id)
    {
        UserSession::session_update(company_id: $company_id);

        return redirect('/');
    }

}
