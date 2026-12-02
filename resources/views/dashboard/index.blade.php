<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard — GasVote</title>
    <link rel="icon" href="{{ asset('images/logo-gasvote.png') }}" type="image/png">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-auth-bg font-sans text-[#0F172A] antialiased">
    <x-dashboard.navbar :user="$user" />

    <main class="mx-auto max-w-[1366px] px-5 pt-[38px] lg:px-[60px]">
        <section aria-labelledby="dashboard-welcome">
            <h1 id="dashboard-welcome" class="text-[32px] leading-[1.18] font-extrabold tracking-tight text-[#0F172A] lg:text-[40px]">
                Halo, {{ $user['first_name'] }}. Siap ngegas hari ini?
            </h1>
            <p class="mt-3 text-[15px] text-[#64748B]">Isi kuota, pantau bonus suara, dan dukung orang-orang yang menginspirasimu.</p>
        </section>

        <section class="mt-8 grid gap-6 md:grid-cols-3" aria-label="Statistik suara">
            @foreach ($stats as $stat)
                <x-dashboard.stat-card :stat="$stat" />
            @endforeach
        </section>

        <section class="mt-7 grid gap-7 lg:grid-cols-[minmax(0,1fr)_420px] lg:items-stretch" aria-label="Promosi, event voting, dan aktivitas">
            <div class="flex flex-col gap-6">
                <x-dashboard.promo-banner />
                <x-dashboard.event-card :event="$featured_event" />
            </div>

            <x-dashboard.activity-card :activities="$activities" />
        </section>

        <p class="mt-6 text-[11.5px] text-[#64748B]">Bonus suara hanya diberikan untuk transaksi yang sudah lunas.</p>
    </main>

    <x-dashboard.footer />
</body>
</html>
