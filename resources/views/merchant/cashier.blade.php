<h1>Ini Kasir</h1>
<div style="flex: 2;">
    <h2>Products</h2>

    @foreach ($products as $product)
        <form method="POST" action="{{ route('merchant.cart.add', $transaction) }}">
            @csrf

            <input type="hidden" name="product_id" value="{{ $product->id }}">

            <button type="submit">
                {{ $product->name }} - {{ $product->price }}
            </button>
        </form>
    @endforeach
</div>
<div style="flex: 1;">
    @php
        $subtotal = 0;
    @endphp

    <table border="1" width="30%">
        <thead>
            <tr>
                <th>#</th>
                <th>Produk</th>
                <th>Harga Satuan</th>
                <th>Jumlah</th>
                <th>Total</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($cart as $productId => $qty)
                @php
                    $product = $products->find($productId);
                    $lineTotal = $product->price * $qty;
                    $subtotal += $lineTotal;
                @endphp

                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->price }}</td>
                    <td>
                        <button>-</button>
                        {{ $qty }}
                        <button>+</button>
                    </td>
                    <td>Rp{{ $lineTotal }}</td>
                    <td><button>Hapus</button></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h3>Subtotal: Rp{{ $subtotal }}</h3>
    <form method="POST" action="{{ route('merchant.cart.checkout', $transaction) }}">
        @csrf
        <button type="submit">Checkout</button>
    </form>
</div>
<h2><a href="{{ route('merchant') }}">Mode Dashboard</a></h2>