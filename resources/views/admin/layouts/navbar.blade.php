<header class="top-navbar">

    <div class="navbar-left">

        <button type="button" class="menu-toggle" onclick="toggleSidebar()">
    ☰
</button>

        <div>
            <a href="{{ route('admin.dashboard') }}">
                <h3>Dashboard</h3>
            </a>
            <p>Welcome back, {{ Auth::user()->name }}</p>
        </div>

    </div>

    <div class="navbar-user">

        <div class="user-info">
            <strong>{{ Auth::user()->username }}</strong>
            <small>{{ ucfirst(str_replace('_', ' ', Auth::user()->role)) }}</small>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">Logout</button>
        </form>

    </div>

</header>