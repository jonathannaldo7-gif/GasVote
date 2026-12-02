<?php

namespace Tests\Feature;

use App\Models\Candidate;
use App\Models\DataPackage;
use App\Models\Purchase;
use App\Models\User;
use App\Models\VotingEvent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GasVoteIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_clicking_package_or_event_is_redirected_to_login(): void
    {
        $this->seed();

        $this->get(route('packages.show', '25-gb'))->assertRedirect(route('login'));
        $this->get(route('packages.index'))->assertRedirect(route('login'));
        $this->get(route('events.show', 'community-heroes-2026'))->assertRedirect(route('login'));
        $this->get(route('events.index'))->assertRedirect(route('login'));
        $this->get(route('events.results', 'playmaker-awards'))->assertRedirect(route('login'));
    }

    public function test_demo_qris_and_virtual_account_payment_flow_updates_balance_and_history(): void
    {
        $this->seed();

        $user = User::factory()->create([
            'name' => 'Dinda Putri',
            'username' => 'dindaputri',
            'email' => 'dinda.putri@mail.com',
            'vote_balance' => 125,
        ]);
        $initialBalance = $user->vote_balance;

        $checkoutResponse = $this->actingAs($user)->post(route('checkout.store'), [
            'package_slug' => '25-gb',
            'phone' => '0812 9999 8888',
            'quantity' => 2,
            'payment_method' => 'Virtual account',
            'payment_bank' => 'BCA',
        ]);

        $purchase = Purchase::query()->latest('id')->firstOrFail();
        $this->assertSame('menunggu', $purchase->status);
        $this->assertSame('Virtual account', $purchase->payment_method);
        $this->assertSame('BCA', $purchase->payment_bank);
        $this->assertSame(100000, $purchase->total_amount);
        $this->assertSame(100, $purchase->bonus_votes);

        $checkoutResponse->assertRedirect(route('payments.show', $purchase->invoice_number));

        $this->actingAs($user)
            ->get(route('payments.show', $purchase->invoice_number))
            ->assertOk()
            ->assertSeeText($purchase->invoice_number)
            ->assertSeeText($purchase->payment_code)
            ->assertSeeText('Konfirmasi Pembayaran (Demo)');

        $this->actingAs($user)
            ->post(route('payments.confirm', $purchase->invoice_number))
            ->assertRedirect(route('history.index'));

        $purchase->refresh();
        $user->refresh();

        $this->assertSame('lunas', $purchase->status);
        $this->assertNotNull($purchase->paid_at);
        $this->assertSame($initialBalance + 100, $user->vote_balance);

        $this->actingAs($user)
            ->get(route('history.index'))
            ->assertOk()
            ->assertSeeText($purchase->invoice_number);

        $this->actingAs($user)
            ->get(route('wallet.index'))
            ->assertOk()
            ->assertSeeText((string) $user->vote_balance);
    }

    public function test_realtime_voting_deducts_balance_updates_leaderboard_and_logs_audit(): void
    {
        $this->seed();

        $user = User::factory()->create([
            'name' => 'Dinda Putri',
            'username' => 'dindaputri',
            'email' => 'dinda.putri@mail.com',
            'vote_balance' => 125,
        ]);
        $admin = User::query()->where('email', 'admin@gasvote.id')->firstOrFail();
        $event = VotingEvent::query()->where('slug', 'community-heroes-2026')->firstOrFail();
        $candidate = Candidate::query()
            ->where('voting_event_id', $event->id)
            ->where('number', '02')
            ->firstOrFail();

        $initialBalance = $user->vote_balance;
        $initialVotes = $candidate->votes_count;

        $voteResponse = $this->actingAs($user)->postJson(route('events.vote', $event->slug), [
            'candidate_id' => $candidate->id,
            'votes' => 20,
        ]);

        $voteResponse->assertOk()
            ->assertJsonPath('balance', $initialBalance - 20);

        $user->refresh();
        $candidate->refresh();

        $this->assertSame($initialBalance - 20, $user->vote_balance);
        $this->assertSame($initialVotes + 20, $candidate->votes_count);
        $this->assertDatabaseHas('vote_transactions', [
            'user_id' => $user->id,
            'voting_event_id' => $event->id,
            'candidate_id' => $candidate->id,
            'votes' => 20,
        ]);

        $this->actingAs($user)
            ->getJson(route('events.live', $event->slug))
            ->assertOk()
            ->assertJsonStructure(['total_votes', 'updated_at', 'ends_at_iso', 'candidates']);

        $this->actingAs($admin)
            ->get(route('admin.audit'))
            ->assertOk()
            ->assertSeeText('Bima Aditya')
            ->assertSeeText('Dinda Putri');
    }

    public function test_user_profile_and_admin_event_updates_persist_to_database(): void
    {
        $this->seed();

        $user = User::factory()->create([
            'name' => 'Dinda Putri',
            'username' => 'dindaputri',
            'email' => 'dinda.putri@mail.com',
            'vote_balance' => 125,
        ]);
        $admin = User::query()->where('email', 'admin@gasvote.id')->firstOrFail();

        $this->actingAs($user)->post(route('profile.update'), [
            'name' => 'Dinda Putri Rahma',
            'username' => '@dindarahma',
            'email' => 'dinda.putri@mail.com',
            'city' => 'Bandung, Jawa Barat',
        ])->assertRedirect(route('profile.index'));

        $user->refresh();
        $this->assertSame('Dinda Putri Rahma', $user->name);
        $this->assertSame('dindarahma', $user->username);
        $this->assertSame('Bandung, Jawa Barat', $user->city);

        $this->actingAs($admin)->post(route('admin.events.update'), [
            'event_code' => 'EVT-001',
            'title' => 'Community Heroes 2026 Live',
            'description' => 'Rayakan pahlawan komunitas bersama GasVote.',
            'status' => 'Berlangsung',
        ])->assertRedirect(route('admin.events', ['event' => 'EVT-001']));

        $this->assertDatabaseHas('voting_events', [
            'code' => 'EVT-001',
            'title' => 'Community Heroes 2026 Live',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSeeText('Community Heroes 2026 Live');
    }

    public function test_registered_users_receive_unique_phone_numbers_and_isolated_history_and_wallet(): void
    {
        $this->seed();

        $this->post(route('register.store'), [
            'register_name' => 'Pengguna Satu',
            'register_email' => 'satu@mail.com',
            'register_password' => 'Rahasia123',
            'register_password_confirmation' => 'Rahasia123',
            'terms' => '1',
        ])->assertRedirect(route('dashboard'));

        $userOne = User::query()->where('email', 'satu@mail.com')->firstOrFail();

        $this->actingAs($userOne)->post(route('checkout.store'), [
            'package_slug' => '25-gb',
            'phone' => $userOne->phone,
            'quantity' => 1,
            'payment_method' => 'QRIS',
        ]);

        $purchaseOne = Purchase::query()->where('user_id', $userOne->id)->firstOrFail();
        $this->actingAs($userOne)->post(route('payments.confirm', $purchaseOne->invoice_number));

        $this->post(route('logout'));

        $this->post(route('register.store'), [
            'register_name' => 'Pengguna Dua',
            'register_email' => 'dua@mail.com',
            'register_password' => 'Rahasia123',
            'register_password_confirmation' => 'Rahasia123',
            'terms' => '1',
        ])->assertRedirect(route('dashboard'));

        $userTwo = User::query()->where('email', 'dua@mail.com')->firstOrFail();

        $this->assertNotEmpty($userOne->phone);
        $this->assertNotEmpty($userTwo->phone);
        $this->assertNotSame($userOne->phone, $userTwo->phone);
        $this->assertSame(5, $userTwo->vote_balance);

        $this->actingAs($userTwo)
            ->get(route('history.index'))
            ->assertOk()
            ->assertDontSeeText($purchaseOne->invoice_number)
            ->assertSeeText('Belum ada riwayat pembelian paket data untuk akun ini.');

        $this->actingAs($userTwo)
            ->get(route('wallet.index'))
            ->assertOk()
            ->assertDontSeeText($purchaseOne->invoice_number)
            ->assertSeeText('5');
    }

    public function test_admin_can_crud_events_candidates_and_packages(): void
    {
        $this->seed();

        $admin = User::query()->where('email', 'admin@gasvote.id')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.events.store'), [
            'title' => 'Creator Awards 2026',
            'description' => 'Apresiasi kreator digital terbaik.',
            'date_label' => '1–30 Des 2026',
            'status' => 'Berlangsung',
        ])->assertRedirect();

        $event = VotingEvent::query()->where('title', 'Creator Awards 2026')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.candidates.store', $event), [
            'name' => 'Kirana Putri',
            'bio' => 'Kreator edukasi teknologi.',
            'theme' => 'lavender',
        ])->assertRedirect();

        $candidate = Candidate::query()->where('voting_event_id', $event->id)->where('name', 'Kirana Putri')->firstOrFail();

        $this->actingAs($admin)->put(route('admin.candidates.update', $candidate), [
            'name' => 'Kirana Putri Utama',
            'bio' => 'Kreator edukasi dan komunitas.',
            'theme' => 'lime',
        ])->assertRedirect();

        $this->assertDatabaseHas('candidates', ['id' => $candidate->id, 'name' => 'Kirana Putri Utama']);

        $this->actingAs($admin)->delete(route('admin.candidates.destroy', $candidate))->assertRedirect();
        $this->assertDatabaseMissing('candidates', ['id' => $candidate->id]);

        $this->actingAs($admin)->post(route('admin.packages.store'), [
            'gb' => 75,
            'duration' => '30 hari',
            'price' => 125000,
            'bonus_votes' => 120,
            'is_active' => 1,
        ])->assertRedirect();

        $package = DataPackage::query()->where('gb', 75)->firstOrFail();

        $this->actingAs($admin)->put(route('admin.packages.update', $package), [
            'gb' => 80,
            'duration' => '30 hari',
            'price' => 130000,
            'bonus_votes' => 130,
            'is_active' => 1,
        ])->assertRedirect();

        $this->assertDatabaseHas('data_packages', ['id' => $package->id, 'gb' => 80, 'bonus_votes' => 130]);

        $this->actingAs($admin)->delete(route('admin.packages.destroy', $package))->assertRedirect();
        $this->assertDatabaseMissing('data_packages', ['id' => $package->id]);

        $this->actingAs($admin)->delete(route('admin.events.destroy', $event))->assertRedirect();
        $this->assertDatabaseMissing('voting_events', ['id' => $event->id]);
    }
}
