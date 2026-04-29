<?php

namespace App\Services;

use App\Models\RFIDCard;

/**
 * Handles all business logic related to RFID cards.
 *
 * This service manages the creation, modification, and deletion of RFID card records.
 */
class RFIDCardService
{
    /**
     * Creates a new RFID card with the given payload.
     *
     * @param array $payload The validated data for creating an RFID card.
     * @return \App\Models\RFIDCard The newly created RFID card instance.
     */
    public function createRFIDCard(array $payload): RFIDCard
    {
        return RFIDCard::create([
            'code' => $payload['code'],
            'is_active' => false,
        ]);
    }

    /**
     * Updates an existing RFID card with the given payload.
     *
     * @param \App\Models\RFIDCard $rfidCard The RFID card instance to update.
     * @param array $payload The validated data for the update.
     * @return \App\Models\RFIDCard The updated RFID card instance.
     */
    public function updateRFIDCard(RFIDCard $rfidCard, array $payload): RFIDCard
    {
        $rfidCard->fill([
            'is_active' => $payload['is_active'],
        ])->save();

        return $rfidCard;
    }

    /**
     * Deletes a given RFID card from the database.
     *
     * @param \App\Models\RFIDCard $rfidCard The RFID card instance to delete.
     * @return bool True on successful deletion, false otherwise.
     */
    public function destroyRFIDCard(RFIDCard $rfidCard): bool
    {
        return $rfidCard->delete();
    }
}