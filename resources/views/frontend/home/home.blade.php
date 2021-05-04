<?php

function time_elapsed_string($datetime, $full = false) {
    $now = new DateTime;
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);

    $diff->w = floor($diff->d / 7);
    $diff->d -= $diff->w * 7;

    $string = array(
        'y' => 'year',
        'm' => 'month',
        'w' => 'week',
        'd' => 'day',
        'h' => 'hour',
        'i' => 'minute',
        's' => 'second',
    );
    foreach ($string as $k => &$v) {
        if ($diff->$k) {
            $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? 's' : '');
        } else {
            unset($string[$k]);
        }
    }

    if (!$full) $string = array_slice($string, 0, 1);
    return $string ? implode(', ', $string) . ' ago' : 'just now';
}

?>


@extends('frontend.master')

@section('front')

    <head>

        <link rel="preconnect" href="https://fonts.gstatic.com">
        <link href="https://fonts.googleapis.com/css2?family=Acme&display=swap" rel="stylesheet">
        <link rel="preconnect" href="https://fonts.gstatic.com">
        <link href="https://fonts.googleapis.com/css2?family=Acme&family=Roboto+Condensed&display=swap"
              rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

</style>

    </head>
    
    <div class="viewport-content owl-carousel">
        @foreach($slider as $row)
            <div class="single-slider bg-1">
                <img src="{{URL($row->image)}}">
            </div>
        @endforeach


    </div>
    <div class="marquee-area">
        <div class="row">
            <div class="col m12 ">
                <marquee width="100%" direction="left" height="40px">
                    @foreach($notice as $row)
                        <span style="padding-right: 10px;">{{$row->notice}}</span>
                    @endforeach
                </marquee>
            </div>
        </div>
    </div>

    <div class="image-gallery">
        <!-- <div class="container"> -->
        <div class="row">
            <div class="col m4">
                <div class="col m12 s6 single-images z-depth-2">
                @foreach($homeImage1 as $row)
                    <img src="{{URL($row->image)}}" alt=""
                                                                         class="materialboxed responsive-img homeImageResponsive">
                    
                @endforeach
                {{ $homeImage1->appends(['homeImage1' => $homeImage1->currentPage()])->links() }}
                </div>
                <div class="col m12 s6 single-images z-depth-2">
                @foreach($homeImage2 as $row)
                    <img src="{{URL($row->image)}}" alt=""
                                                                         class="materialboxed responsive-img homeImageResponsive">
                    
                @endforeach
                {{ $homeImage2->appends(['homeImage2' => $homeImage2->currentPage()])->links()}}
                </div>
                <div class="col m12 s6 single-images z-depth-2">
                @foreach($homeImage3 as $row)
                    <img src="{{URL($row->image)}}" alt=""
                                                                         class="materialboxed responsive-img homeImageResponsive">
                    
                @endforeach
                {{ $homeImage3->appends(['homeImage3' => $homeImage3->currentPage()])->links() }}
                </div>
                <div class="col m12 s6 single-images z-depth-2">
                @foreach($homeImage4 as $row)
                    <img src="{{URL($row->image)}}" alt=""
                                                                         class="materialboxed responsive-img homeImageResponsive">
                    
                @endforeach
                {{ $homeImage4->appends(['homeImage4' => $homeImage4->currentPage()])->links() }}
                </div>
            </div>

            <div class="col m8">


                <div class="row">

                    <div class="col m6 s12">


                        <div class="vip-paper box-shadow z-depth-2 no-margin">
                            <h2 style="font-family: 'Acme', sans-serif;font-size:26px; text-align:center;color:yellow;">
                                Admin Post</h2>
                            <ul class="scr3">
                                @foreach($freeRecord as $row)

                                    <li>
                                        <a href="{{URL('/image/firstpaper/Free record/'.$row->date)}}">{{ date('d/m/Y',strtotime($row->date))}}</a>
                                    </li>


                                @endforeach

                            </ul>
                        </div>


                    </div>


                    <div class="col m6 s12">
                        <div class="vip-paper box-shadow z-depth-2">
                            <h2 style="font-family: 'Acme', sans-serif;font-size:22px; text-align:center;">Free Post</h2> @if(Session::has('name'))
                                <span>
                                        <a style="font-weight: bold; color: darkslateblue" href="{{URL('/post')}}"><i
                                                class="fa fa-slack" aria-hidden="true"></i>Create a post</a>
                                        </span>
                            @endif
                            <ul class="scr3">
                                @foreach($post as $row)
                                
                                    <li class="user-name-icons">
                                   
                                   <div class="img">
                                        <span class="image"><img src="{{URL($row->image)}}" alt=""></span>
                                   </div>
                                   <div class="text-area">
                                        <span class="name"><a href="{{URL('/post/view/'.$row->user_id)}}">{{$row->full_name}}</a></span>
                                     <span class="reviews">
                                        <?php $i=$row->ratings; $j=1; ?>
                                        <span  class="fa fa-star <?php if($j<=$i){ echo "checked"; } $j+=1; ?>"></span>
                                     <span  class="fa fa-star <?php if($j<=$i){ echo "checked"; } $j+=1; ?>"></span>
                                     <span  class="fa fa-star <?php if($j<=$i){ echo "checked"; } $j+=1; ?>"></span>
                                     <span  class="fa fa-star <?php if($j<=$i){ echo "checked"; } $j+=1; ?>"></span>
                                     <span  class="fa fa-star <?php if($j<=$i){ echo "checked"; } $j+=1; ?>"></span>
                                     <span  class="fa fa-star <?php if($j<=$i){ echo "checked"; } $j+=1; ?>"></span>
                                     <span  class="fa fa-star <?php if($j<=$i){ echo "checked"; } $j+=1; ?>"></span>
                                    </span>
                                     <span class="date"><?php echo date_format($row->created_at,"d-m-Y ") ?></span>
                                     <span class="text">Thai Lottery Singal Digit...............</span>
                                     <span class="office"> <i class="Tiny material-icons">brightness_7</i> GOVERNMENT LOTTERY OFFICE.......</span>
                                     <span class="time"> <i class="Tiny material-icons">access_time</i><?php echo time_elapsed_string($row->created_at); ?></span>
                                     
                            
                                   </div>
                                   
                                    
                                 </li> 


                                @endforeach


                                
                                  
                                  
                                 
                                  
                            </ul>
                            
                            
                            
                        </div>
                    </div>


                    <div class="video-area-bg ">
                        <div class="col m6 s12">
                            <div class="video-area box-shadow card z-depth-2">
                                <iframe width="100%" height="315"
                                        src="{{'https://www.youtube.com/embed/'.$youtube->link}}" frameborder="0"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                        allowfullscreen></iframe>
                            </div>
                        </div>
                        <div class="col m6 s12">
                            <div class="vip-paper box-shadow z-depth-2 no-margin ">
                                <h2 style="font-family: 'Acme', sans-serif;font-size:26px; text-align:center; color:white;">
                                    Active Members</h2>
                                <ul style="font-family: 'Acme', sans-serif;
