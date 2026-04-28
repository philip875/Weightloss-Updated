<?php

namespace App\Http\Controllers\WeightLoss;

use App\Http\Controllers\Controller;
use App\Http\Requests\WeightLoss\SubmitUpsellRequest;
use App\Models\Product;
use App\Services\SeoService;
use App\Services\WeightLossFlowService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class UpsellController extends Controller
{
    public function __construct(
        protected WeightLossFlowService $flow,
        protected SeoService $seo,
    ) {}

    public function show(Request $request): Response
    {
        $state = $this->flow->state($request);
        if (empty($state['id_verified'])) {
            return Inertia::location(route('weight-loss.verify.show'));
        }

        $this->seo->set([
            'title' => 'Add Weight Loss Support Products',
            'robots' => 'noindex, nofollow',
        ]);

        // Products flagged as weight-loss upsells. Falls back to a generic
        // "supplements" category if your schema uses that term. Non-breaking
        // either way — we ship an empty list before you wire real products.
        $products = Product::query()
            ->where('status', 1)
            ->when(\Schema::hasColumn('products', 'is_upsell'),
                fn ($q) => $q->where('is_upsell', 1))
            ->when(\Schema::hasColumn('products', 'category_id'),
                fn ($q) => $q->orWhereHas('category', fn ($qq) => $qq->where('slug', 'supplements')))
            ->limit(8)
            ->get()
            ->map(fn ($p) => [
                'id' => $p->id,
                'name' => $p->name ?? $p->title,
                'description' => $p->description ?? null,
                'price_pence' => (int) round(($p->price ?? 0) * 100),
                'image' => $p->image_url ?? $p->thumbnail ?? null,
            ]);

        return Inertia::render('WeightLoss/Upsell', [
            'state' => $state,
            'products' => $products,
        ]);
    }

    public function store(SubmitUpsellRequest $request)
    {
        $this->flow->storeUpsell($request, $request->input('products', []));
        $this->flow->advance($request, WeightLossFlowService::STEP_UPSELL);

        return redirect()->route('weight-loss.order-review.show');
    }
}
