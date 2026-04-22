<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CustomerDetail;
use App\Models\User;

class CustomerController extends Controller
{
    public function getCustomers(){
		$results = User::with('customerdetail')->where('role','customer')->get();
		return view('customer',['results'=>$results]);
	}
}
