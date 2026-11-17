@extends('layouts.merchant')
@section('styles')
<link rel="stylesheet" href="{{ asset('css/table.css') }}">
<link rel="stylesheet" href="{{ asset('css/topbar.css') }}">
@endsection
@section('title', 'Dashboard | Webtoko')
@section('content')
<a href="{{ route('merchant') }}">
    <button class="btn-default">< Kembali</button>
</a>
<div class="table-container">
    <div class="table-header">
        <div class="search-box">
            <form method="GET">
                <input type="text" name="search" placeholder="Cari transaksi..." value="{{ request('search') }}">
                <button type="submit" class="btn-default">Cari</button>
            </form>
        </div>
    </div>
    <table>
        <thead>
            <tr>
                <td>#</td>
                <td>Tanggal Transaksi</td>
                <td>Total</td>
                <td>Aksi</td>
            </tr>
        </thead>
        <tbody>
            @forelse ($transactions as $t)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $t->paid_at }}</td>
                <td>Rp{{ $t->total }}</td>
                <td>
                    <button onclick='showReceipt(@json($t))' class="btn-default">Detail</button>
                </td>
            </tr>
            @empty
            <tr><td colspan='4'>Belum ada transaksi!</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="pagination">
        @if($transactions->onFirstPage())
            <button disabled><</button>
        @else
            <a href="{{ $transactions->previousPageUrl() }}"><button class="btn-default"><</button></a>
        @endif

        <span>
            Halaman {{ $transactions->currentPage() }}
            dari
            {{ $transactions->lastPage() }}
        </span>

        @if($transactions->hasMorePages())
            <a href="{{ $transactions->nextPageUrl() }}"><button class="btn-default">></button></a>
        @else
            <button disabled>></button>
        @endif
    </div>
</div>

<div id="receiptModal" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Transaction Receipt</h2>
            <button class="close-btn" onclick="closeModal()">X</button>
        </div>
        <div id="receiptItems" class="group">
        </div>
        <div class="summary">
            <div class="summary-row total-row">
                <span>Total</span>
                <span id="receiptTotal"></span>
            </div>
        </div>
    </div>
</div>

<script>
    function showReceipt(transaction)
    {
        const itemsContainer =
            document.getElementById('receiptItems');

        itemsContainer.innerHTML = '';
        transaction.items.forEach(item => {
            const div = document.createElement('div');
            div.classList.add('item');
            div.innerHTML = `
                <div>
                    <div class="item-name">${item.product.name}</div>
                    <small>${item.quantity} × Rp${item.price}</small>
                </div>
                <div class="item-total">
                    Rp${item.price * item.quantity}
                </div>
            `;
            itemsContainer.appendChild(div);
        });
        document.getElementById('receiptTotal').innerText = 'Rp' + transaction.total;
        document.getElementById('receiptModal').style.display = 'flex';
    }
    function closeModal()
    {
        document.getElementById('receiptModal').style.display = 'none';
    }
</script>
