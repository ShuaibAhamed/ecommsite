<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - EcommSite</title>
</head>
<body>
    <nav>
        <h1>EcommSite</h1>
        <div>
            <a href="/products">← Back to Products</a>
            <form method="POST" action="/logout">
                @csrf
                <button>Logout</button>
            </form>
        </div><br><br>
    </nav>
    <div>
        @if(session('success'))
        <div>
            <p>Order Placed Successfully!</p>
            <p>{{ session('success') }}</p>
        </div><br><br>
        @endif

        <h2>My Orders</h2>

        @if($orders->isEmpty())
        <div>
            <p>No orders yet.</p>
            <a href="/products">Browse Products</a>
        </div><br><br>
        @else
        <div>
            @foreach($orders as $order)
            <div>
                <div>
                    <p>{{ $order->product->product_name }}</p><br>
                    <p>Quantity: {{ $order->quantity }}</p><br>
                    <p>Ordered on: {{ $order->created_at->format('d M Y, h:i A') }}</p><br>
                </div><br>
                <div>
                    <p>${{ number_format($order->price, 2) }}</p>
                    <span> Confirmed</span>
                </div><br>
            </div>
            @endforeach
        </div>
        @endif

    </div>
</body>
</html>
