<?php

namespace App\Http\Controllers\user;
use App\Models\banner;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class bannercontroller extends Controller
{
    public function banners(){
        $banner=banner::all();
        return view('users.banner',compact('banner'));
    }

    public function add_banners(){
        return view('users.add_banner');
    }

    public function update_banner($id){
         $banner=banner::find($id);
         return view('users.update_banner',compact('banner'));
    }

    public function updatebanner(Request $data){
        $banner=banner::find($data->input('id'));
        $banner->heading=$data->input('heading');
        $banner->dcp=$data->input('dcp');
        if($data->hasFile('image')) {
        $banner->image=$data->file('image')->getClientOriginalName();
        $data->file('image')->move('user/uploads/',$banner->image);
        }
        $banner->btn=$data->input('btn');
        $banner->save();
        return redirect('/banner');
  }

    public function insert_banners(Request $data){
          $banner=new banner();
          $banner->heading=$data->input('heading');
          $banner->dcp=$data->input('dcp');
          $banner->image=$data->file('image')->getClientOriginalName();
          $data->file('image')->move('user/uploads/',$banner->image);
          $banner->btn=$data->input('btn');
          $banner->save();
          return redirect('/banner');
    }

    public function delete_banner($id){
        $productid=banner::find($id);
        $productid->delete();
        return redirect()->back();
    }

}