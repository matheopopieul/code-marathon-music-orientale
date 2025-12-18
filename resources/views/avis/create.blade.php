@extends('layout.app')

@section('title', 'Ajouter un avis')

@section('contenu')
    <h1>Ajouter un avis pour : {{ $article->titre }}</h1>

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

    <form action="{{ route('articles.avis.store', $article) }}" method="POST">
        @csrf

        <p>
            <label for="contenu">Votre avis</label><br>
            <textarea id="contenu" name="contenu" rows="4">{{ old('contenu') }}</textarea>
        </p>

        <button type="submit">Envoyer</button>
    </form>

    <p>
        <a href="{{ route('articles.show', $article) }}">← Retour à l’article</a>
    </p>
@endsection
