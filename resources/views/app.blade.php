<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Tasty Food')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @yield('page_styles')
    <link rel="stylesheet" href="{{ asset('css/site-navigation.css') }}">
</head>
<body class="@yield('body_class')">

    @yield('content')

    <script src="{{ asset('js/site-navigation.js') }}" defer></script>
</body>
</html>