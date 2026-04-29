<?php

namespace App\Services;

use App\Models\GradeSection;

/**
 * Handles all business logic related to academic gradeSections.
 *
 * This service class is responsible for creating, updating, and deleting gradeSections.
 */
class GradeSectionService
{
    /**
     * Creates a new gradeSection with the given payload.
     *
     * @param array $payload The validated data for gradeSection creation.
     * @return \App\Models\GradeSection The newly created gradeSection instance.
     */
    public function createGradeSection(array $payload): GradeSection
    {
        return GradeSection::create([
            'grade_id' => $payload['grade_id'],
            'section_id' => $payload['section_id'],
            'description' => $payload['description'] ?? null,
        ]);
    }

    /**
     * Updates an existing gradeSection with the given payload.
     *
     * @param \App\Models\GradeSection $gradeSection The gradeSection instance to update.
     * @param array $payload The validated data for the update.
     * @return \App\Models\GradeSection The updated gradeSection instance.
     */
    public function updateGradeSection(GradeSection $gradeSection, array $payload): GradeSection
    {
        $gradeSection->fill([
            'description' => $payload['description'] ?? null,
        ])->save();

        return $gradeSection;
    }

    /**
     * Deletes a given gradeSection from the database.
     *
     * @param \App\Models\GradeSection $gradeSection The gradeSection instance to delete.
     * @return bool True on successful deletion, false otherwise.
     */
    public function destroyGradeSection(GradeSection $gradeSection): bool
    {
        return $gradeSection->delete();
    }
}