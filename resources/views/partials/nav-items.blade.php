<li><a class="{{ request()->routeIs('home') ? 'menu-active' : '' }}" href="{{ route('home') }}">Avaleht</a></li>
<li><a class="{{ request()->routeIs('buttons') ? 'menu-active' : '' }}" href="{{ route('buttons') }}">Buttons</a></li>
@auth
    <li>
        <details {{ request()->routeIs('admin.posts.*') ? 'open' : '' }}>
            <summary class="{{ request()->routeIs('admin.posts.*') ? 'menu-active' : '' }}">Haldus</summary>
            <ul class="p-2 bg-base-100 w-40 z-1">
                <li><a class="{{ request()->routeIs('admin.posts.index', 'admin.posts.show', 'admin.posts.edit') ? 'menu-active' : '' }}" href="{{ route('admin.posts.index') }}">Postitused</a></li>
                <li><a class="{{ request()->routeIs('admin.posts.create') ? 'menu-active' : '' }}" href="{{ route('admin.posts.create') }}">Uus postitus</a></li>
            </ul>
        </details>
    </li>
    <li><a class="{{ request()->routeIs('dashboard') ? 'menu-active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a></li>
    <li><a class="{{ request()->routeIs('profile.*') ? 'menu-active' : '' }}" href="{{ route('profile.edit') }}">Profiil</a></li>
    <li><form method="POST" action="{{ route('logout') }}">@csrf <button type="submit">Logi välja</button></form></li>
@endauth
@guest
    <li><a class="{{ request()->routeIs('login') ? 'menu-active' : '' }}" href="{{ route('login') }}">Logi sisse</a></li>
    <li><a class="{{ request()->routeIs('register') ? 'menu-active' : '' }}" href="{{ route('register') }}">Registreeru</a></li>
@endguest
