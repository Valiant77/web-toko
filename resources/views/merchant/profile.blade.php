<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Profil | Webtoko</title>
        <link rel="stylesheet" href="{{ asset('css/profile.css') }}">
        <link rel="stylesheet" href="{{ asset('css/topbar.css') }}">
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    </head>
    <body>
        <div class="profile-card">
            <form action="{{ route('merchant.profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="profile-picture-section">
                    <div class="profile-preview-wrapper">
                        <img id="profile-preview" src="{{ $user->profile_picture ? asset('storage/' . $user->profile_picture) : asset('images/default-profile.png') }}">
                    </div>
                    <label for="profile_picture" class="upload-btn">
                        Upload Foto Baru
                    </label>
                    <input type="file" id="profile_picture" name="profile_picture" accept="image/*" hidden>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', $merchant->name != 'Belum Diisi' ? $merchant->name : '') }}">
                    </div>
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" value="{{ old('username', $user->username) }}">
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}">
                    </div>
                    <div class="form-group">
                        <label>Nomor Telepon</label>
                        <input type="tel" name="phone" value="{{ old('phone', $merchant->phone != '080000000000' ? $merchant->phone : '') }}">
                    </div>
                </div>

                <div class="button-group">
                    <a href="{{ route('merchant') }}"><button class='btn-danger'>Kembali</button></a>
                    <button type="submit" class="btn-default">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </body>
<script>
    document.getElementById('profile_picture').addEventListener('change', function(e){
        const file = e.target.files[0];
        if(!file) return;
        document.getElementById('profile-preview').src = URL.createObjectURL(file);
    });
</script>
</html>