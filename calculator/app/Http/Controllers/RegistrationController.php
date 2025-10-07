<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RegDetail;

class RegistrationController extends Controller
{

    //get all registrations
    public function index(){
        $details=RegDetail::all();
        return view('RegisteredUserDetails',compact('details'));
    }

    //Register
    public function store(Request $request){
        
    
        $validated=$request->validate([
            'name'=>'required|string|max:255',
            'bDay'=>'required|date|before:today',
            'gender'=>'required|string|in:male,female',
            'age'=>'required|integer|min:18|max:150',
            'married'=>'required|in:0,1'
        ],
        // [
        //     'name.required'=>'Name is required.',
        //     'bDay.required'=>'Birth date is required.',
        //     'gender.required'=>'Please select agender.',
        //     'age.required'=>'Age is required.',
        //     'married.required'=>'Please select married status.'
        // ]
    );

        RegDetail::create($validated);

        return redirect()->route('regUsers')->with('success','Successfuly Registered');
    }

    //delete user
    public function destroy(string $id){
        $detail=RegDetail::findOrFail($id);
        if($detail){
            $detail->delete();
            return redirect()->route('regUsers')->with('success','Successfully Deleted.');
        }
        else{
            return redirect()->route('dashboard');
        }
    }

    //find user
    public function edit(string $id){
        $detail=RegDetail::findOrFail($id);

        return view('UpdateDetails',compact('detail'));
    }

    //update user data
    public function update(Request $request,string $id){
        $detail=RegDetail::findOrFail($id);
        if($detail){
            $validated=$request->validate([
                'name'=>'required|string|max:255',
            'bDay'=>'required|date',
            'gender'=>'required|string|in:male,female',
            'age'=>'required|integer|min:18|max:150',
            'married'=>'required|in:0,1'
            ]);

            $detail->update($validated);
            return redirect()->route('regUsers')->with('error','Successfully updated');
        }
    }
}
