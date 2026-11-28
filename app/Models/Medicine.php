<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    protected $fillable = ['name', 'category', 'medicine_type', 'price', 'stock', 'description', 'image'];

    protected $casts = ['price' => 'decimal:2'];
}
