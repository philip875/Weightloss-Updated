<?php

namespace App\Traits;

use App\Models\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

trait HasFiles
{
    /**
     * Get all files for this model.
     */
    public function files()
    {
        return $this->morphMany(File::class, 'fileable');
    }

    /**
     * Get files by type.
     */
    public function getFilesByType($type)
    {
        return $this->files()->where('filetype', $type)->get();
    }

    /**
     * Get verification documents (ID, selfie, etc.)
     */
    public function getVerificationFiles()
    {
        return $this->files()->where('filetype', 'verification')->get();
    }

    /**
     * Get body photos
     */
    public function getBodyPhotos()
    {
        return $this->files()->where('filetype', 'body_photo')->get();
    }

    /**
     * Get body photos by consultation type
     */
    public function getBodyPhotosByConsultationType($consultationType)
    {
        return $this->files()
            ->where('filetype', 'body_photo')
            ->whereJsonContains('meta_data->consultation_type', $consultationType)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get body photos by order
     */
    public function getBodyPhotosByOrder($orderId)
    {
        return $this->files()
            ->where('filetype', 'body_photo')
            ->whereJsonContains('meta_data->order_id', $orderId)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get all consultation photos (for before/after comparison)
     */
    public function getAllConsultationPhotos()
    {
        return $this->files()
            ->where('filetype', 'body_photo')
            ->whereNotNull('meta_data->consultation_type')
            ->orderBy('meta_data->consultation_date', 'desc')
            ->get();
    }

    /**
     * Get verification files by consultation type
     */
    public function getVerificationFilesByConsultationType($consultationType)
    {
        return $this->files()
            ->where('filetype', 'verification')
            ->whereJsonContains('meta_data->consultation_type', $consultationType)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Add a file to this model
     */
    public function addFile($filename, $filepath, $filetype, $filesize, $isMain = false, $metaData = [])
    {
        // Validate required parameters
        if (empty($filename)) {
            throw new \InvalidArgumentException('Filename cannot be empty');
        }

        if (empty($filepath)) {
            throw new \InvalidArgumentException('Filepath cannot be empty');
        }

        if (empty($filetype)) {
            throw new \InvalidArgumentException('Filetype cannot be empty');
        }

        // Ensure filesize is a valid number
        $filesize = is_numeric($filesize) ? (int)$filesize : 0;

        // Log the file creation for debugging
        Log::info('Creating file record', [
            'filename' => $filename,
            'filepath' => $filepath,
            'filetype' => $filetype,
            'filesize' => $filesize,
            'is_main' => $isMain,
            'model_type' => get_class($this),
            'model_id' => $this->id
        ]);

        try {
            return $this->files()->create([
                'filename' => $filename,
                'filepath' => $filepath,
                'filetype' => $filetype,
                'filesize' => $filesize,
                'is_main' => $isMain,
                'meta_data' => $metaData,
            ]);
        } catch (\Exception $e) {
            Log::error('Error creating file record', [
                'error' => $e->getMessage(),
                'filename' => $filename,
                'filepath' => $filepath,
                'filetype' => $filetype
            ]);
            throw $e;
        }
    }

    /**
     * Get main file by type
     */
    public function getMainFile($type)
    {
        return $this->files()
            ->where('filetype', $type)
            ->where('is_main', true)
            ->first();
    }

    /**
     * Set a file as main for a specific type
     */
    public function setMainFile($fileId, $type)
    {
        // Start a database transaction to ensure consistency
        return \DB::transaction(function () use ($fileId, $type) {
            // Remove main flag from other files of this type
            $this->files()
                ->where('filetype', $type)
                ->update(['is_main' => false]);

            // Set the specified file as main
            return $this->files()
                ->where('id', $fileId)
                ->where('filetype', $type)
                ->update(['is_main' => true]);
        });
    }

    /**
     * Set main file by document/photo type for verification and body photos
     */
    public function setMainFileBySubType($fileId, $filetype, $subtype)
    {
        return \DB::transaction(function () use ($fileId, $filetype, $subtype) {
            // Determine the JSON path based on filetype
            $jsonPath = '';
            if ($filetype === 'verification') {
                $jsonPath = 'meta_data->document_type';
            } elseif ($filetype === 'body_photo') {
                $jsonPath = 'meta_data->photo_type';
            } else {
                throw new \InvalidArgumentException('Invalid filetype for subtype operation');
            }

            // Remove main flag from other files of this subtype
            $this->files()
                ->where('filetype', $filetype)
                ->whereJsonContains($jsonPath, $subtype)
                ->update(['is_main' => false]);

            // Set the specified file as main
            $updated = $this->files()
                ->where('id', $fileId)
                ->where('filetype', $filetype)
                ->whereJsonContains($jsonPath, $subtype)
                ->update(['is_main' => true]);

            return $updated;
        });
    }
}
