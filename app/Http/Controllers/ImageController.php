<?php

namespace App\Http\Controllers;

use App\COnfirmUser;
use App\Gallery;
use App\Vipuser;
use App\Info;
use Illuminate\Http\Request;
use Session;
use Illuminate\Support\Facades\Auth;
use Validator;

class ImageController extends Controller
{
    public function firstPaper($cat, $date)
    {
        if ($cat == "Vip") {
            $user = Vipuser::where('status', '1')->where('password', Session::get('password'))->where('phone', Session::get('phone'))->first();
            if ($user) {
                $data = Gallery::where('section', $cat)->where('date', $date)->get();
//                return response()->json($data);
                return view('frontend.gallery.gallery', compact('data'));
            } else {
                $error = "Your login or password is not correct. If you are not registered please register";

                return view('frontend.vip.vuser', compact('error'));
            }
        }
        if ($cat == "expiry") {
            $cat = "Vip";
        }
        $data = Gallery::where('section', $cat)->where('date', $date)->get();
//        return response()->json($data);
        return view('frontend.gallery.gallery', compact('data'));
    }

    public function category($name)
    {
        if ($name == "Vip") {


            $user = Vipuser::where('status', '1')->where('password', Session::get('password'))->where('phone', Session::get('phone'))->first();
            if ($user) {
                $data = Gallery::select('date')->where('section', $name)->distinct()->get();
                //return response()->json($data);
                return view('frontend.gallery.category', compact('data', 'name'));
            } else {
                $error = "Your login or password is not correct. If you are not registered please register";

                return view('frontend.vip.vuser', compact('error'));
            }
        }

        $data = Gallery::select('date')->where('section', $name)->distinct()->get();
        //return response()->json($data);
        return view('frontend.gallery.category', compact('data', 'name'));
    }


    public function expiredVip()
    {
        //$days = 200;
        $data = Gallery::select('date')->where('section', 'Vip')->
        whereRaw('DATEDIFF(now(),date) > expiry')->distinct()->get();
        return response()->json(Session::get('name'));

//        $data= MyData::whereRaw('DATEDIFF(updated_at,created_at) < ?')
//            ->setBindings([$days])
//            ->get();
//
//        return \DB::table('posts')
//            ->selectRaw('*, datediff(created_at, now())')
//            ->whereRaw('datediff(created_at, now()) > ?', [-99])
//            ->get();
    }


    //Admin

    public function vuser()
    {
        return view('frontend.vip.vuser');
    }

    public function vuser_save(Request $request)
    {

//        return response()->json($request);
        $validatedData = $request->validate([
            'phone' => 'required|unique:vipusers|max:255',
            'image' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'email' => 'required|unique:vipusers|max:255',
        ]);

        $image = $request['image'];
        if ($image) {
            $new_name = '/public/images/' . rand() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images'), $new_name);
        } else {
            $new_name = '/public/images/1985510328.png';
        }


        $data = new Vipuser();
        $data->full_name = $request->full_name;
        $data->phone = $request->phone;
        $data->email = $request->email;
        $data->plan = $request->plan;
        $data->date = "pending";
        $data->image = $new_name;
        $data->bkash_number = $request->bkash_number;
        $data->trans_id = $request->transiction_id;
        $data->password = $request->password;
        $data->status = "0";
        $data->ratings = "0";
        $data->save();

        $mes = "Your registration is pending";
        $error = null;

        return back()->with(['mes' => $mes]);
    }


    public function renew_user(Request $request)
    {
        $validatedData = $request->validate([
            'phone' => 'required',
            'bkash_number' => 'required',
            'plan' => 'required',

        ]);

        $validatedData = Validator::make($request->all(), [
            'phone' => 'required',
            'bkash_number' => 'required',
            'plan' => 'required',
      ]);

        if ($validatedData->passes()) {
                $user = Vipuser::where('phone', $request->phone)->first();

             if($user) {
                $user->date = "pending";
                $user->plan = $request->plan;
                $user->bkash_number = $request->bkash_number;
                $user->trans_id = $request->transiction_id;

                $user->save();

                return response()->json([
                    'message' => "Your request submitted.Your registration is pending",
                    'class_name' => 'success'
                ]);
            } else {
                return response()->json([
                    'message' => 'Phone number not found',
                    'class_name' => 'error'
                ]);
            }
        }else{
            return response()->json([
                    'message' => $validatedData->errors()->all(),
                    'class_name' => 'error'
                ]);
        }

        


    }

    public function allusers()
    {
        $data = Vipuser::all();
        return view('admin.gallery.pending', compact('data'));
    }

    public function activeUser()
    {
        $data = Vipuser::selectRaw('*, datediff(now(),date) as exp')->whereRaw('datediff(now(),date) <= plan')->get();
//        return response()->json($data);
        return view('admin.gallery.activeUser', compact('data'));
    }

    public function expireUser()
    {
        $data = Vipuser::whereRaw('datediff(now(),date) > plan')->get();
        return view('admin.gallery.expire', compact('data'));
    }

