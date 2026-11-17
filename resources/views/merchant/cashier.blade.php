<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Mode Kasir</title>
        <link rel="stylesheet" href="{{ asset('css/merchant/cashier.css') }}">
    </head>
    <body>
        <section class="product-section">
            <div class="section-header">
                <h2><a href="{{ route('merchant') }}"><</a> Produk</h2>
                <input type="text" placeholder="Cari Produk...">
            </div>
            <div class="product-grid">
                @forelse ($products as $p)
                <form method="POST" action="{{ route('merchant.cart.add', $transaction) }}">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $p->id }}">
                    <button class="product-card" type="submit">
                        <img src="https://placehold.co/100">
                        <p><b>{{ $p->name }}</b></p>
                        <p>{{ $p->price }}</p>
                    </button>
                </form>
                @empty
                <h2>Kosong!</h2>
                @endforelse
            </div>
        </section>
        @php
            $subtotal = 0;
            $tax = 0.1;
        @endphp
        <aside class="cart-section">
            <h2>Order Sekarang</h2>
            <div class="cart-items">
                @foreach ($cart as $productId => $qty)
                    @php
                        $product = $products->find($productId);
                        $lineTotal = $product->price * $qty;
                        $subtotal += $lineTotal;
                    @endphp
                    <div class="cart-item">
                        <div class="item-info">
                            <h4>{{ $product->name }}</h4>
                            <p>{{ $lineTotal }}</p>
                        </div>
                        <div class="item-controls">
                            <form action="{{ route('merchant.cart.take', $transaction) }}" method="POST">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <button class="qty-btn">−</button>
                            </form>
                            <span class="qty">{{ $qty }}</span>
                            <form action="{{ route('merchant.cart.add', $transaction) }}" method="POST">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <button class="qty-btn">+</button>
                            </form>
                            <form action="{{ route('merchant.cart.remove', $transaction) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <button class="delete-btn">X</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="cart-summary">
                <div class="summary-row">
                    <span>Subtotal</span>
                    <span>{{ $subtotal }}</span>
                </div>
                <div class="summary-row">
                    <span>Pajak (10%)</span>
                    <span>{{ $subtotal * $tax }}</span>
                </div>
                <div class="summary-row total-row">
                    <span>Total</span>
                    <span>{{ $subtotal + ($subtotal * $tax) }}</span>
                </div>
            </div>
            <form action="{{ route('merchant.cart.checkout', $transaction) }}" method="POST">
                @csrf

                <button class="checkout">
                    Checkout
                </button>
            </form>
        </aside>
    </body>
</html>