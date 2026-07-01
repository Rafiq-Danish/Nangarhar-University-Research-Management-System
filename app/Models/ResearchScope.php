<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResearchScope extends Model
{
    use HasFactory;
    protected $fillable = ['name'];

    public function researches(){
        return $this->hasMany(Research::class);
    }

    public function pending_researches()
    {
        return $this->hasMany(pendingResearch::class);
    }
}
