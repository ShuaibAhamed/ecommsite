<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - EcommSite</title>
</head>
<body>
    <div>

        <div>
            <h2>Welcome Back</h2>
            <p>Login to your account</p>
        </div>

        @if(session('error'))
        <div>
            {{ session('error') }}
        </div>
        @endif

        @if($errors->any())
        <div>
            <ul>
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="/login">
            @csrf

            <div>
                <label>Username / Name</label>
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

            <button type="submit">Login</button>
        </form>

        <p>
            Don't have an account?
            <a href="/signup">Sign Up</a>
        </p>
    </div>
</body>
</html>
