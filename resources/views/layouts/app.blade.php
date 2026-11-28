<!doctype html>
<html lang="{{ app()->getLocale()  }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', __('conferences.page_title'))</title>
</head>
<body>
    <nav>
        <a href="{{ route('conferences.index') }}">
            {{ __('conferences.page_title') }}
        </a>

        @auth
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">{{ __('auth.logout') }}</button>
            </form>
        @else
            <a href="{{ route('login') }}">{{ __('auth.login') }}</a>
        @endauth
    </nav>

    <main>
        @yield('content')
    </main>
</body>
</html>
