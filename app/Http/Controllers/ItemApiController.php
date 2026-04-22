<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use Illuminate\Support\Facades\Validator;

class ItemApiController extends Controller
{
    function getItems(){
		$items = Item::all();
		if(!empty($items)){
			return response()->json([
				"status"=>true,
				"result"=>$items
			]);
		} else {
			return response()->json([
				"status"=>false,
				"message"=>"No items found"
			]);
		}
	}
	
	function getItem($id){
		$result = Item::find($id);
		if(!empty($result)){
			return response()->json([
				"status"=>true,
				"result"=>$result
			]);
		} else {
			return response()->json([
				"status"=>false,
				"message"=>"No items found"
			]);
		}
	}
	
	function addItem(Request $request){
		$validator = Validator::make($request->all(),[
			'title'=>'required',
			'description'=>'required'
		]);
		if($validator->fails()){
			return response()->json([
				"status"=>false,
				"errors"=>$validator->errors()
			]);
		} else {
			$item = new Item();
			$item->title = $request->title;
			$item->description = $request->description;
			if($item->save()){
				return response()->json([
					"status"=>true,
					"message"=>"Item saved successfully"
				]);
			} else {
				return response()->json([
					"status"=>false,
					"message"=>"Try again"
				]);
			}
		}
	}
	
	function updateItem(Request $request,$id){
		$getItem = Item::find($id);
		$validator = Validator::make($request->all(),[
			'title'=>'required',
			'description'=>'required'
		]);
		if($validator->fails()){
			return response()->json([
				"status"=>false,
				"errors"=>$validator->errors()
			]);
		} else {
			if(!empty(($getItem))){
				$getItem->title = $request->title;
				$getItem->description = $request->description;
				if($getItem->save()){
					return response()->json([
						"status"=>true,
						"message"=>"Item Updated successfully"
					]);
				} else {
					return response()->json([
						"status"=>false,
						"message"=>"Tru again"
					]);
				}
			}
		}
	}
	
	function deleteItem($id){
		$delItem = Item::destroy($id);
		if($delItem){
			return response()->json([
				'status'=>true,
				'message'=>"Item deleted successfully"
			]);
		} else {
			return response()->json([
				'status'=>false,
				'message'=>"try again"
			]);
		}
	}
}
