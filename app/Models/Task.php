<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = ['title', 'todolist_id', 'is_done'];

    public function todolist()
    {
        return $this->belongsTo(Todolist::class);
    }
}
