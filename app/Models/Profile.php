<?php

namespace App\Models;

use App\Enums\ProfileTypeEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Represents a user's detailed profile information.
 *
 * @property int $id
 * @property int $user_id
 * @property \App\Enums\ProfileTypeEnum $profile_type
 * @property string $first_name
 * @property string|null $middle_name
 * @property string $last_name
 * @property bool $is_within_premises
 * @property string|null $profile_picture_path
 * @property string|null $profile_picture_thumb_path
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $user
 * @method static \Database\Factories\ProfileFactory factory($count = null, $state = [])
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Profile extends Model
{
    /** @use HasFactory<\Database\Factories\ProfileFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'profile_type',
        'first_name',
        'middle_name',
        'last_name',
        'is_within_premises',
        'profile_picture_path',
        'profile_picture_thumb_path',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'profile_type' => ProfileTypeEnum::class,
        'is_within_premises' => 'boolean',
    ];

    /**
     * Get the user associated with the profile.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the profile's full name.
     *
     * This is an accessor that concatenates the first, middle (if it exists), and last names.
     * It is not a column in the database but a virtual attribute.
     *
     * @return string
     */
    public function getFullNameAttribute(): string
    {
        return implode(' ', array_filter([$this->first_name, $this->middle_name, $this->last_name]));
    }
}