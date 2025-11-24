<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['pharmacy_id', 'name', 'description', 'price', 'stock', 'image', 'requires_prescription'];
}
