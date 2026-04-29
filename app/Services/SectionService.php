<?php

namespace App\Services;

use App\Models\Section;

/**
 * Handles all business logic related to academic sections.
 *
 * This service class is responsible for creating, updating, and deleting sections.
 */
class SectionService
{
    /**
     * Creates a new section with the given payload.
     *
     * @param array $payload The validated data for section creation.
     * @return \App\Models\Section The newly created section instance.
     */
    public function createSection(array $payload): Section
    {
        return Section::create([
            'name' => $payload['name'],
            'description' => $payload['description'] ?? null,
        ]);
    }

    /**
     * Updates an existing section with the given payload.
     *
     * @param \App\Models\Section $section The section instance to update.
     * @param array $payload The validated data for the update.
     * @return \App\Models\Section The updated section instance.
     */
    public function updateSection(Section $section, array $payload): Section
    {
        $section->fill([
            'description' => $payload['description'],
        ])->save();

        return $section;
    }

    /**
     * Deletes a given section from the database.
     *
     * @param \App\Models\Section $section The section instance to delete.
     * @return bool True on successful deletion, false otherwise.
     */
    public function destroySection(Section $section): bool
    {
        return $section->delete();
    }
}