<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'company',
        'person',
        'site',
        'store',
        'work_type',
        'task_type',
        'request_detail',
        'start_time',
        'end_time',
        'visit_status',
        'repair_place',
        'visit_status_detail',
        'work_detail',
        'images',
        'signature',
    ];

    protected $casts = [
        'images' => 'array',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
