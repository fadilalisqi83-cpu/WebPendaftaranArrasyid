<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Bukti Pendaftaran {{ $p->nomor_pendaftaran }}</title>
    <style>
        @page { margin: 30px 40px; }
        body { margin: 0; }
        {!! file_get_contents(public_path('css/bukti.css')) !!}
    </style>
</head>
<body>
    @include('user.kertas-bukti')
</body>
</html>