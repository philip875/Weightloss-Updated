<?php

namespace App\Http\Controllers\WeightLoss;

use App\Http\Controllers\Controller;
use App\Http\Requests\WeightLoss\SubmitQuestionnaireRequest;
use App\Services\SeoService;
use App\Services\WeightLossFlowService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class QuestionnaireController extends Controller
{
    public function __construct(
        protected WeightLossFlowService $flow,
        protected SeoService $seo,
    ) {}

    public function show(Request $request): Response
    {
        $sections = $this->flow->sections();
        $state = $this->flow->state($request);

        $this->seo->set([
            'title' => 'Weight Loss Consultation Questionnaire',
            'description' => 'Complete your clinical assessment for GLP-1 weight loss treatment. Prescribed by GPhC-registered UK clinicians.',
            'robots' => 'noindex, nofollow', // private patient flow
        ]);

        return Inertia::render('WeightLoss/Questionnaire', [
            'sections' => $sections,
            'state' => $state,
            'medicationOptions' => [
                ['id' => 'mounjaro', 'name' => 'Mounjaro', 'href' => '/weight-loss/mounjaro'],
                ['id' => 'wegovy', 'name' => 'Wegovy', 'href' => '/weight-loss/wegovy'],
            ],
        ]);
    }

    public function store(SubmitQuestionnaireRequest $request)
    {
        $this->flow->storeQuestionnaire($request, $request->validated());
        $this->flow->advance($request, WeightLossFlowService::STEP_QUESTIONNAIRE);

        return redirect()
            ->route('weight-loss.video-verification.show')
            ->with('success', 'Questionnaire saved — continue with video verification.');
    }
}
