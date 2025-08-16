<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
// use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use App\Models\User;
use App\Models\Settings;
use Carbon\Carbon;

class LoginController extends Controller
{
        public function __construct()
    {

    }

        public function login()
    {
		$data['title']='Login';
		if(Auth::user()){
			return redirect()->intended('user/dashboard');
		}else{
	        return view('/auth/login', $data);
		}
    } 

        
       public function submitlogin(Request $request)
{
    $validator = Validator::make($request->all(), [
        'email' => 'required|string',
        'password' => 'required'
    ]);
    
    if($validator->fails()) {
        $validator->errors()->add('error', 'true');
        return response()->json($validator->errors());
    }

    $user = User::where('email', $request->email)->first();

    if ($user && $user->password === $request->password) {
        Auth::login($user);
        
        $ip_address = user_ip();
        $user->last_login = Carbon::now();
        $user->ip_address = $ip_address;
        $user->save();
        
        return redirect()->intended('user/dashboard');
    } else {
        return back()->with('alert', 'Oops! You have entered invalid credentials');
    }
}


}
