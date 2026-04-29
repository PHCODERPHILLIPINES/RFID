<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\GradeSection;
use App\Models\RFIDCard;
use App\Models\Section;
use App\Models\Unit;
use App\Models\SchoolYear;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/**
 * Handles all logic for the catalogs page, including displaying different
 * catalog types, filtering, and sorting.
 *
 * This controller serves as a central point for managing different data
 * sets (e.g., Grades, Sections) in a single, tabbed view.
 */
class CatalogsController extends Controller
{
    /**
     * Implements "smart" sorting that handles both numeric and alphanumeric
     * data correctly for different database drivers. This ensures that
     * sorting 'Grade 1', 'Grade 10', 'Grade 2' results in the logical order
     * 'Grade 1', 'Grade 2', 'Grade 10'.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $q            The Eloquent query builder instance.
     * @param  string   $col          The column to sort by.
     * @param  string   $dir          The sort direction ('asc' or 'desc').
     * @param  bool     $numericInside Whether the column contains numeric values inside a string.
     * @return void
     */
    private function smartSort(Builder $q, string $col, string $dir = 'asc', bool $numericInside = false): void
    {
        $dir    = strtolower($dir) === 'desc' ? 'DESC' : 'ASC';
        $grp    = $dir === 'DESC' ? 'DESC' : 'ASC'; // same as dir, just semantic
        
        // Classic MySQL regex: <expr> REGEXP '<pat>' (works on 5.7+)
        if ($numericInside) {
            // description-like: empty last, then strings that contain digits first, then text
            $trim = "TRIM(`$col`)";
            $q->orderByRaw("CASE WHEN NULLIF($trim,'') IS NULL THEN 1 ELSE 0 END ASC")
            ->orderByRaw("CASE WHEN $trim REGEXP '[0-9]+' THEN 0 ELSE 1 END $grp")
            // MySQL 5.7 has no REGEXP_SUBSTR, so we skip numeric extraction as a tie-breaker
            ->orderByRaw("$trim $dir");
        } else {
            // whole-string numeric vs text (for 'name')
            $trim = "TRIM(`$col`)";
            $q->orderByRaw("CASE WHEN $trim REGEXP '^[0-9]+$' THEN 0 ELSE 1 END $grp")
            ->orderByRaw("CASE WHEN $trim REGEXP '^[0-9]+$' THEN CAST($trim AS UNSIGNED) ELSE NULL END $dir")
            ->orderByRaw("$trim $dir");
        }
        
        // Fallback for other databases (e.g., SQLite)
        // Sorts by length first, then alphabetically, which is a common
        // fallback for natural sorting.
        $q->orderByRaw("LENGTH(TRIM($col)) $dir")
        ->orderByRaw("TRIM($col) $dir");
    }
    
    /**
     * Display the main catalogs page with a specific tab active.
     *
     * This method handles the routing, sorting, and data retrieval for all
     * catalog tabs.
     *
     * @param  \Illuminate\Http\Request  $request The HTTP request object.
     * @param  string|null  $tab     The name of the active tab.
     * @return \Illuminate\View\View
     */
    public function index(Request $request, ?string $tab = null)
    {
        // Tabs stay routable; 'grades' is the default if no tab is specified.
        $validTabs = ['grades','sections','units','gradensectionpairs','schoolyears','rfidcards'];
        $activeTab = in_array($tab, $validTabs, true) ? $tab : 'grades';
        
        // Per-tab default sort is defined here for future-proofing.
        $defaultSort = [
            'grades'             => 'name',
            'sections'           => 'name',
            'units'              => 'name',
            'schoolyears'        => 'name',
            'gradensectionpairs' => 'grade',
            'rfidcards'          => 'code',
            ][$activeTab] ?? 'name';
            
        $sort      = $request->query('sort', $defaultSort);
        $direction = $request->query('direction') === 'desc' ? 'desc' : 'asc';
        
        // Per-tab allowed sorts are enforced to prevent unauthorized sorting.
        $allowedSorts = match ($activeTab) {
            'grades'             => ['name','description'],
            'sections'           => ['name','description'],
            'units'              => ['name','description'],
            'schoolyears'        => ['name','description'],
            'gradensectionpairs' => ['grade','section','description'],
            'rfidcards'          => ['code','is_active','created_at'],
            default              => ['name'],
        };
        if (!in_array($sort, $allowedSorts, true)) {
            $sort = $defaultSort;
        }
        
        // Map the tab name to its corresponding Eloquent model class.
        $modelMap = [
            'grades'      => Grade::class,
            'sections'    => Section::class,
            'units'       => Unit::class,
            'schoolyears' => SchoolYear::class,
            'rfidcards'   => RFIDCard::class,
            // Add other catalogs here as they are implemented.
        ];

        // Initialize all catalog data to null.
        $grades = $sections = $units = $gradensectionpairs = $schoolyears = $rfidcards = $allGrades = $allSections = null;

        // Retrieve data for the active tab using a dynamic approach.
        if ($activeTab === 'gradensectionpairs') {
            // base query with joins and aliases used by the Blade (gname/sname)
            $q = GradeSection::query()
                ->join('grades', 'grades.id', '=', 'grade_sections.grade_id')
                ->join('sections', 'sections.id', '=', 'grade_sections.section_id')
                ->select([
                    'grade_sections.*',
                    'grades.name   as gname',
                    'sections.name as sname',
                ]);

            // filters (match your allowedSorts: grade, section, description)
            if ($request->filled('grade')) {
                $q->where('grades.name', 'like', '%'.$request->query('grade').'%');
            }
            if ($request->filled('section')) {
                $q->where('sections.name', 'like', '%'.$request->query('section').'%');
            }
            if ($request->filled('description')) {
                $q->where('grade_sections.description', 'like', '%'.$request->query('description').'%');
            }

            // map UI sort keys → real selectable/alias columns
            $sortMap = [
                'grade'       => 'gname',
                'section'     => 'sname',
                'description' => 'grade_sections.description',
            ];
            $sortCol = $sortMap[$sort] ?? 'gname';

            // IMPORTANT: your smartSort backticks the column, so don’t pass dotted names.
            $this->smartSort($q, $sortCol, $direction, $sortCol === 'grade_sections.description');

            // paginate
            $gradensectionpairs = $q->paginate(20)->appends($request->query());
            $gradensectionpairs->withPath(route('catalogs.tab', 'gradensectionpairs'));

            // dropdown sources
            $allGrades   = Grade::orderBy('name')->get(['id','name']);
            $allSections = Section::orderBy('name')->get(['id','name']);
        } else if (array_key_exists($activeTab, $modelMap)) {
            $modelClass = $modelMap[$activeTab];
            $q = $modelClass::query();
            
            // Dynamically apply filters based on the allowed sorts.
            foreach ($allowedSorts as $column) {
                $q->when($request->filled($column), fn($q) => $q->where($column, 'like', '%'.$request->query($column).'%'));
            }

            // Dynamically apply smart sorting based on the current sort column.
            $isNumericInside = $sort === 'description'; // A simple heuristic for these two catalogs.
            $this->smartSort($q, $sort, $direction, $isNumericInside);
            
            // Paginate the results and append query string parameters.
            ${$activeTab} = $q->paginate(20)->appends($request->query());
            ${$activeTab}->withPath(route('catalogs.tab', $activeTab));
        }
        
        // The view receives all variables, with the un-implemented ones being null.
        return view('catalogs.index', compact(
            'activeTab','grades','sections','units','gradensectionpairs','schoolyears','rfidcards', 'allGrades', 'allSections',
            'sort','direction'
        ));
    }
}
