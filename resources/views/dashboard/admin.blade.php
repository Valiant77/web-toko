<!DOCTYPE html>
<html>
    <head>
        <title>Dashboard | Admin</title>
    </head>
    <body>
        <h1>Dashboard Admin</h1>
        <h2>Jumlah Mitra: {{ $merchantCount }}</h2>
        <h2>Jumlah Toko: {{ $stallCount }}</h2>
        <h2>Mitra Terbaru</h2>
        <ul>
            @foreach ($latestMerchants as $lm)
            <li>
                {{ $lm->name }}
                ({{ $lm->user->username }})
            </li>
            @endforeach
        </ul>
        <h2>Toko Terbaru</h2>
        <ul>
            @foreach ($latestStalls as $ls)
            <li>
                {{ $ls->name }}
            </li>
            @endforeach
        </ul>
    </body>
</html>