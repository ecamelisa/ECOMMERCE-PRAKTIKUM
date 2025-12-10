<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // Pastikan ini sesuai dengan nama kolom di database dan controller
    protected $fillable = [
        'name',
        'price',
        'description'
    ];
}