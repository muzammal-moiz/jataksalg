<?php

namespace App\Http\Controllers\user;
use App\Models\funktioner;
use App\Models\funktionerpart_part;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class funktionercontroller extends Controller
{
public function funktioner(){
    $funktioner=funktioner::all();
    return view('users.funktioner',compact('funktioner'));
}

public function update_funktioner($id){
    $funktioner=funktioner::find($id);
    return view('users.update_funktioner',compact('funktioner'));
}

public function updatefunktioner(Request $data){
    $funktioner=funktioner::find($data->input('id'));
    $funktioner->heading=$data->input('heading');
    $funktioner->dcp=$data->input('dcp');
    $funktioner->save();
    return redirect('/funktioner');
}


//funktionerpart
public function funktionerpart(){
    $funktionerpart=funktionerpart_part::all();
    return view('users.funktionerpart',compact('funktionerpart'));
}

public function add_funktionerfart(){
    return view('users.add_funktionerpart');
}

public function insert_funktionerfart(Request $data){
    $funktionerpart=new funktionerpart_part();
    $funktionerpart->heading=$data->input('heading');
    $funktionerpart->dcp=$data->input('dcp');
    $funktionerpart->image=$data->file('image')->getClientOriginalName();
    $data->file('image')->move('user/uploads/',$funktionerpart->image);
    $funktionerpart->btn=$data->input('btn');
    $funktionerpart->save();
    return redirect('/funktionerpart');
}
public function update_funktionerpart($id){
    $funktionerpart=funktionerpart_part::find($id);
    return view('users.update_funktionerpart',compact('funktionerpart'));
}

public function updatefunktionerfart(Request $data){
    $funktionerpart=funktionerpart_part::find($data->input('id'));
    $funktionerpart->heading=$data->input('heading');
    $funktionerpart->dcp=$data->input('dcp');
    if($data->hasFile('image')) {
    $funktionerpart->image=$data->file('image')->getClientOriginalName();
    $data->file('image')->move('user/uploads/',$funktionerpart->image);
    }
    $funktionerpart->save();
    return redirect('/funktionerpart');
}


}