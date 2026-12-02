@props(['packages'])

<section id="paket-data" class="mx-auto max-w-[1006px] scroll-mt-4 px-5 pt-7 md:px-11" aria-labelledby="paket-data-heading">
    <h2 id="paket-data-heading" class="text-[24px] leading-tight font-bold">Kuota buat harimu, suara buat jagoanmu.</h2>
    <p class="mt-3 text-[11px] text-muted">Pilih paket data Telkomsel dengan bonus suara di setiap pembelian.</p>

    <div class="mt-6 grid gap-3 md:grid-cols-3 md:gap-[15px]">
        @foreach ($packages as $package)
            <x-landing.package-card :package="$package" />
        @endforeach
    </div>

    <p class="mt-5 text-[8px] text-muted">Contoh paket dan harga untuk kebutuhan desain.</p>
</section>
