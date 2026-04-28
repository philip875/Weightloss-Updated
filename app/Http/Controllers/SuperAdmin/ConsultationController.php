<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SuperAdmin\ConsultationRequest;
use App\Models\ConsultationQuestion;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   // Controller method:
   public function index()
   {
       $questions = ConsultationQuestion::orderBy('created_at', 'asc')->get();
        return view('superadmin.question.index', compact('questions'));
   }
   
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('superadmin.question.create');
    }

 
public function store(ConsultationRequest $request)
{
    // dd($request->step);
    $question = ConsultationQuestion::create([
        'question' => $request->question,
        'description' => $request->description,
        'is_required' => $request->has('is_required'),
        'type' => $request->type,
        'step' => $request->step, 
        'is_active' => $request->is_active,
    ]);
    // Create options if needed
    if (in_array($request->type, ['select', 'radio', 'checkbox']) && $request->has('options')) {
        foreach ($request->options as $optionText) {
            if (!empty($optionText)) {
                $question->options()->create([
                    'option_text' => $optionText
                ]);
            }
        }
    }

    return redirect()->route('super-admin.consultations.index')
        ->with('success', 'Question created successfully.');
}


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ConsultationQuestion $consultation)
    {
        // Load the question options
        $consultation->load('options');
        return view('superadmin.question.edit', compact('consultation'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ConsultationRequest $request, ConsultationQuestion $consultation)
    {
        $consultation->update([
            'question' => $request->question,
            'description' => $request->description,
            'is_required' => $request->has('is_required'),
            'type' => $request->type,
            'step' => $request->step, 
            'is_active' => $request->is_active,
        ]);
   
        if (in_array($request->type, ['select', 'radio', 'checkbox']) && $request->has('options')) {
            $consultation->options()->delete();
            foreach ($request->options as $optionText) {
                if (!empty($optionText)) {
                    $consultation->options()->create([
                        'option_text' => $optionText
                    ]);
                }
            }
        }
        return redirect()->route('super-admin.consultations.index')
            ->with('success', 'Question updated successfully.');
    }
    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ConsultationQuestion $consultation)
    {
        $consultation->delete();
        return redirect()->route('super-admin.consultations.index')
            ->with('success', 'Question deleted successfully.');
    }
    /**
 * Update the status of the specified resource.
 */
public function updateStatus(Request $request, ConsultationQuestion $consultation)
{
    $validated = $request->validate([
        'is_active' => 'required|boolean',
    ]);

    $consultation->update([
        'is_active' => $validated['is_active']
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Status updated successfully'
    ]);
}
}