    public function pendingUser()
    {
        $data = Vipuser::where('date', 'pending')->get();
        return view('admin.gallery.pending', compact('data'));
    }

    public function pendingActive($id)
    {
        $data = Vipuser::where('id', $id)->first();
        $data->status = "1";
        $data->date = date("Y-m-d");
        $data->save();
        return back();

    }

    public function allSlider(){
        $data=Gallery::where('section', "Slider")->get();
        return view('admin.gallery.slider',compact('data'));
    }

    public function allHomeImage(){
        $data=Gallery::where('section', "Home")->get();
        return view('admin.gallery.homeimage',compact('data'));
    }

    public function deactivateUser($id)
    {
        $data = Vipuser::where('id', $id)->first();
        $data->status = "0";
        $data->save();
//        $object=COnfirmUser::where('phone',$data->phone)->first();
//        $object->delete();
        return back();
    }

    public function activateUser($id)
    {
        $data = Vipuser::where('id', $id)->first();
        $data->status = "1";
        $data->save();
        return back();

    }

    public function allactiveusers()
    {
        $data = COnfirmUser::all();
        return view('admin.gallery.active', compact('data'));
    }


    //Log in

    public function logIn(Request $request)
    {
        $user=Vipuser::where('phone', $request->phone)->where('password', $request->password)->first();
        if(!$user){
            return response()->json([
                'message' => 'User not found',
                'class_name' => 'error',
                'type'=>'usernotfound'
            ]);
        }
        if($user->status !=1){
            return response()->json([
                'message' => 'You are not a active member',
                'class_name' => 'error',
                'type'=>'status'
            ]);
        }

        if($user->date =="pending"){
            return response()->json([
                'message' => 'Your is registration is pending',
                'class_name' => 'error',
                'type'=>'pending'
            ]);
        }

        if($user->date =="post"){
            Session::put('phone', $request->phone);
            Session::put('password', $request->password);
            Session::put('name', $user->full_name);
            Session::put('image', $user->image);
            Session::put('id', $user->id);
            $info = new Info();
            $info->name = $user->id;
            $info->save();
            return response()->json([
                'message' => 'Successfully logged in',
                'class_name' => 'success',
                'type'=>'login'
            ]);
        }

        // $user = Vipuser::where('status', '1')->where('date','!=', "pending")->where('phone', $request->phone)->where('password', $request->password)->first();
        if ($user) {
            $expiryCheck = Vipuser::where('status', '1')->where('phone', $request->phone)->where('password', $request->password)->
            whereRaw('DATEDIFF(now(),date) < plan')->first();

            // if (!$expiryCheck) {
                if (!$expiryCheck) {
                return response()->json([
                    'message' => 'Your is registration is expired',
                    'class_name' => 'error',
                    'type'=>'expired'
            ]); 
            }

            Session::put('phone', $request->phone);
            Session::put('password', $request->password);
            Session::put('name', $user->full_name);
            Session::put('image', $expiryCheck->image);
            Session::put('id', $expiryCheck->id);
//            return response()->json(Session::get(''));
//                return response()->json(Session::get('image'));
            $exsistingCheck=Info::where('name',$user->id)->first();
            if($exsistingCheck){
                $exsistingCheck->delete();
            }
            $info = new Info();
            $info->name = $user->id;
            $info->save();

            //return response()->json(Session::get('name'));
            return response()->json([
                'message' => 'Successfully logged in',
                'class_name' => 'success',
                'type'=>'login'
            ]);
        // }

    }else{
            return response()->json([
                'message' => 'Successfully Fucked up',
                'class_name' => 'success',
                'type'=>'login'
            ]);
        }
}

    public function logOut()
    {
        $info = Info::where('name', Session::get('id'))->first();
        $info->delete();
        Session::forget('phone');
        Session::forget('password');
        Session::forget('name');
        Session::forget('image');
        Session::forget('id');
        return redirect('/');
    }

    public function renewForm(){
        return view('frontend.vip.renew');
    }

    public function vipDashboard()
    {
//        $user=Vipuser::where('password',Session::get('password'))->where('phone',Session::get('phone'))->first();
        $user = Vipuser::selectRaw('*, datediff(now(),date) as exp')->where('status', '1')->where('phone', Session::get('phone'))->where('password', Session::get('password'))->first();
        //->
        //whereRaw('DATEDIFF(now(),date) <= plan')
        if($user){
            return view('frontend.dashboard.vip',compact('user'));
        }
        return redirect('/');
    }

    public function adminlogOut(){


        Auth::logout();
        return view('auth.login');
    }

    public function activeUserChangePassword($id){
        return view('admin.gallery.userChangePassword',compact('id'));
    }

    public function activeUserChangePasswordSave(Request $request){
        
        $validatedData = Validator::make($request->all(), [
        'password' => 'required|',
        'password_confirmation' => 'required|same:password',
      ]);



        if ($validatedData->passes()) {
            $data=Vipuser::where('id',$request->id)->first();
            $data->password=$request->password;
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
}












