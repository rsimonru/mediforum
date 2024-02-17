<!DOCTYPE html>
<html lang="es">
<header>
    @vite(['resources/css/app.css'])
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: medium;
        }

        table {
            width: 100%;
        }

        td.right {
            text-align: right;
        }
        td.center {
            text-align: center;
        }

        table.tbl-border-black {
            border: 2px solid black;
            border-radius: 25px;
        }
        table.tbl-border-blue {
            border: 2px solid rgb(20, 83, 136);
            border-radius: 25px;
        }
        table.tbl-border-gray {
            border: 2px solid gray;
            border-radius: 25px;
        }

        hr {
            font-weight: bold;
        }
        code ul {
            margin-left: 1em;
        }
        @page {
            header: page-header;
            footer: page-footer;
        }
    </style>
</header>
<body>
    <htmlpageheader name="page-header">
        <div class="mb-2">
            <div style="width: 70%; position:absolute; float: left;">
                <span class="text-5xl" style="color: rgb(20, 83, 136);">PROPUESTA</span>

            </div>
            <div style="width: 30%; position:absolute; float: left;">
                <img src="/storage/companies/{{ $company->id }}/logo_gran.png" style="width: 300px;">
            </div>
        </div>
    </htmlpageheader>

    <table width="100%" class="mb-4">
        <tr>
            <td width="50%">
                <table>
                    <tr>
                        <td ><span class="text-xl" style="color: rgb(20, 83, 136);">{{ strtoupper($company->legal_form) }}</span></td>
                    </tr>
                    <tr>
                        <td>{{ $company->address }}</td>
                    </tr>
                    <tr>
                        <td>{{ $company->zip }} {{ $company->town }}</td>
                    </tr>
                    <tr>
                        <td>CIF: {{ $company->vat }}</td>
                    </tr>
                </table>
            </td>
            <td width="50%">
                <table>
                    <tr>
                        <td width="30%" class="right"><span class="mr-2 text-xl" style="color: rgb(20, 83, 136);">Nº DE PROPUESTA</span></td>
                        <td width="20%" class="right">{{ $proposal->number }}</td>
                    </tr>
                    <tr>
                        <td class="right"><span class="mr-2 text-xl" style="color: rgb(20, 83, 136);">FECHA</span></td>
                        <td class="right">{{ $proposal->created_at->format('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <td class="right"><span class="mr-2 text-xl" style="color: rgb(20, 83, 136);">Nº DE PEDIDO</span></td>
                        <td class="right">{{ $proposal->reference }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
    <table width="100%" class="mb-4">
        <tr>
            <td width="40%"><span class="mr-2 text-xl" style="color: rgb(20, 83, 136);">PROPUESTA PARA</span></td>
        </tr>
        <tr>
            <td>{{ $proposal->thirdparty->legal_form }}</td>
        </tr>
        <tr>
            <td>{{ $proposal->thirdparty->address }}</td>
        </tr>
        <tr>
            <td>{{ $proposal->thirdparty->zip }} {{ $proposal->thirdparty->town }}</td>
        </tr>
        <tr>
            <td>CIF: {{ $proposal->thirdparty->vat }}</td>
        </tr>
    </table>


    <div class="w-full mb-4" >
        <span class="w-full text-xl" style="color: rgb(20, 83, 136);">CONCEPTO</span>
        <div class="mb-4" style="border: 2px solid rgb(20, 83, 136); border-radius: 5px;">
            <table width="100%" >
                <tr>
                    <td class="h-60 p-4" style="vertical-align: top;">{!! $proposal->proposals_lines->first()->description !!}</td>
                </tr>
            </table>
        </div>
    </div>

    <div class="mb-4" style="border: 2px solid rgb(20, 83, 136); border-radius: 5px;">
        <table width="100%">
            <tr>
                <td></td>
                <td class="right"><span class="mr-2 text-xl text-primary-500" style="color: rgb(20, 83, 136);">Total Propuesta:</span></td>
                <td class="right"><span class="text-xl" style="color: rgb(20, 83, 136);">{{ number_format($proposal->proposals_lines->first()->amount, 2, ',', '.') }}€</span></td>
            </tr>
            <tr>
                <td colspan="3" class="right text-base" style="color: rgb(20, 83, 136);">IVA no incluido</td>
            </tr>
        </table>
    </div>


    <htmlpagefooter name="page-footer">
        <div class="w-full">
            <div style="width: 100%; position:absolute; float: left;">
                Forma de pago: Transferencia bancaria <br>
                {{ $company->legal_form }} {{ ($proposal->banks_account) ?
                    ($proposal->banks_account->bank.', '.$proposal->banks_account->address) :
                    ($company->banks_account->bank.', '.$company->banks_account->address) }}<br>
                IBAN: {{ ($proposal->banks_account) ? $proposal->banks_account->iban : $company->banks_account->iban }}<br>
            </div>
        </div>
    </htmlpagefooter>
</body>
