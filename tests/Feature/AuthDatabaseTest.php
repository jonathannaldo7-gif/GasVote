<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_only_admin_account(): void
    {
        $this->seed();

        $this->assertDatabaseCount('users', 1);

        $admin = User::query()->where('email', 'admin@gasvote.id')->first();

        $this->assertNotNull($admin);
        $this->assertSame('gasvoteadmin', $admin->username);
        $this->assertSame(UserRole::Admin, $admin->role);
        $this->assertTrue(Hash::check('AdminGasVote2026!', $admin->password));
    }

    public function test_user_can_login_with_email_or_username_and_logout(): void
    {
        $user = User::factory()->create([
            'name' => 'Dinda Putri',
            'username' => 'dindaputri',
            'email' => 'dinda.putri@mail.com',
            'password' => 'UserGasVote2026!',
        ]);

        $this->post(route('login.store'), [
            'login' => 'dindaputri',
            'login_password' => 'UserGasVote2026!',
            'remember' => '1',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_admin_can_login_and_regular_user_cannot_access_admin_login(): void
    {
        $this->seed();

        User::factory()->create([
            'name' => 'Dinda Putri',
            'username' => 'dindaputri',
            'email' => 'dinda.putri@mail.com',
            'password' => 'UserGasVote2026!',
        ]);

        $admin = User::query()->where('email', 'admin@gasvote.id')->firstOrFail();

        $this->post(route('admin.login.store'), [
            'admin_email' => 'dinda.putri@mail.com',
            'admin_password' => 'UserGasVote2026!',
        ])->assertSessionHasErrors('admin_email');

        $this->assertGuest();

        $this->post(route('admin.login.store'), [
            'admin_email' => 'admin@gasvote.id',
            'admin_password' => 'AdminGasVote2026!',
            'remember' => '1',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSeeText('Admin GasVote');
    }

    public function test_guest_can_register_new_user_account(): void
    {
        $this->post(route('register.store'), [
            'register_name' => 'Bima Pratama',
            'register_email' => 'bima.pratama@mail.com',
            'register_password' => 'Rahasia123',
            'register_password_confirmation' => 'Rahasia123',
            'terms' => '1',
        ])->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('users', [
            'name' => 'Bima Pratama',
            'email' => 'bima.pratama@mail.com',
            'role' => UserRole::User->value,
            'vote_balance' => 5,
        ]);

        $this->assertAuthenticated();

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSeeText('5')
            ->assertSeeText('Bonus daftar akun')
            ->assertSeeText('Hadiah pengguna baru')
            ->assertSeeText('+5 suara');
    }

    public function test_admin_dashboard_matches_reference_content(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));

        $admin = User::factory()->admin()->create([
            'name' => 'Raka Pratama',
            'email' => 'raka.admin@gasvote.id',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee('images/logo-gasvote.png', false);
        $response->assertSeeText('ADMIN WORKSPACE');
        $response->assertSeeText('Ringkasan');
        $response->assertSeeText('Kelola event');
        $response->assertSeeText('Kandidat');
        $response->assertSeeText('Paket Telkomsel');
        $response->assertSeeText('Audit voting');
        $response->assertSeeText('Profil admin');
        $response->assertSeeText('Data rapi, event happy.');
        $response->assertSeeText('Kelola setiap dukungan dengan transparan.');
        $response->assertSeeText('Kembali ke website');
        $response->assertSeeText('Workspace');
        $response->assertSeeText('Dashboard admin');
        $response->assertSeeText('Raka Pratama · Admin');
        $response->assertSeeText('Halo, Raka. Semua dalam kendali.');
        $response->assertSeeText('Ringkasan aktivitas GasVote');
        $response->assertSeeText('Pendapatan lunas hari ini');
        $response->assertSeeText('Rp0');
        $response->assertSeeText('Transaksi lunas hari ini');
        $response->assertSeeText('Event berlangsung');
        $response->assertSeeText('Suara Community Heroes');
        $response->assertSeeText('Total 0 transaksi · berdasarkan waktu pembayaran');
        $response->assertSeeText('00–08 WIB');
        $response->assertSeeText('08–10 WIB');
        $response->assertSeeText('10–12 WIB');
        $response->assertSeeText('12–23.59 WIB');
        $response->assertSeeText('Event sedang ngegas');
        $response->assertSeeText('Kelola semua event');
        $response->assertSeeText('Pembelian paket terbaru');
        $response->assertSeeText('Pembeli');
        $response->assertSeeText('Paket / Nomor tujuan');
        $response->assertSeeText('Pembayaran');
        $response->assertSeeText('Status');
        $response->assertSeeText('Bonus suara');
        $response->assertSeeText('Belum ada transaksi pembelian paket data dari pengguna.');
    }

    public function test_admin_events_page_matches_reference_content(): void
    {
        $this->get(route('admin.events'))
            ->assertRedirect(route('admin.login'));

        $admin = User::factory()->admin()->create([
            'name' => 'Raka Pratama',
            'email' => 'raka.admin@gasvote.id',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.events'));

        $response->assertOk();
        $response->assertSee('images/logo-gasvote.png', false);
        $response->assertSee('images/candidate-nara.png', false);
        $response->assertSee('images/candidate-bima.png', false);
        $response->assertSee('images/candidate-citra.png', false);
        $response->assertSeeText('ADMIN WORKSPACE');
        $response->assertSeeText('Workspace');
        $response->assertSeeText('Kelola event');
        $response->assertSeeText('Raka Pratama · Admin');
        $response->assertSeeText('Atur panggung. Rayakan jagoan.');
        $response->assertSeeText('Kelola event, kandidat, paket data Telkomsel, dan bonus suara.');
        $response->assertSeeText('+ Buat event');
        $response->assertSeeText('Community Heroes 2026');
        $response->assertSeeText('Berlangsung · 1–15 Des 2026');
        $response->assertSeeText('Rising Stars: Music');
        $response->assertSeeText('Berlangsung · 1–20 Des 2026');
        $response->assertSeeText('Playmaker Awards');
        $response->assertSeeText('Selesai · 1–25 Nov 2026');
        $response->assertSeeText('Informasi event');
        $response->assertSeeText('ID: EVT-001');
        $response->assertSeeText('Nama event');
        $response->assertSeeText('Deskripsi');
        $response->assertSeeText('Tanggal mulai');
        $response->assertSeeText('Tanggal berakhir');
        $response->assertSeeText('Status event');
        $response->assertSeeText('Opsi: Draft, Berlangsung, Selesai');
        $response->assertSeeText('Hapus event');
        $response->assertSeeText('Simpan perubahan');
        $response->assertSeeText('Kandidat');
        $response->assertSeeText('+ Tambah kandidat');
        $response->assertSeeText('01 · Nara Prameswari');
        $response->assertSeeText('Ruang kreatif inklusif untuk anak muda.');
        $response->assertSeeText('02 · Bima Aditya');
        $response->assertSeeText('Komunitas lewat musik dan karya.');
        $response->assertSeeText('03 · Citra Maharani');
        $response->assertSeeText('Langkah kecil untuk bumi dan lingkungan.');
        $response->assertSeeText('Perubahan kandidat langsung berlaku pada event ini.');
        $response->assertSeeText('Pengaturan paket & bonus suara');
        $response->assertSeeText('+ Tambah paket');
        $response->assertSeeText('Telkomsel 10 GB');
        $response->assertSeeText('Rp20.000');
        $response->assertSeeText('+10 suara');
        $response->assertSeeText('Telkomsel 25 GB');
        $response->assertSeeText('Rp50.000');
        $response->assertSeeText('+50 suara');
        $response->assertSeeText('Telkomsel 50 GB');
        $response->assertSeeText('Rp100.000');
        $response->assertSeeText('+100 suara');
        $response->assertSeeText('Telkomsel 100 GB');
        $response->assertSeeText('Rp150.000');
        $response->assertSeeText('+150 suara');
        $response->assertSeeText('Aktif');
        $response->assertSeeText('Contoh konfigurasi paket untuk kebutuhan desain.');
    }

    public function test_admin_audit_page_matches_reference_content(): void
    {
        $this->get(route('admin.audit'))
            ->assertRedirect(route('admin.login'));

        $admin = User::factory()->admin()->create([
            'name' => 'Raka Pratama',
            'email' => 'raka.admin@gasvote.id',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.audit'));

        $response->assertOk();
        $response->assertSee('images/logo-gasvote.png', false);
        $response->assertSeeText('ADMIN WORKSPACE');
        $response->assertSeeText('Workspace');
        $response->assertSeeText('Audit voting');
        $response->assertSeeText('Raka Pratama · Admin');
        $response->assertSeeText('Setiap suara, tercatat jelas.');
        $response->assertSeeText('Monitor dukungan masuk dan telusuri aktivitas pemilih secara transparan.');
        $response->assertSeeText('Total suara masuk');
        $response->assertSeeText('Pemilih unik');
        $response->assertSeeText('Transaksi voting');
        $response->assertSeeText('Sejak event dimulai');
        $response->assertSeeText('Riwayat voting');
        $response->assertSeeText('Ekspor CSV');
        $response->assertSee('placeholder="Cari nama atau email pemilih..."', false);
        $response->assertSeeText('Semua kandidat');
        $response->assertSeeText('Pemilih');
        $response->assertSeeText('Waktu');
        $response->assertSeeText('Event');
        $response->assertSeeText('Kandidat');
        $response->assertSeeText('Suara');
        $response->assertSeeText('Belum ada riwayat voting yang tercatat.');
        $response->assertSeeText('Menampilkan 0 dari 0 transaksi');
        $response->assertSeeText('Data dukungan tersimpan sebagai jejak audit.');
        $response->assertSeeText('Gunakan pencarian, filter kandidat, atau unduh laporan untuk penelusuran lebih lanjut.');
    }

    public function test_admin_profile_page_matches_reference_content(): void
    {
        $this->get(route('admin.profile'))
            ->assertRedirect(route('admin.login'));

        $admin = User::factory()->admin()->create([
            'name' => 'Raka Pratama',
            'email' => 'raka.admin@gasvote.id',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.profile'));

        $response->assertOk();
        $response->assertSee('images/logo-gasvote.png', false);
        $response->assertSeeText('ADMIN WORKSPACE');
        $response->assertSeeText('Workspace');
        $response->assertSeeText('Profil admin');
        $response->assertSeeText('Raka Pratama · Admin');
        $response->assertSeeText('PROFIL & KEAMANAN PENGELOLA');
        $response->assertSeeText('Ruang kendali tetap aman.');
        $response->assertSeeText('Kelola identitas administrator, cakupan wewenang operasional GasVote, dan keamanan sesi kerja.');
        $response->assertSeeText('RP');
        $response->assertSeeText('AKSES ADMINISTRATOR');
        $response->assertSeeText('ID Pengelola: ADM-001');
        $response->assertSeeText('Raka Pratama');
        $response->assertSeeText('raka.admin@gasvote.id');
        $response->assertSeeText('Divisi operasional');
        $response->assertSeeText('Event Voting & Partner Telco');
        $response->assertSeeText('Login terakhir');
        $response->assertSeeText('1 Des 2026 · 08.15 WIB');
        $response->assertSeeText('Ubah foto profil');
        $response->assertSeeText('Audit log');
        $response->assertSeeText('Cakupan wewenang');
        $response->assertSeeText('Kelola event & jadwal voting');
        $response->assertSeeText('Atur kandidat & paket Telkomsel');
        $response->assertSeeText('Akses audit suara & ekspor CSV');
        $response->assertSeeText('Saldo suara user terkunci (read-only)');
        $response->assertSeeText('Sesi ruang kendali');
        $response->assertSeeText('Chrome di Windows · Surabaya');
        $response->assertSeeText('IP 103.24.56.18 · Sesi terenkripsi TLS');
        $response->assertSeeText('Keluar ruang admin');
        $response->assertSeeText('Data akun pengelola');
        $response->assertSeeText('Akun terverifikasi');
        $response->assertSeeText('Nama lengkap pengelola');
        $response->assertSeeText('Peran & penempatan');
        $response->assertSee('value="Lead Operations · Admin Utama"', false);
        $response->assertSeeText('Email kerja resmi');
        $response->assertSeeText('Kontak darurat operasional');
        $response->assertSee('value="0811 9008 4421"', false);
        $response->assertSeeText('Tanda tangan log audit otomatis');
        $response->assertSee('value="Disetujui oleh Raka Pratama — Tim Operasional GasVote Indonesia"', false);
        $response->assertSeeText('Simpan perubahan');
        $response->assertSeeText('Batalkan');
        $response->assertSeeText('Keamanan kredensial & jejak aktivitas');
        $response->assertSeeText('Autentikasi 2 langkah (2FA)');
        $response->assertSeeText('Wajib untuk edit event & paket');
        $response->assertSeeText('Aktif');
        $response->assertSeeText('Kata sandi ruang admin');
        $response->assertSeeText('Diperbarui 14 Nov 2026');
        $response->assertSeeText('Ubah sandi');
        $response->assertSeeText('Jejak aktivitas akun ini (3 terakhir)');
        $response->assertSeeText('Buka Audit voting lengkap');
        $response->assertSeeText('Memperbarui kuota & bonus suara Paket 25 GB (+50 suara)');
        $response->assertSeeText('Paket Telkomsel · Hari ini, 09.42 WIB');
        $response->assertSeeText('TERCATAT');
        $response->assertSeeText('Meninjau klasemen sementara Community Heroes 2026');
        $response->assertSeeText('Kelola event · Kemarin, 19.15 WIB');
        $response->assertSeeText('Mengekspor laporan CSV transaksi & audit voting mingguan');
        $response->assertSeeText('Audit voting · 29 Nov 2026, 16.05 WIB');
        $response->assertSeeText('CSV VALID');
    }
}
