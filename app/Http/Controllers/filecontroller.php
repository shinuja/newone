<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\filemodel;
class filecontroller extends Controller
{
public function index(){
    return view("filereg");
}
public function fladdd(Request $request){
        $name=$request->input('name');
        $file=$request->file('img');
        $fname=time().'.'.$file->getClientOriginalExtension();
        $file->move('images',$fname);
        $data=array('name'=>$name,'image'=>$fname);
        filemodel::create($data);
        return redirect('filereg');

        
        

    }


public function flview(){
        $data=filemodel::all();
        return view('fileview',['result'=>$data]);
    }

 public function fldelete($id){
        filemodel::where('id',$id)->delete($id);
        return redirect('fileview');

    }



public function fledit($id){
        $data=filemodel::find($id);
        return view('fileedit',['result'=>$data]);
    }

    public function fleditt(Request $request,$id){
        $name=$request->input('name');
        $image=$request->file('img');
        if($image){
            $fname=time().'.'.$image->getClientOriginalExtension();
            $image->move('images',$fname);
            $data=array('name'=>$name,'image'=>$fname);


        }
        else{
            $data=array('name'=>$name);

        }
        filemodel::where('id',$id)->update($data);
        return redirect('fileview');

    }


}
