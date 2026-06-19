<?php

namespace App\Http\Controllers;

use App\Enums\QuoteStatus;
use App\Models\Client;
use App\Models\Quote;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard', [
            'company' => config('company'),
            'totalClients' => Client::count(),
            'totalQuotes' => Quote::count(),
            'acceptedQuotes' => Quote::where('status', QuoteStatus::Accepted)->count(),
            'pendingQuotes' => Quote::whereIn('status', [QuoteStatus::Draft, QuoteStatus::Sent])->count(),
            'totalBudgeted' => Quote::sum('total'),
            'latestQuotes' => Quote::with('client')->latest()->take(6)->get(),
        ]);
    }
}
