<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ContohController extends Controller
{
    public function register(Request $request){
        $validate = Validator::make($request->all(), [
            'name'=>'required|string|max:255',
            'email'=> 'required|string|max:255|unique',
        ]);

        if(! $validate->fails()){
            return response()->json([
                'success'=>'false',
                'error'=> $validate->errors(),
                
            ]);
        }
    }
}
