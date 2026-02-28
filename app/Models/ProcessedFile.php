<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProcessedFile extends Model
{
    // Importante para UUIDs
    public $incrementing = false;
    protected $keyType = 'string';

    protected $guarded = [];
    
    // Solo permitimos estos campos para evitar vulnerabilidades
    protected $fillable = [
        'id', 
        'hash', 
        'file_name', 
        'rows_processed', 
        'user_id'
    ];

    /**
     * Relación con el usuario que subió el archivo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}