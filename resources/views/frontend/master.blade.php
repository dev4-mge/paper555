<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1.0" />
    <title>Project One</title>

    <!-- CSS  -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="{{asset('frontend/css/materialize.css')}}" type="text/css" rel="stylesheet" media="screen,projection" />
    <link href="{{asset('frontend/css/style.css')}}" type="text/css" rel="stylesheet" media="screen,projection" />
    <link href="{{asset('frontend/css/font-awesome.min.css')}}" type="text/css" rel="stylesheet" media="screen,projection" />
    <link href="{{asset('public/fontawesome5pro/css/all.min.css')}}" rel="stylesheet" />
    <link href="{{asset('frontend/css/owl.carousel.min.css')}}" type="text/css" rel="stylesheet" media="screen,projection" />
    <link href="{{asset('frontend/css/owl.theme.default.min.css')}}" type="text/css" rel="stylesheet" media="screen,projection" />
    <link href="{{asset('frontend/css/slicknav.css')}}" type="text/css" rel="stylesheet" media="screen,projection" />
</head>

<body class="font">

<div class="header-main">


    <div class="header-top">

        <div class="row justify-content-end f">
            <div class="col m12 s12">
                <!-- <ul class="call-mail">
                    @if(Session::has('name'))
                        <li class="active">
                           <span style="color:white"><img src="{{URL(session('image'))}}" alt="img">{{Session::get('name')}}</span>
                        </li>
                        <li><a href="{{URL('/user/logout')}}" class="waves-effect waves-light btn modal-trigger" >Log Out</a></li>
                        <li><a href="{{URL('/vip/dashboard')}}" class="waves-effect waves-light btn modal-trigger" >Dashboard</a></li>
                    @else

                    <li>
                        <form id="loginForm">
                            @csrf
                        <input  type="tel" class="aa" placeholder="phone" name="phone">
                    </li >
                    <li >
                        <input  type="password" class="aa" placeholder="password" name="password">
                    </li>
                    <li class="login-btn "><button id="loginButton" class="waves-effect waves-light btn modal-trigger" type="submit" >Log In</button></li>
                    </form>
                    <li class="login-btn "><a class="waves-effect waves-light btn modal-trigger" href="{{URL('/vuser')}}">Register</a></li>
                        @endif
                </ul> -->

            </div>

        </div>
    </div>

    <div class="logo-area">
        <!-- <div class="container"> -->
            <div class="row">
                <div class="col m12">
                    <a class="paper-logo" href="{{URL('/')}}" alt="Logo">paper<span>555</span></a>


                <!-- <div class="col m9 s12"> -->

                    @if(Session::has('name'))
                    <ul class="login-area">
                        <li class="active">
                           <span><img src="{{URL(session('image'))}}" alt="img">{{Session::get('name')}}</span>
                        </li>
                        <!-- <li><a href="{{URL('/user/logout')}}" class="waves-effect waves-light btn modal-trigger" >Log Out</a></li> -->
                        <li><a href="{{URL('/user/logout')}}"><span class="material-icons">logout</span>Log Out</a></li>
                        <li><a href="{{URL('/vip/dashboard')}}"><span class="material-icons">
dashboard
</span>Dashboard</a></li></ul>
                    @else
                   <ul class="login-area guest-user">
                       <li><a href="{{URL('/vuser')}}"><i class="fal fa-user-plus"></i> Register</a></li>
                       <li><a href="#modal1" class="modal-trigger"> <i class="far fa-sign-in-alt"></i> Login</a></li>
                   </ul>
                       @endif

              <!-- </div> -->

 </div>
            </div>
        <!-- </div> -->
    </div>



    <nav>
        <div class="nav-wrapper">
{{--            <a href="#!" class="brand-logo">Logo</a>--}}
            <a href="#" data-target="mobile-demo" class="sidenav-trigger"><i class="material-icons">menu</i></a>
            <ul class="hide-on-med-and-down">
                <li ><a href="{{URL('/')}}"><span class="material-icons">home</span>Home</a></li>
                <li><a href="{{URL('/image/category/First paper')}}"><span class="material-icons">
library_books
</span>First Paper</a></li>
                <li><a href="{{URL('/image/category/Second paper')}}"><span class="material-icons">
local_library
</span>Second Paper</a></li>
                <li><a href="{{URL('/image/category/Last paper')}}"><span class="material-icons">
menu_book
</span>Last paper</a></li>
<!--                <li class="vip-menu"><a href="{{URL('/image/category/Vip')}}"><span class="material-icons">-->
<!--request_quote</span>Vip</a></li>-->

 <li ><a href="{{URL('/vuser')}}"> <img style="height:55px;width:50px;" src="https://g-hash.co.uk/wp-content/uploads/2019/01/vip3.gif"> </a></li>
                <li class="mobile-none">@if(Session::has('name'))@else<a href="{{URL('/vuser')}}">Register</a>@endif</li>
            </ul>
        </div>
    </nav>



