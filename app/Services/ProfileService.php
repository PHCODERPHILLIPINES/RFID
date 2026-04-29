<?php

namespace App\Services;

use App\Enums\ProfileTypeEnum;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

/**
* Handles all business logic related to user profiles.
* This service class is responsible for creating, updating, and deleting profiles,
* ensuring data integrity and consistency.
*/
class ProfileService
{
    /**
    * Creates a new profile with the given payload.
    *
    * @param  array  $payload The validated data for profile creation.
    * @param  \App\Models\User|null  $user The user associated with the profile.
    * @return \App\Models\Profile The newly created profile instance.
    */
    public function createProfile(array $payload, ?User $user = null): Profile
    {
        return Profile::create([
            'user_id' => $user?->id ?? null,
            'profile_type' => ProfileTypeEnum::from($payload['profile_type']),
            'first_name' => $payload['first_name'],
            'middle_name' => $payload['middle_name'] ?? null,
            'last_name' => $payload['last_name'],
            'is_within_premises' => false,
        ]);
    }
    
    /**
    * Updates an existing profile with the given payload.
    *
    * @param  \App\Models\Profile  $profile The profile instance to update.
    * @param  array  $payload The validated data for the update.
    * @return \App\Models\Profile The updated profile instance.
    */
    public function updateProfile(Profile $profile, array $payload): Profile
    {
        $profile->fill([
            'profile_type' => ProfileTypeEnum::from($payload['profile_type']),
            'first_name' => $payload['first_name'],
            'middle_name' => $payload['middle_name'] ?? null,
            'last_name' => $payload['last_name'],
            'is_within_premises' => $payload['is_within_premises'] === "within",
        ]);
        $profile->save();
        
        return $profile;
    }
    
    /**
    * Deletes a given profile from the database.
    *
    * @param  \App\Models\Profile  $profile The profile instance to delete.
    * @return bool
    */
    public function destroyProfile(Profile $profile): bool
    {
        return $profile->delete();
    }
    
    /**
    * Retrieve a paginated, filtered, and sorted list of profiles.
    *
    * @param Request $request The incoming HTTP request containing filters and sort parameters.
    * @return LengthAwarePaginator
    */
    public function getProfiles(Request $request): LengthAwarePaginator
    {
        // Define default sorting parameters
        $sort = $request->input('sort', 'first_name');
        $direction = $request->input('direction', 'asc');
        
        // Start with a base query on the Profile model.
        $profilesQuery = Profile::query();
        
        // Apply filters based on request input. The 'when' method
        // only applies the query condition if the first argument is true.
        $profilesQuery
        // Filter by first name
        ->when($request->filled('first_name'), function ($query) use ($request) {
            $query->where('first_name', 'like', '%' . $request->input('first_name') . '%');
        })
        // Filter by middle name
        ->when($request->filled('middle_name'), function ($query) use ($request) {
            $query->where('middle_name', 'like', '%' . $request->input('middle_name') . '%');
        })
        // Filter by last name
        ->when($request->filled('last_name'), function ($query) use ($request) {
            $query->where('last_name', 'like', '%' . $request->input('last_name') . '%');
        })
        // Filter by profile type
        ->when($request->input('profile_type') && $request->input('profile_type') !== 'both', function ($query) use ($request) {
            $query->where('profile_type', $request->input('profile_type'));
        })
        // Filter by premises status
        ->when($request->input('is_within_premises') && $request->input('is_within_premises') !== 'both', function ($query) use ($request) {
            $isWithin = $request->input('is_within_premises') === 'within';
            $query->where('is_within_premises', $isWithin);
        });
        
        // Apply sorting. The 'orderBy' clause is applied dynamically based on the request.
        $profilesQuery->orderBy($sort, $direction);
        
        // Paginate the results and append the current query string to the links.
        // This ensures filters and sort parameters are maintained during pagination.
        return $profilesQuery->paginate(15)->appends($request->except('page'));
    }
    
    /**
    * Handles the upload, resizing, and deletion of profile images.
    *
    * @param \App\Models\Profile $profile The profile to associate the image with.
    * @param \Illuminate\Http\UploadedFile|null $file The uploaded image file.
    * @param bool $removePhoto Whether to remove the existing photo.
    * @return void
    */
    public function handleProfileImage(Profile $profile, ?UploadedFile $file, bool $removePhoto = false): void
    {
        $safeName = function (string $name) {
            return preg_replace('/[^A-Za-z0-9_-]/', '', $name);
        };
        
        $safeFirst = $safeName($profile->first_name);
        $safeLast = $safeName($profile->last_name);
        
        $base = strtolower("{$profile->id}_{$safeLast}_{$safeFirst}");
        $mainPath = "profiles/{$base}.webp";
        $thumbPath = "profiles/thumbs/{$base}-thumb.webp";
        
        $oldMainPath = $profile->profile_picture_path;
        $oldThumbPath = $profile->profile_picture_thumb_path;
        
        if ($removePhoto) {
            if ($oldMainPath) {
                Storage::disk('public')->delete($oldMainPath);
            }
            if ($oldThumbPath) {
                Storage::disk('public')->delete($oldThumbPath);
            }
            
            $profile->update([
                'profile_picture_path' => null,
                'profile_picture_thumb_path' => null,
            ]);
            return;
        }
        
        if ($file) {
            // Delete old files first to ensure a clean state
            if ($oldMainPath) {
                Storage::disk('public')->delete($oldMainPath);
            }
            if ($oldThumbPath) {
                Storage::disk('public')->delete($oldThumbPath);
            }
            
            $manager = new ImageManager(new Driver());
            $img = $manager->read($file->getRealPath())->orient();
            
            // 512x512 main
            $main = $img->cover(512, 512);
            Storage::disk('public')->put($mainPath, $main->toWebp(80));
            
            // 96x96 thumb
            $thumb = $img->cover(96, 96);
            Storage::disk('public')->put($thumbPath, $thumb->toWebp(80));
            
            $profile->update([
                'profile_picture_path' => $mainPath,
                'profile_picture_thumb_path' => $thumbPath,
            ]);
        } else {
            // If the name changed but the photo wasn't changed, move the files
            if ($oldMainPath && Storage::disk('public')->exists($oldMainPath) && ($oldMainPath !== $mainPath || $oldThumbPath !== $thumbPath)) {
                Storage::disk('public')->move($oldMainPath, $mainPath);
                if ($oldThumbPath && Storage::disk('public')->exists($oldThumbPath)) {
                    Storage::disk('public')->move($oldThumbPath, $thumbPath);
                }
                $profile->update([
                    'profile_picture_path' => $mainPath,
                    'profile_picture_thumb_path' => $thumbPath,
                ]);
            }
        }
    }
}
