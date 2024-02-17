@extends('mail.default')

@section('content')
    <tr style="background-color: white; color:black;">
        <td valign="middle" style="text-align: center;padding-top:10px;padding-bottom:10px">
            <img src="{{ env('APP_URL')."/storage/companies/".$proposal->company->id."/logo_peq.png" }}" class="h-12">
        </td>
    </tr>
    <tr style="background-color: white; color:black;">
        <td valign="middle" class="hero">
            <div class="text" style="margin-left: 30px;margin-right: 30px; padding:15px; text-align: left;color:black">
                {!! $mail_text !!}
            </div>
        </td>
    </tr>
@endsection
