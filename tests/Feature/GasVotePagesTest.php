<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class GasVotePagesTest extends TestCase
{
    private function actingAsDemoUser(): static
    {
        $user = new User([
            'name' => 'Dinda Putri',
            'username' => 'dindaputri',
            'email' => 'dinda.putri@mail.com',
            'role' => UserRole::User,
            'vote_balance' => 125,
        ]);
        $user->id = 9999;

        return $this->actingAs($user);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function publicRoutes(): array
    {
        return [
            'masuk user' => ['/masuk'],
            'masuk admin' => ['/admin/masuk'],
            'daftar' => ['/daftar'],
            'lupa kata sandi' => ['/lupa-kata-sandi'],
            'bantuan' => ['/bantuan'],
            'syarat' => ['/syarat-ketentuan'],
            'privasi' => ['/privasi'],
        ];
    }

    /**
     * @return array<string, array{string}>
     */
    public static function protectedUserRoutes(): array
    {
        return [
            'dashboard user' => ['/dashboard'],
            'dompet suara' => ['/dompet'],
            'profil pengguna' => ['/profil'],
            'riwayat pembelian' => ['/riwayat'],
            'beli paket data' => ['/paket-data'],
            'checkout default' => ['/checkout'],
            'paket 100gb' => ['/paket/100-gb'],
            'event voting' => ['/event-voting'],
            'paket' => ['/paket/25-gb'],
            'event berlangsung' => ['/event/community-heroes-2026'],
            'hasil akhir' => ['/event/playmaker-awards/hasil'],
        ];
    }

    #[DataProvider('publicRoutes')]
    public function test_public_pages_are_reachable(string $path): void
    {
        $this->get($path)->assertOk();
    }

    #[DataProvider('protectedUserRoutes')]
    public function test_protected_user_pages_redirect_guests_to_login(string $path): void
    {
        $this->get($path)->assertRedirect(route('login'));
    }

    #[DataProvider('protectedUserRoutes')]
    public function test_protected_user_pages_are_reachable_when_authenticated(string $path): void
    {
        $this->actingAsDemoUser()->get($path)->assertOk();
    }

    public function test_unknown_package_and_event_return_not_found(): void
    {
        $this->actingAsDemoUser()->get('/paket/tidak-ada')->assertNotFound();
        $this->actingAsDemoUser()->get('/event/tidak-ada')->assertNotFound();
    }

    public function test_results_of_ongoing_event_redirect_to_event_detail(): void
    {
        $this->actingAsDemoUser()
            ->get('/event/rising-stars-music/hasil')
            ->assertRedirect(route('events.show', 'rising-stars-music'));
    }

    public function test_landing_links_to_every_destination(): void
    {
        $response = $this->get(route('home'));

        $response->assertSee(route('login'), false);
        $response->assertSee(route('admin.login'), false);
        $response->assertSee(route('register'), false);
        $response->assertSee(route('packages.show', '10-gb'), false);
        $response->assertSee(route('events.show', 'rising-stars-music'), false);
        $response->assertSee(route('events.results', 'playmaker-awards'), false);
        $response->assertSee(route('pages.show', 'privasi'), false);
    }

    public function test_login_page_matches_reference_content(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk();
        $response->assertSeeText('Gas masuk lagi!');
        $response->assertSeeText('Kuota lancar, dukungan terus berjalan.');
        $response->assertSeeText('Email atau username');
        $response->assertSeeText('Masuk dashboard user');
        $response->assertSeeText('Kamu pengelola?');
        $response->assertSeeText('Masuk sebagai admin');
    }

    public function test_register_page_matches_reference_content(): void
    {
        $response = $this->get(route('register'));

        $response->assertOk();
        $response->assertSeeText('Mulai dukunganmu.');
        $response->assertSeeText('Satu akun, banyak cara mendukung jagoanmu.');
        $response->assertSeeText('Nama lengkap');
        $response->assertSeeText('Konfirmasi kata sandi');
        $response->assertSee('placeholder="Ulangi kata sandi"', false);
        $response->assertSeeText('Saya menyetujui');
        $response->assertSeeText('Buat akun GasVote');
        $response->assertSeeText('Pendaftaran hanya untuk pengguna. Akun admin dikelola internal.');

        $html = $response->getContent();
        $registerPanel = strstr($html, 'id="panel-register"');
        $this->assertNotFalse($registerPanel);
        $this->assertStringNotContainsString('Kamu pengelola?', $registerPanel);
    }

    public function test_admin_login_page_matches_reference_content(): void
    {
        $response = $this->get(route('admin.login'));

        $response->assertOk();
        $response->assertSeeText('Masuk ruang admin.');
        $response->assertSeeText('Kelola paket data, event, dan suara dengan aman.');
        $response->assertSeeText('AKSES ADMINISTRATOR');
        $response->assertSeeText('Email admin');
        $response->assertSee('placeholder="Masukkan email admin"', false);
        $response->assertSeeText('Ingat saya');
        $response->assertSeeText('Lupa kata sandi?');
        $response->assertSeeText('Masuk dashboard admin');
        $response->assertSeeText('Halaman ini khusus administrator GasVote.');
        $response->assertSeeText('Hubungi pengelola jika mengalami kendala akses.');
        $response->assertSeeText('Pengguna biasa?');
        $response->assertSeeText('Masuk sebagai user');
    }

    public function test_user_dashboard_matches_reference_content(): void
    {
        $response = $this->actingAsDemoUser()->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('images/logo-gasvote.png', false);
        $response->assertSee('images/login-mascot.png', false);
        $response->assertSee('images/candidate-nara.png', false);
        $response->assertSeeText('125 suara');
        $response->assertSeeText('Dinda Putri');
        $response->assertSeeText('Halo, Dinda. Siap ngegas hari ini?');
        $response->assertSeeText('Isi kuota, pantau bonus suara, dan dukung orang-orang yang menginspirasimu.');
        $response->assertSeeText('Saldo suara aktif');
        $response->assertSeeText('Lihat dompet');
        $response->assertSeeText('Paket berhasil dibeli');
        $response->assertSeeText('75 GB total pembelian');
        $response->assertSeeText('Dukungan terkirim');
        $response->assertSeeText('suara untuk 1 kandidat');
        $response->assertSeeText('Kuotamu habis?');
        $response->assertSeeText('Dukungan jangan.');
        $response->assertSeeText('Beli paket data');
        $response->assertSeeText('BERLANGSUNG');
        $response->assertSeeText('Community Heroes 2026');
        $response->assertSeeText('3 kandidat · 12.500 suara masuk');
        $response->assertSeeText('1–15 Desember 2026');
        $response->assertSeeText('Mulai voting');
        $response->assertSeeText('Aktivitas terbaru');
        $response->assertSeeText('Voting ke Nara');
        $response->assertSeeText('-25 suara');
        $response->assertSeeText('14.22 WIB');
        $response->assertSeeText('Telkomsel 25 GB');
        $response->assertSeeText('+50 suara');
        $response->assertSeeText('13.48 WIB');
        $response->assertSeeText('Telkomsel 50 GB');
        $response->assertSeeText('+100 suara');
        $response->assertSeeText('10.15 WIB');
        $response->assertSeeText('Lihat semua riwayat');
        $response->assertSeeText('Bonus suara hanya diberikan untuk transaksi yang sudah lunas.');
        $response->assertSeeText('Kuota terisi. Dukungan berarti.');
        $response->assertSeeText('© 2026 GasVote. Semua punya suara.');
    }

    public function test_buy_packages_page_matches_reference_content(): void
    {
        $response = $this->actingAsDemoUser()->get(route('packages.index'));

        $response->assertOk();
        $response->assertSeeText('125 suara');
        $response->assertSeeText('Dinda Putri');
        $response->assertSeeText('PAKET DATA TELKOMSEL');
        $response->assertSeeText('Kuota nambah, dukungan ngegas.');
        $response->assertSeeText('Pilih paket untuk kebutuhanmu. Bonus suara otomatis masuk setelah pembayaran lunas.');
        $response->assertSeeText('Nomor tujuan');
        $response->assertSee('value="0812 3456 7890"', false);
        $response->assertSeeText('Telkomsel');
        $response->assertSeeText('Pastikan nomor sudah benar.');
        $response->assertSeeText('Paket data akan dikirim ke nomor ini setelah pembayaran lunas.');
        $response->assertSeeText('Pilih kuotamu');
        $response->assertSeeText('Urutkan:');
        $response->assertSeeText('Rekomendasi');
        $response->assertSeeText('10 GB');
        $response->assertSeeText('+10 suara');
        $response->assertSeeText('Rp20.000');
        $response->assertSeeText('25 GB');
        $response->assertSeeText('+50 suara');
        $response->assertSeeText('Rp50.000');
        $response->assertSeeText('50 GB');
        $response->assertSeeText('+100 suara');
        $response->assertSeeText('Rp100.000');
        $response->assertSeeText('100 GB');
        $response->assertSeeText('+150 suara');
        $response->assertSeeText('Rp150.000');
        $response->assertSeeText('Pilih paket');
        $response->assertSeeText('Contoh paket, harga, masa aktif, dan bonus suara untuk kebutuhan desain; bukan penawaran resmi operator.');
        $response->assertSeeText('Kuota dan dukungan, sekali jalan.');
        $response->assertSeeText('Pilih paket & nomor tujuan');
        $response->assertSeeText('Selesaikan pembayaran');
        $response->assertSeeText('Pakai bonus untuk voting');
        $response->assertSeeText('Kuota terisi. Dukungan berarti.');
        $response->assertSeeText('© 2026 GasVote. Semua punya suara.');
    }

    public function test_event_voting_page_matches_reference_content(): void
    {
        $response = $this->actingAsDemoUser()->get(route('events.index'));

        $response->assertOk();
        $response->assertSeeText('125 suara');
        $response->assertSeeText('Dinda Putri');
        $response->assertSeeText('Temukan panggung jagoanmu.');
        $response->assertSeeText('Kenali kandidat, tentukan pilihan, dan jadikan suaramu berarti.');
        $response->assertSeeText('2 event berlangsung');
        $response->assertSeeText('1 event selesai');
        $response->assertSeeText('39.340 total suara');
        $response->assertSeeText('Semua event');
        $response->assertSeeText('Berlangsung');
        $response->assertSeeText('Segera hadir');
        $response->assertSeeText('Selesai');
        $response->assertSee('placeholder="Cari event seru..."', false);
        $response->assertSeeText('1–15 Des 2026');
        $response->assertSeeText('Community Heroes 2026');
        $response->assertSeeText('3 kandidat');
        $response->assertSeeText('12.500 suara');
        $response->assertSeeText('Lihat event');
        $response->assertSeeText('1–20 Des 2026');
        $response->assertSeeText('Rising Stars: Music');
        $response->assertSeeText('8 kandidat');
        $response->assertSeeText('8.240 suara');
        $response->assertSeeText('1–25 Nov 2026');
        $response->assertSeeText('Playmaker Awards');
        $response->assertSeeText('12 kandidat');
        $response->assertSeeText('18.600 suara');
        $response->assertSeeText('Lihat hasil akhir');
        $response->assertSeeText('Belum punya suara?');
        $response->assertSeeText('Beli paket data Telkomsel');
        $response->assertSeeText('untuk mendapat bonus voting.');
        $response->assertSeeText('Kuota terisi. Dukungan berarti.');
        $response->assertSeeText('© 2026 GasVote. Semua punya suara.');
    }

    public function test_checkout_page_matches_reference_content(): void
    {
        $response = $this->actingAsDemoUser()->get(route('packages.show', '25-gb'));

        $response->assertOk();
        $response->assertSeeText('125 suara');
        $response->assertSeeText('Dinda Putri');
        $response->assertSeeText('Kembali ke paket data');
        $response->assertSeeText('Selangkah lagi untuk mendukung.');
        $response->assertSeeText('01 Pilih paket');
        $response->assertSeeText('02 Pembayaran');
        $response->assertSeeText('03 Kuota & bonus masuk');
        $response->assertSeeText('Pesanan kamu');
        $response->assertSee('images/icon-sim-package.png', false);
        $response->assertSeeText('Paket Data Telkomsel 25 GB');
        $response->assertSeeText('30 hari · Kuota nasional · +50 suara');
        $response->assertSeeText('Nomor tujuan');
        $response->assertSee('value="0812 3456 7890"', false);
        $response->assertSeeText('Telkomsel');
        $response->assertSeeText('Ubah');
        $response->assertSeeText('Metode pembayaran');
        $response->assertSeeText('QRIS');
        $response->assertSeeText('Bayar dari aplikasi bank atau e-wallet favoritmu');
        $response->assertSeeText('Virtual account');
        $response->assertSeeText('BCA, BNI, BRI, dan Mandiri');
        $response->assertSeeText('Ringkasan pembayaran');
        $response->assertSeeText('Telkomsel 25 GB ×');
        $response->assertSeeText('Biaya layanan');
        $response->assertSeeText('Rp0');
        $response->assertSeeText('Total pembayaran');
        $response->assertSeeText('Rp50.000');
        $response->assertSeeText('Kamu akan mendapat');
        $response->assertSeeText('+50 suara');
        $response->assertSeeText('Saldo setelah lunas:');
        $response->assertSeeText('175');
        $response->assertSeeText('Bayar Rp50.000');
        $response->assertSeeText('Dengan melanjutkan, kamu menyetujui');
        $response->assertSeeText('Syarat & Ketentuan GasVote');
        $response->assertSeeText('Periksa nomor sebelum membayar.');
        $response->assertSeeText('Paket digital akan dikirim ke nomor tujuan.');
        $response->assertSeeText('Contoh paket dan harga untuk kebutuhan desain.');
        $response->assertSeeText('Email bukti transaksi: dinda.putri@mail.com');
        $response->assertSeeText('Kuota dikirim ke nomor tujuan dan bonus suara masuk setelah pembayaran lunas.');
        $response->assertSeeText('Kuota terisi. Dukungan berarti.');
        $response->assertSeeText('© 2026 GasVote. Semua punya suara.');
    }

    public function test_event_detail_and_voting_page_matches_reference_content(): void
    {
        $response = $this->actingAsDemoUser()->get(route('events.show', 'community-heroes-2026'));

        $response->assertOk();
        $response->assertSeeText('125 suara');
        $response->assertSeeText('Dinda Putri');
        $response->assertSeeText('Semua event');
        $response->assertSeeText('Berlangsung');
        $response->assertSeeText('Community Heroes 2026');
        $response->assertSeeText('Rayakan orang-orang yang bikin komunitas jadi lebih berarti. Siapa jagoanmu?');
        $response->assertSeeText('VOTING DITUTUP DALAM');
        $response->assertSeeText('14h : 08j : 32m');
        $response->assertSeeText('1–15 Des 2026 · 23.59 WIB');
        $response->assertSeeText('Kenalan dengan para jagoan');
        $response->assertSeeText('3 kandidat');
        $response->assertSeeText('Pilih satu untuk mulai mendukung');
        $response->assertSeeText('Nara Prameswari');
        $response->assertSeeText('Ruang kreatif yang inklusif untuk semua anak muda.');
        $response->assertSeeText('Kandidat pilihanmu');
        $response->assertSeeText('Bima Aditya');
        $response->assertSeeText('Menyatukan komunitas lewat musik dan karya.');
        $response->assertSeeText('Pilih kandidat');
        $response->assertSeeText('Citra Maharani');
        $response->assertSeeText('Langkah kecil untuk bumi dan lingkungan lebih baik.');
        $response->assertSee('images/candidate-nara.png', false);
        $response->assertSee('images/candidate-bima.png', false);
        $response->assertSee('images/candidate-citra.png', false);
        $response->assertSeeText('Beri dukunganmu');
        $response->assertSeeText('Saldo aktif');
        $response->assertSeeText('Beli kuota');
        $response->assertSeeText('01 · Nara Prameswari');
        $response->assertSeeText('Jumlah suara');
        $response->assertSeeText('Min. 1 · Maks. 125 suara');
        $response->assertSeeText('Sisa saldo setelah voting');
        $response->assertSeeText('100');
        $response->assertSeeText('Konfirmasi & kirim 25 suara');
        $response->assertSeeText('Suara yang dikirim tidak dapat dibatalkan.');
        $response->assertSeeText('Papan jagoan');
        $response->assertSeeText('12.500 suara masuk · setiap dukungan berarti.');
        $response->assertSeeText('Live · diperbarui 14.22 WIB');
        $response->assertSeeText('40%');
        $response->assertSeeText('5.000 suara');
        $response->assertSeeText('34%');
        $response->assertSeeText('4.250 suara');
        $response->assertSeeText('26%');
        $response->assertSeeText('3.250 suara');
        $response->assertSeeText('Kuota terisi. Dukungan berarti.');
        $response->assertSeeText('© 2026 GasVote. Semua punya suara.');
    }

    public function test_purchase_history_page_matches_reference_content(): void
    {
        $response = $this->actingAsDemoUser()->get(route('history.index'));

        $response->assertOk();
        $response->assertSeeText('125 suara');
        $response->assertSeeText('Dinda Putri');
        $response->assertSeeText('Semua pembelian, satu riwayat.');
        $response->assertSeeText('Pantau status pembayaran, paket data, dan bonus suara yang kamu terima.');
        $response->assertSeeText('Pembelian berhasil');
        $response->assertSeeText('2 transaksi');
        $response->assertSeeText('Menunggu pembayaran');
        $response->assertSeeText('1 transaksi');
        $response->assertSeeText('Total bonus diterima');
        $response->assertSeeText('150 suara');
        $response->assertSeeText('Riwayat transaksi');
        $response->assertSeeText('Semua status');
        $response->assertSeeText('No. Transaksi');
        $response->assertSeeText('Paket Data');
        $response->assertSeeText('Nomor Tujuan');
        $response->assertSeeText('Total');
        $response->assertSeeText('Status');
        $response->assertSeeText('Bonus');
        $response->assertSeeText('INV-20261201-003');
        $response->assertSeeText('1 Des 2026 · 14.35 WIB');
        $response->assertSeeText('Menunggu');
        $response->assertSeeText('Lanjut bayar');
        $response->assertSeeText('+50 suara*');
        $response->assertSeeText('INV-20261201-002');
        $response->assertSeeText('1 Des 2026 · 13.48 WIB');
        $response->assertSeeText('Telkomsel 25 GB');
        $response->assertSeeText('Rp50.000');
        $response->assertSeeText('Lunas');
        $response->assertSeeText('+50 suara');
        $response->assertSeeText('INV-20261201-001');
        $response->assertSeeText('1 Des 2026 · 10.15 WIB');
        $response->assertSeeText('Telkomsel 50 GB');
        $response->assertSeeText('Rp100.000');
        $response->assertSeeText('+100 suara');
        $response->assertSeeText('0812 3456 7890');
        $response->assertSeeText('*Bonus untuk transaksi menunggu akan ditambahkan setelah pembayaran lunas.');
        $response->assertSeeText('Kuota terisi. Dukungan berarti.');
        $response->assertSeeText('© 2026 GasVote. Semua punya suara.');
    }

    public function test_wallet_page_matches_reference_content(): void
    {
        $response = $this->actingAsDemoUser()->get(route('wallet.index'));

        $response->assertOk();
        $response->assertSee('images/logo-gasvote.png', false);
        $response->assertSeeText('125 suara');
        $response->assertSeeText('Dinda Putri');
        $response->assertSeeText('DOMPET SUARA');
        $response->assertSeeText('Dukungan hebat dimulai di sini.');
        $response->assertSeeText('Pantau saldo dan setiap langkah dukunganmu, dalam satu tempat.');
        $response->assertSeeText('Saldo suara aktif');
        $response->assertSeeText('125');
        $response->assertSeeText('Siap dipakai di event yang berlangsung.');
        $response->assertSeeText('Beli paket data');
        $response->assertSeeText('Suara masuk');
        $response->assertSeeText('150');
        $response->assertSeeText('Dari 2 transaksi lunas');
        $response->assertSeeText('Suara terpakai');
        $response->assertSeeText('25');
        $response->assertSeeText('Untuk 1 dukungan');
        $response->assertSeeText('Jejak dukunganmu');
        $response->assertSeeText('Semua');
        $response->assertSeeText('Masuk');
        $response->assertSeeText('Keluar');
        $response->assertSeeText('Dukungan untuk Nara Prameswari');
        $response->assertSeeText('Community Heroes 2026 · 1 Des 2026, 14.22 WIB');
        $response->assertSeeText('-25 suara');
        $response->assertSeeText('Terkirim');
        $response->assertSeeText('Pembelian Telkomsel 25 GB');
        $response->assertSeeText('INV-20261201-002 · 1 Des 2026, 13.48 WIB');
        $response->assertSeeText('+50 suara');
        $response->assertSeeText('Lunas');
        $response->assertSeeText('Pembelian Telkomsel 50 GB');
        $response->assertSeeText('INV-20261201-001 · 1 Des 2026, 10.15 WIB');
        $response->assertSeeText('+100 suara');
        $response->assertSeeText('Kuota terisi. Dukungan berarti.');
        $response->assertSeeText('© 2026 GasVote. Semua punya suara.');
    }

    public function test_profile_page_matches_reference_content(): void
    {
        $response = $this->actingAsDemoUser()->get(route('profile.index'));

        $response->assertOk();
        $response->assertSee('images/logo-gasvote.png', false);
        $response->assertSeeText('125 suara');
        $response->assertSeeText('Dinda Putri');
        $response->assertSeeText('PROFIL & PENGATURAN AKUN');
        $response->assertSeeText('Akun rapi, dukungan makin pasti.');
        $response->assertSeeText('Kelola identitas akun, nomor Telkomsel tujuan utama, keamanan kata sandi, dan preferensi notifikasi event.');
        $response->assertSeeText('DP');
        $response->assertSeeText('Pendukung aktif');
        $response->assertSeeText('ID Akun: USR-2026-0841');
        $response->assertSeeText('dinda.putri@mail.com · Bergabung Okt 2026');
        $response->assertSeeText('Saldo suara');
        $response->assertSeeText('75 GB');
        $response->assertSeeText('Kuota dibeli');
        $response->assertSeeText('Suara dikirim');
        $response->assertSeeText('Ubah foto profil');
        $response->assertSeeText('Lihat dompet');
        $response->assertSeeText('Nomor Telkomsel tersimpan');
        $response->assertSeeText('Otomatis terisi saat kamu membeli paket data baru.');
        $response->assertSeeText('0812 3456 7890');
        $response->assertSeeText('Telkomsel');
        $response->assertSeeText('PraBayar · Nomor tujuan utama');
        $response->assertSeeText('Utama');
        $response->assertSeeText('+ Tambah nomor Telkomsel lain');
        $response->assertSeeText('Sesi perangkat aktif');
        $response->assertSeeText('Chrome di Windows · Jakarta · Aktif sekarang');
        $response->assertSeeText('Keluar dari akun GasVote');
        $response->assertSeeText('Informasi pribadi');
        $response->assertSeeText('Email terverifikasi');
        $response->assertSeeText('Nama lengkap');
        $response->assertSeeText('Username publik');
        $response->assertSee('value="@dindaputri"', false);
        $response->assertSeeText('Alamat email (pengiriman bukti transaksi)');
        $response->assertSeeText('Domisili komunitas');
        $response->assertSee('value="Surabaya, Jawa Timur"', false);
        $response->assertSeeText('Simpan perubahan');
        $response->assertSeeText('Batalkan');
        $response->assertSeeText('Keamanan & preferensi notifikasi');
        $response->assertSeeText('Ubah kata sandi');
        $response->assertSeeText('Kata sandi saat ini');
        $response->assertSeeText('Kata sandi baru');
        $response->assertSee('placeholder="Minimal 8 karakter"', false);
        $response->assertSeeText('Perbarui kata sandi');
        $response->assertSeeText('Preferensi pemberitahuan');
        $response->assertSeeText('Transaksi kuota & bonus suara');
        $response->assertSeeText('Kabar otomatis saat pembayaran lunas');
        $response->assertSeeText('Update event & klasemen');
        $response->assertSeeText('Perkembangan suara kandidat pilihanmu');
        $response->assertSeeText('Info paket spesial Telkomsel');
        $response->assertSeeText('Rekomendasi kuota hemat mingguan');
        $response->assertSeeText('Kuota terisi. Dukungan berarti.');
        $response->assertSeeText('© 2026 GasVote. Semua punya suara.');
    }
}
