<!DOCTYPE html>
<html lang="en">
    @props(["title", "description", "keywords", "image"])
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Digital Patrika | {{ $title ?? '' }}</title>
    <meta name="description" content="{{ $description ?? '' }}">
    <meta name="keywords" content="{{ $keywords ?? '' }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{asset('frontend/style.css')}}">
    <link rel="stylesheet" href="{{asset('fontawesome/css/all.min.css')}}">
    <link rel='shortcut icon' type='image/x-icon' href='/image/favicon.ico' />
</head>

<body>
    <x-frontend-header />

    <main>
        {{ $slot }}
    </main>

    <x-frontend-footer/>

</body>
</html>
