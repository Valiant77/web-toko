@php
    $mode = $mode ?? 'login';
@endphp
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Webtoko | {{ ucfirst($mode) }}</title>
        <link rel="stylesheet" href="{{ asset('css/entry.css') }}">
    </head>
    <body>
        <div>
            @if ($mode === 'login')
                <div class="fields-wrapper">
                    <div class="left-panel">
                        <h1>Webtoko</h1>
                        <a href="{{ route('user.create') }}" class="switch-mode">Daftarkan akun baru</a>
                    </div>
                    <div class="divider"></div>
                    <div class="right-panel">
                        <h2>Login</h2>                       
                        <form action="{{ route('authenticate') }}" method="POST">
                            @csrf
                            @error('email')<p>{{ $message }}</p>@enderror
                            <input type="text" placeholder="Email" name="email" value="{{ old('email') }}" required>
                            @error('userpass')<p>{{ $message }}</p>@enderror
                            <input type="text" placeholder="Username" name="username" value="{{ old('username') }}" required>
                            <input type="password" placeholder="Password" name="password" required>
                            <div class="actions">
                                <button type="submit">Masuk<span>❯</span></button>
                            </div>
                        </form>
                    </div>
                </div>
            @elseif ($mode === 'register')
                <div class="fields-wrapper">
                    <div class="left-panel">
                        <h1>Webtoko</h1>
                        <a href="{{ route('login') }}" class="switch-mode">Login ke akun anda</a>
                    </div>
                    <div class="divider"></div>
                    <div class="right-panel">
                        <h2>Sign Up</h2>
                        <form action="{{ route('user.store') }}" method="POST">
                            @csrf
                            @error('email')<p>{{ $message }}</p>@enderror
                            <input type="text" placeholder="Email" name="email" value="{{ old('email') }}">
                            @error('username')<p>{{ $message }}</p>@enderror
                            <input type="text" placeholder="Username" name="username" value="{{ old('username') }}">
                            @error('password')<p>{{ $message }}</p>@enderror
                            <input type="password" placeholder="Password" name="password">
                            <div class="actions">
                                <button type="submit">Daftar<span>❯</span></button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif
        </div> 
    </body>
</html>