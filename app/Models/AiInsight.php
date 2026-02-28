<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiInsight extends Model
{
    /**
     * Fields allowed for mass assignment.
     * I'm defining these to enable the create() method in the controller.
     */
    protected $fillable = [
        'user_id',
        'content',
        'driver',
        'metrics_snapshot',
    ];

    /**
     * Casting metrics_snapshot to an array for seamless JSON handling.
     */
    protected $casts = [
        'metrics_snapshot' => 'array',
    ];
}