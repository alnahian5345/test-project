<?php



namespace App\Http\Controllers;
use Illuminate\Http\Request;


class UserController extends  Controller {
    public function index(){
        return view('index');
    }



    public function SignUp(){
        return view('SignUp');
    }

    public function store(Request $request){
        dd($request);
//        return "Data Found";

    }



}
