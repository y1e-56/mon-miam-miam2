<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;



class MenuItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'price',
        'category',
        'is_available',
        'is_daily_special',
        'description',
        'image',
        'image_url',
        'date_debut',
    ];

}
