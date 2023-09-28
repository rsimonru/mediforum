@extends('mail.default')

@section('content')
    <tr style="background-color: white; color:black;">
        <td valign="middle" style="text-align: center;padding-top:10px;padding-bottom:10px">
            <img src="{{ env('APP_URL')."/storage/companies/".$budget->company->id."/logo_peq.png" }}" class="h-12">
        </td>
    </tr>
    <tr style="background-color: white; color:black;">
        <td valign="middle" class="hero">
            <div class="text" style="margin-left: 30px;margin-right: 30px; padding:15px; text-align: left;color:black">
                Buenos días,
                <br><br>
                Adjuntamos presupuesto {{ $budget->number }} de fecha {{ $budget->created_at->format('d-m-Y') }}.
                <br><br>
                Muchas gracias,
                <h2>{{ $budget->company->name }}<h2>
            </div>
        </td>
    </tr>
    <tr style="background-color:#124B7A;color:white;">
        <td style="text-align: right; padding-right: 10px; padding-left:20px; padding-top: 10px; padding-bottom: 10px;">
            {{ $budget->company->address }}<br>
            {{ $budget->company->zip }} {{ $budget->company->town }}<br>
            {{ $budget->company->phone }}<br>
            <a style="color:white;" href="mailto:{{ $budget->company->email }}">{{ $budget->company->email }}</a>
        </td>
    </tr>
@endsection
