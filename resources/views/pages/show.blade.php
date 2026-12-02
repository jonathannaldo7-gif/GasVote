<x-layouts.app :title="$page['title'].' — GasVote'">
    <section class="mx-auto max-w-[1006px] px-5 py-14 md:px-11">
        <div class="max-w-2xl">
            <h1 class="text-3xl font-extrabold">{{ $page['title'] }}</h1>
            @foreach ($page['sections'] as $section)
                <h2 class="mt-8 text-lg font-bold">{{ $section['heading'] }}</h2>
                <p class="mt-2 text-sm leading-relaxed text-muted">{{ $section['body'] }}</p>
            @endforeach
        </div>
    </section>
</x-layouts.app>
