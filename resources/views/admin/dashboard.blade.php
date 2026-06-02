<!DOCTYPE html>
<html>
    <head>
        <title>Dashboard | Admin</title>
    </head>
    <body>
        <h1>Dashboard Admin</h1>
        <a href="{{ route('admin.merchants') }}"><h2>Jumlah Mitra: {{ $merchantCount }}</h2></a>
        <h2>Jumlah Toko: {{ $stallCount }}</h2>
        <h2>Mitra Terbaru</h2>
        <ul>
            @forelse ($latestMerchants as $lm)
            <li>
                {{ $lm->name }}
                ({{ $lm->user->username }})
            </li>
            @empty
            <p>Belum ada mitra!</p>
            @endforelse
        </ul>
        <h2>Toko Terbaru</h2>
        <ul>
            @forelse ($latestStalls as $ls)
            <li>
                {{ $ls->name }}
            </li>
            @empty
            <p>Belum ada toko!</p>
            @endforelse
        </ul>
    </body>
</html>