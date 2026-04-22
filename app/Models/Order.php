<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\OrderItem;
class Order extends Model
{
    public function orderitem(){
		return $this->hasMany(OrderItem::class);
	}
}
