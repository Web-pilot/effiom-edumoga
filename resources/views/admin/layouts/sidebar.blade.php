
<aside class="sidebar">

    <div class="sidebar-brand">
        <h2>Effiom Edumoga</h2>
        <p>Village Management System</p>
    </div>

    <nav class="sidebar-nav">

        <p class="nav-heading">MAIN MENU</p>

        <a href="{{ route('admin.people.create') }}" class="{{ request()->routeIs('admin.people.create*') ? 'active' : '' }} nav-link">
    <i class="fa-solid fa-user-plus"></i>
    Register Person
</a>

        <a href="{{ route('admin.people.index') }}" class="{{ request()->routeIs('admin.people.index*') ? 'active' : '' }} nav-link">
            <i class="fa-solid fa-users"></i>
            People
        </a>

        
    <a href="{{ route('admin.birth-records.index') }}"
       class="{{ request()->routeIs('admin.birth-records.*') ? 'active' : '' }} nav-link">
        <i class="fas fa-baby"></i>
        <span>Birth Records</span>
    </a>

    <a href="{{ route('admin.death-records.index') }}"
       class="{{ request()->routeIs('admin.death-records.*') ? 'active' : '' }} nav-link">
        <i class="fas fa-cross"></i>
        <span>Death Records</span>
    </a>

        <a href="{{ route('admin.clans.index') }}" class="{{ request()->routeIs('admin.clans.*') ? 'active' : '' }} nav-link">
            <i class="fa-solid fa-people-group"></i>
            <span>Clans</span>
        </a>

        <a href="{{ route('admin.families.index') }}" class="{{ request()->routeIs('admin.families.*') ? 'active' : '' }} nav-link">
            <i class="fa-solid fa-house-user"></i>
            <span>Families</span>
      
            </a>
       
              <a href="{{ route('admin.family-tree.index') }}" class="{{ request()->routeIs('admin.family-tree.*') ? 'active' : '' }} nav-link">
            <i class="fa-solid fa-house-user"></i>
            <span>Family Trees</span>
      
            </a>
        <a href="{{ route("admin.news.index") }}"class="{{ request()->routeIs('admin.news.*') ? 'active' : '' }} nav-link">
            <i class="fa-solid fa-newspaper"></i>
            Village News
        </a>

        <a href="{{ route("admin.histories.index") }}"class="{{ request()->routeIs('admin.histories.*') ? 'active' : '' }} nav-link">
            <i class="fa-solid fa-newspaper"></i>
            Historie/Events
        </a>

        <a href="#" class="nav-link">
            <i class="fa-solid fa-book-open"></i>
            Village History
        </a>

        <p class="nav-heading">MANAGEMENT</p>

        <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }} nav-link">
            <i class="fas fa-users-cog"></i>
            <span>User Management</span>
        </a>

       <a href="{{ route('admin.contact-messages.index') }}"
            class="{{ request()->routeIs('admin.contact-messages.*') ? 'active' : '' }} nav-link">

            <i class="fas fa-envelope"></i>

            <span>Contact Messages</span>

            @if ($unreadMessages > 0)
                <span class="sidebar-badge">
                    {{ $unreadMessages }}
                </span>
            @endif

        </a>
        <a href="#" class="nav-link">
            <i class="fa-solid fa-gear"></i>
            Settings
        </a>

    </nav>

    <div class="sidebar-footer">
        <p>Effiom Edumoga © {{ date('Y') }}</p>
    </div>

</aside>
