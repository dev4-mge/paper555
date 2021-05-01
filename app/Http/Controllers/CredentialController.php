<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Validator;
use App\User;
use App\Vipuser;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Session;
use App\Info;

class CredentialController extends Controller
{
	public function chnagePasswordForm(Request $request){
    	return view('admin.gallery.changepassword');
    }

    public function chnagePassword(Request $request){


    	$validatedData = Validator::make($request->all(), [
        'password' => 'required|',
        'password_confirmation' => 'required|same:password',
      ]);


    	if ($validatedData->passes()) {
            $data=User::where('id',Auth::id())->first();
            $data->password=Hash::make($request->password);
            $data->save();
            return response()->json([
                'message' => 'Password Changed Successfully',
                'class_name' => 'success'
            ]);
        } else {
            return response()->json([
                'message' => $validatedData->errors()->all(),
                'class_name' => 'error'
            ]);
        }
    }

    public function chnageUserPasswordForm(){
    	$user = Vipuser::where('status', '1')->where('password', Session::get('password'))->where('phone', Session::get('phone'))->first();
    	if($user){
    		return view('frontend.vip.changepass',compact('user'));
    	}

    	return back();
    	
    }

    public function chnageUserPassword(Request $request){


    	$validatedData = Validator::make($request->all(), [
        'password' => '',
        'phone'=>'unique:vipusers',
        'password_confirmation' => 'same:password',
      ]);


    	if ($validatedData->passes()) {
            $data=Vipuser::where('id',Session::get('id'))->first();
            if($request->password){
               $data->password=$request->password; 
            }
            if($request->name){
               $data->full_name=$request->name; 
            }
            if($request->phone){
               $data->phone=$request->phone; 
            }
            if($request->email){
               $data->email=$request->email; 
            }
            $data->save();
            $info = Info::where('name', Session::get('id'))->first();
            $info->delete();
            Session::forget('phone');
            Session::forget('password');
            Session::forget('name');
            Session::forget('image');
            Session::forget('id');
            return response()->json([
                'message' => 'Profile Changed Successfully',
                'class_name' => 'success'
            ]);
        } else {
            return response()->json([
                'message' => $validatedData->errors()->all(),
                'class_name' => 'error'
            ]);
        }
    }
}
    

    
