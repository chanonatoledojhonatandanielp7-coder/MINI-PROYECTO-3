<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    public function sale()
{
    return $this->belongsTo(Sale::class);
}

public function user()
{
    return $this->belongsTo(User::class);
}
}
