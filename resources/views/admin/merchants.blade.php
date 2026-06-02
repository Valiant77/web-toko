<h1>Mitra</h1>
<table border='1'>
    <thead>
        <tr>
            <td>No</td>
            <td>Nama Mitra</td>
            <td>No Telepon</td>
            <td>Status</td>
            <td>Aksi</td>
        </tr>
    </thead>
    <tbody>
        @forelse ($merchants as $m)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $m->name }}</td>
            <td>{{ $m->phone }}</td>
            <td>{{ $m->status === 'active' ? 'Aktif' : 'Ditangguhkan' }}</td>
            <td><div>
                <button>Ubah</button>
                @if ($m->status === 'active')
                <button>Tangguhkan</button>
                @else
                <button>Bebaskan</button>
                <button>Hapus</button>
                @endif
            </div></td>
        </tr>
        @empty
            <tr>
                <td colspan='5'>Belum ada mitra!</td>
            </tr>
        @endforeach
    </tbody>
</table>
<a href="{{ route('admin') }}">Kembali</a>