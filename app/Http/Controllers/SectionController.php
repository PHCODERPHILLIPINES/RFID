<?php

namespace App\Http\Controllers;

use App\Models\Section;
use App\Services\SectionService;
use App\Services\LoggerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;

/**
* Handles all CRUD operations for the Section model.
*
* This controller manages the creation, modification, and deletion of sections,
* ensuring that all actions are properly authorized and logged.
*/
class SectionController extends Controller
{
    /**
    * @var SectionService The service for managing Section-related business logic.
    */
    protected SectionService $sectionService;
    
    /**
    * @var LoggerService The service for logging system events.
    */
    protected LoggerService $loggerService;
    
    /**
    * Create a new controller instance and inject services via dependency injection.
    *
    * @param  SectionService  $sectionService
    * @param  LoggerService  $loggerService
    * @return void
    */
    public function __construct(
        SectionService $sectionService,
        LoggerService $loggerService
        ) {
            $this->sectionService = $sectionService;
            $this->loggerService = $loggerService;
        }
        /**
        * Store a newly created section in storage.
        *
        * @param  \Illuminate\Http\Request  $request
        * @return \Illuminate\Http\RedirectResponse
        */
        public function store(Request $request): RedirectResponse
        {
            Gate::authorize('manage-sections');
            
            $validatedData = $request->validate([
                'name'        => ['required', 'string', 'max:255', 'unique:sections,name'],
                'description' => ['nullable', 'string', 'max:255'],
            ]);
            
            $newSection = $this->sectionService->createSection($validatedData);
            
            $this->loggerService->log('create_section', null, $newSection->toArray());
            
            return redirect()
                ->route('catalogs.tab', 'sections')
                ->with('success', 'Section created successfully.');
        }
        
        /**
        * Update the specified section in storage.
        *
        * @param  \Illuminate\Http\Request  $request
        * @param  \App\Models\Section  $section
        * @return \Illuminate\Http\RedirectResponse
        */
        public function update(Request $request, Section $section, ): RedirectResponse
        {
            Gate::authorize('manage-sections');
            
            $oldSectionData = $section->toArray();
            
            $validatedData = $request->validate([
                'description' => ['nullable', 'string', 'max:255'],
            ]);
            
            $updatedSection = $this->sectionService->updateSection($section, $validatedData);
            
            $this->loggerService->log('update_section', $oldSectionData, $updatedSection->fresh()->toArray());
            
            return redirect()
                ->route('catalogs.tab', 'sections')
                ->with('success', 'Section updated successfully.');
        }
        
        /**
        * Remove the specified section from storage.
        *
        * @param  \App\Models\Section  $section
        * @return \Illuminate\Http\RedirectResponse
        */
        public function destroy(Section $section): RedirectResponse
        {
            Gate::authorize('manage-sections');
            
            $oldSectionData = $section->toArray();
            
            $this->sectionService->destroySection($section);
            
            $this->loggerService->log('delete_section', $oldSectionData, null);
            
            return redirect()
                ->route('catalogs.tab', 'sections')
                ->with('success', 'Section deleted successfully.');
        }
    }