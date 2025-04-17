<?php

namespace App\Http\Controllers\user;
use App\Models\functions;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class functioncontroller extends Controller
{
    public function functionchange(){
        $function=functions::all();
        return view('users.function',compact('function'));
    }

    public function add_function(){
        return view('users.add_function');
    }

    public function insert_function(Request $data){
        $function=new functions();
        $function->heading=$data->input('heading');
        $function->dcp=$data->input('dcp');
        $function->image=$data->file('image')->getClientOriginalName();
        $data->file('image')->move('user/uploads/',$function->image);
        $function->save();
        return redirect('/functionchange');
  }

  public function update_function($id){
    $function=functions::find($id);
    return view('users.update_function',compact('function'));
}

public function updatefunction(Request $data){
    $function=functions::find($data->input('id'));
    $function->heading=$data->input('heading');
    $function->dcp=$data->input('dcp');
    if($data->hasFile('image')) {
    $function->image=$data->file('image')->getClientOriginalName();
    $data->file('image')->move('user/uploads/',$function->image);
    }
    $function->save();
    return redirect('/functionchange');
}

public function delete_function($id){
    $function=functions::find($id);
    $function->delete();
    return redirect()->back();
}


}