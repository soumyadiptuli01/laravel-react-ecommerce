<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;

class OrderController extends Controller
{
    public function getOrders(){
		$orders = Order::get();
		return view('order',['orders'=>$orders]);
	}
	
	public function orderDetails($id){
		$orderdetails = Order::with('orderitem')->where('id',$id)->get();
		return view('orderdetails',['orderdetails'=>$orderdetails]);
	}
}
