@extends("layout.app")

@section('title', 'Inscription')

@section('contenu')
    <div class="container login-placement">
        <div class="login-form">
            <form action="{{ route('register') }}" method="post">
                @csrf
                <h1>Inscription</h1>
                <input class="send-input" type="text" name="name" required placeholder="Nom" /><br />
                <input class="send-input" type="email" name="email" required placeholder="Adresse e-mail" /><br />
                <input class="send-input" type="password" name="password" required placeholder="Mot de passe" /><br />
                <input class="send-input" type="password" name="password_confirmation" required placeholder="Confirmez le mot de passe" /><br />
                <input class="send-form" type="submit" value="S'inscrire" /><br />
            </form>
            <div class="flex2">
                Déjà un compte ?
                <a href="{{ route('login') }}">Connectez-vous</a>
            </div>
        </div>
    </div>
@endsection
