<header class="sticky top-0 z-40 border-b border-white/5 bg-ink-950/80 backdrop-blur-md">
    <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="font-display text-xl font-extrabold tracking-tight sm:text-2xl">
            Forge<span class="text-lime">Gym</span>
        </a>

        <nav class="hidden items-center gap-1 md:flex">
            @if($authUser)
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'nav-link-active' : 'nav-link' }}">Dashboard</a>
                <a href="{{ route('programs.index') }}" class="{{ request()->routeIs('programs.*') ? 'nav-link-active' : 'nav-link' }}">Programi</a>
                <a href="{{ route('coaches.index') }}" class="{{ request()->routeIs('coaches.*') ? 'nav-link-active' : 'nav-link' }}">Treneri</a>
                @if(in_array($authRole, ['admin', 'coach'], true))
                    <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'nav-link-active' : 'nav-link' }}">Članovi</a>
                @endif
                @if($authRole === 'admin')
                    <a href="{{ route('admins.show', $authUser) }}" class="{{ request()->routeIs('admins.*') ? 'nav-link-active' : 'nav-link' }}">Moj profil</a>
                @endif
                @if($authRole === 'user' && !($authUser->status ?? false))
                    <a href="{{ route('payments.create') }}" class="nav-link text-lime">Članarina</a>
                @endif
            @endif
        </nav>

        <div class="hidden items-center gap-3 md:flex">
            @if($authUser)
                <div class="text-right">
                    <p class="text-sm font-semibold text-mist">{{ $authUser->name }} {{ $authUser->lastname }}</p>
                    <p class="text-[11px] uppercase tracking-wider text-mute">{{ $authRole }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-ghost !py-2">Odjava</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn-ghost !py-2">Prijava</a>
                <a href="{{ route('register') }}" class="btn-primary !py-2">Start</a>
            @endif
        </div>

        <button type="button" class="btn-ghost !px-3 md:hidden" data-mobile-nav aria-label="Meni">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
    </div>

    <div class="hidden border-t border-white/5 px-4 py-4 md:hidden" data-mobile-panel>
        <div class="flex flex-col gap-1">
            @if($authUser)
                <a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a>
                <a href="{{ route('programs.index') }}" class="nav-link">Programi</a>
                <a href="{{ route('coaches.index') }}" class="nav-link">Treneri</a>
                @if(in_array($authRole, ['admin', 'coach'], true))
                    <a href="{{ route('users.index') }}" class="nav-link">Članovi</a>
                @endif
                @if($authRole === 'admin')
                    <a href="{{ route('admins.show', $authUser) }}" class="nav-link">Moj profil</a>
                @endif
                @if($authRole === 'user' && !($authUser->status ?? false))
                    <a href="{{ route('payments.create') }}" class="nav-link text-lime">Članarina</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="pt-2">
                    @csrf
                    <button type="submit" class="btn-ghost w-full">Odjava</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="nav-link">Prijava</a>
                <a href="{{ route('register') }}" class="nav-link text-lime">Registracija</a>
            @endif
        </div>
    </div>
</header>
