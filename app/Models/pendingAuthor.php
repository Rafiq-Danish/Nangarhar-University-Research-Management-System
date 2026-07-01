<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class pendingAuthor extends Model
{
    use HasFactory;

    protected $fillable = [
        'research_id', 'instructor_id', 'student_id',
    ];

        public function pending_researches()
    {
        return $this->belongsTo(pendingResearch::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
    
    public function instructor()
    {
        return $this->belongsTo(Instructor::class);
    }
}
