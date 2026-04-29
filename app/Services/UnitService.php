<?php

namespace App\Services;

use App\Models\Unit;

/**
 * Handles all business logic related to academic units.
 *
 * This service class is responsible for creating, updating, and deleting units.
 */
class UnitService
{
    /**
     * Creates a new unit with the given payload.
     *
     * @param array $payload The validated data for unit creation.
     * @return \App\Models\Unit The newly created unit instance.
     */
    public function createUnit(array $payload): Unit
    {
        return Unit::create([
            'name' => $payload['name'],
            'description' => $payload['description'] ?? null,
        ]);
    }

    /**
     * Updates an existing unit with the given payload.
     *
     * @param \App\Models\Unit $unit The unit instance to update.
     * @param array $payload The validated data for the update.
     * @return \App\Models\Unit The updated unit instance.
     */
    public function updateUnit(Unit $unit, array $payload): Unit
    {
        $unit->fill([
            'description' => $payload['description'],
        ])->save();

        return $unit;
    }

    /**
     * Deletes a given unit from the database.
     *
     * @param \App\Models\Unit $unit The unit instance to delete.
     * @return bool True on successful deletion, false otherwise.
     */
    public function destroyUnit(Unit $unit): bool
    {
        return $unit->delete();
    }
}