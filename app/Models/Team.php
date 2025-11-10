<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Team extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'type', 'owner_id'];

    public function users(){
        return $this->belongsToMany(User::class)->withPivot('role')->withTimestamps();
    }

    public function owner(){
        return $this->belongsTo(User::class,'owner_id');
    }
}
