<?php

namespace App\Http\Controllers\user;
use App\Models\pricing;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class pricingcontroller extends Controller
{
    public function pricing(){
        $pricing=pricing::all();
        return view('users.pricing',compact('pricing'));
    }

    public function add_pricing(){
          return view('users.add_pricing');
    }


  public function insert_pricing(Request $data){
    $pricings=new pricing();
    $pricings->heading=$data->input('heading');
    $pricings->dcp=$data->input('dcp');
    $pricings->price=$data->input('price');
    $pricings->starterlist=$data->input('starterlist');
    $pricings->btn=$data->input('btn');
    $pricings->save();
    return redirect('/pricingchange');
}

public function update_pricing($id){
    $pricing=pricing::find($id);
    return view('users.update_pricing',compact('pricing'));
}

public function updatepricing(Request $data){
    $pricings=pricing::find($data->input('id'));
    $pricings->heading=$data->input('heading');
    $pricings->dcp=$data->input('dcp');
    $pricings->price=$data->input('price');
    $pricings->starterlist=$data->input('starterlist');
    $pricings->btn=$data->input('btn');
    $pricings->save();
    return redirect('/pricingchange');
}

public function delete_pricing($id){
    $pricing=pricing::find($id);
    $pricing->delete();
    return redirect()->back();
}

}