<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
  public function buyer()
{
    return $this->belongsTo(User::class, 'buyer_id');
}

public function seller()
{
    return $this->belongsTo(User::class, 'seller_id');
}

public function validator()
{
    return $this->belongsTo(User::class, 'validated_by');
}

public function details()
{
    return $this->hasMany(SaleDetail::class);
}

public function ticket()
{
    return $this->hasOne(Ticket::class);
}
}
