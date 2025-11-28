<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\joinmodel;
use App\Models\joinmodel2;
class joincontroller extends Controller
{
    public function index(){
        return view('jreg');
    }
 public function jadd(Request $request){
    $name=$request->input('name');
        $age=$request->input('age');
        $place=$request->input('place');
        $maths=$request->input('maths');
        $english=$request->input('english');
        $data=array('name'=>$name,'age'=>$age,'place'=>$place);
        $id=joinmodel::insertGetId($data);
        $data2=array('sid'=>$id,'maths'=>$maths,'english'=>$english);
        joinmodel2::create($data2);
        return view('jreg');
 }


    public function jview(){

 $data=joinmodel::join('marks_tb','students_tb.id','=','marks_tb.sid')->select(
            'students_tb.id as studid', // alias to avoid conflict
            'students_tb.name',
            'students_tb.age',
            'students_tb.place',
            'marks_tb.maths',
            'marks_tb.english'
        )->get();
return view("jview",['res'=>$data]);
    }

public function jedit($id){

         $data=joinmodel::find($id);
        $data2=joinmodel2::where('sid',$id)->first();
        return view('jedit',['res'=>$data,'res2'=>$data2]);
}

public function jeditt(Request $request,$id){
        $name=$request->input('name');
        $age=$request->input('age');
        $place=$request->input('place');
        $maths=$request->input('maths');
        $english=$request->input('english');
        $data1=array('name'=>$name,'age'=>$age,'place'=>$place);
        $data2=array('maths'=>$maths,'english'=>$english);
        joinmodel::where('id',$id)->update($data1);
        joinmodel2::where('sid',$id)->update($data2);
        return redirect('jview');

    }

    
public function jdelete($id){
        //delt child ie mark first then student
        joinmodel2::where('sid',$id)->delete();
        joinmodel::where('id',$id)->delete();
        return redirect('jview');
    }






}