</div>
<div id="modal1" class="modal">
    <div class="modal-content">
        <form id="loginForm">
      <h4>Login</h4>
      <ul>
      <li>

                            @csrf
                        <input  type="tel" class="aa" placeholder="phone" name="phone">
                    </li >
                    <li >
                        <input  type="password" class="aa" placeholder="password" name="password">
                    </li>
                    <li class="login-btn "></li>

                    </ul>
    </div>
    <div class="modal-footer">
        <button id="loginButton" class="waves-effect waves-light btn modal-trigger" type="submit" >Log In</button>
      <a href="#!" class="modal-close waves-effect waves-green btn-flat">Cancel</a>
    </div>
    </form>
  </div>
<div class="main-content">
@yield('front')
</div>


<footer class="page-footer">
    <div class="footer-top">
        <div class="container">
            <div class="row">
                <div class="col m12">
                    <ul>
                        <li>We are a team of college </li>
                        <li>We are a team of college </li>
                        <li>We are a team of college </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="container">

<div class="row">
    <div class="social vip-paper box-shadow">
        <h3>Follow Us:</h3>
        <ul>
                                    <li><a href=""><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
                                    <li><a href=""><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
                                    <li><a href=""><i class="fa fa-linkedin" aria-hidden="true"></i></a></li>
                                    <li><a href=""><i class="fa fa-youtube-play" aria-hidden="true"></i></a></li>
                                </ul>
    </div>
</div>


    </div>
    <div class="footer-copyright">
        <div class="container">
             <a class="orange-text text-lighten-3" href="">@COPYRIGHT 2020 Project ALL RIGHTS RESERVED</a>
        </div>
    </div>
</footer>



<!--  Scripts-->
<script src="https://code.jquery.com/jquery-2.1.1.min.js"></script>
<script src="{{asset('frontend/js/materialize.js')}}"></script>
<script src="{{asset('frontend/js/init.js')}}"></script>
<script src="{{asset('frontend/js/jquery.slicknav.min.js')}}"></script>
<script src="{{asset('backend/js/notify.js')}}"></script>
<!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script> -->
<!-- <script src="{{asset('frontend/js/main.js')}}"></script> -->
<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function() {
        var elems = document.querySelectorAll('.materialboxed');
        var instances = M.Materialbox.init(elems, options);
    });

    document.addEventListener('DOMContentLoaded', function() {
        var elems = document.querySelectorAll('.slider');
        var instances = M.Slider.init(elems, options);
    });
    var mb = document.querySelectorAll('.materialboxed');
    M.Materialbox.init(mb, {

    })
    // Or with jQuery


    var items = document.getElementsByClassName("fade-item");
    for (let i = 0; i < items.length; ++i) {
        fadeIn(items[i], i * 600)
    }
    function fadeIn (item, delay) {
        setTimeout(() => {
            item.classList.add('fadein')
        }, delay)
    }


    $(document).ready(function() {
        $('.materialboxed').materialbox();
        $('.slider').slider(
        );
        $('.modal').modal();




        //login

        $('#loginForm').on('submit', function (event) {
            console.log('h');
                            event.preventDefault();
                            $.ajax({
                                url: '{{URL('/user/login')}}',
                                method: "POST",
                                data: new FormData(this),
                                dataType: 'JSON',
                                contentType: false,
                                cache: false,
                                processData: false,
                                beforeSend: function () {
                                    $("#loginButton").prop('disabled', true);
                                    $('#loginButton').prop('value', 'Please wait....');
                                },
                                success: function (data) {
                                    console.log('hi')
                                    if(data.type=='expired'){
                                        $.notify("" + data.message + "", data.class_name);
                                        window.location.href = "{{URL::to('/vip/renew')}}"
                                    }
                                    if(data.type=="login"){
                                        console.log('log')
                                        $("#loginButton").prop('disabled', false);
                                        $('#loginButton').prop('value', 'Login');

                                       $.notify("" + data.message + "", data.class_name);
                                        window.location.href = "{{URL::to('/vip/dashboard')}}"
                                    }
                                    if(data.class_name=='error'){
                                      $.notify("" + data.message + "", data.class_name);
                                  }
                                    // }else{
                                    //   $.notify("" + data.message + "", data.class_name);
                                    //   // window.location.href = "{{URL::to('/')}}"
                                    // }


                                    // $('#uploaded_image').html(data.uploaded_image);
                                    $("#loginButton").prop('disabled', false);
                                    $('#loginButton').prop('value', 'Login');

                                    // $('#changePasswordForm').trigger("reset");
                                }
                            })
                        });

        });








</script>

</body>

</html>
