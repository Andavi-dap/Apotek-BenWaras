<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Prescription extends Model
{
    protected $fillable = ['user_id', 'image_path', 'notes', 'status'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
