<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'father_name', 'contact', 'picture', 'user_id', 'department_id', 'faculty_id',
        'is_graduated', 'graduation_year', 'current_semester', 'current_date'
    ];

    public function faculty()
    {
        return $this->belongsTo(Faculty::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // public function authoredResearches(){
    //     return $this->belongsToMany(Research::class, 'authors');
    // }

    // public function researches()
    // {
    //     return $this->belongsToMany(Research::class, 'authors', 'research_id', 'student_id');
    // }

    public function authors()
    {
        return $this->hasMany(Author::class);
    }

    public function researches()
    {
        return $this->belongsToMany(Research::class, 'authors', 'student_id', 'research_id');
    }

    // -----new code ---

    public function pending_researches()
    {
        return $this->belongsToMany(pendingResearch::class,  'pending_authors', 'student_id', 'research_id');
    }
}
