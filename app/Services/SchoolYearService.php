<?php

namespace App\Services;

use App\Models\SchoolYear;

/**
 * Handles all business logic related to academic school years.
 *
 * This service class is responsible for creating, updating, and deleting school years.
 */
class SchoolYearService
{
    /**
     * Creates a new school year with the given payload.
     *
     * @param array $payload The validated data for school year creation.
     * @return \App\Models\SchoolYear The newly created school year instance.
     */
    public function createSchoolYear(array $payload): SchoolYear
    {
        return SchoolYear::create([
            'name' => $payload['name'],
            'description' => $payload['description'] ?? null,
        ]);
    }

    /**
     * Updates an existing school year with the given payload.
     *
     * @param \App\Models\SchoolYear $schoolYear The school year instance to update.
     * @param array $payload The validated data for the update.
     * @return \App\Models\SchoolYear The updated school year instance.
     */
    public function updateSchoolYear(SchoolYear $schoolYear, array $payload): SchoolYear
    {
        $schoolYear->fill([
            'description' => $payload['description'],
        ])->save();

        return $schoolYear;
    }

    /**
     * Deletes a given school year from the database.
     *
     * @param \App\Models\SchoolYear $school year The school year instance to delete.
     * @return bool True on successful deletion, false otherwise.
     */
    public function destroySchoolYear(SchoolYear $schoolYear): bool
    {
        return $schoolYear->delete();
    }

    /**
     * Set Current School Year to the given payload.
     *
     * @param \App\Models\SchoolYear $school year The school year instance to set as the current.
     * @return \App\Models\SchoolYear The updated school year instance.
     */
    public function setCurrentSchoolYear(SchoolYear $schoolYear)
    {
        SchoolYear::whereNotNull('is_current')->update(['is_current' => null]);
        $schoolYear->fill([
            'is_current' => true,
        ])->save();

        return $schoolYear;
    }
}