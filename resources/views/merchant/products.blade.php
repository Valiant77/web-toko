@extends('layouts.merchant')
@section('styles')
<link rel="stylesheet" href="{{ asset('css/table.css') }}">
<link rel="stylesheet" href="{{ asset('css/topbar.css') }}">
@endsection
@section('title', 'Dashboard | Webtoko')
@section('content')

<x-topbar title="Daftar Produk" subtitle="Berisi semua produk yang tokomu jual"/>
<a href="{{ route('merchant') }}">
    <button class="btn-default">< Kembali</button>
</a>
<div class="table-container">
    <div class="table-header">
        <div class="search-box">
            <form method="GET">
                <input type="text" name="search" placeholder="Cari produk..." value="{{ request('search') }}">
                <button type="submit" class="btn-default">Cari</button>
            </form>
        </div>
    <button class="btn-default" onclick="openProductModal('create')">+ Tambah Produk</button>
    </div>
    <table>
        <thead>
            <tr>
                <td>#</td>
                <td>Nama</td>
                <td>Harga</td>
                <td>Deskripsi</td>
                <td>Aksi</td>
            </tr>
        </thead>
        <tbody>
        @forelse ($products as $p)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $p->name }}</td>
                <td>{{ $p->price }}</td>
                <td>{{ $p->description }}</td>
                <td class="action">
                    <button class="btn-default" onclick="openProductModal('edit', {{ Js::from($p) }})">Detail</button>
                    <form action="{{ route('merchant.products.delete', $p) }}" method="POST" onsubmit="return confirm('Yakin menghapus produk ini?');">
                        @csrf
                        @method('DELETE')    
                        <button type="submit" class="btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan='5'>Belum ada produk!</td>
            </tr>
        @endforelse
        </tbody>
    </table>
    <div class="pagination">
        @if($products->onFirstPage())
            <button disabled><</button>
        @else
            <a href="{{ $products->previousPageUrl() }}"><button class="btn-default"><</button></a>
        @endif

        <span>
            Halaman {{ $products->currentPage() }}
            dari
            {{ $products->lastPage() }}
        </span>

        @if($products->hasMorePages())
            <a href="{{ $products->nextPageUrl() }}"><button class="btn-default">></button></a>
        @else
            <button disabled>></button>
        @endif
    </div>
</div>

<div id="productModal" class="modal-overlay" style="display:none;">
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="modalTitle">Tambah Produk</h2>
            <button class="close-btn" onclick="closeProductModal()">X</button>
        </div>
        <div>
            <form action="{{ route('merchant.products.store') }}" method="POST" id="productForm">
                @csrf
                <input type="hidden" name="_method" id="methodField" value="POST">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nama Produk</label>
                        <input type="text" name="name" placeholder="Masukkan nama produk" id="productName">
                    </div>
                    <div class="form-group">
                        <label>Harga per Satuan</label>
                        <input type="number" name="price" placeholder="Contoh: 12000" id="productPrice">
                    </div>
                    <div class="form-group full-width">
                        <label>Deskripsi</label>
                        <textarea rows="4" name="description" placeholder="Deskripsi produk" id="productDescription"></textarea>
                    </div>
                </div>
                <div class="button-group">
                    <button type="button" class="btn-danger" onclick="closeProductModal()">Batal</button>
                    <button type="submit" class="btn-default">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openProductModal(state, data = null) {
        const form = document.getElementById('productForm');
        const title = document.getElementById('modalTitle');
        const name = document.getElementById('productName');
        const price = document.getElementById('productPrice');
        const description = document.getElementById('productDescription');
        const method = document.getElementById('methodField');

        if (state === 'create')
        {
            title.innerText = 'Tambah Produk';
            form.action = "{{ route('merchant.products.store') }}";
            method.value = 'POST';
            name.value = '';
            price.value = '';
            description.value = '';
        }
        if (state === 'edit')
        {
            title.innerText = 'Edit Produk';
            form.action = "{{ route('merchant.products.update', ['product' => ':id']) }}".replace(':id', data.id);
            method.value = 'PUT';
            name.value = data.name;
            price.value = data.price;
            description.value = data.description;
        }
        document.getElementById('productModal')
            .style.display = 'flex';
    }
    function closeProductModal() {
        document.getElementById('productModal').style.display = 'none';
    }
</script>