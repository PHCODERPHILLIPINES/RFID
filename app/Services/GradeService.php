<?php

namespace App\Services;

use App\Models\Grade;

/**
 * Handles all business logic related to academic grades.
 *
 * This service class is responsible for creating, updating, and deleting grades.
 */
class GradeService
{
    /**
     * Creates a new grade with the given payload.
     *
     * @param array $payload The validated data for grade creation.
     * @return \App\Models\Grade The newly created grade instance.
     */
    public function createGrade(array $payload): Grade
    {
        return Grade::create([
            'name' => $payload['name'],
            'description' => $payload['description'] ?? null,
        ]);
    }

    /**
     * Updates an existing grade with the given payload.
     *
     * @param \App\Models\Grade $grade The grade instance to update.
     * @param array $payload The validated data for the update.
     * @return \App\Models\Grade The updated grade instance.
     */
    public function updateGrade(Grade $grade, array $payload): Grade
    {
        $grade->fill([
            'description' => $payload['description'] ?? null,
        ])->save();

        return $grade;
    }

    /**
     * Deletes a given grade from the database.
     *
     * @param \App\Models\Grade $grade The grade instance to delete.
     * @return bool True on successful deletion, false otherwise.
     */
    public function destroyGrade(Grade $grade): bool
    {
        return $grade->delete();
    }
}