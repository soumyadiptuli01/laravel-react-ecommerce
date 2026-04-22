<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function getCategories(){
		$cats = Category::all();
		return view('category',['cats'=>$cats]);
	}
	
	public function addCategory(Request $request){
		$request->validate([
			'cat_name'=>'required|unique:categories,title'
		],[
			'cat_name'=>'Category name is required field',
			'cat_name.unique' => 'Category already exists'
		]);
		
		$addCat = new Category;
		$addCat->title = $request->cat_name;
		if($addCat->save()){
			return redirect("category")->with('success','Successfully addted the '.$request->cat_name.' Category');
		} else {
			return redirect("addcategory")->with('error','Please try again');
		}
	}
	
	public function deletecategory($id){
		$catDelete = Category::where('id',$id)->delete();
		if($catDelete){
			return redirect("category")->with('success','Successfully deleted the Category');
		} else {
			return redirect("category")->with('error','Please try again');
		}
	}
}
