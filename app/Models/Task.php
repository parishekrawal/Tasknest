<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use PhpParser\Node\FunctionLike;

class Task extends Model
{
   protected $guarded=[];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function team(){
        return $this->belongsTo(Team::class);
    }

    public function assignedUser(){
        return $this->belongsTo(User::class,'assigned_to');
    }
}
