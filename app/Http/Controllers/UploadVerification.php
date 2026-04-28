<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

class UploadVerification extends Controller
{
    public function uploadVerificationDocuments(Request $request)
    {

        try {
            $validator = Validator::make($request->all(), [
                'documents' => 'required|array|min:1|max:10', // Allow multiple documents
                'documents.*' => 'image|mimes:jpeg,png,jpg,gif,heic|max:20480',
                'document_types' => 'sometimes|array', // Optional array to specify document types
                'document_types.*' => 'string|in:id_front,id_back,selfie_photo,additional'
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
            $documentTypes = $request->input('document_types', []);

            // Default document type mapping
            $defaultTypes = ['id_front', 'id_back', 'selfie_photo'];
            
            foreach ($request->file('documents') as $index => $document) {
                // Determine document type
                $documentType = $documentTypes[$index] ?? ($defaultTypes[$index] ?? 'additional');
                
                // Generate unique filename
                $filename = 'verification_' . $user->id . '_' . $documentType . '_' . time() . '_' . uniqid() . '.' . $document->getClientOriginalExtension();
                
                // Store the document
                $path = $document->storeAs('user_verification', $filename, 'public');
                
                // Get file size
                $filesize = $document->getSize();
                
                // Create meta data
                $metaData = [
                    'document_type' => $documentType,
                    'original_name' => $document->getClientOriginalName(),
                    'upload_date' => now()->toDateTimeString(),
                    'order' => $index + 1
                ];

                // Determine if this should be the main file for this document type
                $existingFiles = $user->getFilesByType('verification')
                    ->where('meta_data->document_type', $documentType);
                $isMain = $existingFiles->isEmpty();

                // Add file using the trait method
                $file = $user->addFile(
                    $filename,
                    $path,
                    'verification',
                    $filesize,
                    $isMain,
                    $metaData
                );

                $uploadedFiles[] = [
                    'id' => $file->id,
                    'type' => $documentType,
                    'url' => $file->url,
                    'filename' => $filename,
                    'size' => $file->getReadableSize(),
                    'is_main' => $isMain
                ];

                // Update legacy columns for backward compatibility (optional)
                if (in_array($documentType, ['id_front', 'id_back', 'selfie_photo']) && $isMain) {
                    $user->{$documentType} = 'storage/' . $path;
                }

                Log::info("Verification document uploaded: {$documentType} -> storage/{$path}");
            }

            // Save user updates if legacy columns were updated
            $user->save();

            Session::put('consultation_step', 'bmi');

            return response()->json([
                'success' => true,
                'message' => 'Documents uploaded successfully',
                'next_step' => 'bmi',
                'uploaded_files' => $uploadedFiles,
                'total_files' => count($uploadedFiles)
            ]);

        } catch (\Exception $e) {
            Log::error('Document upload error: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to upload documents: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get all verification documents for the current user
     */
    public function getVerificationDocuments()
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'User must be logged in'
            ], 401);
        }

        $user = Auth::user();
        $verificationFiles = $user->getVerificationFiles();

        $groupedFiles = [];
        foreach ($verificationFiles as $file) {
            $documentType = $file->meta_data['document_type'] ?? 'unknown';
            
            if (!isset($groupedFiles[$documentType])) {
                $groupedFiles[$documentType] = [];
            }
            
            $groupedFiles[$documentType][] = [
                'id' => $file->id,
                'url' => $file->url,
                'filename' => $file->filename,
                'size' => $file->getReadableSize(),
                'is_main' => $file->is_main,
                'upload_date' => $file->created_at->format('Y-m-d H:i:s')
            ];
        }

        return response()->json([
            'success' => true,
            'verification_documents' => $groupedFiles,
            'total_files' => $verificationFiles->count()
        ]);
    }

    /**
     * Delete a specific verification document
     */
    public function deleteVerificationDocument($fileId)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'User must be logged in'
            ], 401);
        }

        $user = Auth::user();
        $file = $user->files()->where('id', $fileId)->where('filetype', 'verification')->first();

        if (!$file) {
            return response()->json([
                'success' => false,
                'message' => 'File not found'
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
                'message' => 'Document deleted successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Document deletion error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete document: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Set a document as main for its type
     */
    public function setMainDocument(Request $request, $fileId)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'User must be logged in'
            ], 401);
        }

        $user = Auth::user();
        $file = $user->files()->where('id', $fileId)->where('filetype', 'verification')->first();

        if (!$file) {
            return response()->json([
                'success' => false,
                'message' => 'File not found'
            ], 404);
        }

        $documentType = $file->meta_data['document_type'] ?? 'unknown';
        $user->setMainFile($fileId, 'verification');

        // Update legacy column if applicable
        if (in_array($documentType, ['id_front', 'id_back', 'selfie_photo'])) {
            $user->{$documentType} = 'storage/' . $file->filepath;
            $user->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Main document updated successfully'
        ]);
    }
}