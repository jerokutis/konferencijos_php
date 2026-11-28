<!doctype html>
<html lang="{{ app()->getLocale()  }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', __('conferences.page_title'))</title>
</head>
<body>
    <main>
        @yield('content')
    </main>
</body>
</html>
