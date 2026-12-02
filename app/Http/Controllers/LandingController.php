<?php

namespace App\Http\Controllers;

use App\Support\GasVoteData;
use Illuminate\Contracts\View\View;

class LandingController extends Controller
{
    /**
     * Tampilkan halaman landing GasVote.
     */
    public function __invoke(): View
    {
        return view('landing', [
            'steps' => config('gasvote.steps'),
            'packages' => GasVoteData::packages(landingOnly: true),
            'eventFilters' => config('gasvote.event_filters'),
            'events' => GasVoteData::events(),
        ]);
    }
}
