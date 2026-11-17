<div class="topbar">
    <div class="greeting">
        <h1>{{ $title ?? 'Dashboard' }}</h1>
        <p>{{ $subtitle ?? 'Welcome Back' }}</p>
    </div>
    <div class="profile-menu" x-data="{ open: false }">
        <button class="profile-btn" @click="open = !open">
            <img src="{{ asset('storage/'. auth()->user()->profile_picture) }}" alt="Profile">
        </button>

        <div class="dropdown-menu" x-show="open" @click.outside="open = false" x-transition x-cloak>
            @if (auth()->user()->role === 'merchant')
            <a href="{{ route('merchant.profile') }}">Profile</a>
            <a href="{{ route('merchant.cashier') }}">Mode Kasir</a>
            <hr>
            @endif
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>
    </div>
</div>