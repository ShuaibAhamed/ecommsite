<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - EcommSite</title>
</head>
<body>
    <nav>
        <div>
            <span>EcommSite</span>
        </div>
        <div>
            <span>
                <strong>{{ Auth::user()->name }}</strong>
                <span>{{ ucfirst(Auth::user()->type) }}</span>
            </span>

            <form method="POST" action="/logout">
                @csrf
                <button>Logout</button><br>
            </form>
        </div>
    </nav>

    <div>
        @if(session('order_success'))
            <div>
                <p>Order Placed Successfully!</p>
                <p>{{ session('order_success') }}</p>
            </div><br>
        @endif

        @if(session('success'))
        <div>
            {{ session('success') }}
        </div><br>
        @endif

        <div>
            <h2>All Products</h2>
            @if(Auth::user()->type === 'merchant')
            <div>
                <a href="/products">All Products</a>
                <a href="/products/create">Add Product</a>
            </div>
            @endif
        </div>
        @if($products->isEmpty())
        <div>
            <p>No products available yet.</p>
            @if(Auth::user()->type === 'merchant')
            <a href="/products/create">Add your first product →</a><br><br>
            @endif
        </div><br><br>
        @else
        <div>
            @foreach($products as $product)
            <div>
                @if($product->product_image)
                <img src="{{ asset('storage/'.$product->product_image) }}"alt="{{ $product->product_name }}">
                @else
                @endif
                <div>
                    <h3>{{ $product->product_name }}</h3><br>
                    <p>${{ number_format($product->product_price, 2) }}</p><br>
                    <div>
                        <span> Stock: {{ $product->product_stock }}</span>
                        <span> Min Qty: {{ $product->quantity }}</span>
                    </div><br><br>
                    {{-- Buyer: Add Cart button --}}
                    @if(Auth::user()->type === 'buyer')
                    <a href="/order/{{ $product->id }}">Add Cart</a>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        @endif

    </div>
</body>
</html>
