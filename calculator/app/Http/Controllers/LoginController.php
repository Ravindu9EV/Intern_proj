<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class LoginController extends Controller
{
    public function login(Request $request){
        $request->validate([
            'email'=>'required|email',
            'password'=>'required'
        ]);

        $user=User::where('email',$requst->email)->first();

        if($user && Hash::check($request->password,$user->password)){
            session([
                'user_name'=>$employee->email,
            ]);

            return redirect()->route('user.index')->with('success');
        }


    }
}
