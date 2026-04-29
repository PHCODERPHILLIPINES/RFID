<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use App\Services\UnitService;
use App\Services\LoggerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\RedirectResponse;

/**
 * Handles all CRUD (Create, Read, Update, Delete) operations for the Unit model.
 *
 * This controller manages the creation, modification, and deletion of academic units,
 * ensuring all actions are properly authorized and logged.
 */
class UnitController extends Controller
{
        /**
     * @var UnitService The service for managing Unit-related business logic.
     */
    protected UnitService $unitService;

    /**
     * @var LoggerService The service for logging system events.
     */
    protected LoggerService $loggerService;

    /**
     * Create a new controller instance and inject services via dependency injection.
     *
     * @param  UnitService  $unitService
     * @param  LoggerService  $loggerService
     * @return void
     */
    public function __construct(
        UnitService $unitService,
        LoggerService $loggerService
    ) {
        $this->unitService = $unitService;
        $this->loggerService = $loggerService;
    }

    /**
     * Store a newly created unit in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('manage-units');

        $validatedData = $request->validate([
            'name'        => ['required', 'string', 'max:255', 'unique:units,name'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $newUnit = $this->unitService->createUnit($validatedData);

        $this->loggerService->log('create_unit', null, $newUnit->toArray());

        return redirect()
            ->route('catalogs.tab', 'units')
            ->with('success', 'Unit created successfully.');
    }

    /**
     * Update the specified unit in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Unit  $unit
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Unit $unit): RedirectResponse
    {
        Gate::authorize('manage-units');

        $oldUnitData = $unit->toArray();

        $validatedData = $request->validate([
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $updatedUnit = $this->unitService->updateUnit($unit, $validatedData);

        $this->loggerService->log('update_unit', $oldUnitData, $updatedUnit->fresh()->toArray());

        return redirect()
            ->route('catalogs.tab', 'units')
            ->with('success', 'Unit updated successfully.');
    }

    /**
     * Remove the specified unit from storage.
     *
     * @param  \App\Models\Unit  $unit
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Unit $unit): RedirectResponse
    {
        Gate::authorize('manage-units');

        $oldUnitData = $unit->toArray();

        $this->unitService->destroyUnit($unit);

        $this->loggerService->log('delete_unit', $oldUnitData, null);

        return redirect()
            ->route('catalogs.tab', 'units')
            ->with('success', 'Unit deleted successfully.');
    }
}