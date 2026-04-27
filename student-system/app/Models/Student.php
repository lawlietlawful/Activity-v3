<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'student_id',
        'first_name',
        'last_name',
        'age',
        'course',
    ];

    /**
     * Auto-generate an 8-digit student_id starting from 20260001.
     */
    protected static function booted(): void
    {
        static::creating(function ($student) {
            if (empty($student->student_id)) {
                $lastId = static::query()
                    ->where('student_id', '>=', '20260001')
                    ->max('student_id');

                $nextId = $lastId ? ((int) $lastId + 1) : 20260001;
                $student->student_id = (string) $nextId;
            }
        });
    }

    /**
     * Get the user account linked to this student.
     */
    public function user()
    {
        return $this->hasOne(User::class, 'student_id');
    }
}
