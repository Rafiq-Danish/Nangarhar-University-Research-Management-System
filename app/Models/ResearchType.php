<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResearchType extends Model
{
    use HasFactory;
    protected $fillable = ['type'];

    /**
     * Get the researches for the research type.
     */
    public function researches()
    {
        return $this->hasMany(Research::class);
    }

    public function pendingResearch()
    {
        return $this->hasMany(pendingResearch::class, 'research_type_id', 'research_types.id');
    }
}