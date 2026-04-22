<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use Carbon\Carbon;

class ProductController extends Controller
{
    public function allProducts(){
		//$products = Product::all();
		$products = Product::with('category')->get(); 
		return view("product",['products'=>$products]);
	}
	
	public function addProduct(){
		$cats = Category::get();
		return view("addproduct",['cats'=>$cats]);
	}
	
	public function saveProduct(Request $request){
		$request->validate([
			'title'=>'required',
			'description'=>'required',
			'price'=>'required|numeric|min:0',
			'sku'=>'required',
			'category'=>'required',
			'image'=>'required|image',
		]);
		$path = $request->file('image')->store('productimage','public');
		$fileArr = explode("/",$path);
		$product = Product::insert([
			'title'=>$request->title,
			'description'=>$request->description,
			'sku'=>$request->sku,
			'image'=>$fileArr[1],
			'price'=>$request->price,
			'category_id'=>$request->category,
			'created_at' => Carbon::now(),
			'updated_at' => Carbon::now()
		]);
		if($product){
			return redirect("products")->with('success',$request->title.' product added successfully');
		} else {
			return redirect("addproduct")->with('error','Please try again');
		}
	}
	
	public function editProduct($id){
		$product = Product::where('id',$id)->get();
		$cats = Category::get();
		return view('editproduct',['product'=>$product, 'cats'=>$cats]);
	}
	
	public function updateProduct(Request $request, $id){
		$request->validate([
			'title'=>'required',
			'description'=>'required',
			'price'=>'required|numeric|min:0',
			'sku'=>'required',
			'category'=>'required',
		]);
		$student = "";
		if($request->has('image')){
			$path = $request->file('image')->store('productimage','public');
			$fileArr = explode("/",$path);
			$student = Product::where('id',$id)->update([
				'title'=>$request->title,
				'description'=>$request->description,
				'sku'=>$request->sku,
				'image'=>$fileArr[1],
				'price'=>$request->price,
				'category_id'=>$request->category,
				'updated_at' => Carbon::now()
			]);
		} else {
			$student = Product::where('id',$id)->update([
				'title'=>$request->title,
				'description'=>$request->description,
				'sku'=>$request->sku,
				'price'=>$request->price,
				'category_id'=>$request->category,
				'updated_at' => Carbon::now()
			]);
		}
		if($student){
			return redirect("product/edit/".$id)->with('success','Product Updated successfully');
		} else {
			return redirect("product/edit/".$id)->with('success','Please try again');
		}
	}
}
