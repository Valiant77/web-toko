<!DOCTYPE html>
<html>
    <head>
        <title>Daftarkan Tokomu</title>
    </head>
    <body>
        <form action="{{ route('stall.register') }}" method="POST">
            @csrf
            <input type="text" name="name" placeholder="Nama" required>
            <input type="text" name="address" placeholder="Alamat" required>
            <button type="submit">Daftarkan</button>
        </form>
    </body>
</html>