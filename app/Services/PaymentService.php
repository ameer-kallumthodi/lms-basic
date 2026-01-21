<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Cart;
use Illuminate\Support\Facades\Log;
use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

/**
 * Payment Service
 * Handles payment processing (Razorpay, Stripe)
 */
class PaymentService
{
    protected $razorpayApi;
    protected $razorpayKey;
    protected $razorpaySecret;

    public function __construct()
    {
        $this->razorpayKey = get_settings('razorpay_api_key');
        $this->razorpaySecret = get_settings('razorpay_api_secret_key');

        if ($this->razorpayKey && $this->razorpaySecret) {
            $this->razorpayApi = new Api($this->razorpayKey, $this->razorpaySecret);
        }
    }

    /**
     * Create Razorpay order
     * Equivalent to Crud_model->create_order()
     */
    public function createRazorpayOrder(array $orderData): array
    {
        try {
            $response = $this->razorpayApi->order->create([
                'receipt' => $orderData['receipt'] ?? uniqid('order_'),
                'amount' => ($orderData['amount'] ?? 0) * 100, // Convert to paise
                'currency' => $orderData['currency'] ?? 'INR',
            ]);

            Log::info('Razorpay order created', ['response' => $response]);

            return [
                'id' => $response['id'],
                'entity' => $response['entity'],
                'amount' => $response['amount'],
                'amount_paid' => $response['amount_paid'],
                'amount_due' => $response['amount_due'],
                'currency' => $response['currency'],
                'receipt' => $response['receipt'],
                'offer_id' => $response['offer_id'] ?? null,
                'status' => $response['status'],
                'attempts' => $response['attempts'],
            ];
        } catch (\Exception $e) {
            Log::error('Razorpay order creation failed', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    /**
     * Verify Razorpay signature
     */
    public function verifyRazorpaySignature(array $attributes): bool
    {
        try {
            $this->razorpayApi->utility->verifyPaymentSignature($attributes);
            return true;
        } catch (SignatureVerificationError $e) {
            Log::error('Razorpay signature verification failed', ['error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * Process payment
     */
    public function processPayment(Order $order, array $paymentData): Payment
    {
        $payment = Payment::create([
            'order_id' => $order->id,
            'user_id' => $order->user_id,
            'amount' => $order->order_offer_total ?? $order->order_total,
            'payment_method' => $paymentData['payment_method'] ?? 'razorpay',
            'payment_status' => $paymentData['payment_status'] ?? 'pending',
            'transaction_id' => $paymentData['transaction_id'] ?? null,
            'payment_date' => now(),
            'razorpay_order_id' => $paymentData['razorpay_order_id'] ?? null,
            'razorpay_payment_id' => $paymentData['razorpay_payment_id'] ?? null,
            'razorpay_signature' => $paymentData['razorpay_signature'] ?? null,
            'stripe_payment_intent_id' => $paymentData['stripe_payment_intent_id'] ?? null,
        ]);

        // Update order payment status
        if ($payment->payment_status === 'completed') {
            $order->update(['payment_status' => 1]);
        }

        return $payment;
    }

    /**
     * Create Stripe payment intent
     */
    public function createStripePaymentIntent(array $paymentData): array
    {
        // TODO: Implement Stripe payment intent creation
        // This requires Stripe PHP SDK
        return [];
    }
}
