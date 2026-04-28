<?php

namespace App\Http\Controllers\Consultation;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class BodyPhotoController extends Controller
{
    public function bodyPhotos()
    {
        return view('consultation.body-profile', ['currentStep' => 5]);
    }

    public function uploadBodyPhotos(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'documents' => 'required|array|min:1|max:10', // Allow up to 10 body photos
                'documents.*' => 'image|mimes:jpeg,png,jpg,gif,heic|max:20480',
                'photo_types' => 'sometimes|array', // Optional array to specify photo types
                'photo_types.*' => 'string|in:side_body,front_body,scale_weight,back_body,progress,additional'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first()
                ], 422);
            }

            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'User must be logged in'
                ], 401);
            }

            $user = Auth::user();
            $uploadedFiles = [];
            $photoTypes = $request->input('photo_types', []);

            // Default photo type mapping
            $defaultTypes = ['side_body', 'front_body', 'scale_weight'];

            foreach ($request->file('documents') as $index => $photo) {
                // Determine photo type
                $photoType = $photoTypes[$index] ?? ($defaultTypes[$index] ?? 'additional');

                // Generate unique filename
                $filename = 'body_photo_' . $user->id . '_' . $photoType . '_' . time() . '_' . uniqid() . '.' . $photo->getClientOriginalExtension();

                // Store the photo
                $path = $photo->storeAs('user_body_photos', $filename, 'public');

                // Get file size
                $filesize = $photo->getSize();

                // Create meta data
                $metaData = [
                    'photo_type' => $photoType,
                    'original_name' => $photo->getClientOriginalName(),
                    'upload_date' => now()->toDateTimeString(),
                    'order' => $index + 1,
                    'body_measurement_session' => $request->input('session_id', 'session_' . time())
                ];

                // Determine if this should be the main file for this photo type
                $existingFiles = $user->getFilesByType('body_photo')
                    ->where('meta_data->photo_type', $photoType);
                $isMain = $existingFiles->isEmpty();

                // Add file using the trait method
                $file = $user->addFile(
                    $filename,
                    $path,
                    'body_photo',
                    $filesize,
                    $isMain,
                    $metaData
                );

                $uploadedFiles[] = [
                    'id' => $file->id,
                    'type' => $photoType,
                    'url' => $file->url,
                    'filename' => $filename,
                    'size' => $file->getReadableSize(),
                    'is_main' => $isMain
                ];

                $legacyColumnMap = [
                    'side_body' => 'side_body_photo',
                    'front_body' => 'front_body_photo',
                    'scale_weight' => 'scale_photo'
                ];

                if (isset($legacyColumnMap[$photoType]) && $isMain) {
                    $user->{$legacyColumnMap[$photoType]} = 'storage/' . $path;
                }

                Log::info("Body photo uploaded: {$photoType} -> storage/{$path}");
            }

            // Save user updates if legacy columns were updated
            $user->consultation_step = 'bmi';
            $user->save();

            // Update session
            Session::put('consultation_step', 'bmi');

            return response()->json([
                'success' => true,
                'message' => 'Body photos uploaded successfully',
                'next_step' => 'bmi',
                'uploaded_photos' => $uploadedFiles,
                'photos_count' => count($uploadedFiles)
            ]);

        } catch (\Exception $e) {
            Log::error('Body photos upload error: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());

            return response()->json([
                'success' => false,
                'message' => 'Failed to upload body photos: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get all body photos for the current user
     */
    public function getPhotos()
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'User must be logged in'
            ], 401);
        }

        $user = Auth::user();
        $bodyPhotos = $user->getBodyPhotos();

        $groupedPhotos = [];
        $allPhotos = [];

        foreach ($bodyPhotos as $photo) {
            $photoType = $photo->meta_data['photo_type'] ?? 'unknown';

            $photoData = [
                'id' => $photo->id,
                'url' => $photo->url,
                'filename' => $photo->filename,
                'size' => $photo->getReadableSize(),
                'is_main' => $photo->is_main,
                'upload_date' => $photo->created_at->format('Y-m-d H:i:s'),
                'type' => $photoType
            ];

            // Group by type
            if (!isset($groupedPhotos[$photoType])) {
                $groupedPhotos[$photoType] = [];
            }
            $groupedPhotos[$photoType][] = $photoData;

            // All photos array
            $allPhotos[] = $photoData;
        }

        // Get main photos for each type
        $mainPhotos = [];
        foreach ($groupedPhotos as $type => $photos) {
            $mainPhoto = collect($photos)->firstWhere('is_main', true);
            if ($mainPhoto) {
                $mainPhotos[$type] = $mainPhoto;
            }
        }

        return response()->json([
            'success' => true,
            'body_photos_grouped' => $groupedPhotos,
            'body_photos_all' => $allPhotos,
            'main_photos' => $mainPhotos,
            'total_photos' => $bodyPhotos->count(),
            'has_required_photos' => isset($mainPhotos['side_body']) && isset($mainPhotos['front_body']) && isset($mainPhotos['scale_weight'])
        ]);
    }

    /**
     * Get photos by session
     */
    public function getPhotosBySession(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'User must be logged in'
            ], 401);
        }

        $sessionId = $request->input('session_id');
        if (!$sessionId) {
            return response()->json([
                'success' => false,
                'message' => 'Session ID is required'
            ], 400);
        }

        $user = Auth::user();
        $bodyPhotos = $user->getBodyPhotos()
            ->where('meta_data->body_measurement_session', $sessionId);

        $photos = [];
        foreach ($bodyPhotos as $photo) {
            $photos[] = [
                'id' => $photo->id,
                'url' => $photo->url,
                'filename' => $photo->filename,
                'type' => $photo->meta_data['photo_type'] ?? 'unknown',
                'upload_date' => $photo->created_at->format('Y-m-d H:i:s')
            ];
        }

        return response()->json([
            'success' => true,
            'session_photos' => $photos,
            'session_id' => $sessionId,
            'photos_count' => count($photos)
        ]);
    }

    /**
     * Delete a specific body photo
     */
    public function deleteBodyPhoto($fileId)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'User must be logged in'
            ], 401);
        }

        $user = Auth::user();
        $file = $user->files()->where('id', $fileId)->where('filetype', 'body_photo')->first();

        if (!$file) {
            return response()->json([
                'success' => false,
                'message' => 'Photo not found'
            ], 404);
        }

        try {
            // Delete physical file
            $fullPath = storage_path('app/public/' . $file->filepath);
            if (file_exists($fullPath)) {
                unlink($fullPath);
            }

            // Delete database record
            $file->delete();

            return response()->json([
                'success' => true,
                'message' => 'Photo deleted successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Photo deletion error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to delete photo: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Set a photo as main for its type
     */
    public function setMainPhoto(Request $request, $fileId)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'User must be logged in'
            ], 401);
        }

        $user = Auth::user();
        $file = $user->files()->where('id', $fileId)->where('filetype', 'body_photo')->first();

        if (!$file) {
            return response()->json([
                'success' => false,
                'message' => 'Photo not found'
            ], 404);
        }

        $photoType = $file->meta_data['photo_type'] ?? 'unknown';

        // Remove main flag from other photos of the same type
        $user->files()
            ->where('filetype', 'body_photo')
            ->whereJsonContains('meta_data->photo_type', $photoType)
            ->update(['is_main' => false]);

        // Set this photo as main
        $file->update(['is_main' => true]);

        // Update legacy column if applicable
        $legacyColumnMap = [
            'side_body' => 'side_body_photo',
            'front_body' => 'front_body_photo',
            'scale_weight' => 'scale_photo'
        ];

        if (isset($legacyColumnMap[$photoType])) {
            $user->{$legacyColumnMap[$photoType]} = 'storage/' . $file->filepath;
            $user->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Main photo updated successfully'
        ]);
    }
}
