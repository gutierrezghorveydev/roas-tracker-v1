<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;
    public $incrementing = false; // Detiene el auto-incremento
    protected $keyType = 'string'; // Define que el ID es una cadena (el UUID)

    protected $fillable = [
        'id',
        'campaign_name',
        'date',
        'spend',
        'revenue',
        'clicks',
        'impressions',
        'conversions',
        'roas',
        'cpa', 
        'ctr',
        'currency',
        'user_id'
    ];
}
