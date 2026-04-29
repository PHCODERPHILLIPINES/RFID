<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Services\GradeService;
use App\Services\LoggerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\RedirectResponse;

/**
 * Handles all CRUD operations for the Grade model.
 * * This controller ensures that all grade-related actions are managed
 * with appropriate permissions and system logs.
 */
class GradeController extends Controller
{
    /**
     * @var GradeService The service for managing Grade-related business logic.
     */
    protected GradeService $gradeService;

    /**
     * @var LoggerService The service for logging system events.
     */
    protected LoggerService $loggerService;

    /**
     * Create a new controller instance and inject services via dependency injection.
     *
     * @param  GradeService  $gradeService
     * @param  LoggerService  $loggerService
     * @return void
     */
    public function __construct(
        GradeService $gradeService,
        LoggerService $loggerService
    ) {
        $this->gradeService = $gradeService;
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
        Gate::authorize('manage-grades');

        $validatedData = $request->validate([
            'name'        => ['required', 'string', 'max:255', 'unique:grades,name'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $newGrade = $this->gradeService->createGrade($validatedData);

        $this->loggerService->log('create_grade', null, $newGrade->toArray());

        return redirect()
            ->route('catalogs.tab', 'grades')
            ->with('success', 'Grade created successfully.');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Grade  $grade
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Grade $grade): RedirectResponse
    {
        Gate::authorize('manage-grades');

        $oldGradeData = $grade->toArray();

        $validatedData = $request->validate([
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $updatedGrade = $this->gradeService->updateGrade($grade, $validatedData);

        $this->loggerService->log('update_grade', $oldGradeData, $updatedGrade->fresh()->toArray());

        return redirect()
            ->route('catalogs.tab', 'grades')
            ->with('success', 'Grade updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Grade  $grade
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Grade $grade): RedirectResponse
    {
        Gate::authorize('manage-grades');

        $oldGradeData = $grade->toArray();

        $this->gradeService->destroyGrade($grade);

        $this->loggerService->log('delete_grade', $oldGradeData, null);

        return redirect()
            ->route('catalogs.tab', 'grades')
            ->with('success', 'Grade deleted successfully.');
    }
}
