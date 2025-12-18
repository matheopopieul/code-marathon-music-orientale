@extends("layout.app")

@section('title', $article->titre)

@section('contenu')

    <div class="article_main">
        <div class="info_article">
            <img src="{{ asset($article->image) }}" alt="">

            {{-- Lien vers la page de l’utilisateur --}}
            <a class="lien" href="{{ route('users.show', ['user' => $article->editeur->id]) }}">
                <h3>{{ $article->editeur->name }}</h3>
            </a>

            <span>{{ $article->updated_at->format('d/m/Y') }}</span>

            <p>
                lu par {{ $article->nb_vues }} personnes
            </p>

            <span>
                <b>
                    {{ $article->rythme->texte }}
                    {{ $article->accessibilite->texte }}
                </b>
            </span>

            @auth
                <p>
                    @if($currentReaction == true)
                        Tu aimes cet article.
                    @elseif($currentReaction == false && $currentReaction !== null)
                        Tu n’aimes pas cet article.
                    @else
                        Tu n’as pas encore donné ton avis.
                    @endif
                </p>

                <form action="{{ route('articles.react', $article) }}" method="POST" style="display:inline">
                    @csrf
                    <input type="hidden" name="nature" value="1">
                    <button type="submit"
                            class="like btn-like {{ $currentReaction === true ? 'btn-like-active' : '' }}">
                        <i class='bx bx-like'></i> {{ $likesCount }}
                    </button>
                </form>

                <form action="{{ route('articles.react', $article) }}" method="POST" style="display:inline">
                    @csrf
                    <input type="hidden" name="nature" value="0">
                    <button type="submit"
                            class="like btn-dislike {{ $currentReaction === false ? 'btn-dislike-active' : '' }}">
                        <i class='bx bx-dislike'></i> {{ $dislikesCount }}
                    </button>
                </form>
            @endauth
        </div>

        <div id="article_txt">
            <h1 id='articlte_title'>{{ $article->titre }}</h1>

            {{-- Bouton edit pour l’auteur --}}
            @auth
                @if(Auth::id() === $article->user_id)
                    @can('update', $article)
                        <a class="edit" href="{{ route('articles.edit', ['article' => $article->id]) }}">
                            <i class='bx bx-edit-alt'></i> edit
                        </a>
                    @endcan
                        @can('delete', $article)
                            <form action="{{ route('articles.destroy', $article) }}" method="POST" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button class="trash" type="submit" class="delete" onclick="return confirm('Supprimer cet article ?')">
                                    <i class='bx bx-trash' ></i>delete
                                </button>
                            </form>
                        @endcan
                @endif

                @can('publish', $article)
                    @if(! $article->en_ligne)
                        <form action="{{ route('articles.activate', $article) }}" method="POST" style="display:inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="upload">
                                <i class='bx bx-upload'></i> Upload
                            </button>
                        </form>
                    @endif
                @endcan
            @endauth

            {{-- Audio lié à l’article (optionnel) --}}
            @if($article->media)
                @php
                    $src = $article->media;

                    // Si c'est un chemin "storage" (pas une URL absolue)
                    if (! Str::startsWith($article->media, ['http://', 'https://', '//'])) {
                        $src = asset('storage/' . ltrim($article->media, '/'));
                    }
                @endphp

                <audio controls>
                    <source src="{{ $src }}" type="audio/mpeg">
                    Votre navigateur ne supporte pas la balise audio.
                </audio>
            @endif


            <p>
                {!! $article->texte_html !!}
            </p>

            <div class="conclusion">
                <p>
                    <br>
                    {{ $article->conclusion->texte }}
                </p>
            </div>

            {{-- Liste des avis --}}
            <div class="avis">
                <h2>Avis des lecteurs</h2>

                {{-- Formulaire pour ajouter un avis --}}
                @auth
                    <div class="avis_form">
                        <h3>Ajouter votre avis</h3>

                        @if ($errors->any())
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        @endif

                        <form action="{{ route('articles.avis.store', $article) }}" method="POST">
                            @csrf
                            <textarea
                                    name="contenu"
                                    rows="3"
                                    placeholder="Votre avis..."
                                    class="input"
                            >{{ old('contenu') }}</textarea>

                            <button id="button_submit" type="submit">Envoyer</button>
                        </form>
                    </div>
                @endauth

                @forelse($article->avis as $avis)
                    <div class="avis_item">
                        <p>
                            <strong>{{ $avis->user->name ?? 'Utilisateur supprimé' }}</strong>
                            <span> – {{ $avis->created_at->format('d/m/Y H:i') }}</span>
                        </p>
                        <p class="comment">{{ $avis->contenu }}</p>

                @can('update', $avis)
                    <a id="edit_avis" href="{{ route('articles.avis.edit', [$article, $avis]) }}">Modifier mon avis</a>
                @endcan

                @can('delete', $avis)
                    <form action="{{ route('articles.avis.destroy', [$article, $avis]) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button id="button_submit" type="submit" onclick="return confirm('Supprimer cet avis ?')">
                            Supprimer
                        </button>
                    </form>
                @endcan
            </div>
        @empty
            <p>Aucun avis pour le moment.</p>
        @endforelse
    </div>

        </div>
        
    </div>
    
    

@endsection
