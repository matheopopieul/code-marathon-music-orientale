@extends('layout.app')

@section('title', 'Les rédacteurs')

@section('contenu')
<h1 id='title'>Tous nos rédacteurs</h1>
  <div class="followed">
        
    @foreach($users as $u)
  <div>
                    <a href="{{ route('users.show', $u->id) }}">
                        
                        <i class='bx bxs-user-circle'></i>{{ $u->name }}
                    </a>
                </div>
  


    @endforeach
    </div>
@endsection