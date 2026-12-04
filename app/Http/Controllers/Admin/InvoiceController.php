<?php

namespace App\Http\Controllers\Admin;

use App\Enums\InvoiceStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\InvoiceStatusRequest;
use App\Models\FootballMatch;
use App\Models\Invoice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    public function index(Request $request): View
    {
        $invoices = Invoice::query()
            ->with(['player', 'match'])
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->integer('match_id'), fn ($query, $matchId) => $query->where('match_id', $matchId))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.invoices.index', [
            'invoices' => $invoices,
            'matches' => FootballMatch::query()->orderByDesc('starts_at')->get(),
            'statuses' => InvoiceStatus::options(),
            'filterStatus' => $request->string('status')->toString() ?: null,
            'filterMatchId' => $request->integer('match_id') ?: null,
            'pendingTotal' => Invoice::where('status', InvoiceStatus::Pending)->sum('amount'),
            'paidTotal' => Invoice::where('status', InvoiceStatus::Paid)->sum('amount'),
        ]);
    }

    public function update(InvoiceStatusRequest $request, Invoice $invoice): RedirectResponse
    {
        $invoice->update(['status' => $request->validated('status')]);

        return back()->with('status', 'Situação da invoice atualizada.');
    }
}
