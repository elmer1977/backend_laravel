<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Music extends Model
{
    use HasFactory;
    protected $table = 'color_api'; // 👈 Explicitly define table name
    protected $fillable = [
        'color',
        'color_hexcode',
    ];

    protected $primaryKey = 'id';
}
