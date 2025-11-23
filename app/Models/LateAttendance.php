<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LateAttendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_name',
        'class',
        'major',
        'homeroom_teacher',
        'date',
        'time',
        'reason',
        'recorded_by',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    // HANYA ADA recordedBy, TIDAK ADA student()
    public function recordedBy()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}