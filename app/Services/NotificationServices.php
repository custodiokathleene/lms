<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Transaction;
use App\Models\Notification;
use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class NotificationServices
{
    /**
     * Send an SMS to a customer when their laundry is ready for pickup.
     *
     * @param Transaction $transaction
     * @return bool
     */
    public function sendLaundryReadyNotification(Order $order): bool
    {
        $customer = Customer::find($order->customer_id);

        if (!$customer) {
            return $this->logAndFail('Customer not found.', [
                'transaction_id' => $order->id,
                'customer_id' => $order->customer_id,
            ]);
        }

        $phoneNumber = $this->formatPhoneNumber($customer->phone);

        if (!$phoneNumber) {
            return $this->logAndFail('Invalid phone number format.', [
                'customer_id' => $customer->id,
                'phone'       => $customer->phone,
            ]);
        }

        $message = $this->buildLaundryReadyMessage($customer, $order);

        // Save notification in DB
        $notification = Notification::create([
            'customer_id'        => $customer->id,
            'transaction_id' => $order->id,
            'notification_types' => 'SMS',
            'message'            => $message,
            'status'             => 'Pending',
        ]);

        return $this->sendSMS($phoneNumber, $message, $notification);
    }

    /**
     * Build the laundry ready message.
     */
    protected function buildLaundryReadyMessage(Customer $customer, Order $order): string
    {
        $fullName = trim($customer->first_name . ' ' . $customer->last_name);

        return sprintf(
            "Hello %s! Your laundry for transaction #%s is now READY FOR PICKUP. Total Amount: Php %.2f. Thank you for choosing our laundry service!",
            $fullName,
            $order->transaction_number,
            $order->total_amount
        );
    }

    /**
     * Send SMS via PhilSMS API.
     */
    protected function sendSMS(string $phoneNumber, string $message, Notification $notification): bool
    {
        $apiKey   = config('services.philsms.api_key');
        $apiUrl   = config('services.philsms.api_url', 'https://app.philsms.com/api/v3/sms/send');
        $senderId = config('services.philsms.sender_id', 'PhilSMS');

        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$apiKey}",
                'Accept'        => 'application/json',
            ])->post($apiUrl, [
                'recipient' => $phoneNumber,
                'sender_id' => $senderId,
                'type'      => 'plain',
                'message'   => $message,
            ]);

            if ($response->successful()) {
                $notification->update(['status' => 'Sent']);
                Log::info('Laundry pickup SMS sent.', [
                    'notification_id' => $notification->id,
                    'phone'           => $phoneNumber,
                ]);
                return true;
            }

            return $this->failNotification($notification, 'Failed to send SMS.', [
                'response' => $response->body(),
                'phone'    => $phoneNumber,
            ]);
        } catch (\Throwable $e) {
            return $this->failNotification($notification, 'Error sending SMS.', [
                'error' => $e->getMessage(),
                'phone' => $phoneNumber,
            ]);
        }
    }

    /**
     * Clean and validate phone number (convert to 639XXXXXXXXX).
     */
    protected function formatPhoneNumber(string $phone): ?string
    {
        $clean = preg_replace('/\D/', '', $phone);

        if (preg_match('/^09(\d{8,9})$/', $clean, $matches)) {
            return '639' . $matches[1];
        }

        if (preg_match('/^639(\d{8,9})$/', $clean)) {
            return $clean;
        }

        return null;
    }

    /**
     * Helper for logging and returning false.
     */
    protected function logAndFail(string $msg, array $context): bool
    {
        Log::error($msg, $context);
        return false;
    }

    /**
     * Handle notification failure.
     */
    protected function failNotification(Notification $notification, string $msg, array $context): bool
    {
        $notification->update(['status' => 'Failed']);
        Log::error($msg, array_merge(['notification_id' => $notification->id], $context));
        return false;
    }
}
