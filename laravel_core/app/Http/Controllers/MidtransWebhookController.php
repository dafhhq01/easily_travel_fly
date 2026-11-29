<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Mail;
use App\Mail\PaymentSuccessMail;
use App\Models\Booking;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Notification;

class MidtransWebhookController extends Controller
{
    /**
     * Menangani notifikasi otomatis perubahan status dari Midtrans
     */
    public function handleNotification(Request $request)
    {
        // 1. Konfigurasi SDK Midtrans
        Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        Config::$isProduction = env('MIDTRANS_IS_PRODUCTION', false);

        try {
            // 2. Tangkap data notifikasi resmi dari Midtrans
            $notif = new Notification();

            $transactionStatus = $notif->transaction_status;
            $type = $notif->payment_type;
            $orderId = $notif->order_id; // Ini berisi booking_code kita
            $fraudStatus = $notif->fraud_status;

            // 3. Cari data booking berdasarkan booking_code (order_id)
            $booking = Booking::where('booking_code', $orderId)->first();

            if (!$booking) {
                return response()->json(['message' => 'Booking tidak ditemukan'], 404);
            }

            // 4. Logika Perubahan Status Berdasarkan Respon Midtrans (Sesuai Flow Blueprint)
            if ($transactionStatus == 'capture') {
                if ($type == 'credit_card') {
                    if ($fraudStatus == 'challenge') {
                        $booking->update([
                            'payment_status' => 'Challenge',
                            'order_status'   => 'Pending Payment'
                        ]);
                    } else {
                        $booking->update([
                            'payment_status' => 'Success',
                            'order_status'   => 'Paid', // Otomatis Paid!
                            'paid_at'        => now()
                        ]);
                        
                        Mail::to($booking->user->email)->send(new PaymentSuccessMail($booking));
                        
                    }
                }
            } elseif ($transactionStatus == 'settlement') {
                // Untuk Virtual Account, QRIS, Alfamart, dll yang sukses langsung masuk sini
                $booking->update([
                    'payment_status' => 'Success',
                    'order_status'   => 'Paid', // Otomatis Paid!
                    'paid_at'        => now()
                ]);
                
                // Kirim email ke pelanggan
                Mail::to($booking->user->email)->send(new PaymentSuccessMail($booking));
            
            } elseif ($transactionStatus == 'pending') {
                $booking->update([
                    'payment_status' => 'Pending',
                    'order_status'   => 'Pending Payment'
                ]);
            } elseif (in_array($transactionStatus, ['deny', 'expire', 'cancel'])) {
                $booking->update([
                    'payment_status' => 'Failed/Expired',
                    'order_status'   => 'Cancelled' // Otomatis Cancelled!
                ]);
            }

            return response()->json(['message' => 'Webhook berhasil diproses']);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}