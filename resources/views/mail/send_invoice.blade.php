@extends('mail.default')

@section('content')
    <tr style="background-color: white; color:black;">
        <td valign="middle" style="text-align: center;padding-top:10px;padding-bottom:10px">
            <img src="{{ env('APP_URL')."/storage/companies/".$invoice->company->id."/logo_peq.png" }}" class="h-12">
            {{-- <h2 style="margin-bottom: 0px;">
                <span style="color: #fff;">{{ $invoice->company->name }}</span>
            </h2> --}}
        </td>
    </tr>
    <tr style="background-color: white; color:black;">
        <td valign="middle" class="hero">
            <div class="text" style="margin-left: 30px;margin-right: 30px; padding:15px; text-align: left;color:black">
                {!! $mail_text !!}
                <h2>{{ $invoice->company->name }}</h2>
            </div>
        </td>
    </tr>
    <tr style="background-color:#124B7A;color:white;">
        <td style="text-align: right; padding-right: 10px; padding-left:20px; padding-top: 10px; padding-bottom: 10px;">
            {{ $invoice->company->address }}<br>
            {{ $invoice->company->zip }} {{ $invoice->company->town }}<br>
            {{ $invoice->company->phone }}<br>
            <a style="color:white;" href="mailto:{{ $invoice->company->email }}">{{ $invoice->company->email }}</a>
        </td>
    </tr>

@endsection
