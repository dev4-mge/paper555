<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Post;
use App\COnfirmUser;
use Session;
use App\Vipuser;
use App\notice;
use App\Youtubelink;
use App\Comment;
use App\User;
use Illuminate\Support\Facades\Auth;
use Validator;
use Illuminate\Routing\UrlGenerator;

class PostController extends Controller
{

    protected $url;

    public function __construct(UrlGenerator $url)
    {
        $this->url = $url;
    }

    public function index(){
        $user = Vipuser::where('status', '1')->where('phone', Session::get('phone'))->where('password', Session::get('password'))->first();
        //->
        //whereRaw('DATEDIFF(now(),date) < plan')
        if($user){
            return view('frontend.post.post');
        }
        return redirect('/');
    }

    public function post_save(Request $request){
        $validatedData = $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'title' => 'required',
        ]);

//        return response()->json($request);

        $image = $request['image'];
        $new_name = rand() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('images'), $new_name);

        $data=new Post();
        $data->title=$request->title;
        $data->status="0";
        $data->post=$request->post;
        $data->image='/public/images/' . $new_name;
        $data->user_id=Session::get('id');
        $data->user_name=Session::get('name');
        $data->user_photo=Session::get('image');
        $data->save();
        $mes="You have posted successfully";
        return back()->with(['mes' => $mes]);
    }





    public function post_list(){
        $data=Post::all();

//        return response()->json($data);
        return view('admin.gallery.post',compact('data'));
    }

    public function post_delete($id){
        $data=Post::where('id',$id)->first();
        $data->delete();
        return redirect('/admin/post/list');

    }

    public function view_post($id){
        $data=Post::where('user_id',$id)->orderBy('created_at', 'DESC')->paginate(1);
        // $comment=Comment::where('post_id',$id)->orderBy('created_at', 'DESC')->paginate(3);
//        return response()->json($data);
        $user=Vipuser::where('id',$id)->first();
        return view('frontend.post.viewpost',compact(['data','user']));
    }

    public function addNotice(){
        return view('admin.gallery.notice');
    }
    public function noticeSave(Request $request){
        $data=new notice();
        $data->notice=$request->notice;
        $data->save();
        return response()->json([
                'message' => 'Notice Upload Successfully',
                'class_name' => 'success'
            ]);
    }

    public function noticeList(){
        $data=notice::all();
        return view('admin.gallery.allNotice',compact('data'));
    }

    public function noticeDelete($id){
        $data=notice::where('id',$id)->first();
        $data->delete();

        return redirect('/admin/all/notice');
    }

    public function allYoutube(){
        $data=Youtubelink::all();
        return view('admin.gallery.allyoutube',compact('data'));
    }

    public function youtubeSave(Request $request){

        $request->validate([
            'uploadvideo.*' => 'required|image|mimes:avi,ogg,mp4,wev|max:10000'
        ]);
        if($request->hasFile('uploadvideo')) {
            $imageNameArr = [];
               $file = $request->file('uploadvideo');
            // you can also use the original name
                $fileName = time().'-'.$file->getClientOriginalName();
                $imageNameArr[] = $fileName;
                // Upload file to public path in images directory
                $file->move(public_path('videos'), $fileName);
                $videolink = asset('public/videos/'.$fileName);
                // Database operation
        }else $videolink = $request->link;

        $data=new Youtubelink();
        $data->link= $videolink;
        $data->status=0;
        $data->fileType= $request->upvideo ;
        $data->save();
        return response()->json([
                'message' => 'Video Uploaded Successfully',
                'class_name' => 'success'
            ]);
    }

    public function activateYoutubelink($id){
        $data=Youtubelink::where('status','1')->first();
        if($data){
            $data->status=0;
            $data->save();

        }
        $data=Youtubelink::where('id',$id)->first();
            $data->status=1;
            $data->save();




        return back();
    }


    public function addYoutubeLink(){
        return view('admin.gallery.addyoutube');
    }

    public function saveComment(Request $request){
        $data=new Comment();
        if(Session::has('name')){
            $data->comment=$request->comment;
            $data->user_id= Session::get('id');
            $data->post_id=$request->post_id;
            $data->user_photo=Session::get('image');
            $data->user_name=Session::get('name');
            $data->save();
        }else{
            $data->comment=$request->comment;
            $data->user_id= "not logged user";
            $data->post_id=$request->post_id;
            $data->user_photo="/frontend/images/download.jpeg";
            $data->user_name="Guest user";
            $data->save();
        }

        return response()->json([
                'comment' => $data->comment,
                'userPhoto'=>$this->url->to('/').$data->user_photo,
                'userName'=>$data->user_name,
                'message'=>'Commented successfully',
                'class_name'=>'success'
            ]);
    }

    public function gifComment($id,$postId){
        $data=new Comment();
        if(Session::has('name')){
            $data->comment=$id;
            $data->user_id= Session::get('id');
            $data->post_id=$postId;
            $data->user_photo=Session::get('image');
            $data->user_name=Session::get('name');
            $data->save();
        }else{
            $data->comment=$id;
            $data->user_id= "not logged user";
            $data->post_id=$postId;
            $data->user_photo="/frontend/images/download.jpeg";
            $data->user_name="Guest user";
            $data->save();
        }

        return response()->json([
                'comment' => $this->gifArray()[$data->comment],
                'userPhoto'=>$this->url->to('/').$data->user_photo,
                'userName'=>$data->user_name,
                'message'=>'Commented successfully',
                'class_name'=>'success'
            ]);
    }

    public function gifArray(){
        return [
    'gif_1'=>'https://media.giphy.com/media/l1J9wXoC8W4JFmREY/giphy.gif',
    'gif_2'=>'https://media.giphy.com/media/TE66X5WGlWpq1edhOV/giphy.gif',
    'gif_3'=>'https://media.giphy.com/media/W2oKWbIYEioXgxVmEM/giphy.gif',
    'gif_4'=>'https://media.giphy.com/media/WU6cG51Jq1DNP2gD70/giphy.gif'
];
    }

    public function createPostUser(){
        return view('admin.gallery.createPostUser');
    }

    public function savePostUser(Request $request){
        $validatedData = Validator::make($request->all(), [
        'phone' => 'required|unique:vipusers|max:255',
        'image' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        'email' => 'required|unique:vipusers|max:255',
        'password' => 'required|',
        'password_confirmation' => 'required|same:password',
      ]);



        if ($validatedData->passes()) {
            $image = $request['image'];
        $new_name = rand() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('images'), $new_name);
            $data=new Vipuser();
            $data->password=$request->password;
            $data->email=$request->email;
            $data->phone=$request->phone;
            $data->plan=0;
            $data->bkash_number=0;
            $data->trans_id=0;
            $data->status=1;
            $data->date='post';
            $data->full_name=$request->name;
            $data->image='/public/images/' . $new_name;
            $data->save();
            return response()->json([
                'message' => 'User Created Successfully',
                'class_name' => 'success'
            ]);
        } else {
            return response()->json([
                'message' => $validatedData->errors()->all(),
                'class_name' => 'error'
            ]);
        }
    }

    public function allPostUser(){
        $data=Vipuser::where('date','post')->get();
        return view('admin.gallery.manageAllPostUser',compact('data'));
    }

    public function deletePostUser($id){
        $data=Vipuser::where('id',$id)->first();
        $data->delete();
        return back();
    }

    public function approvePost($id){
        $data=Post::where('id',$id)->first();
        $data->status="1";
        $data->save();
        return back();
    }

    public function deactivePost($id){
        $data=Post::where('id',$id)->first();
        $data->status="0";
        $data->save();
        return back();
    }

    public function reactValidation($id){
        if (Session::has('react_cookie')){
            return response()->json([
                "message"=>"Sorry you already reacted"
            ]);
        }else{
            Session::put('react_cookie',$_COOKIE['laravel_session']);
        }
    }

    public function react($id){

        $ids=explode("_", $id);
        $data=Post::where('id',$ids[0])->first();
        if($ids[1]==1){
            $data->thumbs+=1;
        }else if($ids[1]==2){
            $data->love+=1;
        }else if($ids[1]==3){
            $data->surprise+=1;
        }else if($ids[1]==4){
            $data->laough+=1;
        }

        $data->save();

        return response()->json([
            "message"=>"reacted successfully",
            "count"=>$data->thumbs+$data->love+$data->surprise+$data->laough,
            "laough"=>$data->laough,
            "love"=>$data->love,
            "thumbs"=>$data->thumbs,
            "surprise"=>$data->surprise
        ]);
        // return Session::get('react_cookie');
        


    }
}
