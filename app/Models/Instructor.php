<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Instructor extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'orcid', 'google_scholar', 'researchgate', 'first_name', 'last_name', 'father_name','date_of_birth', 'contact', 'picture', 'biography', 'faculty_id', 'department_id',
        'designation_id', 'qualification_id',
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

    public function designation(){
        return $this->belongsTo(Designation::class);
    }

    public function qualification(){
        return $this->belongsTo(qualification::class);
    }

    // public function authoredResearches(){
    //     return $this->belongsToMany(Research::class, 'authors');
    // }

    // public function researches()
    // {
    //     return $this->belongsToMany(Research::class, 'authors', 'student_id', 'research_id');
    // }

    public function authors()
    {
        return $this->hasMany(Author::class);
    }

    public function authoredResearches()
    {
        return $this->belongsToMany(Research::class, 'authors', 'instructor_id', 'research_id');
    }
    // ----------new code ----

    public function pending_researches()
    {
        return $this->belongsToMany(pendingResearch::class,  'pending_authors', 'instructor_id', 'research_id');
    }

}
