<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivitySplit extends Model
{
    use HasFactory;

    protected $fillable = [
        'activity_id',
        'kilometer',
        'pace',
        'elevation'
    ];

    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }
}