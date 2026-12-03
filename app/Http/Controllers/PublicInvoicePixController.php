<?php

namespace App\Http\Controllers;

use App\Exceptions\PaymentException;
use App\Models\FootballMatch;
use App\Models\Invoice;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;

class PublicInvoicePixController extends Controller
{
    public function __invoke(FootballMatch $partida, Invoice $invoice, PaymentService $payments): JsonResponse
    {
        abort_unless($invoice->match_id === $partida->getKey(), 404);

        try {
            $data = $payments->dataFor($invoice, $partida);
        } catch (PaymentException $exception) {
            return response()->json([
                'ok' => false,
                'message' => $exception->getMessage(),
            ], 422);
        }

        return response()->json(['ok' => true] + $data);
    }
}
