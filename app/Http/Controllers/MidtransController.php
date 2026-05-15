<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;
use Midtrans\Config as MidtransConfig;
use Midtrans\Snap;
use Midtrans\Notification;

class MidtransController extends Controller
{
    public function __construct()
    {
        MidtransConfig::$serverKey = config('services.midtrans.server_key');
        MidtransConfig::$isProduction = config('services.midtrans.is_production');
        MidtransConfig::$isSanitized = true;
        MidtransConfig::$is3ds = true;
    }

    /**
     * Create a Snap token for a transaction
     */
    public function createTransaction(Request $request)
    {
        $request->validate([
            'pesanan_id' => 'required|exists:pesanan,pesananid',
        ]);

        $pesanan = Pesanan::findOrFail($request->pesanan_id);

        $params = [
            'transaction_details' => [
                'order_id' => 'TRX-' . $pesanan->pesananid . '-' . time(),
                'gross_amount' => (int) $pesanan->totalharga,
            ],
            'customer_details' => [
                'first_name' => 'ABG Konveksi Payment', // You can customize this if you have customer info
            ],
        ];

        try {
            $snapToken = Snap::getSnapToken($params);
            
            // Store token to pesanan
            $pesanan->update([
                'snap_token' => $snapToken
            ]);

            return response()->json([
                'status' => 'success',
                'snap_token' => $snapToken,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Handle Midtrans Webhook Notification
     */
    public function webhook(Request $request)
    {
        try {
            $notification = new Notification();
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid notification',
            ], 400);
        }

        $transactionStatus = $notification->transaction_status;
        $orderIdParts = explode('-', $notification->order_id);
        $pesananId = $orderIdParts[1] ?? null;

        if (!$pesananId) {
            return response()->json(['message' => 'Invalid Order ID'], 400);
        }

        $pesanan = Pesanan::find($pesananId);
        if (!$pesanan) {
            return response()->json(['message' => 'Pesanan not found'], 404);
        }

        if ($transactionStatus == 'settlement' || $transactionStatus == 'capture') {
            $pesanan->update(['pembayaran_status' => 'success']);
        } elseif ($transactionStatus == 'pending') {
            $pesanan->update(['pembayaran_status' => 'pending']);
        } elseif ($transactionStatus == 'deny' || $transactionStatus == 'expire' || $transactionStatus == 'cancel') {
            $pesanan->update(['pembayaran_status' => 'failure']);
        }

        return response()->json(['status' => 'ok']);
    }
}
