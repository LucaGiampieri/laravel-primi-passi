<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css')
    <title>Document</title>
</head>
<body class="vh-100 d-flex">

<div class="m-auto text-center">

    <h2>Ciao {{ $nome }} {{ $cognome }}</h2>
    <h2>cosa studi oggi nel tuo corso di {{ $corso }} ?</h2>

    <ul class="d-flex justify-content-center list-unstyled gap-4 mt-4">
        
        <li>
            <a class="btn btn-outline-primary px-4" href="{{route ("php")}}">PHP</a>
        </li>

        <li>
            <a class="btn btn-outline-success px-4" href="{{route ("laravel")}}">Laravel</a>
        </li>

        <li>
            <a class="btn btn-outline-dark px-4" href="{{route ("nothing")}}">Nulla oggi</a>
        </li>

    </ul>

</div>

</body>
</html>