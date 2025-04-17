<?php

namespace App\Http\Controllers\user;
use App\Models\testimonails;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class testimonailscontroller extends Controller
{
    public function testimonails(){
    $testimonails=testimonails::all();
        return view('users.testimonails',compact('testimonails'));
    }

    public function add_testimonails(){
            return view('users.add_testimonails');
        }

        public function insert_testimonails(Request $data){
            $enkle=new testimonails();
            $enkle->destination=$data->input('destination');
            $enkle->dcp=$data->input('dcp');
            $enkle->save();
            return redirect('/testimonails');
      }

      public function update_testimonails($id){
        $testimonails=testimonails::find($id);
        return view('users.update_testimonails',compact('testimonails'));
    }

    public function updatetestimonails(Request $data){
        $testimonails=testimonails::find($data->input('id'));
        $testimonails->destination=$data->input('destination');
        $testimonails->dcp=$data->input('dcp');
        $testimonails->save();
        return redirect('/testimonails');
  }

  public function delete_testimonails($id){
    $testimonails=testimonails::find($id);
    $testimonails->delete();
    return redirect()->back();
}

}