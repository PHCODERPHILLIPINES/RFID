<?php

namespace App\Http\Controllers;

use App\Services\GradeSectionService;
use App\Services\LoggerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use App\Models\GradeSection;

class GradeSectionController extends Controller
{
    protected GradeSectionService $gradeSectionService;
    protected LoggerService $loggerService;

    public function __construct(
        GradeSectionService $gradeSectionService, 
        LoggerService $loggerService
    ) {
        $this->gradeSectionService = $gradeSectionService;
        $this->loggerService = $loggerService;
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('manage-grade-sections');
        
        $validatedData = $request->validate([
            'grade_id' => ['required', 'integer', 'exists:grades,id'],
            'section_id' => ['required', 'integer', 'exists:sections,id',
                Rule::unique('grade_sections')
                    ->where(function ($query) use ($request) {
                        return $query->whereRaw('grade_id = ?', [$request->grade_id])
                                     ->whereRaw('section_id = ?', [$request->section_id]);
                    })
                ],
            'description' => ['nullable', 'string', 'max:255'],
        ],
        [
            'section_id.unique' => 'The combination of grade and section must be unique.',
        ]);

        $newGradeSection = $this->gradeSectionService->createGradeSection($validatedData);
        $this->loggerService->log('create_grade_secton', null, $newGradeSection->toArray());

        return redirect()
            ->route('catalogs.tab', 'gradensectionpairs')
            ->with('success', 'Grade Section link created sucessfully.');
    }

    public function update(Request $request, GradeSection $gradeSection): RedirectResponse
    {
        Gate::authorize('manage-grade-sections');

        $oldGradeSectionData = $gradeSection->toArray();

        $validatedData = $request->validate([
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $updatedGradeSection = $this->gradeSectionService->updateGradeSection($gradeSection, $validatedData);

        $this->loggerService->log('update_grade_section', $oldGradeSectionData, $updatedGradeSection->fresh()->toArray());

        return redirect()
            ->route('catalogs.tab', 'gradensectionpairs')
            ->with('success', 'Grade Section link updated successfully.');
    }

    public function destroy(GradeSection $gradeSection): RedirectResponse
    {
        Gate::authorize('manage-grade-sections');

        $oldGradeSectionData = $gradeSection->toArray();

        $this->gradeSectionService->destroyGradeSection($gradeSection);

        $this->loggerService->log('delete_grade_section', $oldGradeSectionData, null);

        return redirect()
            ->route('catalogs.tab', 'gradensectionpairs')
            ->with('success', 'Grade Section link deleted successfully.');
    }
}
