<?php

namespace App\Http\Controllers;

use App\Models\ETicket;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MidtransCallbackController extends Controller
{
    public function handle(Request $request)
    {
        $serverKey = config('midtrans.server_key');
        $orderId = $request->input('order_id');
        $statusCode = $request->input('status_code');
        $grossAmount = $request->input('gross_amount');
        $signatureKey = $request->input('signature_key');

        // 1. Verifikasi Signature Key dari Midtrans
        $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);
        if ($signatureKey !== $expectedSignature) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $payment = Payment::with('order')->where('midtrans_order_id', $orderId)->first();
        if (!$payment) {
            return response()->json(['message' => 'Payment not found'], 404);
        }

        $transactionStatus = $request->input('transaction_status');
        $fraudStatus = $request->input('fraud_status');
        $paymentType = $request->input('payment_type');

        $payment->update([
            'payment_type' => $paymentType,
            'transaction_status' => $transactionStatus,
        ]);

        // 2. Proses status pembayaran
        if ($transactionStatus === 'capture' || $transactionStatus === 'settlement') {
            if ($fraudStatus === 'challenge') {
                $payment->order->update(['payment_status' => 'unpaid']);
            } else {
                $payment->update(['paid_at' => now()]);
                $payment->order->update(['payment_status' => 'paid']);

                // 3. Terbitkan E-Ticket otomatis jika belum ada
                ETicket::firstOrCreate(
                    ['order_id' => $payment->order->id],
                    [
                        'ticket_code' => 'ETIX-' . strtoupper(Str::random(10)),
                        'issued_at' => now(),
                    ]
                );
            }
        } elseif ($transactionStatus === 'expire') {
            $payment->order->update(['payment_status' => 'expired']);
        } elseif (in_array($transactionStatus, ['cancel', 'deny'])) {
            $payment->order->update(['payment_status' => 'failed']);
        }

        return response()->json(['message' => 'Callback processed successfully']);
    }
}
