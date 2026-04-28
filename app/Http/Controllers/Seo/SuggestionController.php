<?php
namespace App\Http\Controllers\Seo;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Seo\Seo404Suggestion;
use Illuminate\Support\Facades\Auth;

class SuggestionController extends Controller
{
    public function index()
    {
        $suggestions = Seo404Suggestion::latest()->paginate(20);
        return view('seo.logs.index', compact('suggestions'));
    }

    public function update(Request $request, Seo404Suggestion $suggestion)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,resolved,ignored',
        ]);

        $updateData = $validated;

        // If marking as resolved, add resolved details
        if ($validated['status'] === 'resolved') {
            $updateData['resolved_by'] = Auth::guard('seo')->id();
            $updateData['resolved_at'] = now();
        }

        $suggestion->update($updateData);

        return redirect()->route('seo.suggestions.index')->with('success', '404 suggestion status updated successfully.');
    }
public function destroy(Seo404Suggestion $suggestion)
{
    $suggestion->delete();

    return response()->json([
        'success' => true,
        'message' => '404 suggestion deleted successfully.'
    ]);
}
}
