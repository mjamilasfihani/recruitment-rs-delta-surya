<!DOCTYPE html>
<html lang="{{ html_lang() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? app_name() }}</title>

    <meta name="title" content="{{ $title ?? app_name() }}">
    <meta name="description" content="{{ $description ?? app_information() }}">

    <!-- Fonts -->
    <link href="https://fonts.bunny.net" rel="preconnect">
    <link href="https://fonts.bunny.net/css?family=xxxxx&display=swap" rel="stylesheet">

    @stack('before-styles')

    <!-- General CSS Files -->
    <link href="" rel="stylesheet">
    <link href="" rel="stylesheet">

    <!-- CSS Libraries -->
    @stack('styles')

    <!-- Template CSS -->
    <link href="" rel="stylesheet">
    <link href="" rel="stylesheet">

    @stack('after-styles')
</head>
<body>
    <div id="app">
        {{ $slot }}
    </div>

    @stack('before-scripts')

    <!-- General JS Files -->
    <script src=""></script>
    <script src=""></script>
    <script src=""></script>
    <script src=""></script>

    <!-- JS Libraries -->
    @stack('scripts')

    <!-- Template JS -->
    <script src=""></script>
    <script src=""></script>

    @stack('after-scripts')
</body>
</html>

