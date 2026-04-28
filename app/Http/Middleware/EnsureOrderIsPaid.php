<?php

namespace App\Http\Middleware;

use App\Models\Order;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Hard-gate on the prescriber routes: an order can only be actioned by a
 * doctor (approve / prescribe / amend / reject) once the customer has paid.
 *
 * Unpaid orders shouldn't reach the prescriber queue at all — the new WL
 * flow enforces payment at step 6 — but this middleware is belt-and-braces
 * so a legacy / manually-created order can't accidentally leak through.
 *
 * Use on specific actions rather than the whole group so read-only views
 * of unpaid orders still work for support investigating issues.
 *
 * Register in bootstrap/app.php:
 *   $middleware->alias([
 *       'order.paid' => \App\Http\Middleware\EnsureOrderIsPaid::class,
 *   ]);
 *
 * Apply in routes/doctor.php:
 *   Route::post('/orders/{order}/approve', ...)->middleware('order.paid');
 */
class EnsureOrderIsPaid
{
    public function handle(Request $request, Closure $next): Response
    {
        $order = $request->route('order');

        if (!$order instanceof Order) {
            $orderId = $request->route('order') ?? $request->route('id');
            $order = Order::find($orderId);
        }

        if (!$order) {
            return $next($request); // let the downstream controller 404
        }

        // A paid order has at least one original-payment record in 'paid' state.
        $paid = $order->allPayments()
            ->whereIn('payment_type', ['original', null])
            ->where('status', 'paid')
            ->where('amount', '>', 0)
            ->exists();

        if (!$paid) {
            $msg = 'This order has not been paid by the customer yet. Clinician actions are blocked until payment is received.';

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $msg,
                    'payment_required' => true,
                ], 402); // Payment Required
            }

            return back()->with('error', $msg);
        }

        return $next($request);
    }
}
