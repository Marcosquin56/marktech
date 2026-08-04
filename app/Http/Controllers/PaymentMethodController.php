<?php

namespace App\Http\Controllers;

use App\Services\StripeCustomerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentMethodController extends Controller
{
    public function index(Request $request, StripeCustomerService $stripeCustomers): View
    {
        return view('payment-methods.index', [
            'paymentMethods' => $stripeCustomers->listPaymentMethods($request->user()),
        ]);
    }

    public function destroy(Request $request, StripeCustomerService $stripeCustomers, string $paymentMethod): RedirectResponse
    {
        $stripeCustomers->detachPaymentMethod($request->user(), $paymentMethod);

        return back()->with('status', 'Tarjeta eliminada.');
    }
}
