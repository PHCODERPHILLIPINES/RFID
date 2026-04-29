<?php

namespace App\Http\Controllers;

use App\Models\RFIDCard;
use App\Services\RFIDCardService;
use App\Services\LoggerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

/**
 * Handles all CRUD (Create, Read, Update, Delete) operations for RFID cards.
 *
 * This controller manages the creation, modification, and deletion of RFID cards,
 * ensuring all actions are properly authorized and logged.
 */
class RFIDCardController extends Controller
{
    /**
     * @var RFIDCardService The service for managing RFIDCard-related business logic.
     */
    protected RFIDCardService $rfidCardService;

    /**
     * @var LoggerService The service for logging system events.
     */
    protected LoggerService $loggerService;

    /**
     * Create a new controller instance and inject services via dependency injection.
     *
     * @param  RFIDCardService  $rfidCardService
     * @param  LoggerService  $loggerService
     * @return void
     */
    public function __construct(
        RFIDCardService $rfidCardService,
        LoggerService $loggerService
    ) {
        $this->rfidCardService = $rfidCardService;
        $this->loggerService = $loggerService;
    }
    /**
     * Store a newly created RFID card in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('manage-rfid-cards');

        $validatedData = $request->validate([
            'code' => ['required', 'string', 'min:10', 'max:10', 'unique:rfid_cards,code'],
        ]);

        $newRFIDCard = $this->rfidCardService->createRFIDCard($validatedData);

        $this->loggerService->log('create_rfid_card', null, $newRFIDCard->toArray());

        return redirect()
            ->route('catalogs.tab', 'rfidcards')
            ->with('success', 'RFID Card created successfully.');
    }

    /**
     * Update the specified RFID card in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\RFIDCard  $rfidCard
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, RFIDCard $rfidCard): RedirectResponse
    {
        Gate::authorize('manage-rfid-cards');

        $oldRFIDCardData = $rfidCard->toArray();

        $validatedData = $request->validate([
            'is_active' => ['required', 'boolean'],
        ]);

        $updatedRFIDCard = $this->rfidCardService->updateRFIDCard($rfidCard, $validatedData);

        $this->loggerService->log('update_rfid_card', $oldRFIDCardData, $updatedRFIDCard->fresh()->toArray());

        return redirect()
            ->route('catalogs.tab', 'rfidcards')
            ->with('success', 'RFID Card updated successfully.');
    }

    /**
     * Remove the specified RFID card from storage.
     *
     * @param  \App\Models\RFIDCard  $rfidCard
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(RFIDCard $rfidCard): RedirectResponse
    {
        Gate::authorize('manage-rfid-cards');

        $oldRFIDCardData = $rfidCard->toArray();

        $this->rfidCardService->destroyRFIDCard($rfidCard);

        $this->loggerService->log('delete_rfid_card', $oldRFIDCardData, null);

        return redirect()
            ->route('catalogs.tab', 'rfidcards')
            ->with('success', 'RFID Card deleted successfully.');
    }
}