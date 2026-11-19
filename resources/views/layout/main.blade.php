<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="author" content="Voronkov Kirill">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>
    @vite(['resources/css/app.css'])
</head>
<body class="container">
    <div class="page-header">
        <h1>@yield('title')</h1>
    </div>

    <div class="page-content">
        @yield('content')
    </div>
</body>
</html>
