<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portal Católico</title>
</head>
<body>
    <h1>Portal Católico</h1>
    <p>Acenda sua vela e deixe aqui a sua intenção.</p>
    @if (session('status'))
    <p>{{ session('status') }}</p>
@endif

<form method="POST" action="/velas">
    @csrf
    <button type="submit">Acender uma vela</button>
</form>
</body>
</html>