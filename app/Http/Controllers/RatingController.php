<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Vipuser;
class RatingController extends Controller
{
    public function manageRatings(){
    	$data=Vipuser::where('status', '1')->orderBy('id','desc')->get();
    	return view('admin.gallery.manageRatings',compact('data'));
    }

    public function changeRating($id){
    	$ids=explode("_",$id);
    	$user = Vipuser::where('id', $ids[0])->first();
    	$user->ratings=$ids[1];
    	$user->save();
    	return response()->json([
    		'message'=>'Success'
    	]);
    }
}
