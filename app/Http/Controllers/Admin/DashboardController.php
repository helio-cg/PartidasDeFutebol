<?php

namespace App\Http\Controllers\Admin;

use App\Enums\InvoiceStatus;
use App\Http\Controllers\Controller;
use App\Models\FootballMatch;
use App\Models\Invoice;
use App\Models\Player;
use App\Models\Registration;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $pendingInvoices = Invoice::query()->where('status', InvoiceStatus::Pending);
        $paidInvoices = Invoice::query()->where('status', InvoiceStatus::Paid);

        return view('admin.dashboard', [
            'matchesCount' => FootballMatch::count(),
            'openMatchesCount' => FootballMatch::open()->count(),
            'playersCount' => Player::count(),
            'registrationsCount' => Registration::count(),
            'pendingInvoicesCount' => (clone $pendingInvoices)->count(),
            'pendingInvoicesTotal' => (clone $pendingInvoices)->sum('amount'),
            'paidInvoicesCount' => (clone $paidInvoices)->count(),
            'paidInvoicesTotal' => (clone $paidInvoices)->sum('amount'),
            'latestMatches' => FootballMatch::query()
                ->withCount('registrations')
                ->latest('starts_at')
                ->limit(5)
                ->get(),
        ]);
    }
}
