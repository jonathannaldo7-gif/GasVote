@props(['steps'])

<section id="cara-kerja" class="mx-auto max-w-[1006px] scroll-mt-4 px-5 md:px-11" aria-label="Cara kerja">
    <ol class="grid gap-3 md:grid-cols-3 md:gap-[15px]">
        @foreach ($steps as $step)
            <li @class([
                'flex items-start gap-3 rounded-2xl p-[18px] md:min-h-[91px]',
                'bg-lavender' => $step['highlighted'],
                'bg-white' => ! $step['highlighted'],
            ])>
                <span @class([
                    'grid size-[30px] shrink-0 place-items-center rounded-lg text-[11px] font-bold text-brand',
                    'bg-white' => $step['highlighted'],
                    'bg-lavender/60' => ! $step['highlighted'],
                ])>{{ $step['number'] }}</span>
                <div class="pt-0.5">
                    <h3 class="text-[12.5px] font-bold">{{ $step['title'] }}</h3>
                    <p class="mt-2.5 text-[9.5px] text-muted">{{ $step['description'] }}</p>
                </div>
            </li>
        @endforeach
    </ol>
</section>
