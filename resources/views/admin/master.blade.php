<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Twitter -->
    <meta name="twitter:site" content="@themepixels">
    <meta name="twitter:creator" content="@themepixels">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Starlight">
    <meta name="twitter:description" content="Premium Quality and Responsive UI for Dashboard.">
    <meta name="twitter:image" content="http://themepixels.me/starlight/img/starlight-social.png">

    <!-- Facebook -->
    <meta property="og:url" content="http://themepixels.me/starlight">
    <meta property="og:title" content="Starlight">
    <meta property="og:description" content="Premium Quality and Responsive UI for Dashboard.">

    <meta property="og:image" content="http://themepixels.me/starlight/img/starlight-social.png">
    <meta property="og:image:secure_url" content="http://themepixels.me/starlight/img/starlight-social.png">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="600">

    <!-- Meta -->
    <meta name="description" content="Premium Quality and Responsive UI for Dashboard.">
    <meta name="author" content="ThemePixels">

    <title>Project 1</title>

    <!-- vendor css -->
    {{--  <link href="{{asset('backend/lib/font-awesome/css/font-awesome.css')}}" rel="stylesheet">
     <link href="{{asset('backend/lib/Ionicons/css/ionicons.css')}}" rel="stylesheet">
     <link href="{{asset('backend/lib/perfect-scrollbar/css/perfect-scrollbar.css')}}" rel="stylesheet"> --}}

    <link href="{{asset('backend/lib/font-awesome/css/font-awesome.css')}}" rel="stylesheet">
    <link href="{{asset('backend/lib/Ionicons/css/ionicons.css')}}" rel="stylesheet">
    <link href="{{asset('backend/lib/perfect-scrollbar/css/perfect-scrollbar.css')}}" rel="stylesheet">
    <link href="{{asset('backend/lib/highlightjs/github.css')}}" rel="stylesheet">
    <link href="{{asset('backend/lib/datatables/jquery.dataTables.css')}}" rel="stylesheet">
    <link href="{{asset('backend/lib/select2/css/select2.min.css')}}" rel="stylesheet">


    <!-- Starlight CSS -->
    <link rel="stylesheet" href="{{asset('backend/css/starlight.css')}}">
    {{--    <link rel="stylesheet" href="{{asset('backend/css/dataTables.css')}}">--}}
    <link rel="stylesheet" href="{{asset('backend/css/custom.css')}}">
    <link href='https://fonts.googleapis.com/css?family=Anaheim' rel='stylesheet'>
</head>

<body>

