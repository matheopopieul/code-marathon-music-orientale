@extends('layout.app')

@section('title', 'Contactez-nous')

@section("contenu")

<div class="container login-placement">
    <div class="login-form" style="text-align: center;">
        <h1>Contactez-nous</h1>
        <p style="margin-bottom: 2rem;">
            Une question, une suggestion ou envie de partager une mélodie ?<br>
            N'hésitez pas à nous envoyer un message directement à l'adresse suivante.
        </p>
        
        <div>
            <a href="mailto:contact@mudawana.com" style="font-size: 1.2rem; color: #822402; text-decoration: underline;">
                contact@mudawana.com
            </a>
        </div>
    </div>
</div>

@endsection