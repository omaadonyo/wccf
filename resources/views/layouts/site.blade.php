<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'WCCF')) | West Nile Christian Community Fellowship</title>
    <meta name="description" content="@yield('meta_description', 'West Nile Christian Community Fellowship (WCCF) is a faith-based not-for-profit umbrella organization uniting over 70 member churches across Uganda.')">

    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">

    @fonts

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('head')
</head>
<body class="font-body text-text-dark bg-bg antialiased" x-data="{
    mobileOpen: false,
    scrolled: false,
    announcementVisible: true
}">

    @include('components.site.announcement-bar')
    @include('components.site.header')

    <main>
        @yield('content')
    </main>

    @include('components.site.footer')

    @stack('scripts')
</body>
</html>
