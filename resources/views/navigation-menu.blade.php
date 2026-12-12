{{--
    DENTALLY sidebar + top bar (rendered by Jetstream's navigation-menu Livewire component).
    Open/closed state lives on <body> in layouts/app.blade.php (navOpen, navPinned).

    Links come from config/clinic.php and are filtered by the user's role:
      Admin    -> everything
      Dentist  -> everything except Dentists, Users, Logs
      Employee -> Patients, Appointments
--}}
<div>
    @php
        $user = Auth::user();
        $navModules = collect(config('clinic.modules'))
            ->filter(fn ($m) => array_key_exists($user->role, $m['access']));

        $linkBase = 'group flex items-center gap-3 rounded-control px-3 py-2.5 text-[15px] font-bold transition';
        $linkActive = 'bg-primary-700 text-white shadow-sm shadow-primary-700/30';
        $linkIdle = 'text-slate-600 hover:bg-primary-50 hover:text-primary-800';
        $iconActive = 'text-white';
        $iconIdle = 'text-slate-400 group-hover:text-primary-600';

        // Admin: number of sign-ups waiting for approval (shown on the Users link).
        $pendingCount = $user->isAdmin() ? \App\Models\User::where('status', 'pending')->count() : 0;
        $portalIcon = config('clinic.portals.'.$user->role.'.icon', 'user');
    @endphp

    {{-- Top bar (all screen sizes). Its hamburger opens the menu; the sidebar has its own hamburger to hide it. --}}
    <div class="sticky top-0 z-30 border-b border-line bg-surface/95 backdrop-blur transition-[padding] duration-200 lg:pl-72"
         x-bind:class="{ 'lg:!pl-0': ! navPinned }">
        <div class="flex h-16 items-center gap-3 px-4 sm:px-6 lg:px-8">
            {{-- Opens the menu. On desktop it only appears while the sidebar is hidden. --}}
            <button type="button"
                    x-on:click="window.matchMedia('(min-width: 1024px)').matches ? navPinned = true : navOpen = true"
                    x-bind:class="{ 'lg:!inline-flex': ! navPinned }"
                    class="inline-flex lg:hidden rounded-control p-2 text-slate-600 hover:bg-slate-100 hover:text-primary-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary-500"
                    aria-label="Open menu">
                <x-icon name="menu" class="size-6" />
            </button>

            {{-- Logo: always on phones; on desktop only while the sidebar is hidden --}}
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2 lg:hidden" x-bind:class="{ 'lg:!flex': ! navPinned }">
                <x-application-mark class="size-8" />
                <span class="font-display text-xl font-extrabold tracking-wide text-primary-700">DENTALLY</span>
            </a>

            <div class="ms-auto flex items-center gap-3">
                <div class="hidden text-right leading-tight sm:block">
                    <div class="text-sm font-extrabold text-slate-800">{{ $user->name }}</div>
                    <div class="text-xs font-bold text-primary-700">{{ $user->roleLabel() }}</div>
                </div>
                <a href="{{ route('profile.show') }}" title="My Profile" class="rounded-full focus:outline-none focus:ring-2 focus:ring-primary-500">
                    <x-avatar :user="$user" class="size-9" />
                </a>
            </div>
        </div>
    </div>

    {{-- Dark overlay behind the drawer (phones/tablets) --}}
    <div x-show="navOpen" x-transition.opacity x-on:click="navOpen = false" class="fixed inset-0 z-40 bg-slate-900/40 lg:hidden" x-cloak></div>

    {{-- Sidebar --}}
    <aside
        class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col border-r border-line bg-surface transition-transform duration-200 lg:translate-x-0"
        x-bind:class="{ '!translate-x-0': navOpen, 'lg:!-translate-x-full': ! navPinned }"
        aria-label="Sidebar"
    >
        {{-- Brand: logo + name centered on one row, portal name centered underneath --}}
        <div class="relative shrink-0 border-b border-slate-100 px-5 pb-4 pt-5">
            {{-- Hamburger: hides the sidebar (desktop) or closes the drawer (phones/tablets) --}}
            <button type="button"
                    x-on:click="navOpen = false; if (window.matchMedia('(min-width: 1024px)').matches) navPinned = false"
                    class="absolute left-3 top-[22px] rounded-control p-1.5 text-slate-500 hover:bg-slate-100 hover:text-primary-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary-500"
                    aria-label="Hide menu">
                <x-icon name="menu" class="size-6" />
            </button>

            <div class="flex flex-col items-center text-center">
                <a href="{{ route('dashboard') }}" class="flex items-center justify-center gap-2.5">
                    <x-application-mark class="size-10" />
                    <span class="font-display text-2xl font-extrabold leading-none tracking-wide text-primary-700">DENTALLY</span>
                </a>
                <div class="mt-3 inline-flex items-center gap-1.5 rounded-full bg-primary-50 px-3 py-1 text-sm font-bold text-primary-800">
                    <x-icon :name="$portalIcon" class="size-4" />
                    {{ $user->portalName() }}
                </div>
            </div>
        </div>

        {{-- Links --}}
        <nav class="flex-1 overflow-y-auto px-4 py-4" aria-label="Main">
            <p class="px-3 pb-2 text-xs font-extrabold uppercase tracking-wider text-slate-500">Menu</p>

            <ul class="space-y-1">
                <li>
                    @php $onDashboard = request()->routeIs('dashboard'); @endphp
                    <a href="{{ route('dashboard') }}" class="{{ $linkBase }} {{ $onDashboard ? $linkActive : $linkIdle }}" @if ($onDashboard) aria-current="page" @endif>
                        <x-icon name="home" class="size-5 {{ $onDashboard ? $iconActive : $iconIdle }}" />
                        Dashboard
                    </a>
                </li>

                @foreach ($navModules as $module)
                    @continue (! Route::has($module['route']))
                    @php $active = request()->routeIs(Str::before($module['route'], '.').'.*'); @endphp
                    <li>
                        <a href="{{ route($module['route']) }}" class="{{ $linkBase }} {{ $active ? $linkActive : $linkIdle }}" @if ($active) aria-current="page" @endif>
                            <x-icon :name="$module['icon']" class="size-5 {{ $active ? $iconActive : $iconIdle }}" />
                            {{ $module['label'] }}
                            @if ($module['route'] === 'users.index' && $pendingCount > 0)
                                <span class="ms-auto rounded-full bg-warning-400 px-2 py-0.5 text-xs font-extrabold text-warning-900" title="Waiting for approval">{{ $pendingCount }}</span>
                            @endif
                        </a>
                    </li>
                @endforeach
            </ul>

            <p class="px-3 pb-2 pt-6 text-xs font-extrabold uppercase tracking-wider text-slate-500">Account</p>
            <ul class="space-y-1">
                <li>
                    @php $onProfile = request()->routeIs('profile.show'); @endphp
                    <a href="{{ route('profile.show') }}" class="{{ $linkBase }} {{ $onProfile ? $linkActive : $linkIdle }}" @if ($onProfile) aria-current="page" @endif>
                        <x-icon name="user-circle" class="size-5 {{ $onProfile ? $iconActive : $iconIdle }}" />
                        My Profile
                    </a>
                </li>
            </ul>
        </nav>

        {{-- Signed-in user --}}
        <div class="border-t border-line p-4">
            <div class="flex items-center gap-3 rounded-card bg-slate-100 p-3">
                <x-avatar :user="$user" class="size-10" />
                <div class="min-w-0 flex-1">
                    <div class="truncate text-[15px] font-extrabold text-slate-800">{{ $user->name }}</div>
                    <div class="text-sm font-bold text-primary-700">{{ $user->roleLabel() }}</div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex size-9 items-center justify-center rounded-control bg-surface text-slate-600 hover:text-danger-600 focus:outline-none focus:ring-2 focus:ring-danger-300" title="Log out" aria-label="Log out">
                        <x-icon name="logout" class="size-5" />
                    </button>
                </form>
            </div>
        </div>
    </aside>
</div>
