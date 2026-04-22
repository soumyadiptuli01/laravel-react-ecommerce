<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\CustomerDetail;
use Illuminate\Support\Facades\Hash;

class ProductApiController extends Controller
{
    public function getCategory(){
		$cats = Category::all();
		if(!empty($cats)){
			return response()->json([
				'status'=>true,
				'message'=>'Categories fetched',
				'cats'=>$cats
			]);
		} else {
			return response()->json([
				'status'=>false,
				'message'=>'Not found any category',
				'cats'=>[]
			]);
		}
	}
	
	public function getProductsOfCategory($id){
		$products = Category::find($id)->product;
		$cats = Category::find($id);
		//echo "<pre>"; print_r($products); echo "</pre>";
		if(!$products->isEmpty()){
			return response()->json([
				'status'=>true,
				'message'=>'Products fetched',
				'products'=>$products,
				'cat'=>$cats->title
			]);
		} else {
			return response()->json([
				'status'=>false,
				'message'=>'Not found any products',
				'cats'=>[]
			]);
		}
	}
	
	public function getProducts(){
		$products = Product::with('category')->get();
		if(!$products->isEmpty()){
			return response()->json([
				'status'=>true,
				'message'=>'Products fetched',
				'products'=>$products
			]);
		} else {
			return response()->json([
				'status'=>false,
				'message'=>'Not found any products',
				'cats'=>[]
			]);
		}
	}
	
	public function getProduct($id){
		$products = Product::with('category')->where('id',$id)->get();
		if($products){
			return response()->json([
				'status'=>true,
				'message'=>'Products fetched',
				'products'=>$products
			]);
		} else {
			return response()->json([
				'status'=>false,
				'message'=>'Not found any products',
				'cats'=>[]
			]);
		}
	}
	
	public function saveOrder(Request $request){
		$order = new Order();
		$order->total=$request->total;
		$order->fullname=$request->fullname;
		$order->email=$request->email;
		$order->phone=$request->phone;
		$order->address=$request->address;
		$order->city=$request->city;
		$order->zipcode=$request->zipcode;
		$order->shipping_charge=$request->shipping_charge;
		$order->delivery=$request->delivery;
		$order->created_at=now();
		$order->updated_at=now();
		$order->user_id=$request->userid;
		if($order->save()){
			for($i=0;$i<count($request->orderItems);$i++){
				$orderitem = new OrderItem();
				$orderitem->order_id = $order->id;
				$orderitem->product = $request->orderItems[$i]['title'];
				$orderitem->product_id = $request->orderItems[$i]['id'];
				$orderitem->quantity = $request->orderItems[$i]['quantity'];
				$orderitem->price = $request->orderItems[$i]['price'];
				$orderitem->save();
			}
			return response()->json([
				'status'=>true,
				'message'=>'Order placed successfully',
				'orderid'=>$order->id
			]);
		} else {
			return response()->json([
				'status'=>false,
				'message'=>'Please try again'
			]);
		}
	}
	
	public function getOrders(){
		return Order::get();
	}
	
	public function getOrderDetails($data){
		if (intval($data)) {
			$orders = Order::with('orderitem')->find($data);
			if($orders){
				return response()->json([
					'status'=>true,
					'message'=>'Order fetched successfully',
					'order'=>$orders
				]);
			} else {
				return response()->json([
					'status'=>false,
					'message'=>'No orders found'
				]);
			}
		} else {
			return response()->json([
				'status'=>false,
				'message'=>'No orders found'
			]);
		}
		
	}
	
	public function getOrderDetailsByEmail($data){
		if (filter_var($data, FILTER_VALIDATE_EMAIL)) {
			$orders = Order::with('orderitem')->where('email',$data)->get();
			if(!$orders->isEmpty()){
				return response()->json([
					'status'=>true,
					'message'=>'Order fetched successfully',
					'order'=>$orders
				]);
			} else {
				return response()->json([
					'status'=>false,
					'message'=>'No orders found'
				]);
			}
		} else {
			
		}	
	}
	
	public function signup(Request $request){
		$name = $request->name;
		$email = $request->email;
		$password = Hash::make($request->password);
		
		if($name=='' || $email=='' || $request->password==''){
			return response()->json([
				'status'=>false,
				'message'=>'Try again',
				'result'=> []
			]);
		} else {
		
			$user = User::create([
				'name'=>$name,
				'email'=>$email,
				'password'=>$password,
				'role'=>'customer',
			]);
			
			if($user){
				return response()->json([
					'status'=>true,
					'message'=>'Registration successful. Your login id: '.$user->email.'.',
					'result'=> $user
				]);
			} else {
				return response()->json([
					'status'=>false,
					'message'=>'Try again',
					'result'=> []
				]);
			}
		}
	}
	
	public function login(Request $request){
		$email = $request->email;
		$password = $request->password;
		
		$user = User::where("email",$email)->first();
		
		if($user && Hash::check($password,$user->password)){
			if($user->role!='customer'){
				return response()->json([
					'status'=>false,
					'message'=>'User not found'
				]);
			}
			
			$token = $user->createToken("MyApp")->plainTextToken;
			return response()->json([
				'status'=>true,
				'message'=>'Login Successful',
				'token'=>$token,
				'email'=>$user->email,
				'name'=>$user->name,
				'role'=>$user->role,
				'id'=>$user->id
			]);
		} else {
			return response()->json([
				'status'=>false,
				'message'=>'Email or Password is invalid'
			]);
		}
	}
	
	public function logout(Request $request){
		$request->user()->currentAccessToken()->delete();
		return response()->json([
			"status" => true,
			"message" => "Logged out successfully"
		]);
	}
	
	public function getUserDetails($id){
		return User::with('customerdetail')->where('id',$id)->first();
	}
	
	public function updateUser(Request $request, $id){
		$name = $request->name;
		$password = $request->password;
		$result = "";
		if($name == ''){
			return response()->json([
				"status" => false,
				"message" => "Please enter name"
			]);
		} else {
			if($password != ''){
				$hashpassword = Hash::make($password);
				$result = User::where('id',$id)->update([
					'name'=>$name,
					'password'=>$hashpassword
				]);
			} else {
				$result = User::where('id',$id)->update([
					'name'=>$name
				]);
			}
		}
		if($result){
			$phone = $request->phone;
			$address = $request->address;
			$city = $request->city;
			$state = $request->state;
			$zip = $request->zip;
			$action = $request->action;
			$result2 = "";
			if($action == 'Update'){
				$result2 = CustomerDetail::where('user_id',$id)->update([
					'address'=>$address,
					'city'=>$city,
					'state'=>$state,
					'zip'=>$zip,
					'phone'=>$phone
				]);
			} else if($action == 'Add'){
				$result2 = CustomerDetail::create([
					'address'=>$address,
					'city'=>$city,
					'state'=>$state,
					'zip'=>$zip,
					'phone'=>$phone,
					'user_id'=>$id
				]);
			}
			if($result2){
				return response()->json([
					"status" => true,
					"message" => "Profile updated"
				]);
			} else {
				return response()->json([
					"status" => false,
					"message" => "Profile not updated"
				]);
			}
		} else {
			return response()->json([
					"status" => false,
					"message" => "Profile not updated"
				]);
		}
	}
	
	public function getUserOrder($id){
		$data = Order::with('orderitem')->where('user_id',$id)->get();
		if(!$data->isEmpty()){
			return response()->json([
				'status'=>true,
				'orders'=>$data
			]);
		} else {
			return response()->json([
				'status'=>false,
				'orders'=>[]
			]);
		}
	}
}
