<?php

namespace App\Http\Controllers\user;
use App\Models\optimer;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class optimercontroller extends Controller
{
    public function optimer(){
        $optimer=optimer::all();
        return view('users.optimer',compact('optimer'));
    }

    public function update_optimer($id){
        $optimer=optimer::find($id);
        return view('users.update_optimer',compact('optimer'));
    }

    public function updateoptimer(Request $data){
        $optimer=optimer::find($data->input('id'));
        $optimer->heading=$data->input('heading');
        $optimer->dcp=$data->input('dcp');
        $optimer->btn=$data->input('btn');
        $optimer->save();
        return redirect('/optimer');
    }
}