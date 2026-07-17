<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['name', 'sku', 'category_id', 'price', 'stock', 'attributes'])]
class Product extends Model
{
    protected $connection = 'mongodb';
}
