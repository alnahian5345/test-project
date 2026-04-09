<?php



namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class UserController extends  Controller {
    public function index(){
        return view('index');
    }



    public function SignUp(){
        return view('SignUp');
    }

    public function UserCreate(Request $request){
        $data = new User();
        $data->name = $request['name'];
        $data->date_of_birth = $request['date_of_birth'];
        $data->gmail = $request['gamil'];
        $data->password = $request['password'];
//        dd($data);
        $data->save();
//dd($data);
        return $data;

    }



}
