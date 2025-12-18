@use(\App\Models\Article)
@extends("layout.app")

@section('title', 'Articles')

@section('contenu')



    {{-- Barre de recherche / filtres --}}
    <div class="filter-section">
        <form action="{{ route('articles.index') }}" method="GET" class="article-filters">
            <div class="flex">
                <input
                        type="text"
                        name="search"
                        placeholder="Rechercher un article..."
                        value="{{ request('search') }}"
                >

                <input
                        type="number"
                        name="rythme"
                        placeholder="Rythme (id)"
                        value="{{ request('rythme') }}"
                >

                <input
                        type="number"
                        name="accessibilite"
                        placeholder="Accessibilité (id)"
                        value="{{ request('accessibilite') }}"
                >

                <input
                        type="number"
                        name="conclusion"
                        placeholder="Conclusion (id)"
                        value="{{ request('conclusion') }}"
                >


                <button class="filter-button" type="submit">Filtrer</button>

                    {{-- Bouton pour réinitialiser les filtres --}}
                <a class="button-reset" href="{{ route('articles.index') }}">Réinitialiser</a>
            </div>
        </form>
    </div>

    <div class="articles">
        @foreach($articles as $a)
            <div class="article">
                <div id="img">
                    <img src="{{ asset($a->image) }}" alt="">
                </div>
                <div class="article_desc">
                    <h2>{{ $a->titre }}</h2>
                    <span id="date">{{ $a->updated_at->format('d/m/Y') }}</span>
                    <p>{{ $a->resume }}</p>
                    <span id="auteur">{{ $a->editeur->name }}</span>
                    <a href="{{ route('articles.show', ['article' => $a->id]) }}">
                        Lire la suite <i class='bx bx-right-arrow-alt'></i>
                    </a>

                    <p id="article_details">
                        {{ $a->rythme->texte }}<br>
                        {{ $a->accessibilite->texte }}
                    </p>
                </div>
            </div>

           
        @endforeach
    </div>
@endsection
