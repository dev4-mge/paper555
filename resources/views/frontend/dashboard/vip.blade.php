@extends('frontend.master')

@section('front')
<div class="container">
<div class="row vip-members">
<div class="col m6 s12">
     <div class="vip-paper box-shadow z-depth-2 ">
          <h2>Member Information</h2>
               <div class="vip-content">
                <p><img height="150px" width="150px" src="{{URL(session('image'))}}" alt="img"></p>
                <p>Name : {{$user->full_name}}</p>
                <p>Phone : {{$user->phone}}</p>
                <p>Email : {{$user->email}}</p>
                <p>Expiry : {{$user->plan-$user->exp}} days</p>
                </div>
            </div>

        </div>



<div class="col m6 s12">
     <div class="vip-paper box-shadow z-depth-2 ">
          <h2>Actions</h2>
               <div class="vip-content">
                    <ul>
                        <li><a style="font-weight: bold; color: darkslateblue" href="{{URL('/post')}}"><i class="fa fa-slack" aria-hidden="true"></i>Create a post</a></li>
                        <li><a style="font-weight: bold; color: darkslateblue" href="{{URL('/image/category/Vip')}}"><i class="fa fa-slack" aria-hidden="true"></i>Go to vip gallery</a></li>
                        <li><a style="font-weight: bold; color: darkslateblue" href="{{URL('/user/change/password')}}"><i class="fa fa-slack" aria-hidden="true"></i>Change Profile</a></li>
                    </ul>
                </div>
            </div>

        </div>



      </div>
</div>
@endsection
