@php
    $mode = $mode ?? 'login';
@endphp

<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Webtoko | {{ ucfirst($mode) }}</title>
    </head>
    <body>
        <h1>{{ ucfirst($mode) }}</h1>
        @if ($mode === 'login')
            <form action="{{ route('authenticate') }}" method="POST">
                @csrf
                <input type="text" name="username" placeholder="Username" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Login</button>
            </form>
            <p>No account? <a href="{{ route('register') }}">Register here</a></p>
        @elseif ($mode === 'register')
            <form action="{{ route('store') }}" method="POST">
                @csrf
                <input type="text" name="username" placeholder="Username" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Register</button>
            </form>
            <p>Already have an account? <a href="login">Login here</a></p>
        @endif
    </body>
</html>