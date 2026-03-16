<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    use HasFactory;

    protected $fillable = [
        'subject_id',
        'activity_type',
        'grade',
        'activity_date',
        'note',
    ];

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
}