<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Coupon;
use App\Models\Event;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function create(Event $event)
    {
        // Mengambil daftar kategori untuk keperluan menu footer
        $categories = Category::all();
        $user = Auth::user();

        return view('checkout.create', compact('event', 'categories', 'user'));
    }

    public function store(Request $request, Event $event)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:30',
            'coupon_code' => 'nullable|string|max:50',
        ]);

        if ($event->stock <= 0) {
            return back()->with('error', 'Mohon maaf, tiket untuk acara ini sudah habis.');
        }

        $couponDiscount = 0;
        if ($request->filled('coupon_code')) {
            $coupon = Coupon::active()->where('code', $request->coupon_code)->first();
            if (! $coupon) {
                return back()->with('error', 'Kode kupon tidak valid atau sudah tidak berlaku.')->withInput();
            }

            if ($coupon->type === 'percent') {
                $couponDiscount = intval(round($event->price * ($coupon->value / 100)));
            } else {
                $couponDiscount = $coupon->value;
            }
        }

        $ticketPrice = max(0, $event->price - $couponDiscount);
        $serviceFee = $ticketPrice > 0 ? 5000 : 0;
        $totalPrice = $ticketPrice + $serviceFee;

        $orderId = 'TRX-' . time() . '-' . Str::upper(Str::random(5));

        $customerPhone = $request->customer_phone;
        if (empty($customerPhone)) {
            $customerPhone = Auth::check() ? Auth::user()->phone : '0000000000';
        }

        $transaction = Transaction::create([
            'event_id' => $event->id,
            'order_id' => $orderId,
            'customer_name' => $request->customer_name,
            'customer_email' => $request->customer_email,
            'customer_phone' => $customerPhone,
            'total_price' => $totalPrice,
            'status' => $totalPrice === 0 ? 'success' : 'pending',
            'snap_token' => null,
        ]);

        $event->decrement('stock');

        if ($totalPrice === 0) {
            return redirect()->route('checkout.success', $transaction->order_id)->with('success', 'Tiket gratis Anda telah dikonfirmasi.');
        }

        \Midtrans\Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        \Midtrans\Config::$isProduction = false;
        \Midtrans\Config::$isSanitized = true;
        \Midtrans\Config::$is3ds = true;

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $totalPrice,
            ],
            'customer_details' => [
                'first_name' => $request->customer_name,
                'email' => $request->customer_email,
                'phone' => $customerPhone,
            ],
        ];

        try {
            $snapToken = \Midtrans\Snap::getSnapToken($params);
            $transaction->update(['snap_token' => $snapToken]);
            return redirect()->route('checkout.payment', $transaction->order_id);
        } catch (\Exception $e) {
            $event->increment('stock');
            return back()->with('error', 'Gagal memproses pembayaran jaringan: ' . $e->getMessage());
        }
    }

    public function payment($order_id)
    {
        $categories = Category::all();

        $transaction = Transaction::with('event')->where('order_id', $order_id)->firstOrFail();
        if ($transaction->total_price === 0) {
            return redirect()->route('checkout.success', $transaction->order_id);
        }

        return view('checkout.payment', compact('transaction', 'categories'));
    }

    public function success($order_id)
    {
        $categories = Category::all();

        $transaction = Transaction::where('order_id', $order_id)->firstOrFail();

        if ($transaction->total_price === 0) {
            return view('checkout.success', compact('transaction', 'categories'));
        }

        \Midtrans\Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        \Midtrans\Config::$isProduction = false;

        try {
            $midtransStatus = \Midtrans\Transaction::status($order_id);
            if (in_array($midtransStatus->transaction_status, ['capture', 'settlement'])) {
                $transaction->update(['status' => 'success']);
            }
        } catch (\Exception $e) {
            return redirect()->route('home')->with('error', 'Transaksi tidak ditemukan atau gagal diproses oleh sistem pembayaran.');
        }

        return view('checkout.success', compact('transaction', 'categories'));
    }
}
