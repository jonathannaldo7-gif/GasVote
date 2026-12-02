@props(['event'])

@php
    $candidates = collect($event['candidates'])->sortByDesc('votes')->values();
    $totalVotes = (int) $candidates->sum('votes');
@endphp

<section class="mt-12" data-leaderboard-root aria-labelledby="leaderboard-heading">
    <div class="grid gap-4 lg:grid-cols-[minmax(0,1fr)_365px] lg:items-center">
        <div>
            <h2 id="leaderboard-heading" class="text-[24px] font-extrabold text-[#0F172A]">Papan jagoan</h2>
            <p class="mt-2 text-xs text-[#64748B]"><span data-leaderboard-total>{{ number_format($totalVotes, 0, ',', '.') }}</span> suara masuk · setiap dukungan berarti.</p>
        </div>

        <p class="inline-flex items-center gap-2 text-xs font-bold text-auth-brand lg:pl-1">
            <span class="size-2 rounded-full bg-auth-brand" aria-hidden="true"></span>
            Live · diperbarui <span data-leaderboard-updated>{{ $event['updated_at'] ?? '14.22 WIB' }}</span>
        </p>
    </div>

    <div class="mt-5 rounded-[24px] bg-white px-7 py-6">
        <ol class="grid gap-5" data-leaderboard-list>
            @foreach ($candidates as $candidate)
                @php
                    $number = $candidate['number'] ?? str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT);
                    $theme = $candidate['theme'] ?? ['lavender', 'peach', 'lime'][$loop->index % 3];
                    $portraitBg = [
                        'lavender' => 'bg-[#E0D1F2]',
                        'peach' => 'bg-[#FBD7B7]',
                        'lime' => 'bg-[#DFEB99]',
                    ][$theme] ?? 'bg-[#E0D1F2]';
                    $barBg = [
                        'lavender' => 'bg-auth-brand',
                        'peach' => 'bg-[#FCCBB2]',
                        'lime' => 'bg-[#D7F281]',
                    ][$theme] ?? 'bg-auth-brand';
                    $image = $candidate['image'] ?? ['images/candidate-nara.png', 'images/candidate-bima.png', 'images/candidate-citra.png'][$loop->index % 3];
                    $percentage = $totalVotes > 0 ? (int) round($candidate['votes'] / $totalVotes * 100) : 0;
                @endphp
                <li class="grid items-center gap-4 md:grid-cols-[260px_1fr_56px_110px]">
                    <div class="flex items-center gap-4">
                        <span class="w-6 text-[15px] font-extrabold text-auth-brand">{{ $number }}</span>
                        <div class="size-[42px] shrink-0 overflow-hidden rounded-xl {{ $portraitBg }}">
                            <img src="{{ asset($image) }}" alt="{{ $candidate['name'] }}" class="h-full w-full object-cover object-top" width="498" height="402">
                        </div>
                        <span class="text-[14px] font-extrabold text-[#0F172A]">{{ $candidate['name'] }}</span>
                    </div>

                    <div class="h-2.5 w-full overflow-hidden rounded-full bg-auth-bg" role="presentation">
                        <div class="h-full rounded-full {{ $barBg }}" style="width: {{ $percentage }}%"></div>
                    </div>

                    <span class="text-right text-[13.5px] font-extrabold text-[#0F172A]">{{ $percentage }}%</span>
                    <span class="text-right text-xs text-[#64748B]">{{ number_format($candidate['votes'], 0, ',', '.') }} suara</span>
                </li>
            @endforeach
        </ol>
    </div>
</section>
