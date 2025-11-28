<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ajmodel;

class ajcontroler extends Controller
{
    public function index(){
        return view('ajreg');
    }

    public function ajadd(Request $request){
        $name=$request->input('name');
        $age=$request->input('age');
        $place=$request->input('place');
        $data=array('name'=>$name,'age'=>$age,'place'=>$place);
        ajmodel::create($data);
        return view('ajreg');
 }
 public function ajview(){
        return view('ajview');
    }
    public function ajvieww(){
        $data=ajmodel::all();
        return response()->json($data);
    }

public function ajedit($id){
        $data=ajmodel::find($id);
        return view("ajedit",['res'=>$data]);

    }

    public function ajeditt($id,Request $request){
        $name=$request->input('name');
       $age=$request->input('age');
        $place=$request->input('place');
        $data=array('name'=>$name,'age'=>$age,'place'=>$place);
        ajmodel::where('id',$id)->update($data);
        //this does not work bcause we get alert so to navigate give inside success function after alert
        return view('ajview');
    } 

    public function ajdelete($id){
        ajmodel::where('id',$id)->delete($id);
        return view('ajview');
    }
}












