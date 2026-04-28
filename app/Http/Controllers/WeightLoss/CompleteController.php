<?php

namespace App\Http\Controllers\WeightLoss;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\SeoService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CompleteController extends Controller
{
    public function __construct(protected SeoService $seo) {}

    public function __invoke(Request $request, Order $order): Response
    {
        abort_unless(
            $request->user()?->id === $order->user_id || $request->session()->get('recent_wl_order') === $order->id,
            403
        );

        $this->seo->set([
            'title' => 'Order Confirmed',
            'robots' => 'noindex, nofollow',
        ]);

        return Inertia::render('WeightLoss/Complete', [
            'order' => [
                'id' => $order->id,
                'reference' => $order->reference ?? sprintf('WL-%06d', $order->id),
                'status' => $order->status,
                'total' => (float) $order->total,
                'created_at' => $order->created_at?->toIso8601String(),
            ],
        ]);
    }
}
