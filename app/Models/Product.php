<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use MongoDB\Laravel\Eloquent\Model;

#[Fillable(['name', 'sku', 'category_id', 'price', 'stock', 'attributes'])]
class Product extends Model
{
    protected $connection = 'mongodb';
}
