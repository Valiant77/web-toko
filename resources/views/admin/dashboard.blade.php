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
                @foreach ($stalls as $s)
                <tr>
                    <td>1</td>
                    <td>{{ $s->name }}</td>
                    <td>{{ $s->merchant->name }}</td>
                    <td>{{ $s->status }}</td>
                    <td><div>
                        <button>Edit</button>
                        <button>Suspend</button>
                        <button>Delete</button>
                    </div></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </body>
</html>