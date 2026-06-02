<h1>Toko</h1>
<table border='1'>
    <thead>
        <tr>
            <td>No</td>
            <td>Nama Toko</td>
            <td>Pemilik</td>
            <td>Status</td>
            <td>Aksi</td>
        </tr>
    </thead>
    <tbody>
        @forelse ($stalls as $s)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $s->name }}</td>
            <td>{{ $s->merchant->name }}</td>
            <td>{{ $s->status }}</td>
            <td><div>
                <button>Edit</button>
                <button>Suspend</button>
                <button>Delete</button>
            </div></td>
        </tr>
        @empty
        <tr>
            <td colspan='5'>Belum ada toko!</td>
        </tr>
        @endforelse
    </tbody>
</table>