<?php
namespace App\Repositories;
use App\Models\Doctor;
use App\Repositories\Interfaces\DoctorRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
class DoctorRepository implements DoctorRepositoryInterface
{
    protected $doctor;
    const PROFILE_PHOTO_PATH = 'doctors/doctor_profile';
    const SIGNATURE_PATH     = 'doctors/signatures';
    public function __construct(Doctor $doctor)
    {
        $this->doctor = $doctor;
    }
    /**
     * Get all doctors with optional filters.
     */
    public function getAllDoctors(array $filters = [])
    {
        $query = $this->doctor->newQuery();

        // Apply filters
        if (isset($filters['name'])) {
            $query->where('name', 'like', '%' . $filters['name'] . '%');
        }
        if (isset($filters['email'])) {
            $query->where('email', 'like', '%' . $filters['email'] . '%');
        }
        if (isset($filters['city'])) {
            $query->where('city', 'like', '%' . $filters['city'] . '%');
        }
        if (isset($filters['status'])) {
            $query->where('is_active', $filters['status']);
        }

        $query->orderBy($filters['sort_by'] ?? 'created_at', $filters['sort_direction'] ?? 'desc');

        return $query->paginate($filters['per_page'] ?? 15);
    }

    /**
     * Get a doctor by ID.
     */
    public function getDoctorById($id)
    {
        return $this->doctor->findOrFail($id);
    }

    /**
     * Create a new doctor.
     */
    public function createDoctor(array $doctorData)
    {
        return DB::transaction(function () use ($doctorData) {
            // Extract profile photo before creating doctor
            $profilePhoto = null;
            if (isset($doctorData['profile_photo']) && $doctorData['profile_photo']) {
                $profilePhoto = $doctorData['profile_photo'];
                unset($doctorData['profile_photo']);
            }

            // Signature image goes directly onto the doctors.signature_path
            // column — no polymorphic files row needed.
            $signature = null;
            if (isset($doctorData['signature']) && $doctorData['signature']) {
                $signature = $doctorData['signature'];
                unset($doctorData['signature']);
            }

            // Hash password if provided
            if (isset($doctorData['password'])) {
                $doctorData['password'] = Hash::make($doctorData['password']);
            }

            // Create the doctor
            $doctor = $this->doctor->create($doctorData);

            // Process profile photo if it exists
            if ($profilePhoto) {
                $this->saveProfilePhoto($doctor, $profilePhoto);
            }

            if ($signature) {
                $this->saveSignature($doctor, $signature);
            }

            return $doctor;
        });
    }

    /**
     * Update an existing doctor.
     */
    public function updateDoctor($id, array $newDetails)
    {
        $doctor = $this->getDoctorById($id);

        return DB::transaction(function () use ($doctor, $newDetails) {
            // Handle password update
            if (!empty($newDetails['password'])) {
                $newDetails['password'] = Hash::make($newDetails['password']);
            } else {
                unset($newDetails['password']);
            }

            // Handle profile photo upload if it exists
            if (isset($newDetails['profile_photo']) && $newDetails['profile_photo']) {
                $this->saveProfilePhoto($doctor, $newDetails['profile_photo'], true);
                unset($newDetails['profile_photo']);
            }

            if (isset($newDetails['signature']) && $newDetails['signature']) {
                $this->saveSignature($doctor, $newDetails['signature'], true);
                unset($newDetails['signature']);
            }

            // Update doctor details
            $doctor->update($newDetails);

            return $doctor->refresh();
        });
    }

    /**
     * Save (or replace) the prescriber's signature image on public disk.
     * Path stored on doctors.signature_path; the PDF renderer reads this
     * snapshotted at Rx issue time so updates here don't retroactively
     * change previously-issued prescriptions.
     */
    private function saveSignature(Doctor $doctor, $file, bool $isUpdate = false): void
    {
        try {
            // Remove the previous signature so storage doesn't accumulate.
            if ($isUpdate && $doctor->signature_path) {
                if (Storage::disk('public')->exists($doctor->signature_path)) {
                    Storage::disk('public')->delete($doctor->signature_path);
                }
            }

            $fileName = time() . '_' . $doctor->id . '.' . $file->getClientOriginalExtension();
            $stored = $file->storeAs(self::SIGNATURE_PATH, $fileName, 'public');

            if (!$stored) {
                Log::error('Failed to store doctor signature', ['doctor_id' => $doctor->id]);
                return;
            }

            $doctor->forceFill(['signature_path' => $stored])->save();
        } catch (\Throwable $e) {
            Log::error('Doctor signature upload failed', [
                'doctor_id' => $doctor->id,
                'error'     => $e->getMessage(),
            ]);
        }
    }

    /**
     * Helper method to save profile photo
     */
    private function saveProfilePhoto(Doctor $doctor, $photoFile, bool $isUpdate = false)
    {
        try {
            $originalFilename = $photoFile->getClientOriginalName();
            $fileName = time() . '_' . $originalFilename;
            $filePath = $photoFile->storeAs(self::PROFILE_PHOTO_PATH, $fileName, 'public');
            
            if (!$filePath) {
                Log::error('Failed to store doctor profile photo', [
                    'doctor_id' => $doctor->id,
                    'filename' => $originalFilename
                ]);
                return false;
            }
            
            $fileSize = $photoFile->getSize();
            $fileType = $photoFile->getMimeType();
            
            // Delete old file if updating
            if ($isUpdate && $doctor->profilePhoto) {
                if (Storage::disk('public')->exists($doctor->profilePhoto->filepath)) {
                    Storage::disk('public')->delete($doctor->profilePhoto->filepath);
                }
                
                // Update existing record
                return $doctor->profilePhoto->update([
                    'filename' => $originalFilename,
                    'filepath' => $filePath,
                    'size' => $fileSize,
                    'type' => $fileType,
                    'is_main' => true
                ]);
            } else {
                // Create new file record
                return $doctor->profilePhoto()->create([
                    'filename' => $originalFilename,
                    'filepath' => $filePath,
                    'size' => $fileSize,
                    'type' => $fileType,
                    'is_main' => true
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Exception while saving doctor profile photo: ' . $e->getMessage(), [
                'doctor_id' => $doctor->id,
                'exception' => $e
            ]);
            return false;
        }
    }

    /**
     * Delete a doctor.
     */
    public function deleteDoctor($id)
    {
        return DB::transaction(function () use ($id) {
            $doctor = $this->getDoctorById($id);
            
            // Delete profile photo if exists
            if ($doctor->profilePhoto) {
                if (Storage::disk('public')->exists($doctor->profilePhoto->filepath)) {
                    Storage::disk('public')->delete($doctor->profilePhoto->filepath);
                }
                $doctor->profilePhoto->delete();
            }
            
            return $doctor->delete();
        });
    }

    /**
     * Toggle a doctor's active status.
     */
    public function toggleDoctorStatus($id, bool $status)
    {
        $doctor = $this->getDoctorById($id);
        $doctor->is_active = $status;
        $doctor->save();
        return $doctor;
    }

    /**
     * Get active doctors.
     */
    public function getActiveDoctors()
    {
        return $this->doctor->where('is_active', true)->orderBy('name')->get();
    }
}