<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'distance',
        'moving_time',
        'total_time',
        'average_pace',
        'fastest_pace',
        'elevation_gain',
        'max_elevation',
        'steps',
        'gpx_file_path',
        'image_path',
        'ai_analysis_summary'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function splits()
    {
        return $this->hasMany(ActivitySplit::class);
    }
}