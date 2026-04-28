<?php
namespace App\Repositories;
use App\Models\Dispensary;
use App\Models\File;
use App\Repositories\Interfaces\DispensaryRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
class DispensaryRepository implements DispensaryRepositoryInterface
{
    /**
     * The Dispensary model instance.
     */
    protected $dispensary;
    
    /**
     * Create a new repository instance.
     */
    public function __construct(Dispensary $dispensary)
    {
        $this->dispensary = $dispensary;
    }
    public function getAllDispensaries(array $filters = [])
    {
        $query = $this->dispensary->newQuery();
        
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
        
        // Order by
        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortDirection = $filters['sort_direction'] ?? 'desc';
        $query->orderBy($sortBy, $sortDirection);
        
        // With relationship
        $query->with('profilePhoto');
        
        // Pagination
        $perPage = $filters['per_page'] ?? 15;
        
        return $query->paginate($perPage);
    }
    
    /**
     * Get a dispensary by ID.
     */
    public function getDispensaryById($id)
    {
        return $this->dispensary->with(['profilePhoto', 'files'])->findOrFail($id);
    }
    
    /**
     * Create a new dispensary.
     */
    public function createDispensary(array $dispensaryData)
    { 
        return DB::transaction(function () use ($dispensaryData) {
             $profilePhoto = null;
            if (isset($dispensaryData['profile_photo'])) {
                $profilePhoto = $dispensaryData['profile_photo'];
                unset($dispensaryData['profile_photo']); // Remove it from the data array
            }
            
            // Handle password
            if (isset($dispensaryData['password'])) {
                $dispensaryData['password'] = Hash::make($dispensaryData['password']);
            }
            
            // Create the dispensary
            $dispensary = $this->dispensary->create($dispensaryData);
            
            // Handle profile photo if provided
            if ($profilePhoto) {
                $this->handleProfilePhoto($dispensary, $profilePhoto);
            }
            
            return $dispensary->fresh(['profilePhoto']);
        });
    }
    
    /**
     * Update an existing dispensary.
     */
    public function updateDispensary($id, array $newDetails)
    {
        $dispensary = $this->getDispensaryById($id);
        
        // Begin transaction
        return DB::transaction(function () use ($dispensary, $newDetails) {
            // Extract profile_photo from the data
            $profilePhoto = null;
            if (isset($newDetails['profile_photo'])) {
                $profilePhoto = $newDetails['profile_photo'];
                unset($newDetails['profile_photo']); // Remove it from the data array
            }
            
            // Handle password if provided
            if (!empty($newDetails['password'])) {
                $newDetails['password'] = Hash::make($newDetails['password']);
            } else {
                unset($newDetails['password']);
            }
            
            $dispensary->update($newDetails);
             if ($profilePhoto) {
                $this->handleProfilePhoto($dispensary, $profilePhoto);
            }
            
            return $dispensary->fresh(['profilePhoto']);
        });
    }
    
    /**
     * Delete a dispensary.
     */
    public function deleteDispensary($id)
    {
        $dispensary = $this->getDispensaryById($id);
        return DB::transaction(function () use ($dispensary) {
             if ($dispensary->profilePhoto) {
                Storage::disk('public')->delete($dispensary->profilePhoto->filepath);
                $dispensary->profilePhoto->delete();
            }
            foreach ($dispensary->files as $file) {
                Storage::disk('public')->delete($file->filepath);
                $file->delete();
            }
            return $dispensary->delete();
        });
    }
    
    
    /**
     * Activate or deactivate a dispensary.
     */
    public function toggleDispensaryStatus($id, bool $status)
    {
        $dispensary = $this->getDispensaryById($id);
        $dispensary->is_active = $status;
        $dispensary->save();
        
        return $dispensary;
    }
    
    /**
     * Get active dispensaries.
     */
    public function getActiveDispensaries()
    {
        return $this->dispensary->where('is_active', true)
            ->orderBy('name')
            ->get();
    }
    private function handleProfilePhoto(Dispensary $dispensary, $photo)
    {
         if ($photo) {
            $filename = time() . '_' . $photo->getClientOriginalName();
            $filepath = $photo->storeAs('dispensary_photos', $filename, 'public');  
            if ($dispensary->profilePhoto) {
                Storage::disk('public')->delete($dispensary->profilePhoto->filepath);
                $dispensary->profilePhoto->delete();
            }
            $dispensary->profilePhoto()->create([
                'filename' => $filename,
                'filepath' => $filepath,
                'filetype' => $photo->getClientMimeType(),
                'filesize' => $photo->getSize(),
                'is_main' => true,
            ]);
        }
    }
    
}