<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Services\LoggerService;
use App\Services\ProfileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Handles all CRUD (Create, Read, Update, Delete) operations for the Profile model.
 *
 * This controller manages the creation, display, editing, and deletion of user profiles,
 * ensuring all actions are logged and authorized.
 */
class ProfileController extends Controller
{
    /**
     * @var ProfileService
     */
    protected $profileService;

    /**
     * @var LoggerService
     */
    protected $loggerService;

    /**
     * Create a new controller instance.
     * The ProfileService and LoggerService are injected via dependency injection.
     *
     * @param ProfileService $profileService
     * @param LoggerService $loggerService
     * @return void
     */
    public function __construct(ProfileService $profileService, LoggerService $loggerService)
    {
        $this->profileService = $profileService;
        $this->loggerService = $loggerService;
    }

    /**
     * Display a listing of all profiles.
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request): View
    {
        // Retrieve a paginated list of profiles using the ProfileService.
        $profiles = $this->profileService->getProfiles($request);

        // Get current sorting parameters to pass back to the view for the sort links.
        $sort = $request->input('sort', 'first_name');
        $direction = $request->input('direction', 'asc');

        return view('profiles.index', compact('profiles', 'sort', 'direction'));
    }

    /**
     * Show the form for creating a new profile.
     *
     * @return \Illuminate\View\View
     */
    public function create(): View
    {
        return view('profiles.create');
    }

    /**
     * Store a newly created profile in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create-profile');

        $validatedData = $request->validate([
            'profile_type'      => ['required', 'string', 'in:Student,Employee'],
            'first_name'      => ['required', 'string', 'max:255'],
            'middle_name'     => ['nullable', 'string', 'max:255'],
            'last_name'       => ['required', 'string', 'max:255',
                Rule::unique('profiles')
                    ->where(function ($query) use ($request) {
                        return $query->whereRaw('LOWER(first_name) = ?', [strtolower($request->first_name)])
                                     ->whereRaw('LOWER(last_name) = ?', [strtolower($request->last_name)]);
                    })
            ],
            'profile_picture' => ['nullable', 'image', 'max:2048', 'mimes:jpeg,jpg,png,webp'],
        ], 
        [
            'last_name.unique' => 'The combination of first name and last name must be unique.',
        ]);

        $newProfile = $this->profileService->createProfile($validatedData);
        $this->profileService->handleProfileImage($newProfile, $request->file('profile_picture'));

        $this->loggerService->log('create_profile', null, $newProfile->toArray());

        return redirect()->route('profiles.show', $newProfile)->with('success', 'Profile created successfully.');
    }

    /**
     * Display the specified profile.
     *
     * @param  \App\Models\Profile  $profile
     * @return \Illuminate\View\View
     */
    public function show(Profile $profile): View
    {
        // Check permission to view the specific profile.
        Gate::authorize('view-profile', $profile);

        return view('profiles.show', compact('profile'));
    }

    /**
     * Show the form for editing the specified profile.
     *
     * @param  \App\Models\Profile  $profile
     * @return \Illuminate\View\View
     */
    public function edit(Profile $profile): View
    {
        Gate::authorize('update-profile', $profile);
        
        return view('profiles.update', compact('profile'));
    }

    /**
     * Update the specified profile in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Profile  $profile
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Profile $profile): RedirectResponse
    {
        Gate::authorize('update-profile', $profile);

        $oldProfileData = $profile->toArray();

        $validatedData = $request->validate([
            'profile_type'      => ['required', 'string', 'in:Student,Employee'],
            'first_name'      => ['required', 'string', 'max:255'],
            'middle_name'     => ['nullable', 'string', 'max:255'],
            'last_name'       => ['required', 'string', 'max:255',
                Rule::unique('profiles')
                    ->where(function ($query) use ($request) {
                        return $query->whereRaw('LOWER(first_name) = ?', [strtolower($request->first_name)])
                                     ->whereRaw('LOWER(last_name) = ?', [strtolower($request->last_name)]);
                    })->ignore($profile->id)
            ],
            'is_within_premises' => ['required', 'string', 'in:within,outside'],
            'profile_picture' => ['nullable', 'image', 'max:2048', 'mimes:jpeg,jpg,png,webp'],
            'remove_photo' => ['nullable', 'boolean'],
        ], 
        [
            'last_name.unique' => 'The combination of first name and last name must be unique.',
        ]);

        $updatedProfile = $this->profileService->updateProfile($profile, $validatedData);
        $this->profileService->handleProfileImage(
            $profile,
            $request->file('profile_picture'),
            $request->boolean('remove_photo')
        );
        $this->loggerService->log('update_profile', $oldProfileData, $updatedProfile->fresh()->toArray());

                $message = 'Profile updated.';
        if ($request->boolean('remove_photo')) {
            $message = 'Profile updated (photo removed).';
        } elseif ($request->hasFile('profile_picture')) {
            $message = 'Profile updated (photo changed).';
        }

        return redirect()
            ->route('profiles.index', session('profiles.filters', []))
            ->with('success', $message);
    }

    /**
     * Remove the specified profile from storage.
     *
     * @param  \App\Models\Profile  $profile
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Profile $profile): RedirectResponse
    {
        Gate::authorize('delete-profile', $profile);
        
        $oldProfileData = $profile->toArray();

        $this->profileService->destroyProfile($profile);

        $this->loggerService->log('delete_profile', $oldProfileData, null);

        return redirect()->route('profiles.index')->with('success', 'Profile deleted successfully.');
    }
}
