@extends("layout.app")

@section('contenu')
    <div class="page_perso">

        <h1>Ma page personnelle</h1>
        <div class="info_perso">
            <p>Nom : {{ $user->name }}</p>
            <p>Email : {{ $user->email }}</p>
        </div>

        <h2>Mes suivis</h2>
        <div class="followed">
            @forelse($followings as $u)
                <div>
                    <a href="{{ route('users.show', $u) }}">
                        <i class='bx bxs-user-circle'></i>{{ $u->name }}
                    </a>
                </div>
            @empty
                <p>Tu ne suis encore personne.</p>
            @endforelse
        </div>

        <div class="article_perso">
            <div class="article_encours">
                <h2>Mes articles en cours de rédaction</h2>
                @forelse($draftArticles as $article)
                    <div>
                        <a href="{{  route('articles.show', ['article' => $article->id])  }}">
                            {{ $article->titre }}
                        </a>
                    </div>
                @empty
                    <p>Aucun article en cours de rédaction.</p>
                @endforelse
            </div>

            <div class="post_like">
                <h2>les articles que j’ai aimés</h2>
                @forelse($likedArticles as $article)
                    <div>
                        <a href="{{ route('articles.show', $article) }}">
                            {{ $article->titre }}
                        </a>
                    </div>
                @empty
                    <p>Tu n’as pas encore liké d’articles.</p>
                @endforelse
            </div>
        </div>

        <div class="notifications_suivis" style="margin-top: 2rem;">
            <h2>Nouveaux articles des personnes que je suis</h2>

            @if(isset($notifications) && $notifications->isNotEmpty())
                <ul>
                    @foreach($notifications as $notification)
                        @php $data = $notification->data; @endphp
                        <li>
                            <strong>{{ $data['author_name'] ?? 'Auteur inconnu' }}</strong>
                            a publié :
                            <a href="{{ route('articles.show', $data['article_id']) }}">
                                {{ $data['titre'] }}
                            </a>
                            <br>
                            <small>
                                Reçu le {{ $notification->created_at->format('d/m/Y H:i') }}
                            </small>
                        </li>
                    @endforeach
                </ul>
            @else
                <p>Aucun nouvel article des personnes que tu suis.</p>
            @endif
        </div>
    </div>
@endsection
