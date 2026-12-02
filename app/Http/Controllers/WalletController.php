<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\User;
use App\Models\VoteTransaction;
use App\Support\GasVoteData;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

class WalletController extends Controller
{
    /**
     * Tampilkan halaman dompet suara pengguna GasVote.
     */
    public function __invoke(): View
    {
        $userData = GasVoteData::resolveUserData();
        $walletData = config('gasvote.wallet');
        $user = Auth::user();

        if ($user instanceof User && ! $user->isAdmin()) {
            $walletData['active_balance'] = $user->vote_balance;

            if (GasVoteData::hasTable('purchases')) {
                $paidPurchases = Purchase::query()
                    ->where('user_id', $user->id)
                    ->where('status', 'lunas')
                    ->get();

                $registrationBonus = $user->exists ? 5 : 0;
                $purchaseBonus = (int) $paidPurchases->sum('bonus_votes');

                $walletData['incoming'] = [
                    'value' => $purchaseBonus + $registrationBonus,
                    'caption' => $paidPurchases->isEmpty() && $registrationBonus > 0
                        ? 'Bonus pendaftaran akun baru'
                        : "Dari {$paidPurchases->count()} transaksi lunas",
                ];
            }

            if (GasVoteData::hasTable('vote_transactions')) {
                $votes = VoteTransaction::query()
                    ->where('user_id', $user->id)
                    ->get();

                $walletData['outgoing'] = [
                    'value' => (int) $votes->sum('votes'),
                    'caption' => "Untuk {$votes->count()} dukungan",
                ];
            }

            $activities = GasVoteData::userActivities($user);

            if (GasVoteData::hasTable('purchases') || GasVoteData::hasTable('vote_transactions')) {
                $walletData['activities'] = $activities->map(fn (array $item): array => [
                    'type' => $item['type'],
                    'title' => $item['title'],
                    'subtitle' => $item['wallet_subtitle'],
                    'amount' => $item['amount'],
                    'status' => $item['status'],
                ])->all();
            }
        }

        return view('wallet.index', array_merge(
            ['user' => $userData],
            $walletData,
        ));
    }
}
