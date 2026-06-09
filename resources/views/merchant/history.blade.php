<h1>Histori Transaksi</h1>
<table border='1'>
    <thead>
        <tr>
            <td>#</td>
            <td>Tanggal Transaksi</td>
            <td>Total</td>
            <td>Aksi</td>
        </tr>
    </thead>
    <tbody>
        @foreach ($transactions as $t)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $t->paid_at }}</td>
            <td>Rp{{ $t->total }}</td>
            <td>
                <button onclick='showReceipt(@json($t))'>Detail</button>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
<div id="receiptModal" style="display:none;">
    <div>
        <h2>Struk</h2>
        <div id="receiptItems"></div>
        <hr>
        <p>
            Total:
            <span id="receiptTotal"></span>
        </p>
        <button onclick="closeModal()">
            Tutup
        </button>
    </div>
</div>

<a href="{{ route('merchant') }}">Kembali</a>

<script>
    function showReceipt(transaction)
    {
        const itemsContainer =
            document.getElementById('receiptItems');

        itemsContainer.innerHTML = '';

        transaction.items.forEach(item => {
            const div = document.createElement('div');
            div.innerHTML = `${item.product.name} x ${item.quantity} = Rp${item.price * item.quantity}`;

            itemsContainer.appendChild(div);
        });

        document.getElementById('receiptTotal').innerText = 'Rp' + transaction.total;
        document.getElementById('receiptModal').style.display = 'block';
    }

    function closeModal()
    {
        document.getElementById('receiptModal').style.display = 'none';
    }
</script>