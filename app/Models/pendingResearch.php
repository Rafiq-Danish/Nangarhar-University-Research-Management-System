<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class pendingResearch extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'name', 'description', 'doi', 'pdf', 'is_public', 'date',
        'research_type_id', 'research_scope_id', 'language_id'
    ];

    public function type(){
        return $this->belongsTo(ResearchType::class, 'research_type_id');
    }

    public function scope(){
        return $this->belongsTo(ResearchScope::class, 'research_scope_id');
    }

    public function language(){
        return $this->belongsTo(Language::class, 'language_id');
    }

    public function comments(){
        return $this->hasMany(Comment::class);
    }

    public function instructors()
    {
        return $this->belongsToMany(Instructor::class, 'pending_authors', 'research_id', 'instructor_id');
    }

    public function students()
    {
        return $this->belongsToMany(Student::class, 'pending_authors', 'research_id', 'student_id');
    }

    public function pending_authors()
    {
        return $this->hasMany(pendingAuthor::class,'research_id');
    }

    public function researches()
    {
        return $this->belongsToMany(Research::class, 'authors', 'student_id', 'research_id');
    }
}
