<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', __('conferences.page_title'))</title>

    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
    <script src="{{ mix('js/app.js') }}" defer></script>
</head>
<body class="bg-light">
<nav class="navbar bg-white border-bottom py-3">
    <div class="container d-flex align-items-center gap-3">
        <a
            class="navbar-brand fw-semibold"
            href="{{ route('conferences.index') }}"
        >
            {{ __('conferences.page_title') }}
        </a>

        @auth
            <form
                class="m-0 ms-auto"
                action="{{ route('logout') }}"
                method="POST"
            >
                @csrf

                <button type="submit" class="btn btn-outline-secondary">
                    {{ __('auth.logout') }}
                </button>
            </form>
        @else
            <a
                class="btn btn-outline-primary ms-auto"
                href="{{ route('login') }}"
            >
                {{ __('auth.login') }}
            </a>
        @endauth
    </div>
</nav>

<main class="container py-4">
    @yield('content')
</main>
</body>
</html>
