<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - EcommSite</title>
</head>
<body>
    <div>
        @if(session('signup_success'))
        <div>
            <p>{{ session('signup_success') }}</p>
        </div>
        @endif
        <h1>EcommSite</h1>
        <p>Buy and sell products with ease</p>

        <div>
            <a href="/login">Login</a><br>
            <a href="/signup">Sign Up</a>
        </div>
    </div>
</body>
</html>
