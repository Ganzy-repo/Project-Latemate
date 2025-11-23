<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'class',
        'major',
        'homeroom_teacher',
    ];

    public function lateAttendances()
    {
        return $this->hasMany(LateAttendance::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}