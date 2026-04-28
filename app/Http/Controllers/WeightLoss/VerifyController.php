<?php

namespace App\Http\Controllers\WeightLoss;

use App\Http\Controllers\Controller;
use App\Http\Requests\WeightLoss\SubmitVerifyRequest;
use App\Services\SeoService;
use App\Services\WeightLossFlowService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class VerifyController extends Controller
{
    public function __construct(
        protected WeightLossFlowService $flow,
        protected SeoService $seo,
    ) {}

    public function show(Request $request): Response
    {
        $state = $this->flow->state($request);
        if (empty($state['video']['confirmed'] ?? null)) {
            return Inertia::location(route('weight-loss.video-verification.show'));
        }

        $this->seo->set([
            'title' => 'Identity Verification (Yoti)',
            'robots' => 'noindex, nofollow',
        ]);

        return Inertia::render('WeightLoss/Verify', [
            'state' => $state,
        ]);
    }

    public function store(SubmitVerifyRequest $request)
    {
        $this->flow->save($request, [
            'id_verified' => true,
            'yoti_reference' => $request->input('yoti_reference'),
        ]);

        $this->flow->advance($request, WeightLossFlowService::STEP_VERIFY);

        return redirect()->route('weight-loss.upsell.show');
    }
}
