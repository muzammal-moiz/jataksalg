<?php

namespace App\Http\Controllers\user;
use App\Models\logo;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class logocontroller extends Controller
{
    public function logos(){
     $logo=logo::all();
     return view('users.update_logo',compact('logo'));
    }
    public function update_logos(Request $data){
        $updatelogo=logo::find($data->input('id'));
        if($data->hasFile('image')) {
         $updatelogo->image=$data->file('image')->getClientOriginalName();
         $data->file('image')->move('user/uploads/',$updatelogo->image);
        }
        $updatelogo->dcp=$data->input('dcp');
        $updatelogo->save();
        return view('users.calender');
       }
}