<?php


namespace App\Http\Controllers;



use \Illuminate\Http\Request;

class TestClass extends Controller
{

    public function test(Request $request){
        $name = $request->name;
        return view('index',compact("name"));
    }
}
