@extends('layout.app')

@section('title', 'Modifier l’article')

@section('contenu')
    <h1>Modifier l’article : {{ $article->titre }}</h1>

    @if ($errors->any())
        <div>
            <h2>Erreurs :</h2>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="container create-article-placement">
        <form class="form-create-article" action="{{ route('articles.update', $article) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            <p>
                <label for="titre">Titre</label><br>
                <input class="send-input" type="text" id="titre" name="titre" value="{{ old('titre', $article->titre) }}" placeholder="Entrer le titre de l'article . . .">
            </p>

            <p>
                <label for="resume">Résumé</label><br>
                <textarea class="send-input" id="resume" name="resume" rows="3" placeholder="Entrer un résumé de l'article . . .">{{ old('resume', $article->resume) }}</textarea>
            </p>

            <p>
                <label for="texte">Texte</label><br>
                <textarea class="send-input" id="texte" name="texte" rows="6" placeholder="Écrivez votre article ici . . .">{{ old('texte', $article->texte) }}</textarea>
            </p>

            <p>
                <strong>Image actuelle :</strong> {{ $article->image }}
            </p>
            <p>
                <label for="image">Image</label><br>
                <input class="send-input" type="text" id="image" name="image" placeholder="Chemin ou URL . . ." value="{{ old('image', $article->image) }}">
            </p>

            <p>
                <strong>Média actuel :</strong>
                @if($article->media)
                    {{ $article->media }}
                    <br>
                    <audio controls style="margin-top: 0.5rem;">
                        <source src="{{ asset('storage/' . $article->media) }}" type="audio/mpeg">
                        Votre navigateur ne supporte pas la balise audio.
                    </audio>
                @else
                    aucun
                @endif
            </p>

            <p>
                <label for="media">Nouveau média audio (optionnel)</label><br>
                <input type="file" id="media" name="media" accept="audio/*">
                {{-- Pas de old() pour un file input, normal. [web:51] --}}
            </p>

            <div class="checkbox-container">
                <label for="en_ligne">
                    <input type="checkbox" id="en_ligne" name="en_ligne" value="1"
                            {{ old('en_ligne', $article->en_ligne) ? 'checked' : '' }}>
                    Article en ligne
                </label>
            </div>

            <p>
                <label for="rythme_id">Rythme</label><br>
                <select class="send-input" id="rythme_id" name="rythme_id">
                    <option value="">-- Choisir un rythme --</option>
                    @foreach($rythmes as $rythme)
                        <option value="{{ $rythme->id }}"
                                {{ (string) old('rythme_id', $article->rythme_id) === (string) $rythme->id ? 'selected' : '' }}>
                            {{ $rythme->texte }}
                        </option>
                    @endforeach
                </select>
            </p>

            <p>
                <label for="accessibilite_id">Accessibilité</label><br>
                <select class="send-input" id="accessibilite_id" name="accessibilite_id">
                    <option value="">-- Choisir une accessibilité --</option>
                    @foreach($accessibilites as $accessibilite)
                        <option value="{{ $accessibilite->id }}"
                                {{ (string) old('accessibilite_id', $article->accessibilite_id) === (string) $accessibilite->id ? 'selected' : '' }}>
                            {{ $accessibilite->texte }}
                        </option>
                    @endforeach
                </select>
            </p>

            <p>
                <label for="conclusion_id">Conclusion</label><br>
                <select class="send-input" id="conclusion_id" name="conclusion_id">
                    <option value="">-- Choisir une conclusion --</option>
                    @foreach($conclusions as $conclusion)
                        <option value="{{ $conclusion->id }}"
                                {{ (string) old('conclusion_id', $article->conclusion_id) === (string) $conclusion->id ? 'selected' : '' }}>
                            {{ $conclusion->texte }}
                        </option>
                    @endforeach
                </select>
            </p>

            <button class="send-form" type="submit">Enregistrer les modifications</button>
        </form>
    </div>
@endsection
