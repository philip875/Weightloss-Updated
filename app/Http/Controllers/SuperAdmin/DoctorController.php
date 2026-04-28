<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SuperAdmin\DoctorStoreRequest;
use App\Http\Requests\SuperAdmin\DoctorUpdateRequest;
use App\Repositories\Interfaces\DoctorRepositoryInterface;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    protected $doctorRepository;

    public function __construct(DoctorRepositoryInterface $doctorRepository)
    {
        $this->doctorRepository = $doctorRepository;
    }

    /**
     * Display a listing of doctors.
     */
    public function index(Request $request)
    {
        $filters = [
            'name' => $request->get('name'),
            'email' => $request->get('email'),
            'city' => $request->get('city'),
            'status' => $request->has('status') ? $request->get('status') : null,
            'sort_by' => $request->get('sort_by', 'created_at'),
            'sort_direction' => $request->get('sort_direction', 'desc'),
            'per_page' => $request->get('per_page', 15),
        ];

        $doctors = $this->doctorRepository->getAllDoctors($filters);

        return view('superadmin.doctors.index', compact('doctors', 'filters'));
    }

    /**
     * Show the form for creating a new doctor.
     */
    public function create()
    {
        return view('superadmin.doctors.create');
    }

    /**
     * Store a newly created doctor in storage.
     */
    public function store(DoctorStoreRequest $request)
    {
        $doctorData = $request->validated();
        $this->doctorRepository->createDoctor($doctorData);

        return redirect()->route('super-admin.prescriber.index')
            ->with('success', 'Prescriber created successfully.');
    }

    /**
     * Display the specified doctor.
     */
    public function show($id)
    {
        $doctor = $this->doctorRepository->getDoctorById($id);

        return view('superadmin.doctors.show', compact('doctor'));
    }

    /**
     * Show the form for editing the specified doctor.
     */
    public function edit($id)
    {
        $doctor = $this->doctorRepository->getDoctorById($id);

        return view('superadmin.doctors.edit', compact('doctor'));
    }

    /**
     * Update the specified doctor in storage.
     */
    public function update(DoctorUpdateRequest $request, $id)
    {
        $doctorData = $request->validated();
        $this->doctorRepository->updateDoctor($id, $doctorData);

        return redirect()->route('super-admin.prescriber.index')
            ->with('success', 'Prescriber updated successfully.');
    }

    /**
     * Remove the specified doctor from storage.
     */
    public function destroy($id)
    {
        $this->doctorRepository->deleteDoctor($id);

        return redirect()->route('super-admin.prescriber.index')
            ->with('success', 'Prescriber deleted successfully.');
    }

    /**
     * Toggle the status of the specified doctor.
     */
    public function toggleStatus($id)
    {
        $doctor = $this->doctorRepository->getDoctorById($id);
        $this->doctorRepository->toggleDoctorStatus($id, !$doctor->is_active);

        $status = $doctor->is_active ? 'deactivated' : 'activated';

        return redirect()->route('super-admin.prescriber.index')
            ->with('success', "Prescriber {$status} successfully.");
    }
}
