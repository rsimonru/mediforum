<!DOCTYPE html>
<html lang="es">
<header>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: medium;
        }

        table {
            width: 100%;
        }

        table.tbl-with-border {
            border: 1px solid black;
        }

        hr {
            font-weight: bold;
        }
        @page {
            header: page-header;
            footer: page-footer;
        }
    </style>
</header>
<body>
    <htmlpageheader name="page-header">
        <div class="row">
            <div style="width: 10%; position:absolute; float: left">
                <img src="/storage/aytos/{{ session('townhall')->id }}/logo_impresos.png" height="70px">
            </div>
            <div style="text-align: center; width: 90%; position:absolute; float: left; font-size: small">
                <span style="font-weight: bold;">{{ session('townhall')->name }}</span>
                <br/>
                <span>{{ session('townhall')->address }}</span>
                <br/>
                <span style="font-size: x-small">{{ session('townhall')->phone.' - '.session('townhall')->email.' - '.session('townhall')->web }}</span>
            </div>
        </div><hr>
    </htmlpageheader>

    {!! $content !!}

    <htmlpagefooter name="page-footer">
        <div style="text-align: right; width: 100%; font-size: x-small">
            {PAGENO} de {nbpg}
        </div>
    </htmlpagefooter>
</body>
