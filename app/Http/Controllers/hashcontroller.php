<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\hashmodel;
use Illuminate\Support\Facades\Hash;

class hashcontroller extends Controller
{
    public function index(){
        return view('hashreg');
    }

    public function haddd(Request $request){
        $request->validate([
            'name'=>'required|regex:/^[a-z A-Z0-9]+$/|min:5',
            'email'=>'required|email',
            'password'=>'required'
        ],
    );
        $name=$request->input('name');
        $email=$request->input('email');
        $password=$request->input('password');
        // HASH will import above
        $hashp=Hash::make($password);
        $data=array('name'=>$name,'email'=>$email,'password'=>$hashp);
        hashmodel::create($data);
        return view("hashreg");

    }

public function index2(){
        return view('hashlog');
    }


public function hloggg(Request $request){
        $email=$request->input('email');
        $password=$request->input('password');
        $data=hashmodel::where('email',$email)->first();
        if($data){
            if(Hash::check($password,$data->password)){
                $request->session()->put('name',$data->name);
                return view("hashhome");
            }
            else{
                return view('hashlog');
            }
        }

    }

    public function hhome(){
        return view("hashhome");
    }
}


