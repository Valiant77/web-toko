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
            <td>{{ $m->status }}</td>
            <td>
                <form action="{{ route('admin.merchants.update', $m) }}" method="POST">
                    @csrf
                    @method('PUT')
                    @if ($m->status === 'pending')
                    <input type="hidden" name="status" value="active">
                    <button type="submit">Terima</button>
                    @else
                    <input type="hidden" name="status" value="{{ $m->status === 'active' ? 'suspended' : 'active' }}">
                    <button type="submit">{{ $m->status === 'active' ? 'Blok' : 'Unblok' }}</button>
                    @endif
                </form>
                <form action="{{ route('admin.merchants.delete', $m) }}" method="POST" onsubmit="return confirm('Yakin menghapus mitra ini?');">
                    @csrf
                    @method('DELETE')    
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
            <tr>
                <td colspan='5'>Belum ada mitra!</td>
            </tr>
        @endforelse
    </tbody>
</table>
<a href="{{ route('admin') }}">Kembali</a>