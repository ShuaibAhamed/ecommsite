<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - EcommSite</title>
</head>
<body>
    <div>
        <div>
            <h2>Create Account</h2>
            <p>Fill in the details to get started</p>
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
        <form method="POST" action="/signup" enctype="multipart/form-data">
            @csrf
            <div>
                <label>Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}">
            </div><br><br>

            <div>
                <label>Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}">
            </div><br><br>

            <div>
                <label>Password</label>
                <input type="password" name="password">
            </div><br><br>

            <div>
                <label>Confirm Password</label>
                <input type="password" name="password_confirmation">
            </div><br><br>

            <div>
                <label>Profile Image</label>
                <input type="file" name="profile_img" accept="image/*">
            </div><br><br>

            <div>
                <label>Account Type</label>
                <select name="type">
                    <option value="">-- Select Type --</option>
                    <option value="merchant" {{ old('type')=='merchant' ? 'selected' : '' }}>Merchant</option>
                    <option value="buyer"    {{ old('type')=='buyer'    ? 'selected' : '' }}>Buyer</option>
                </select>
            </div><br><br>

            <div>
                <label>Status</label>
                <select name="status">
                    <option value="active"   {{ old('status')=='active'   ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status')=='inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div><br><br>

            <button type="submit">Create Account</button><br><br>
        </form>

        <p>Already have an account?<a href="/login">Login</a></p>
    </div>
</body>
</html>
