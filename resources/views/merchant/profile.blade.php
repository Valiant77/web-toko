<h1>Data Diri</h1>
<form action="{{ route('merchant.profile.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <input type="text" name="name" placeholder="Nama" value="{{ old('name', $merchant->name != 'Belum Diisi' ? $merchant->name : '') }}">
    <input type="text" name="username" placeholder="Username" value="{{ old('username', $user->username) }}">
    <input type="email" name="email" placeholder="Email" value="{{ old('email', $user->email) }}">
    <input type="tel" name="phone" placeholder="Nomor Telepon" value="{{ old('phone', $merchant->phone != '080000000000' ? $merchant->phone : '') }}">
    <input type="file" name="profile_picture" id="profile_picture" accept="image/*">
    @if ($user->profile_picture)
        <img id="profile-preview" src="{{ asset('storage/' . $user->profile_picture) }}" width="150">
    @endif
    <button type="submit">Ubah Data Diri</button>
</form>
<a href="{{ route('merchant') }}">Kembali</a>

<script>
    document.getElementById('profile_picture').addEventListener('change', function(event) {
        const file = event.target.files[0];
        
        if (!file) return;
        const preview = document.getElementById('profile-preview');

        preview.src = URL.createObjectURL(file);
        preview.style.display = 'block';
    });
</script>