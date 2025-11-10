<?php

namespace App\Http\Controllers;

use Razorpay\Api\Api;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function showForm()
    {
        return view('payments.form');
    }

     public function makePayment(Request $request)
    {
        $api = new Api(config('services.razorpay.key'), config('services.razorpay.secret'));

        $order = $api->order->create([
            'receipt'         => 'order_rcptid_11',
            'amount'          => 1000 * 100,
            'currency'        => 'INR',
        ]);

        return view('payments.checkout', ['order' => $order]);
    }

      public function success(Request $request)
    {
        Payment::create([
            'user_id'    => Auth::id(),
            'payment_id' => $request->get('payment_id'),
            'order_id'   => $request->get('order_id'),
            'amount'     => 1000,
            'currency'   => 'INR',
            'status'     => 'success',
        ]);

        return redirect()->route('dashboard')->with('success', 'Payment successful! 🎉');
    }
}
