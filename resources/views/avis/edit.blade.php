@extends('layout.app')

@section('title', 'Modifier un avis')

@section('contenu')
    <h1>Modifier votre avis sur : {{ $article->titre }}</h1>


    @if ($errors->any())
        <div >
            <h2>Erreurs :</h2>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('articles.avis.update', [$article, $avis]) }}" method="POST" class="form_edit">
        @csrf
        @method('PATCH')

        <p>
            <label for="contenu">Votre avis</label><br>
            <textarea class="send-input" name="contenu" rows="4">{{ old('contenu', $avis->contenu) }}</textarea>
        </p>

        <button id="submit" type="submit">Mettre à jour</button>
    </form>

    <form class="form_edit" action="{{ route('articles.avis.destroy', [$article, $avis]) }}" method="POST" style="margin-top: 1rem;">
        @csrf
        @method('DELETE')
        <button id="delete" type="submit" onclick="return confirm('Supprimer cet avis ?')">
            <i class='bx bx-trash' ></i> Supprimer cet avis
        </button>
    </form>

    <p>
        <a href="{{ route('articles.show', $article) }}" id="back">← Retour à l’article</a>
    </p>
@endsection
