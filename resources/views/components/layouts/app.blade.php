@props(['title' => 'GasVote — Isi kuotamu. Gas jagoanmu!'])

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <meta name="description" content="Beli paket data Telkomsel, dapatkan bonus suara, dan dukung jagoanmu di event voting GasVote.">
    <link rel="icon" href="{{ asset('images/logo-gasvote.png') }}" type="image/png">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-cream font-sans text-ink antialiased">
    <x-navbar />

    <main>
        {{ $slot }}
    </main>

    <x-footer />
</body>
</html>
