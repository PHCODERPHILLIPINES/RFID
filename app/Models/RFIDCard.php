<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Represents an RFID card used for student and employee identification.
 *
 * @property int $id
 * @property string $code
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Profile|null $profile
 * @method static \Database\Factories\RFIDCardFactory factory($count = null, $state = [])
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class RFIDCard extends Model
{
    /** @use HasFactory<\Database\Factories\RFIDCardFactory> */
    use HasFactory;

    /**
     * The table name in the database.
     *
     * @var string
     */
    protected $table = 'rfid_cards';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'code',
        'is_active',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the profile that owns the RFID card.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class);
    }
}