<!-- ########## START: LEFT PANEL ########## -->
<div class="sl-logo"><a href=""><i class="icon ion-android-star-outline"></i>Project 1</a></div>
<div class="sl-sideleft">
    <div class="input-group input-group-search">
        <input type="search" name="search" class="form-control" placeholder="Search">
        <span class="input-group-btn">
          <button class="btn"><i class="fa fa-search"></i></button>
        </span><!-- input-group-btn -->
    </div><!-- input-group -->

    <label class="sidebar-label">Navigation</label>
    <div class="sl-sideleft-menu">
        <a href="#" class="sl-menu-link">
            <div class="sl-menu-item">
                <i class="menu-item-icon icon ion-ios-home-outline tx-22"></i>
                <span class="menu-item-label">All Image</span>
                <i class="menu-item-arrow fa fa-angle-down"></i>
            </div><!-- menu-item -->
        </a>
        <ul class="sl-menu-sub nav flex-column">
            <li class="nav-item"><a href="{{URL('/admin/image/list')}}" class="nav-link">All Images</a></li>
            <li class="nav-item"><a href="{{URL('/admin/image/firstPaper')}}" class="nav-link">First Paper</a></li>
            <li class="nav-item"><a href="{{URL('/admin/image/secondPaper')}}" class="nav-link">Second Paper</a></li>
            <li class="nav-item"><a href="{{URL::to('/admin/image/lastPaper')}}}" class="nav-link">Last Paper</a></li>
            <li class="nav-item"><a href="{{URL::to('/admin/image/freeRecord')}}}" class="nav-link">Free Record</a></li>
            <li class="nav-item"><a href="{{URL('/admin/image/vip')}}" class="nav-link">Vip</a></li>


        </ul><!-- sl-menu-link -->
        <a href="#" class="sl-menu-link">
            <div class="sl-menu-item">
                <i class="menu-item-icon icon ion-ios-home-outline tx-22"></i>
                <span class="menu-item-label">All Users</span>
                <i class="menu-item-arrow fa fa-angle-down"></i>
            </div><!-- menu-item -->
        </a>
        <ul class="sl-menu-sub nav flex-column">
            <li class="nav-item"><a href="{{URL('/admin/pending/users')}}" class="nav-link">All Pending User</a></li>
            <li class="nav-item"><a href="{{URL('/admin/active/users')}}" class="nav-link">All Valid Expiry User</a></li>
            <li class="nav-item"><a href="{{URL('/admin/expired/users')}}" class="nav-link">All Expired User</a></li>



        </ul>
        <a href="{{URL('/admin/post/list')}}" class="sl-menu-link">
            <div class="sl-menu-item">
                <i class="menu-item-icon icon ion-ios-home-outline tx-22"></i>
                <span class="menu-item-label">All Posts</span>
            </div><!-- menu-item -->
        </a>
        <a href="{{URL('/admin/all/slider')}}" class="sl-menu-link">
            <div class="sl-menu-item">
                <i class="menu-item-icon icon ion-ios-home-outline tx-22"></i>
                <span class="menu-item-label">All Slider</span>
            </div><!-- menu-item -->
        </a>
        <a href="{{URL('/admin/all/home/image')}}" class="sl-menu-link">
            <div class="sl-menu-item">
                <i class="menu-item-icon icon ion-ios-home-outline tx-22"></i>
                <span class="menu-item-label">All Home Images</span>
            </div><!-- menu-item -->
        </a>
        <a href="{{URL('/admin/all/notice')}}" class="sl-menu-link">
            <div class="sl-menu-item">
                <i class="menu-item-icon icon ion-ios-home-outline tx-22"></i>
                <span class="menu-item-label">All Notices</span>
            </div><!-- menu-item -->
        </a>
        <a href="{{URL('/admin/all/youtube')}}" class="sl-menu-link">
            <div class="sl-menu-item">
                <i class="menu-item-icon icon ion-ios-home-outline tx-22"></i>
                <span class="menu-item-label">All Youtube Video</span>
            </div><!-- menu-item -->
        </a>
        <a href="{{URL('/admin/Ipaddress')}}" class="sl-menu-link">
            <div class="sl-menu-item">
                <i class="menu-item-icon icon ion-ios-home-outline tx-22"></i>
                <span class="menu-item-label">All Ip of visitors</span>
            </div><!-- menu-item -->
        </a>
        <a href="{{URL('/admin/all/post-users')}}" class="sl-menu-link">
            <div class="sl-menu-item">
                <i class="menu-item-icon icon ion-ios-home-outline tx-22"></i>
                <span class="menu-item-label">Manage Post User</span>
            </div><!-- menu-item -->
        </a>
        <a href="{{URL('/admin/manage/ratings')}}" class="sl-menu-link">
            <div class="sl-menu-item">
                <i class="menu-item-icon icon ion-ios-home-outline tx-22"></i>
                <span class="menu-item-label">Manage Ratings</span>
            </div><!-- menu-item -->
        </a>
        /
    </div><!-- sl-sideleft-menu -->

    <br>
</div><!-- sl-sideleft -->
<!-- ########## END: LEFT PANEL ########## -->

<!-- ########## START: HEAD PANEL ########## -->
<div class="sl-header">
    <div class="sl-header-left">
        <div class="navicon-left hidden-md-down"><a id="btnLeftMenu" href=""><i class="icon ion-navicon-round"></i></a>
        </div>
        <div class="navicon-left hidden-lg-up"><a id="btnLeftMenuMobile" href=""><i class="icon ion-navicon-round"></i></a>
        </div>
    </div><!-- sl-header-left -->
    <div class="sl-header-right">
        <nav class="nav">
            <div class="dropdown">
                <a href="" class="nav-link nav-link-profile" data-toggle="dropdown">
                    <span class="logged-name">{{Auth::user()->name}}</span>
                    <img src="../img/img3.jpg" class="wd-32 rounded-circle" alt="">
                </a>
                <div class="dropdown-menu dropdown-menu-header wd-200">
                    <ul class="list-unstyled user-profile-nav">
                        <li><a href=""><i class="icon ion-ios-person-outline"></i> Edit Profile</a></li>
                        <li><a href="{{URL('/admin/change/password')}}"><i class="icon ion-ios-gear-outline"></i> Change Password</a></li>
                        <li><a href="{{URL('/register')}}"><i class="icon ion-ios-folder-outline"></i> Create New</a>
                        </li>
                        <li>

                            <form method="POST" action="{{ route('logout') }}">
  @csrf
  <button class="btn btn-danger btn-block" type="submit"><i class="icon ion-power"></i> Sign Out</button>
