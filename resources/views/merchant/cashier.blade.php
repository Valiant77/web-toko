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
    <h2>Cart</h2>
    @php
        $subtotal = 0;
    @endphp
    @foreach ($cart as $productId => $qty)
        @php
            $product = $products->find($productId);
            $lineTotal = $product->price * $qty;
            $subtotal += $lineTotal;
        @endphp

        <div>
            {{ $product->name }} x {{ $qty }} = {{ $lineTotal }}
        </div>
    @endforeach
    <p>Subtotal: {{ $subtotal }}</p>
    <form method="POST" action="{{ route('merchant.cart.checkout', $transaction) }}">
        @csrf
        <button type="submit">Checkout</button>
    </form>
</div>
<h2><a href="{{ route('merchant') }}">Mode Dashboard</a></h2>