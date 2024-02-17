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
                <h2>{{ $proposal->company->name }}<h2>
            </div>
        </td>
    </tr>
    <tr style="background-color:#124B7A;color:white;">
        <td style="text-align: right; padding-right: 10px; padding-left:20px; padding-top: 10px; padding-bottom: 10px;">
            {{ $proposal->company->address }}<br>
            {{ $proposal->company->zip }} {{ $proposal->company->town }}<br>
            {{ $proposal->company->phone }}<br>
            <a style="color:white;" href="mailto:{{ $proposal->company->email }}">{{ $proposal->company->email }}</a>
        </td>
    </tr>
@endsection
