<x-layouts.auth title="Lupa kata sandi — GasVote">
    <x-auth.header heading="Lupa kata sandi?" subtitle="Masukkan email akunmu, kami kirim tautan untuk atur ulang." />

    <form class="mt-10 grid gap-[21px]" data-placeholder-form="Pengiriman tautan belum aktif. Backend akun akan segera terhubung." novalidate>
        <x-auth.field label="Email" name="reset_email" type="email" placeholder="Masukkan alamat email kamu" autocomplete="email" />

        <x-auth.primary-button class="mt-[15px]">Kirim tautan</x-auth.primary-button>
        <p class="hidden rounded-lg bg-auth-panel px-3 py-2 text-xs" role="status" data-placeholder-notice></p>

        <p class="text-xs text-slate-500">Ingat kata sandimu? <a href="{{ route('login') }}" class="font-bold text-auth-brand hover:underline">Kembali masuk</a></p>
    </form>
</x-layouts.auth>
