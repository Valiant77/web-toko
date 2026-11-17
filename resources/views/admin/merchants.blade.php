@extends('layouts.admin')
@section('title', 'Dashboard | Webtoko')
@section('content')

@include('components.topbar', [
'title' => 'Daftar Mitra',
'subtitle' => 'Selamat pagi, Admin Webtoko'
])
<a href="{{ route('merchant') }}">
    <button class="btn-default">< Kembali</button>
</a>
<div class="table-container">
    <div class="table-header">
        <div class="search-box">
            <form method="GET">
                <input type="text" name="search" placeholder="Cari mitra..." value="{{ request('search') }}">
                <button type="submit" class="btn-default">Cari</button>
            </form>
        </div>
    </div>
    <table>
        <thead>
            <tr>
                <td>#</td>
                <td>Nama Mitra</td>
                <td>No Telepon</td>
                <td>Status</td>
                <td>Aksi</td>
            </tr>
        </thead>
        <tbody>
        @forelse ($merchants as $m)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $m->name }}</td>
                <td>{{ $m->phone }}</td>
                <td>{{ $m->status == 'pending' ? "Menunggu" : "Terdaftar" }}</td>
                <td class="action">
                    <form action="{{ route('admin.merchants.update', $m) }}" method="POST">
                        @csrf
                        @method('PUT')
                        @if ($m->status === 'pending')
                        <input type="hidden" name="status" value="active">
                        <button type="submit" class="btn-default">Terima</button>
                        @else
                        <input type="hidden" name="status" value="{{ $m->status === 'active' ? 'suspended' : 'active' }}">
                        <button type="submit" class="btn-danger">{{ $m->status === 'active' ? 'Blok' : 'Unblok' }}</button>
                        @endif
                    </form>
                    <form action="{{ route('admin.merchants.delete', $m) }}" method="POST" onsubmit="return confirm('Yakin menghapus mitra ini?');">
                        @csrf
                        @method('DELETE')    
                        <button type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan='5'>Belum ada mitra!</td>
            </tr>
        @endforelse
        </tbody>
    </table>
    <div class="pagination">
        @if($merchants->onFirstPage())
            <button disabled><</button>
        @else
            <a href="{{ $merchants->previousPageUrl() }}"><button class="btn-default"></button></a>
        @endif

        <span>
            Halaman {{ $merchants->currentPage() }}
            dari
            {{ $merchants->lastPage() }}
        </span>

        @if($merchants->hasMorePages())
            <a href="{{ $merchants->nextPageUrl() }}"><button class="btn-default"></button></a>
        @else
            <button disabled>></button>
        @endif
    </div>
</div>