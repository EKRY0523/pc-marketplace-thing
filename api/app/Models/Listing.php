<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Listing extends Model
{
    /** @use HasFactory<\Database\Factories\ListingFactory> */
    use HasFactory;
    
    protected $fillable = [
        'title', 
        'description',
        'price',
        'category',
        'condition',
        'location',
        'status'
    ];

}
