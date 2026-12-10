@props(['title' => 'Jobarkiv'])

@php
    $menu = [
        'Find job' => route('jobs.search'),
        'Få karriereråd' => '#',
        'Udforsk arbejdspladser' => route('firms'),
        'Find graduateforløb' => '#',
        'Senkarriere' => '#',
    ];
@endphp

<!DOCTYPE html>
<html lang="da">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-jobbank-top py-2">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">Jobarkiv</a>
            <div class="d-flex gap-3 small">
                <a href="{{ route('login') }}" class="link-light text-decoration-none">Log ind</a>
                <a href="{{ route('register') }}" class="link-light text-decoration-none">Opret profil</a>
                <a href="#" class="link-light text-decoration-none">In English</a>
            </div>
        </div>
    </nav>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-jobbank-sub py-2">
        <div class="container">
            <ul class="navbar-nav me-auto gap-2 small">
                @foreach ($menu as $label => $url)
                    <li class="nav-item">
                        <a class="nav-link py-1" href="{{ $url }}">{{ $label }}</a>
                    </li>
                @endforeach
            </ul>
            <a href="#" class="btn btn-jobbank-green btn-sm">Er du arbejdsgiver?</a>
        </div>
    </nav>

    {{ $slot }}
</body>
</html>