@extends('mail.default')

@section('content')
    <tr style="background-color:#124B7A;color:white;">
        <td valign="middle" style="text-align: center;padding-top:10px;padding-bottom:10px">
            <img src="{{ env('APP_URL')."/storage/companies/".$budget->company->id."/logo_peq.png" }}" class="h-12">
            <h2 style="margin-bottom: 0px;">
                <span style="color: #fff;">{{ $budget->company->name }}</span>
            </h2>
        </td>
    </tr>
    <tr style="background-color: white; color:black;">
        <td valign="middle" class="hero">
            <div class="text" style="margin-left: 30px;margin-right: 30px; padding:15px; text-align: left;color:black">
                Estimado/a {{ $budget->thirdparty->legal_form }},
                <br><br>
                Adjuntamos presupuesto {{ $budget->number }} de fecha {{ $budget->created_at->format('d-m-Y') }}.
                <br><br>
                Atentamente
                <br><br>
            </div>
        </td>
    </tr>

@endsection
