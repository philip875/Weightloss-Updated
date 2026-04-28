<?php
namespace App\Http\Controllers\SuperAdmin;
use App\Http\Controllers\Controller;
use App\Http\Requests\SuperAdmin\DispensaryStoreRequest;
use App\Http\Requests\SuperAdmin\DispensaryUpdateRequest;
use App\Repositories\Interfaces\DispensaryRepositoryInterface;
use Illuminate\Http\Request;
class DispensaryController extends Controller
{
    /**
     * The dispensary repository instance.
     */
    protected $dispensaryRepository;

    /**
     * Create a new controller instance.
     */
    public function __construct(DispensaryRepositoryInterface $dispensaryRepository)
    {
        $this->dispensaryRepository = $dispensaryRepository;
        // $this->middleware('auth:super_admin');
    }

    /**
     * Display a listing of dispensaries.
     */
    public function index(Request $request)
    {
        // Build filters from request
        $filters = [
            'name' => $request->get('name'),
            'email' => $request->get('email'),
            'city' => $request->get('city'),
            'status' => $request->has('status') ? $request->get('status') : null,
            'sort_by' => $request->get('sort_by', 'created_at'),
            'sort_direction' => $request->get('sort_direction', 'desc'),
            'per_page' => $request->get('per_page', 15),
        ];

        // Get filtered dispensaries
        $dispensaries = $this->dispensaryRepository->getAllDispensaries($filters);
         return view('superadmin.dispensaries.index', compact('dispensaries', 'filters'));
    }

    /**
     * Show the form for creating a new dispensary.
     */
    public function create()
    {
        return view('superadmin.dispensaries.create');
    }

    /**
     * Store a newly created dispensary in storage.
     */
    public function store(DispensaryStoreRequest $request)
    {
        // Get validated data
        $dispensaryData = $request->validated();

        // Create the dispensary
        $dispensary = $this->dispensaryRepository->createDispensary($dispensaryData);

        return redirect()->route('super-admin.dispensaries.index')
            ->with('success', 'Dispensary created successfully');
    }

    /**
     * Display the specified dispensary.
     */
    public function show($id)
    {
        $dispensary = $this->dispensaryRepository->getDispensaryById($id);

        return view('superadmin.dispensaries.show', compact('dispensary'));
    }

    /**
     * Show the form for editing the specified dispensary.
     */
    public function edit($id)
    {
        $dispensary = $this->dispensaryRepository->getDispensaryById($id);

        return view('superadmin.dispensaries.edit', compact('dispensary'));
    }

    /**
     * Update the specified dispensary in storage.
     */
    public function update(DispensaryUpdateRequest $request, $id)
    {
        // Get validated data
        $dispensaryData = $request->validated();

        // Update the dispensary
        $dispensary = $this->dispensaryRepository->updateDispensary($id, $dispensaryData);

        return redirect()->route('super-admin.dispensaries.index')
            ->with('success', 'Dispensary updated successfully');
    }

    /**
     * Remove the specified dispensary from storage.
     */
    public function destroy($id)
    {
        $this->dispensaryRepository->deleteDispensary($id);
        return redirect()->route('super-admin.dispensaries.index')
            ->with('success', 'Dispensary deleted successfully');
    }

    /**
     * Toggle the status of the specified dispensary.
     */
    public function toggleStatus($id)
    {
        $dispensary = $this->dispensaryRepository->getDispensaryById($id);
        $this->dispensaryRepository->toggleDispensaryStatus($id, !$dispensary->is_active);

        $status = $dispensary->is_active ? 'deactivated' : 'activated';

        return redirect()->route('super-admin.dispensaries.index')
            ->with('success', "Dispensary {$status} successfully");
    }
}
