<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerDetail extends Model
{
    protected $table = 'customerdetails';
	protected $fillable = [
        'user_id',
        'address',
        'city',
        'state',
        'zip',
        'phone'
    ];
}
