<?php

namespace App\Http\Controllers;

use App\Models\Autocomplete as ModelAutocomplete;
use Illuminate\Http\Request;


class Autocomplete extends Controller
{
    public function search(Request $request)
    {

        $options = ModelAutocomplete::emtGet(
            $request->input('query', ''),
            $request->input('search', ''),
            $request->input('maxRecords', 100),
            $request->input('initOptions', ''),
            $request->input('parameter1', ''),
            $request->input('parameter2', ''),
            $request->input('parameter3', ''),
            $request->input('parameter4', '')
        );
        return json_encode($options);
    }
}
