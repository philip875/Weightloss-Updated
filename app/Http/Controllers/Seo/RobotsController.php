<?php
namespace App\Http\Controllers\SEO;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Seo\SeoRobot;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class RobotsController extends Controller
{
    public function index()
    {
        $robot = SeoRobot::first();

        if (!$robot) {
            $robot = SeoRobot::create([
                'content' => "User-agent: *\nDisallow:",
                'last_updated_by' => Auth::id(),
            ]);
        }

        return view('seo.robots.index', compact('robot'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'content' => 'required|string',
        ]);

        $robot = SeoRobot::first();
        $robot->update([
            'content' => $request->content,
            'last_updated_by' => Auth::id(),
            'validation_status' => 'pending', // Reset validation status
            'validation_errors' => null,
        ]);

        // Write to public/robots.txt
        File::put(public_path('robots.txt'), $request->content);
        return redirect()->route('seo.robots.index')->with('success', 'robots.txt updated successfully.');
    }


}
