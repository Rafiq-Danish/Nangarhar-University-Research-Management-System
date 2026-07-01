<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PendingRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'role_id', 'first_name', 'last_name', 'full_name', 'fname', 'contact', 'picture', 'biography',
        'date_of_birth', 'faculty_id', 'department_id', 'qualification_id',
        'designation_id', 'email', 'orcid', 'google_scholar', 'researchgate', 'password','is_graduated', 'graduation_year', 'current_semester', 'current_date',
    ];

    protected $hidden = ['password'];
}
