<h1>Data Toko</h1>
<form action="{{ route('merchant.stall.update', $stall) }}" method="POST">
    @csrf
    @method('PUT')
    <input type="text" name="name" placeholder="Nama Toko" value="{{ old('name', $stall->name) }}">
    <input type="text" name="address" placeholder="Alamat" value="{{ old('address', $stall->address) }}">
    <button type="submit">Ubah Identitas Toko</button>
</form>
<a href="{{ route('merchant') }}">Kembali</a>