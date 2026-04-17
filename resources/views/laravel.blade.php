<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css')
    <title>Document</title>
</head>
<body class="vh-100 d-flex justify-content-center align-items-center bg-light">

    <div class="text-center p-4 border rounded shadow bg-white">
        <h1>
            Bravo che oggi hai deciso di applicarti in Laravel, buon lavoro!
        </h1>
        <a href="{{route ("home")}}" class="text-decoration-none text-dark fw-semibold link-primary">← Torna alla home</a>
    </div>

</body>
</html>