<?php

namespace App\Http\Controllers;

use App\Models\PaymentSetting;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Throwable;

class MercadoPagoWebhookController extends Controller
{
    public function __invoke(Request $request, PaymentService $payments): Response
    {
        $setting = PaymentSetting::current();

        if (! $payments->verifyWebhookSignature($request, $setting->webhook_secret)) {
            return response('', 401);
        }

        $type = $request->input('type') ?? $request->query('type') ?? $request->query('topic');

        if (filled($type) && ! in_array($type, ['payment', 'merchant_order'], true)) {
            return response('', 200);
        }

        $paymentId = $request->input('data.id')
            ?? $request->query('data.id')
            ?? $request->input('id')
            ?? $request->query('id');

        if (blank($paymentId)) {
            return response('', 200);
        }

        try {
            $payments->confirmPaymentById((string) $paymentId);
        } catch (Throwable $exception) {
            Log::error('Mercado Pago webhook error.', [
                'payment_id' => $paymentId,
                'error' => $exception->getMessage(),
            ]);

            return response('', 500);
        }

        return response('', 200);
    }
}