</form>



                            <!-- <a href="{{URL('/Loged_Out')}}"><i class="icon ion-power"></i> Sign Out</a> --></li>
                    </ul>
                </div><!-- dropdown-menu -->
            </div><!-- dropdown -->
        </nav>
        <div class="navicon-right">
            <a id="btnRightMenu" href="" class="pos-relative">
                <i class="icon ion-ios-bell-outline"></i>
                <!-- start: if statement -->
                <span class="square-8 bg-danger"></span>
                <!-- end: if statement -->
            </a>
        </div><!-- navicon-right -->
    </div><!-- sl-header-right -->
</div><!-- sl-header -->
<!-- ########## END: HEAD PANEL ########## -->

<!-- ########## START: RIGHT PANEL ########## -->
<!-- sidebar-tabs -->

<!-- Tab panes -->
<!-- sl-sideright -->
<!-- ########## END: RIGHT PANEL ########## --->

<!-- ########## START: MAIN PANEL ########## -->
<div class="sl-mainpanel">
    <nav class="breadcrumb sl-breadcrumb">
        <a class="breadcrumb-item" href="index.html">Starlight</a>
        <a class="breadcrumb-item" href="index.html">Pages</a>
        <span class="breadcrumb-item active">Blank Page</span>
    </nav>

    <div class="sl-pagebody font" id="background" style="height: 100vh">

        @yield('body')


    </div><!-- sl-mainpanel -->
</div>
<!-- ########## END: MAIN PANEL ########## -->
@include('sweetalert::alert')
<script src="{{asset('backend/lib/jquery/jquery.js')}}"></script>
<script src="{{asset('backend/lib/popper.js/popper.js')}}"></script>
<script src="{{asset('backend/lib/bootstrap/bootstrap.js')}}"></script>
<script src="{{asset('backend/lib/perfect-scrollbar/js/perfect-scrollbar.jquery.js')}}"></script>

<script src="{{asset('backend/lib/highlightjs/highlight.pack.js')}}"></script>
<script src="{{asset('backend/lib/datatables/jquery.dataTables.js')}}"></script>
<script src="{{asset('backend/lib/datatables-responsive/dataTables.responsive.js')}}"></script>
<script src="{{asset('backend/lib/select2/js/select2.min.js')}}"></script>
<script src="{{asset('backend/js/notify.js')}}"></script>
<script src="{{asset('backend/lib/jquery.sparkline.bower/jquery.sparkline.min.js')}}"></script>

<script src="{{asset('backend/js/starlight.js')}}"></script>
<script src="{{asset('backend/js/back.min.js')}}"></script>
<script src="{{asset('backend/js/background.min.js')}}"></script>


<script>
    $(function () {
        'use strict';

        $('#datatable1').DataTable({
            responsive: true,
            language: {
                searchPlaceholder: 'Search...',
                sSearch: '',
                lengthMenu: '_MENU_ items/page',
            }
        });

        $('#datatable2').DataTable({
            bLengthChange: false,
            searching: false,
            responsive: true
        });

        // Select2
        $('.dataTables_length select').select2({minimumResultsForSearch: Infinity});

    });
</script>
<script>
    VANTA.BIRDS({
        el: "#background",
        mouseControls: true,
        touchControls: true,
        minHeight: 200.00,
        minWidth: 200.00,
        scale: 1.00,
        scaleMobile: 1.00,
        backgroundColor: 0xf7f7f7,
        color1: 0x90909,
        color2: 0x696b6b,
        birdSize: 0.50,
        quantity: 1.00
    })
</script>

</body>
</html>
