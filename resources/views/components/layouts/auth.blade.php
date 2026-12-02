@props(['title' => 'GasVote'])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <link rel="icon" href="{{ asset('images/logo-gasvote.png') }}" type="image/png">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-auth-bg font-sans text-[#0F172A] antialiased">
    <div class="min-h-screen lg:flex lg:p-6">
        <x-auth.hero-panel />

        <main class="flex-1 px-5 py-8 lg:px-8 lg:py-0 lg:pt-[44px]">
            <div class="mx-auto w-full max-w-[520px]">
                <a href="{{ route('home') }}" class="mb-8 inline-block lg:hidden" aria-label="GasVote — beranda">
                    <img src="{{ asset('images/logo-gasvote.png') }}" alt="GasVote" class="h-10 w-auto">
                </a>

                {{ $slot }}
            </div>
        </main>
    </div>
</body>
</html>
