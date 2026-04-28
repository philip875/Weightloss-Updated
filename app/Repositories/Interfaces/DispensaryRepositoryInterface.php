<?php
namespace App\Repositories\Interfaces;

interface DispensaryRepositoryInterface
{
    /**
     * Get all dispensaries.
     */
    public function getAllDispensaries(array $filters = []);
    
    /**
     * Get a dispensary by ID.
     */
    public function getDispensaryById($id);
    
    /**
     * Create a new dispensary.
     */
    public function createDispensary(array $dispensaryData);
    
    /**
     * Update an existing dispensary.
     */
    public function updateDispensary($id, array $newDetails);
    
    /**
     * Delete a dispensary.
     */
    public function deleteDispensary($id);
    
    /**
     * Activate or deactivate a dispensary.
     */
    public function toggleDispensaryStatus($id, bool $status);
    
    /**
     * Get active dispensaries.
     */
    public function getActiveDispensaries();
}