@extends("layout.app")

@section('title', 'Connexion')

@section('contenu')
    <div class="container login-placement">
        <div class="login-form">
            <form action="{{ route('login') }}" method="post">
                @csrf
                <h1>Connexion</h1>
                <input class="send-input" type="email" name="email" required placeholder="Adresse e-mail" /><br />
                <input class="send-input" type="password" name="password" required placeholder="Mot de passe" /><br />
                Se souvenir de moi <input type="checkbox" name="remember" /><br />
                <div class="flex">
                    <p class="no-account">Vous n’avez pas encore de compte&nbsp;?</p>
                    <a href="{{ route('register') }}">Inscrivez-vous</a>
                </div>
                <input class="send-form" type="submit" value="Se connecter" /><br />
            </form>
        </div>
    </div>
@endsection
