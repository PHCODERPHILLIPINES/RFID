<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GradeSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'grade_id',
        'section_id',
        'description',
    ];

    public function grade() 
    {
        return $this->belongsTo(Grade::class, 'grade_id', 'id');
    }

    public function section() 
    {
        return $this->belongsTo(Section::class, 'section_id', 'id');
    }

    public function getNameAttribute() 
    {
        return trim(($this->grade?->name ?? '') . ' - ' . ($this->section?->name ?? ''), ' -');
    }
}
