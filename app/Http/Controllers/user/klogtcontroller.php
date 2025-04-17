<?php

namespace App\Http\Controllers\user;
use App\Models\klogt;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class klogtcontroller extends Controller
{
    public function klogt(){
        $klogt=klogt::all();
        return view('users.klogt',compact('klogt'));
    }
    public function update_klogt($id){
        $about=klogt::find($id);
        return view('users.update_klogt',compact('about'));
    }
    public function updateklogt(Request $data){
        $banner=klogt::find($data->input('id'));
        $banner->heading=$data->input('heading');
        $banner->dcp=$data->input('dcp');
        $banner->btn=$data->input('btn');
        $banner->Heading1=$data->input('Heading1');
        $banner->Heading2=$data->input('Heading2');
        $banner->Heading3=$data->input('Heading3');
        $banner->Heading4=$data->input('Heading4');
        $banner->save();
        return redirect('/klogt');
    }
}