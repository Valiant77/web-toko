<h1>Data Diri</h1>
<form action="{{ route('merchant.profile.update') }}" method="POST">
    @csrf
    @method('PUT')
    <input type="text" name="name" placeholder="Nama" value="{{ old('name', $merchant->name != 'Belum Diisi' ? $merchant->name : '') }}">
    <input type="text" name="username" placeholder="Username" value="{{ old('username', $user->username) }}">
    <input type="email" name="email" placeholder="Email" value="{{ old('email', $user->email) }}">
    <input type="tel" name="phone" placeholder="Nomor Telepon" value="{{ old('phone', $merchant->phone != '080000000000' ? $merchant->phone : '') }}">
    <button type="submit">Ubah Data Diri</button>
</form>
<a href="{{ route('merchant') }}">Kembali</a>