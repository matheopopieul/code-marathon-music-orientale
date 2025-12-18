<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>404</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @vite(["resources/css/normalize.css", 'resources/css/app.css', 'resources/css/matheo.css', 'resources/js/app.js'])
</head>
<body style="margin: 0; padding: 0; overflow: hidden;">
<div class="error-404">
    <div id="img1">
        <img src="{{ Vite::asset('resources/images/img1.jpg') }}" alt="">
    </div>
    
    <div id="img2">
        <img src="{{ Vite::asset('resources/images/img2.jpg') }}" alt="">
    </div>
    
    <div id="img3">
        <img src="{{ Vite::asset('resources/images/img3.jpg') }}" alt="">
    </div>
    
    <div id="img4">
        <img src="{{ Vite::asset('resources/images/img4.jpg') }}" alt="">
    </div>
    
    <div id="img5">
        <img src="{{ Vite::asset('resources/images/img5.jpg') }}" alt="">
    </div>
    
    <div id="img6">
        <img src="{{ Vite::asset('resources/images/img6.jpg') }}" alt="">
    </div>
    
    <div id="img7">
        <img src="{{ Vite::asset('resources/images/img7.jpg') }}" alt="">
    </div>
    
    <div id="img8">
        <img src="{{ Vite::asset('resources/images/img8.jpg') }}" alt="">
    </div>
    
    <div id="img9">
        <img src="{{ Vite::asset('resources/images/img9.jpg') }}" alt="">
    </div>
    
    <div id="page-404-card">
        <a href="{{ route('accueil') }}"><h1>404</h1>
        <p>Page non trouvée</p>
        </a>
    </div>
</div>

</body>
</html>
