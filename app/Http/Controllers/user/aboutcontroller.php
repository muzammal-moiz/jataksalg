<?php

namespace App\Http\Controllers\user;
use App\Models\about;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class aboutcontroller extends Controller
{
    public function about(){
        $about=about::all();
        return view('users.aboutss',compact('about'));
    }
    
    public function update_about($id){
    $about=about::find($id);
    return view('users.update_aboutss',compact('about'));
}

public function updateabout(Request $data){
    $banner=about::find($data->input('id'));
    $banner->heading=$data->input('heading');
    $banner->dcp=$data->input('dcp');
    $banner->btn=$data->input('btn');
    $banner->Heading1=$data->input('Heading1');
    $banner->Heading2=$data->input('Heading2');
    $banner->Heading3=$data->input('Heading3');
    $banner->Heading4=$data->input('Heading4');
    $banner->save();
    return redirect('/aboutss');
}

}