<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\regmodel;


class regcontroller extends Controller
{
    public function view()
    {
        return view('form');
    }
    // $request is using
    public function add(Request $request){
        // validating that req
 $request->validate([
                    'name'=>'required|regex:/^[a-z A-Z]+$/|min:5|max:10',
                    'age'=>'required',
                
    ]);

                $name=$request->input('name');
                $age=$request->input('age');
                $data=array('name'=>$name,'age'=>$age);
                regmodel::create($data);
                return redirect('form');
    }


// to view form

 public function fview(){
        $data=regmodel::all();
        return view("formview",['res'=>$data]);
    }

    public function fedit($id){
        $data=regmodel::find($id);
        return view('formedit',['res'=>$data]);

        
    }

    
    public function feditt(Request $request,$id){
        $name=$request->input('name');
        $age=$request->input('age');
       
        $data=array('name'=>$name,'age'=>$age);
         regmodel::where('id',$id)->update($data);
         return redirect("vieww");   
    }

    public function fdelete($id){
        regmodel::where('id',$id)->delete();
        return redirect('vieww');
    }


     

}

