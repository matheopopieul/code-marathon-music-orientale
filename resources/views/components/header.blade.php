<header>
    <div class="header-container">
        <div class="logo-container">
            <a href="{{ route('accueil') }}">
                <img src="{{ Vite::asset('resources/images/logo.png') }}" alt="Logo Music Orientale" class="logo">
            </a>
        </div>
        <x-nav />
    </div>
</header>