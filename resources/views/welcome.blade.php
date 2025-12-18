@extends('layout.app')

@section('title', 'Bienvenue sur Mudawana')

@section('contenu')

    <style>
        @media screen and (min-width: 1024px) {
            .articles-bg {
                background-image: url('{{ Vite::asset('resources/images/arch.png') }}');
            }
        }

        .video-wrapper {
            position: relative;
            width: 70%;
            max-width: 1200px;
            margin: 1rem auto 2rem auto;
            /* ratio 16/9 minimal */
            aspect-ratio: 16 / 9;
        }

        .video-wrapper iframe,
        .video-wrapper video {
            width: 100%;
            height: 100%;
            display: block;
        }
    </style>

    <section class="container">
        <h1>Bienvenue sur Mudawana, le blog référence de la musique orientale.</h1>

        {{-- Bloc vidéo quasi plein écran --}}
        <div class="video-wrapper">
            {{-- Exemple YouTube, remplace l’URL par la tienne ou un <video> HTML5 --}}
            <iframe
                    src="https://www.youtube.com/embed/XXXXXXXXXXX"
                    title="Présentation Mudawana"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen>
            </iframe>
        </div>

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

                        <a class="read-article" href="{{ route('articles.show', $article) }}">
                            Lire l’article <i class='bx bx-right-arrow-alt'></i>
                        </a>
                    </article>
                </div>
            @empty
                <p>Aucun article disponible pour le moment.</p>
            @endforelse
        </div>
    </section>

@endsection
