<?php

namespace App\Http\Controllers\user;
use App\Models\campaigns;
use App\Models\product;
use App\Models\assign;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class campaignscontroller extends Controller
{
    public function campaigns(){
        $campaign=campaigns::all();
        $product=product::all();
        return view('users.campaigns',compact('campaign','product'));
    }
    public function Create_Campaign(){
        return view('users.Create-Campaign');
    }

    public function insertcampaign(Request $data){
        $campaign=new campaigns();
        $campaign->Kampagnenavn=$data->input('Kampagnenavn');
        $campaign->Købsord=$data->input('Købsord');
        $campaign->reservationer=$data->input('reservationer');
        $campaign->Facebook_opslag=$data->input('Facebook_opslag');
        $campaign->Instagram_opslag=$data->input('Instagram_opslag');
        $campaign->Instagram=$data->input('Instagram');
        $campaign->Beskedindbakke=$data->input('Beskedindbakke');
        $campaign->date=$data->input('date');
        $campaign->Video=$data->input('Video');
        $campaign->Billede=$data->input('Billede');
        $campaign->image=$data->file('image')->getClientOriginalName();
        $data->file('image')->move('user/uploads/',$campaign->image);
        $campaign->save();
        return redirect('/campaigns');
    }

    public function delete_campaign($id){
        $campaignid=campaigns::find($id);
        $campaignid->delete();
        return redirect()->back();
    }


    public function update_campaign($id){
        $campaign=campaigns::find($id);
        return view('users.update-Campaign',compact('campaign'));
    }

    public function updatecampaign(Request $data){
        $campaign=campaigns::find($data->input('id'));
        $campaign->Kampagnenavn=$data->input('Kampagnenavn');
        $campaign->Købsord=$data->input('Købsord');
        $campaign->reservationer=$data->input('reservationer');
        $campaign->Facebook_opslag=$data->input('Facebook_opslag');
        $campaign->Instagram_opslag=$data->input('Instagram_opslag');
        $campaign->Instagram=$data->input('Instagram');
        $campaign->Beskedindbakke=$data->input('Beskedindbakke');
        $campaign->date=$data->input('date');
        $campaign->Video=$data->input('Video');
        $campaign->Billede=$data->input('Billede');
        if($data->hasFile('image')) {
        $campaign->image=$data->file('image')->getClientOriginalName();
        $data->file('image')->move('user/uploads/',$campaign->image);
        }
        $campaign->save();
        return redirect('/campaigns');
    }
    public function insertdata(Request $data){
        $assignid = new Assign();
        $assignid->campaigns_id = $data->input('campaigns_id');
        $productIds = json_encode($data->checkbox);
        $assignid->product_id = $productIds;
        $assignid->save();
        return redirect('/campaigns');
    }
    
    

    

}