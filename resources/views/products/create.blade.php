<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product - EcommSite</title>
</head>
<body>
    <nav>
        <div>
            <span>EcommSite</span>
        </div>
        <div>
            <a href="/products"> All Products</a>
            <a href="/products/create">Add Product</a>
            <form method="POST" action="/logout">
                @csrf
                <button>Logout</button>
            </form>
        </div>
    </nav>

    <div>
        <div>

            <h2>Add New Product</h2>

            @if($errors->any())
            <div>
                <ul>
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form method="POST" action="/products" enctype="multipart/form-data">
                @csrf

                <div>
                    <label>Product Name</label>
                    <input type="text" name="product_name" value="{{ old('product_name') }}">
                </div><br><br>

                <div>
                    <label>Product Price ($)</label>
                    <input type="number" name="product_price" value="{{ old('product_price') }}" step="0.01" min="0" placeholder="0.00">
                </div><br><br>

                <div>
                    <label>Product Stock</label>
                    <input type="number" name="product_stock" value="{{ old('product_stock') }}" min="0">
                </div><br><br>

                <div>
                    <label>Product Image</label>
                    <input type="file" name="product_img" accept="image/*">
                </div><br><br>

                <div>
                    <label>Product Video</label>
                    <input type="file" name="product_video" accept="video/*">
                </div><br><br>

                <div>
                    <label>Status</label>
                    <select name="status">
                        <option value="active"   {{ old('status','active')=='active'   ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status')=='inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div><br><br>

                <div>
                    <label>Minimum Order Quantity <span>(min 5, max 100)</span></label>
                    <input type="number" name="quantity" value="{{ old('quantity', 5) }}" min="5" max="100">
                </div><br><br>

                <button type="submit">Add Product</button>
            </form>
        </div>
    </div>
</body>
</html>
