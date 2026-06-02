<h1>Histori Transaksi</h1>
<table border='1'>
    <thead>
        <tr>
            <td>#</td>
            <td>Tanggal Transaksi</td>
            <td>Total</td>
            <td>Aksi</td>
        </tr>
    </thead>
    <tbody>
        @foreach ($transactions as $t)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $t->paid_at }}</td>
            <td>Rp{{ $t->total }}</td>
            <td>
                <a href=""><button>Detail</button></a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
<a href="{{ route('merchant') }}">Kembali</a>