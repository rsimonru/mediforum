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
    {!! $content !!}
</body>
