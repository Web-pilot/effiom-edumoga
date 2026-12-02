<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Effiom Edumoga') }}</title>

    <link rel="stylesheet" href="{{ asset('css/public.css') }}">
    <!-- @vite(['resources/css/app.css', 'resources/js/app.js']) -->
</head>

<body>

    <header class="public-header">

    <a href="/" class="public-brand">
        Effiom Edumoga
    </a>

   
            
    <nav class="public-nav">

        <a href="/"
        class="public-nav-link {{ request()->is('/') ? 'active' : '' }}">
            Home
        </a>

         <a href="/about"
        class="public-nav-link {{ request()->routeIs('public.about') ? 'active' : '' }}">
            About
        </a>
        <a href="{{ route('public.news.index') }}"
        class="public-nav-link {{ request()->routeIs('public.news.*') ? 'active' : '' }}">
            News
        </a>

        <a href="{{ route('public.histories.index') }}"
        class="public-nav-link {{ request()->routeIs('public.histories.*') ? 'active' : '' }}">
            History
        </a>

        <a href="{{ route('public.families.index') }}"
            class="public-nav-link {{ request()->routeIs('public.families.*') ? 'active' : '' }}">
                Family Names
        </a>

        <a href="{{ route('public.contact') }}"
            class="public-nav-link {{ request()->routeIs('public.contact') ? 'active' : '' }}">
                Contact
        </a>
    </nav>



</header>

<main class="public-main">
    @yield('content')
</main>

<footer class="public-footer">
    <p>&copy; {{ date('Y') }} Effiom Edumoga. All rights reserved.</p>
</footer>

</body>
</html>
