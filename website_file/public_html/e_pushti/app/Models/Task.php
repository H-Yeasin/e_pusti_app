<?php

namespace App\Models;

use App\Models\Lesson;
use App\Models\Result;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }
    public function result()
    {
        return $this->hasOne(Result::class);
    }
}
