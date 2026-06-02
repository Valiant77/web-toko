<!DOCTYPE html>
<html>
    <head>
        <title>Dashboard | {{ $stall->name ?? "N/A" }}</title>
    </head>
    <body>
        @if ($stall == [])
            <h1>Kamu belum mendaftarkan tokomu!</h1>
            <a href="{{ route('merchant.stall.create') }}"><button>Daftarkan Toko Baru</button></a>
        @else
            <h1>Dashboard | <a href="{{ route('merchant.stall.edit', $stall) }}">{{ $stall->name }}</a></h1>
            <h2>Halo, <a href="{{ route('merchant.profile') }}">{{ $name }}</a></h2>
            <h2>Akses Daftar Produk Tokomu <a href="{{ route('merchant.products') }}">Disini</a></h2>
            <h2><a href="{{ route('merchant.transactions') }}">Riwayat Transaksi</a></h2>
            <h2><a href="{{ route('merchant.cashier') }}">Mode Kasir</a></h2>
        @endif
        <form action="{{ route('logout') }}" method="POST">
            <button type="submit">Logout</button>
        </form>
    </body>
</html>