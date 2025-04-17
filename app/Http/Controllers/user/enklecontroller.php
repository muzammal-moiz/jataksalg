<?php

namespace App\Http\Controllers\user;
use App\Models\enkle;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class enklecontroller extends Controller
{
    public function enkle(){
        $enkle=enkle::all();
        return view('users.enkle',compact('enkle'));
    }
    public function add_enkle(){
        return view('users.add_enkle');
    }
    public function insert_enkle(Request $data){
        $enkle=new enkle();
        $enkle->Heading1=$data->input('Heading1');
        $enkle->dcp=$data->input('dcp');
        $enkle->save();
        return redirect('/enkle');
  }

  public function update_enkle($id){
    $enkle=enkle::find($id);
    return view('users.update_enkle',compact('enkle'));
}


public function updateenkle(Request $data){
    $enkle=enkle::find($data->input('id'));
    $enkle->Heading1=$data->input('Heading1');
    $enkle->dcp=$data->input('dcp');
    $enkle->save();
    return redirect('/enkle');
}

public function delete_enkle($id){
    $enkle=enkle::find($id);
    $enkle->delete();
    return view('users.enkle');
}
}