<?php

namespace App\Http\Controllers;

use App\Models\SchoolYear;
use App\Services\SchoolYearService;
use App\Services\LoggerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\RedirectResponse;

/**
 * Handles all CRUD operations for the SchoolYear model.
 * * This controller ensures that all schoolYear-related actions are managed
 * with appropriate permissions and system logs.
 */
class SchoolYearController extends Controller
{
    /**
     * @var SchoolYearService The service for managing SchoolYear-related business logic.
     */
    protected SchoolYearService $schoolYearService;

    /**
     * @var LoggerService The service for logging system events.
     */
    protected LoggerService $loggerService;

    /**
     * Create a new controller instance and inject services via dependency injection.
     *
     * @param  SchoolYearService  $schoolYearService
     * @param  LoggerService  $loggerService
     * @return void
     */
    public function __construct(
        SchoolYearService $schoolYearService,
        LoggerService $loggerService
    ) {
        $this->schoolYearService = $schoolYearService;
        $this->loggerService = $loggerService;
    }
    
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('manage-school-years');

        $validatedData = $request->validate([
            'name'        => ['required', 'string', 'max:255', 'unique:schoolYears,name'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $newSchoolYear = $this->schoolYearService->createSchoolYear($validatedData);

        $this->loggerService->log('create_school_year', null, $newSchoolYear->toArray());

        return redirect()
            ->route('catalogs.tab', 'schoolYears')
            ->with('success', 'School Year created successfully.');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\SchoolYear  $schoolYear
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, SchoolYear $schoolYear): RedirectResponse
    {
        Gate::authorize('manage-school-years');

        $oldSchoolYearData = $schoolYear->toArray();

        $validatedData = $request->validate([
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $updatedSchoolYear = $this->schoolYearService->updateSchoolYear($schoolYear, $validatedData);

        $this->loggerService->log('update_school_year', $oldSchoolYearData, $updatedSchoolYear->fresh()->toArray());

        return redirect()
            ->route('catalogs.tab', 'schoolYears')
            ->with('success', 'School Year updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\SchoolYear  $schoolYear
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(SchoolYear $schoolYear): RedirectResponse
    {
        Gate::authorize('destroy-school-years');

        $oldSchoolYearData = $schoolYear->toArray();

        $this->schoolYearService->destroySchoolYear($schoolYear);

        $this->loggerService->log('delete_school_year', $oldSchoolYearData, null);

        return redirect()
            ->route('catalogs.tab', 'schoolYears')
            ->with('success', 'School Year deleted successfully.');
    }

    /**
     * Set Current School Year
     *
     * @param  \App\Models\SchoolYear  $schoolYear
     * @return \Illuminate\Http\RedirectResponse
     */
    public function setCurrentSchoolYear(SchoolYear $schoolYear) : RedirectResponse
    {
        Gate::authorize('set-current-school-year');
        $oldCurrent = SchoolYear::whereNotNull('is_current')->first();
        $oldCurrent = $oldCurrent ? $oldCurrent->toArray() : null;

        $schoolYear = $this->schoolYearService->setCurrentSchoolYear($schoolYear);
        
        $this->loggerService->log('set_current_school_year', $oldCurrent, $schoolYear->fresh()->toArray());

        return redirect()
            ->route('catalogs.tab', 'schoolyears')
            ->with('success', `{$schoolYear->name} is now the current School Year.`);
    }
}
