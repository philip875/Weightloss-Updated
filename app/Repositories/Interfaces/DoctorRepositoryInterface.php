<?php
namespace App\Repositories\Interfaces;

interface DoctorRepositoryInterface
{
    /**
     * Get all doctors.
     */
    public function getAllDoctors(array $filters = []);

    /**
     * Get a doctor by ID.
     */
    public function getDoctorById($id);

    /**
     * Create a new doctor.
     */
    public function createDoctor(array $doctorData);

    /**
     * Update an existing doctor.
     */
    public function updateDoctor($id, array $newDetails);

    /**
     * Delete a doctor.
     */
    public function deleteDoctor($id);

    /**
     * Activate or deactivate a doctor.
     */
    public function toggleDoctorStatus($id, bool $status);

    /**
     * Get active doctors.
     */
    public function getActiveDoctors();
}
