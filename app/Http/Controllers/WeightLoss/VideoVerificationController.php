<?php

namespace App\Http\Controllers\WeightLoss;

use App\Http\Controllers\Controller;
use App\Http\Requests\WeightLoss\SubmitVideoVerificationRequest;
use App\Services\SeoService;
use App\Services\WeightLossFlowService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class VideoVerificationController extends Controller
{
    public function __construct(
        protected WeightLossFlowService $flow,
        protected SeoService $seo,
    ) {}

    public function show(Request $request): Response
    {
        // Gate — must have completed questionnaire first.
        $state = $this->flow->state($request);
        if (empty($state['answers'])) {
            return Inertia::location(route('weight-loss.questionnaire.show'));
        }

        $this->seo->set([
            'title' => 'Video Verification',
            'robots' => 'noindex, nofollow',
        ]);

        return Inertia::render('WeightLoss/VideoVerification', [
            'state' => $state,
        ]);
    }

    public function store(SubmitVideoVerificationRequest $request)
    {
        $this->flow->save($request, [
            'video' => [
                'confirmed' => true,
                'acknowledged_at' => now()->toIso8601String(),
            ],
        ]);

        $this->flow->advance($request, WeightLossFlowService::STEP_VIDEO);

        return redirect()->route('weight-loss.verify.show');
    }
}