font-family: 'Roboto Condensed', sans-serif;" class="scr2 active">
                                    @foreach($alluser as $row)

                                        <li><a href="#"><img src="{{URL($row->image)}}" alt="img">{{$row->full_name}}
                                                <span
                                                    @if($activemember) @foreach($activemember as $act) @if($act->name==$row->id)class="circle badge green"
                                                    @else class="circle badge black"
                                                    @endif @endforeach class="circle badge black" @else @endif ></span>
                                            </a></li>

                                    @endforeach


                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="video-area-bg">
                        <div class="col m6 s12" style="margin-top:15px;">
                            <div class="video-area-bg-2 ">


                                <div class="vip-paper box-shadow z-depth-2 no-margin">
                                    <h2 style="font-family: 'Acme', sans-serif;font-size:26px; text-align:center;color:white;">
                                        Vip Gallery</h2>
                                    <ul class="scr3">
                                        @foreach($data as $row)
                                            <li><a style="font-family: 'Acme', sans-serif;
font-family: 'Roboto Condensed', sans-serif; font-size:26px;"
                                                   href="{{URL('/image/firstpaper/expiry/'.$row->date)}}">{{ date('d/m/Y',strtotime($row->date))}}</a>
                                            </li>

                                        @endforeach

                                    </ul>
                                </div>
                            </div>

                        </div>
                        <div class="col m6 s12" style="margin-top:15px;">
                            <div class="video-area-bg-2 ">


                                <div class="vip-paper box-shadow z-depth-2 no-margin">
                                    <h2 style="font-family: 'Acme', sans-serif;font-size:26px; text-align:center;color:yellow;">
                                        Free Record</h2>
                                    <ul class="scr3">
                                        @foreach($freeRecord as $row)

                                            <li>
                                                <a href="{{URL('/image/firstpaper/Free record/'.$row->date)}}">{{ date('d/m/Y',strtotime($row->date))}}</a>
                                            </li>


                                        @endforeach

                                    </ul>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>


            </div>


        </div>
        <!-- </div> -->
    </div>
    <script src="https://code.jquery.com/jquery-2.1.1.min.js"></script>
    <script src="{{asset('frontend/js/owl.carousel.min.js')}}"></script>


    <script type="text/javascript">

        $('.pagination > :first-child > .page-link').text('Prev');
        $('.pagination > :last-child > .page-link').text('Next');

        //owl client logo slider js
        $('.viewport-content').owlCarousel({
            loop: true,
            autoplay: true,
            dots: false,
            responsive: {
                0: {
                    items: 1
                },
                600: {
                    items: 1
                },
                1000: {
                    items: 1
                }
            }
        });


        $('.owl-carousel').owlCarousel({
            loop: true,
            margin: 10,
            responsiveClass: true,
            responsive: {
                0: {
                    items: 1,
                    nav: true
                },
                600: {
                    items: 1,
                    nav: false
                },
                1000: {
                    items: 1,
                    nav: true,
                    loop: false
                }
            }
        })


    </script>


@endsection
