<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;
    protected $fillable = [
        'research_id', 'name', 'email', 'comment',
    ];

    public function research(){
        return $this->belongsTo(Research::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }
}
