
<nav class="container">
    <a href="{{ route('accueil') }}">Accueil</a>
    <a href="{{ route('articles.index') }}">Articles</a>

    @auth

        @can('create', Article::class)
            <p>
                <a href="{{ route('articles.create') }}">Créer un nouvel article</a>
            </p>
        @endcan


        <a href="{{ route('home') }}">
            {{ Auth::user()->name }}
        </a>
        <a href="{{route('articles.create')}}">Créer un article</a>
        <a href="{{ route('logout') }}"
           onclick="document.getElementById('logout').submit(); return false;">
            Déconnexion
        </a>
        <form id="logout" action="{{ route('logout') }}" method="post">
            @csrf
        </form>
    @else
        <a href="{{ route('login') }}">Se connecter</a>
        <a href="{{ route('register') }}">S'inscrire</a>
    @endauth
</nav>