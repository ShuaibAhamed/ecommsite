<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Place Order - EcommSite</title>
</head>
<body>

    {{-- Navbar --}}
    <nav>
        <div>
            <span>🛍️</span>
            <span>EcommSite</span>
        </div>
        <div>
            <a href="/products">← Back to Products</a>
            <form method="POST" action="/logout">
                @csrf
                <button>Logout</button>
            </form>
        </div>
    </nav>

    <div>
        <div>

            <h2>🛒 Place Order</h2>

            {{-- Product Info --}}
            <div>
                <h3>Product Information</h3>

                @if($product->product_image)
                <img src="{{ asset('storage/'.$product->product_image) }}"
                    alt="{{ $product->product_name }}">
                @endif

                <div>
                    <div>
                        <span>Product</span>
                        <span>{{ $product->product_name }}</span>
                    </div>
                    <div>
                        <span>Unit Price</span>
                        <span id="unit-price" data-price="{{ $product->product_price }}">
                            ${{ number_format($product->product_price, 2) }}
                        </span>
                    </div>
                    <div>
                        <span>Stock Available</span>
                        <span>{{ $product->product_stock }}</span>
                    </div>
                </div>
            </div>

            {{-- Order Form --}}
            <form method="POST" action="/place-order">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">

                <div>
                    <label>Quantity <span>(min 5, max 100)</span></label>
                    <input type="number" name="quantity" id="quantity"
                        value="{{ old('quantity', $product->quantity) }}"
                        min="5" max="100">
                </div>

                {{-- Total Price (live update) --}}
                <div>
                    <span>Total Price</span>
                    <span id="total-price">
                        ${{ number_format($product->product_price * $product->quantity, 2) }}
                    </span>
                </div>

                @if($errors->any())
                <div>
                    <ul>
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <button type="submit">✅ Place Order</button>
            </form>

        </div>
    </div>

    <script>
        const qtyInput   = document.getElementById('quantity');
        const totalEl    = document.getElementById('total-price');
        const unitPrice  = parseFloat(document.getElementById('unit-price').dataset.price);

        qtyInput.addEventListener('input', function () {
            const qty   = parseInt(this.value) || 0;
            const total = (unitPrice * qty).toFixed(2);
            totalEl.textContent = '$' + parseFloat(total).toLocaleString('en-US', {minimumFractionDigits: 2});
        });
    </script>
</body>
</html>
