<?php

namespace App\Http\Controllers;

use App\Gallery;
use App\Post;
use Illuminate\Http\Request;
use Validator;
use App\Info;
use App\Vipuser;
use App\notice;
use RealRashid\SweetAlert\Facades\Alert;
use App\Youtubelink;
use Session;
use App\Ipaddress;

//use App\Http\Controllers\File;

class GalleryController extends Controller
{
    public function index()
    {
        $data = Gallery::all();
        return view('admin.gallery.list', compact('data'));
    }

    public function add()
    {
        return view('admin.gallery.add');
    }

    public function save(Request $request)
    {
        // $request->validate([
        //     'select_file.*' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        // ]);

        $request->file('select_file'); //  $image = $request->file('select_file');
        if ($request->hasFile('select_file')) {
            $imageNameArr = [];
            foreach ($request->select_file as $file) {
                // you can also use the original name
                  $imageName = time() . '-' . $file->getClientOriginalName();
                $imageNameArr[] = $imageName;
                // Upload file to public path in images directory
                $file->move(public_path('images'), $imageName);
                // Database operation
                $result = Gallery::create([
                    'date' => $request->date,
                    'section' => $request->section,
                    'title' => $request->date,
                    'image' => '/public/images/' . $imageName,
                    'expiry' => $request->expiry
                ]);


            }
            return response()->json([
                'message' => 'Image Upload Successfully',
                'class_name' => 'success'
            ]);
        }else  return response()->json([
            'message' => 'Failed to upload(Only jpg, jpeg, png, gif format supports)',
            'class_name' => 'error'
        ]);

        //$path = "http://localhost/Project_1/public";
      /*  $imageAll = $request->select_file;
        $supported_image = array(
            'gif',
            'jpg',
            'jpeg',
            'png'
        );
        for ($count = 0; $count < count($imageAll); $count++) {
            $image = $imageAll[$count];
            $ext = $image->getClientOriginalExtension();
            if (!in_array($ext, $supported_image)) {
                return response()->json([
                    'message' => 'Only jpg, jpeg, png, gif format supports'
                ]);
            }
        }


        $validation = Validator::make($request->all(), [
            'select_file.*' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'date' => 'required',
            'section' => 'required'
        ]);

        $imageAll = $request->select_file;


        if ($validation->passes()) {
            for ($count = 0; $count < count($imageAll); $count++) {
                $image = $imageAll[$count];
                $new_name = rand() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('images'), $new_name);
                $object = new Gallery();
                $object->date = $request->date;
                $object->section = $request->section;
                $object->title = $request->date;
                $object->image = '/public/images/' . $new_name;
                $object->expiry = $request->expiry;
                $object->save();
            }
            return response()->json([
                'message' => 'Image Upload Successfully',
                'class_name' => 'success'
            ]);
        } else {
            return response()->json([
                'message' => $validation->errors()->all(),
                'class_name' => 'error'
            ]);
        }*/
    }

    public function delete($id)
    {
        $data = Gallery::where('id', $id)->first();
        $image_path = $data->image;  // Value is not URL but directory file path
        @unlink($image_path);
        $data->delete();
        Alert::success('Delete', 'Deleted Successfully');

        return back();
    }

    public function apiData()
    {
        $data = Gallery::all();
        return response()->json($data);
    }


    //Paper

    public function paper_wise_list($paper)
    {
        $paper = trim($paper, "%7d}");
        // echo $paper;
        // exit;
        if ($paper == "firstPaper") {
            $data = Gallery::where('section', 'First paper')->get();
            return view('admin.gallery.list', compact('data'));
        } else if ($paper == "secondPaper") {
            $data = Gallery::where('section', 'Second paper')->get();
            return view('admin.gallery.list', compact('data'));
        } else if ($paper == "lastPaper") {
            $data = Gallery::where('section', 'Last paper')->get();
            return view('admin.gallery.list', compact('data'));
        } else if ($paper == "freeRecor") {
            $data = Gallery::where('section', 'Free record')->get();
            return view('admin.gallery.list', compact('data'));
        } else {
            $data = Gallery::where('section', 'Vip')->get();
            return view('admin.gallery.list', compact('data'));
        }
    }


    public function youtubeDelete($id)
    {
        $data = Youtubelink::where('id', $id)->first();
        $data->delete();
        return back();
    }

    public function addIpAddress()
    {
        $ip = $_SERVER['REMOTE_ADDR'] ?: ($_SERVER['HTTP_X_FORWARDED_FOR'] ?: $_SERVER['HTTP_CLIENT_IP']);
        $data = new Ipaddress();
        $data->ip_address = $ip;
        $data->save();
        return $ip;
    }

    public function allIpAddress()
    {
        $data = Ipaddress::orderBy('id', 'desc')->get();
        return view('admin.gallery.allIp', compact('data'));
    }

    public function ipAdressDelete($id)
    {
        $data = Ipaddress::where('id', $id)->first();
        $data->delete();
        return back();
    }


    public function home()
    {
        if (!Session::has('ipAddress')) {
            $ip = $this->addIpAddress();
            Session::put('ipAddress', $ip);
        } else {
            //Session::forget('ipAddress');
        }

        $slider = Gallery::where('section', 'Slider')->get();
        $youtube = Youtubelink::where('status', '1')->first();
        $notice = notice::all();
        
        $homeImage1 = Gallery::where('section', 'Home1')->orderBy('id','desc')->paginate(1, ['*'], 'homeImage1');
        $homeImage2 = Gallery::where('section', 'Home2')->orderBy('id','desc')->paginate(1, ['*'], 'homeImage2');
        $homeImage3 = Gallery::where('section', 'Home3')->orderBy('id','desc')->paginate(1, ['*'], 'homeImage3');
        $homeImage4 = Gallery::where('section', 'Home4')->orderBy('id','desc')->paginate(1, ['*'], 'homeImage4');
        
        
        $data = Gallery::select('date')->where('section', 'Vip')->
        whereRaw('DATEDIFF(now(),date) > expiry')->distinct()->orderBy('date', 'desc')->get();
        $alluser = Vipuser::where('status', '1')->whereRaw('DATEDIFF(now(),date) < plan')->orderBy('id', 'desc')->get();
        $post = Post::where('status', "1")->select('id', 'user_name', 'title', 'user_photo', 'image')->orderBy('id', 'desc')->get();

        // $postUser=Post::select('user_id','id')->groupBy('user_id')->get();
        // print_r($postUser);
        // exit;

        $post=Vipuser::join('posts','vipusers.id','=','posts.user_id')
                        ->select('vipusers.full_name','vipusers.ratings','vipusers.image','posts.user_id','posts.created_at')->orderBy('posts.created_at', 'desc')->groupBy('vipusers.phone')->get();
                        
        $activemember = Info::orderBy('id', 'desc')->get();
        $freeRecord = Gallery::select('date')->where('section', 'Free record')->distinct()->orderBy('date', 'desc')->get();
//        return response()->json($data);

        return view('frontend.home.home', compact(['data', 'post', 'activemember', 'alluser', 'slider', 'homeImage1','homeImage2','homeImage3','homeImage4', 'notice', 'freeRecord', 'youtube']));
    }


}
