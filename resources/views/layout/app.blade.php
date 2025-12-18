<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ isset($title) ? $title : "Page en cours" }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Archivo:ital,wght@0,100..900;1,100..900&family=Commissioner:wght@100..900&family=Funnel+Sans:ital,wght@0,300..800;1,300..800&family=Happy+Monkey&family=M+PLUS+Rounded+1c&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Outfit:wght@100..900&family=Radio+Canada:ital,wght@0,300..700;1,300..700&family=Story+Script&display=swap" rel="stylesheet">
    @vite(["resources/css/normalize.css", 'resources/css/app.css', 'resources/js/app.js', 'resources/css/laly.css', 'resources/css/matheo.css'])
</head>
<body>
<x-header />


<main>
    @yield("contenu")
</main>

<x-footer />

</body>
</html>
