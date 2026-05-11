<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\orders;
use App\Models\payments;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MidtransController extends Controller
{
    public function handleNotification(Request $request)
    {
        try {
            $midtransService = new MidtransService();
            $notification = $midtransService->parseNotification();

            $transactionStatus = $notification->transaction_status;
            $fraudStatus = $notification->fraud_status;
            $orderId = $notification->order_id;
            $paymentType = $notification->payment_type;
            $grossAmount = $notification->gross_amount;
            $transactionId = $notification->transaction_id;

            $newStatus = $this->mapTransactionStatus($transactionStatus, $fraudStatus);

            if (str_starts_with($orderId, 'ORDER-')) {
                $this->handleOrderPayment($orderId, $newStatus, $transactionId, $paymentType, $grossAmount, $transactionStatus, $fraudStatus);
            } elseif (str_starts_with($orderId, 'BOOKING-')) {
                $this->handleBookingPayment($orderId, $newStatus);
            }

            return response()->json(['success' => true, 'message' => 'Notification handled']);
        } catch (\Exception $e) {
            Log::error('Midtrans Notification Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    private function handleOrderPayment(string $midtransOrderId, string $newStatus, $transactionId, $paymentType, $grossAmount, $transactionStatus, $fraudStatus)
    {
        $order = orders::where('midtrans_order_id', $midtransOrderId)->first();
        if (!$order) return;

        $order->update(['status' => $newStatus]);

        payments::updateOrCreate(
            ['order_id' => $order->id],
            [
                'transaction_id' => $transactionId,
                'payment_type' => $paymentType,
                'transaction_status' => $transactionStatus,
                'fraud_status' => $fraudStatus,
                'gross_amount' => $grossAmount,
                'payment_time' => now(),
            ]
        );
    }

    private function handleBookingPayment(string $midtransBookingId, string $newStatus)
    {
        $booking = Booking::where('midtrans_booking_id', $midtransBookingId)->first();
        if (!$booking) return;

        if ($newStatus === 'paid') {
            $booking->update(['status' => 'pending']);
        } elseif (in_array($newStatus, ['cancelled', 'failed', 'expired'])) {
            $booking->update(['status' => 'pending']);
        }
    }

    private function mapTransactionStatus(string $transactionStatus, ?string $fraudStatus): string
    {
        if ($transactionStatus === 'capture') {
            return $fraudStatus === 'accept' ? 'paid' : 'pending';
        }
        return match ($transactionStatus) {
            'settlement' => 'paid',
            'pending' => 'pending',
            'deny' => 'failed',
            'cancel' => 'cancelled',
            'expire' => 'expired',
            'refund' => 'refunded',
            default => 'pending',
        };
    }
}
