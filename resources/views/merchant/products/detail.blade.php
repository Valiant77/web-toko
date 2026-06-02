@if ($formType == 'create')
<h1>Tambah Produk Baru</h1>
<form action="{{ route('merchant.products.store') }}" method="POST">
    @csrf
    <input type="text" name='name' placeholder='Nama Produk'>
    <input type="number" name='price' placeholder='Harga per Satuan'>
    <input type="text" name='description' placeholder='Deskripsi'>
    <button type='submit'>Buat Produk Baru</button>
</form>
@elseif ($formType == 'detail')
<h1>Detail Produk {{ $product->name }}</h1>
<form action="{{ route('merchant.products.update', $product) }}" method="POST">
    @csrf
    @method('PUT')
    <input type="text" name='name' placeholder='Nama Produk' value="{{ old('name', $product->name) }}">
    <input type="number" name='price' placeholder='Harga per Satuan' value="{{ old('price', $product->price) }}">
    <input type="text" name='description' placeholder='Deskripsi' value="{{ old('description', $product->description) }}">
    <button type='submit'>Edit Produk</button>
</form>
@endif
<a href="{{ route('merchant.products') }}">Kembali</a>