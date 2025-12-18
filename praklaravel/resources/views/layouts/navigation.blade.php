<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">

<!-- ================== RED DARK PREMIUM NAVBAR ================== -->
<style>
/* NAVBAR UTAMA */
nav {
    background: rgba(20, 0, 0, 0.9) !important;
    border-bottom: 2px solid rgba(255, 50, 50, 0.3) !important;
    backdrop-filter: blur(10px);
}

/* Link Navigation Desktop */
nav a {
    color: #ffdddd !important;
    transition: 0.3s ease;
    font-weight: 500;
}

nav a:hover {
    color: #ffffff !important;
    border-bottom: 2px solid #ff3333;
}

/* Logo */
nav svg {
    filter: drop-shadow(0 0 0); /* hilangkan glow */
}

/* Dropdown tombol user */
nav button {
    background: rgba(60, 0, 0, 0.3) !important;
    color: #ffcccc !important;
    border: 1px solid rgba(255, 40, 40, 0.4) !important;
}

nav button:hover {
    background: rgba(120, 0, 0, 0.5) !important;
    color: #fff !important;
}

/* Mobile Hamburger */
nav .p-2 {
    background: rgba(60, 0, 0, 0.4);
    border-radius: 8px;
}

nav .p-2:hover {
    background: rgba(100, 0, 0, 0.4);
}

/* Mobile menu links */
.sm\:hidden .space-y-1 a {
    background: rgba(60, 0, 0, 0.3) !important;
    border-left: 3px solid transparent;
}

.sm\:hidden .space-y-1 a:hover {
    border-left: 3px solid #ff3333;
    background: rgba(120, 0, 0, 0.4) !important;
}
</style>
<!-- ============================================================ -->

<!-- Primary Navigation Menu -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
<div class="flex justify-between h-16">
<div class="flex">

    <!-- ================= NAVIGATION (DESKTOP) ================= -->
    <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">

        @auth
        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
            {{ __('Dashboard') }}
        </x-nav-link>
        @endauth

        <!-- LOGO DIPINDAH TENGAH -->
        <div class="shrink-0 flex items-center">
            <a href="{{ route('home') }}">
                <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
            </a>
        </div>

        <x-nav-link :href="route('home')" :active="request()->routeIs('home')">
            {{ __('Home') }}
        </x-nav-link>

        <x-nav-link :href="route('about')" :active="request()->routeIs('about')">
            {{ __('About') }}
        </x-nav-link>

        <x-nav-link :href="route('contact')" :active="request()->routeIs('contact')">
            {{ __('Contact') }}
        </x-nav-link>

        <x-nav-link :href="route('posts.index')" :active="request()->routeIs('posts.*')">
            {{ __('Blog') }}
        </x-nav-link>

        @auth
        <x-nav-link :href="route('mahasiswas.index')" :active="request()->routeIs('mahasiswas.*')">
            {{ __('Daftar Mahasiswa') }}
        </x-nav-link>
        @endauth

    </div>
</div>

<!-- SETTINGS DROPDOWN (DESKTOP) -->
<div class="hidden sm:flex sm:items-center sm:ms-6">
    @auth
    <x-dropdown align="right" width="48">
        <x-slot name="trigger">
            <button class="inline-flex items-center px-3 py-2 border text-sm font-medium rounded-md">
                <div>{{ Auth::user()->name }}</div>
                <div class="ms-1">
                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                            clip-rule="evenodd" />
                    </svg>
                </div>
            </button>
        </x-slot>

        <x-slot name="content">
            <x-dropdown-link :href="route('profile.edit')">
                {{ __('Profile') }}
            </x-dropdown-link>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <x-dropdown-link :href="route('logout')"
                    onclick="event.preventDefault(); this.closest('form').submit();">
                    {{ __('Log Out') }}
                </x-dropdown-link>
            </form>
        </x-slot>
    </x-dropdown>
    @endauth

    @guest
        <a href="{{ route('login') }}" class="text-sm text-gray-300 hover:text-white">
            Login
        </a>
        <a href="{{ route('register') }}" class="ms-4 text-sm text-gray-300 hover:text-white">
            Register
        </a>
    @endguest
</div>

<!-- ============= MOBILE HAMBURGER ================= -->
<div class="-me-2 flex items-center sm:hidden">
    <button @click="open = ! open"
        class="inline-flex items-center justify-center p-2 rounded-md text-gray-300 hover:text-white">
        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
            <path :class="{'hidden': open, 'inline-flex': ! open }"
                class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M4 6h16M4 12h16M4 18h16" />
            <path :class="{'hidden': ! open, 'inline-flex': open }"
                class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M6 18L18 6M6 6l12 12" />
        </svg>
    </button>
</div>

</div>
</div>

<!-- ================= MOBILE MENU ================= -->
<div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
    <div class="pt-2 pb-3 space-y-1">

        @auth
        <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
            {{ __('Dashboard') }}
        </x-responsive-nav-link>
        @endauth

        <x-responsive-nav-link :href="route('home')" :active="request()->routeIs('home')">
            {{ __('Home') }}
        </x-responsive-nav-link>

        <x-responsive-nav-link :href="route('about')" :active="request()->routeIs('about')">
            {{ __('About') }}
        </x-responsive-nav-link>

        <x-responsive-nav-link :href="route('contact')" :active="request()->routeIs('contact')">
            {{ __('Contact') }}
        </x-responsive-nav-link>

        <x-responsive-nav-link :href="route('posts.index')" :active="request()->routeIs('posts.*')">
            {{ __('Blog') }}
        </x-responsive-nav-link>

        @auth
        <x-responsive-nav-link :href="route('mahasiswas.index')" :active="request()->routeIs('mahasiswas.*')">
            {{ __('Daftar Mahasiswa') }}
        </x-responsive-nav-link>
        @endauth
    </div>

    <!-- RESPONSIVE USER MENU -->
    @auth
    <div class="pt-4 pb-1 border-t border-red-900 px-4">
        <div class="font-medium text-base text-red-300">{{ Auth::user()->name }}</div>
        <div class="font-medium text-sm text-red-500">{{ Auth::user()->email }}</div>

        <div class="mt-3 space-y-1">
            <x-responsive-nav-link :href="route('profile.edit')">
                {{ __('Profile') }}
            </x-responsive-nav-link>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <x-responsive-nav-link :href="route('logout')"
                    onclick="event.preventDefault(); this.closest('form').submit();">
                    {{ __('Log Out') }}
                </x-responsive-nav-link>
            </form>
        </div>
    </div>
    @endauth

    @guest
    <div class="pt-4 pb-1 border-t border-red-800 px-4">
        <x-responsive-nav-link :href="route('login')">
            Login
        </x-responsive-nav-link>
        <x-responsive-nav-link :href="route('register')">
            Register
        </x-responsive-nav-link>
    </div>
    @endguest

</div>

</nav>
