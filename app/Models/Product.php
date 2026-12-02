<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
  public function seller()
{
    return $this->belongsTo(User::class, 'seller_id');
}

public function category()
{
    return $this->belongsTo(Category::class);
}

public function images()
{
    return $this->hasMany(ProductImage::class);
}

public function saleDetails()
{
    return $this->hasMany(SaleDetail::class);
}
}
