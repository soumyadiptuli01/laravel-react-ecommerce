<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function login(Request $request){
		$request->validate([
			'email'=>'required|email',
			'password'=>'required'
		]);
		$user = User::where('email',$request->email)->first();
		if($user && Hash::check($request->password, $user->password)){
			if($user->role !='admin'){
				return redirect('/')->with('error','Invalid login');
			}
			session([
                'id' => $user->id,
                'email' => $user->email
            ]);

            return redirect('/dashboard');
		}
		
		return redirect('/')->with('error','Invalid login');
		
	}
	
	public function logout(){
		session()->flush();
        return redirect('/');
	}
}