<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cal;

class CalController extends Controller
{

    //calculation
  
    public function calculate(Request $request){

        $request->validate([
            'val_1'=>'required|numeric',
            'val_2'=>'required|numeric',
            'operation'=>'required|in:+,-,*,/'
        ]);

        

        $num1 = $request->input('val_1');
        $num2 = $request->input('val_2');
        $type=$request->input('operation');
        $result=0;
        switch ($type) {
            case '+':
                $result=$num1+$num2;

                $calculation=Cal::create([
                'val_1'=>$num1,
                'val_2'=>$num2 ,
                'result'=>$result,
                'type'=>'+',]);
                break;
            case '-':
                if($num2>$num1){
                    $result=$num2-$num1;
                }
                $result=$num1-$num2;

                //save in DB
                $calculation=Cal::create([
                    'val_1'=>$num1,
                    'val_2'=>$num2 ,
                    'result'=>$result,
                    'type'=>'-',
                    ]);
                break;
             case '*':
                $result=$num1*$num2;
                 $calculation=Cal::create([
                'val_1'=>$num1,
                'val_2'=>$num2 ,
                'result'=>$result,
                'type'=>'*',]);
                break;
            case '/':
                $result=$num1/$num2;
                 $calculation=Cal::create([
                 'val_1'=>$num1,
                'val_2'=>$num2 ,
                'result'=>$result,
                'type'=>'/',]);
                break;
            case '%':
                $result=$num1%$num2;
                $calculation=Cal::create([
                 'val_1'=>$num1,
                'val_2'=>$num2 ,
                'result'=>$result,
                'type'=>'%',]);
                break;
        }
        
       
        // $calculation=Cal::create([
        //     'val_1'=>$num1,
        //     'val_2'=>$num2 ,
        //     'result'=>$result,
        //     'type'=>'-',
        // ]);

        if($request->expectsJson()){
            return response()->json([
                'success'=>true,
                'result'=>$result,
                'type'=>$type,
                'calculcation_id'=>$calculation->id
            ]);
        }

        return back()->with([
            'sw_result'=>$result,
            'val_1'=>$num1,
            'val_2'=>$num2,
            'success'=>'Calculatoin saved successfully!'
        ]);
    }


    //%
    public function pre(Request $request){
        $request->validate([
            'val_1'=>'required|numeric',
            'val_2'=>'required|numeric',
        ]);

        $num1 = $request->input('val_1');
        $num2 = $request->input('val_2');
        // if($num1>$num2){
        //     $result=$num1 % $num2;
        // }
        $result=$num1 % $num2;
       
        $calculation=Cal::create([
            'val_1'=>$num1,
            'val_2'=>$num2 ,
            'result'=>$result,
            'type'=>'%',
        ]);

        if($request->expectsJson()){
            return response()->json([
                'success'=>true,
                'result'=>$result,
                'type'=>'%',
                'calculcation_id'=>$calculation->id
            ]);
        }

        return back()->with([
            'pre_result'=>$result,
            'val_1'=>$num1,
            'val_2'=>$num2,
            'success'=>'Calculatoin saved successfully!'
        ]);
    }
     //multification
    public function mul(Request $request){
        $request->validate([
            'val_1'=>'required|numeric',
            'val_2'=>'required|numeric',
        ]);

        $num1 = $request->input('val_1');
        $num2 = $request->input('val_2');
        
        $result=$num2 * $num1;
       
        $calculation=Cal::create([
            'val_1'=>$num1,
            'val_2'=>$num2 ,
            'result'=>$result,
            'type'=>'*',
        ]);

        if($request->expectsJson()){
            return response()->json([
                'success'=>true,
                'result'=>$result,
                'type'=>'*',
                'calculcation_id'=>$calculation->id
            ]);
        }

        return back()->with([
            'mul_result'=>$result,
            'val_1'=>$num1,
            'val_2'=>$num2,
            'success'=>'Calculatoin saved successfully!'
        ]);
    }
 //Devision
    public function dev(Request $request){
        $request->validate([
            'val_1'=>'required|numeric',
            'val_2'=>'required|numeric',
        ]);

        $num1 = $request->input('val_1');
        $num2 = $request->input('val_2');
    
       
        $result=$num1 / $num2;
       
        $calculation=Cal::create([
            'val_1'=>$num1,
            'val_2'=>$num2 ,
            'result'=>$result,
            'type'=>'/',
        ]);

        if($request->expectsJson()){
            return response()->json([
                'success'=>true,
                'result'=>$result,
                'type'=>'/',
                'calculcation_id'=>$calculation->id
            ]);
        }

        return back()->with([
            'dev_result'=>$result,
            'val_1'=>$num1,
            'val_2'=>$num2,
            'success'=>'Calculatoin saved successfully!'
        ]);
    }

    //substraction
    public function sub(Request $request){
        $request->validate([
            'val_1'=>'required|numeric',
            'val_2'=>'required|numeric',
        ]);

        $num1 = $request->input('val_1');
        $num2 = $request->input('val_2');
        $result=0;
        //check for max
        if($num1>$num2){
            $result=$num1-$num2;
        }
        $result=$num2-$num1;
       
        $calculation=Cal::create([
            'val_1'=>$num1,
            'val_2'=>$num2 ,
            'result'=>$result,
            'type'=>'-',
        ]);

        if($request->expectsJson()){
            return response()->json([
                'success'=>true,
                'result'=>$result,
                'type'=>'-',
                'calculcation_id'=>$calculation->id
            ]);
        }

        return back()->with([
            'sub_result'=>$result,
            'val_1'=>$num1,
            'val_2'=>$num2,
            'success'=>'Calculatoin saved successfully!'
        ]);
    }

    //Addition
    public function add(Request $request){
        $request->validate([
            'val_1'=>'required|numeric',
            'val_2'=>'required|numeric',
        ]);

        $num1 = $request->input('val_1');
        $num2 = $request->input('val_2');

        
        $result=$num1+$num2;
        
        $calculation=Cal::create([
            'val_1'=>$num1,
            'val_2'=>$num2 ,
            'result'=>$result,
            'type'=>'+',
        ]);

        if($request->expectsJson()){
            return response()->json([
                'success'=>true,
                'result'=>$result,
                'type'=>'+',
                'calculcation_id'=>$calculation->id
            ]);
        }

        return back()->with([
            'result'=>$result,
            'val_1'=>$num1,
            'val_2'=>$num2,
            'success'=>'Calculatoin saved successfully!'
        ]);
    }
}
