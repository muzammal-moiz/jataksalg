<?php

namespace App\Http\Controllers\user;
use App\Models\contact;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class contactcontroller extends Controller
{
    public function contact(){
        $contact=contact::all();
        return view('users.contact',compact('contact'));
    }
    public function update_contact($id){
        $contact=contact::find($id);
        return view('users.update_contact',compact('contact'));
    }

    public function updatecontact(Request $data){
        $contact=contact::find($data->input('id'));
        $contact->heading=$data->input('heading');
        $contact->dcp=$data->input('dcp');
        $contact->address=$data->input('address');
        $contact->telefon=$data->input('telefon');
        $contact->email=$data->input('email');
        $contact->save();
        return redirect('/contactchange');
  }

}