@extends('layout.app')

@section('contenu')

    <style>
        @media screen and (min-width: 1024px) {
            .articles-bg {
                background-image: url('{{ Vite::asset('resources/images/arch.png') }}');
            }
        }
    </style>

<section class="container">
    <h1>Bienvenue sur Mudawana, le blog référence de la musique orientale.</h1>

    <h2>Articles récents</h2>
    <div class="recent">
        @forelse($articles as $article)
                <div class="articles-bg">
                    <article style="margin-bottom: 2rem;">
                    
                    <h2>
                        <a href="{{ route('articles.show', $article) }}">
                            {{ $article->titre }}
                            
                        </a>
                    </h2>

                    <p>
                        Par {{ $article->editeur->name }}
                        {{ $article->updated_at->format('d/m/Y') }}
                    </p>

                    <p><strong>Résumé :</strong> {{ $article->resume }}</p>


                    <a class="read-article" href="{{ route('articles.show', $article) }}">Lire l’article <i class='bx bx-right-arrow-alt'></i></a>

                    </article>
                </div>
        @empty
            <p>Aucun article disponible pour le moment.</p>

        @endforelse
    </section>
    </div>

@endsection
