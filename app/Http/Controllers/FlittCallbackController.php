<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\FlittService;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

class FlittCallbackController extends Controller
{
    public function __construct(
        protected FlittService $flitt,
        protected OrderService $orders
    ) {}

    public function __invoke(Request $request): Response
    {
        // Callback body may be flat or wrapped in "response".
        $data = $request->input('response', $request->all());

        if (! is_array($data) || ! $this->flitt->signatureIsValid($data)) {
            Log::warning('Invalid Flitt callback signature.');

            return response('Invalid signature', 400);
        }

        $this->orders->applyFlittCallback($data);

        return response('OK', 200);
    }

    /** Flitt sends the customer back here (possibly via POST); bounce to the normal thank-you page. */
    public function return(Order $order): RedirectResponse
    {
        return redirect()->route('orders.thank-you', $order);
    }
}
