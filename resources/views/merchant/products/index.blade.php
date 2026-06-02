<h1>Daftar Produk Tokomu</h1>

<a href="{{ route('merchant.products.create') }}">Tambah Produk Baru</a>

<table border='1'>
    <thead>
        <tr>
            <td>#</td>
            <td>Nama</td>
            <td>Harga</td>
            <td>Deskripsi</td>
            <td>Aksi</td>
        </tr>
    </thead>
    <tbody>
        @forelse ($products as $p)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $p->name }}</td>
                <td>{{ $p->price }}</td>
                <td>{{ $p->description }}</td>
                <td>
                    <a href="{{ route('merchant.products.edit', $p) }}"><button>Detail</button></a>
                    <form action="{{ route('merchant.products.delete', $p) }}" method="POST" onsubmit="return confirm('Yakin menghapus produk ini?');">
                        @csrf
                        @method('DELETE')    
                        <button type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan='4'>Belum ada produk!</td>
            </tr>
        @endforelse
    </tbody>
</table>
<a href="{{ route('merchant') }}">Kembali</a>