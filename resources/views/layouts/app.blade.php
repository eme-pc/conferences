<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', __('app.name'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a class="visually-hidden-focusable skip-link" href="#content">{{ __('app.skip_to_content') }}</a>

    <header class="site-header">
        <nav class="container header-content" aria-label="{{ __('app.navigation') }}">
            <a class="brand" href="{{ route('conferences.index') }}">
                <span class="brand-mark" aria-hidden="true"></span>
                {{ __('app.name') }}
            </a>

            @auth
                <form method="post" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-outline-secondary" type="submit">{{ __('app.logout') }}</button>
                </form>
            @else
                <a class="btn btn-outline-secondary" href="{{ route('login') }}">{{ __('app.login') }}</a>
            @endauth
        </nav>
    </header>

    <main class="container page-content" id="content">
        @if (session('status'))
            <p class="alert alert-success" role="status">{{ session('status') }}</p>
        @endif

        @yield('content')
    </main>
</body>
</html>
