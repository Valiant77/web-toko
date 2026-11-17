<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Daftarkan Tokomu</title>
        <link rel="stylesheet" href="{{ asset('css/form.css') }}">
    </head>
    <body>
        <div class="topbar">
            <div class="greeting">
                <h1>Daftarkan Tokomu</h1>
            </div>
        </div>
        <div class="form-card">
            <form action="{{ route('merchant.stall.store') }}" method="POST">
                @csrf
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nama Toko</label>
                        <input type="text" name='name'>
                    </div>
                    <div class="form-group full-width">
                        <label>Alamat</label>
                        <textarea rows="4" name="address"></textarea>
                    </div>
                </div>
                <div class="button-group">
                    <a href="{{ route('merchant.products') }}">
                        <button type="button" class="btn-danger">Batal</button>
                    </a>
                    <button type="submit" class="btn-default">
                        Simpan
                    </button>
                </div>
            </form>
        </div> 
    </body>
</html>