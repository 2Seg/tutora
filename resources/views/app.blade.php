<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Easy learning on demand">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('app.name') }}">
    <meta property="og:title" content="{{ config('app.name') }}">
    <meta property="og:description" content="Easy learning on demand">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/brand/tutora-logo.png') }}">
    <meta property="og:image:width" content="640">
    <meta property="og:image:height" content="243">
    <meta property="og:image:alt" content="{{ config('app.name') }} logo">

    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="{{ config('app.name') }}">
    <meta name="twitter:description" content="Easy learning on demand">
    <meta name="twitter:image" content="{{ asset('images/brand/tutora-logo.png') }}">

    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('images/brand/favicon-96x96.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/brand/apple-touch-icon.png') }}">
    <title data-inertia>{{ config('app.name') }}</title>
    @vite([
        'resources/js/app.ts',
        "resources/js/pages/{$page['component']}.vue",
        'resources/css/app.css',
    ])
    @inertiaHead
</head>
<body>
    @inertia
</body>
</html>
