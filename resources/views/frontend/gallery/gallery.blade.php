@extends('frontend.master')

@section('front')
{{--    <div class="image-gallery">--}}
{{--        <div class="container">--}}
{{--            <div class="row">--}}
{{--                <div class="col s3 m3"><img src="https://source.unsplash.com/800x600/?beach" alt="" class="materialboxed responsive-img"></div>--}}
{{--                <div class="col s3 m3"><img src="https://source.unsplash.com/800x600/?sand" alt="" class="materialboxed responsive-img"></div>--}}
{{--                <div class="col s3 m3"><img src="https://source.unsplash.com/800x600/?boat" alt="" class="materialboxed responsive-img"></div>--}}
{{--                <div class="col s3 m3"><img src="https://source.unsplash.com/800x600/?cruise" alt="" class="materialboxed responsive-img"></div>--}}
{{--                <div class="col s3 m3"><img src="https://source.unsplash.com/800x600/?beach" alt="" class="materialboxed responsive-img"></div>--}}
{{--                <div class="col s3 m3"><img src="https://source.unsplash.com/800x600/?sand" alt="" class="materialboxed responsive-img"></div>--}}
{{--                <div class="col s3 m3"><img src="https://source.unsplash.com/800x600/?boat" alt="" class="materialboxed responsive-img"></div>--}}
{{--                <div class="col s3 m3"><img src="https://source.unsplash.com/800x600/?cruise" alt="" class="materialboxed responsive-img"></div>--}}
{{--                <div class="col s3 m3"><img src="https://source.unsplash.com/800x600/?beach" alt="" class="materialboxed responsive-img"></div>--}}
{{--                <div class="col s3 m3"><img src="https://source.unsplash.com/800x600/?sand" alt="" class="materialboxed responsive-img"></div>--}}
{{--                <div class="col s3 m3"><img src="https://source.unsplash.com/800x600/?boat" alt="" class="materialboxed responsive-img"></div>--}}
{{--                <div class="col s3 m3"><img src="https://source.unsplash.com/800x600/?cruise" alt="" class="materialboxed responsive-img"></div>--}}
{{--                <div class="col s3 m3"><img src="https://source.unsplash.com/800x600/?beach" alt="" class="materialboxed responsive-img"></div>--}}
{{--                <div class="col s3 m3"><img src="https://source.unsplash.com/800x600/?sand" alt="" class="materialboxed responsive-img"></div>--}}
{{--                <div class="col s3 m3"><img src="https://source.unsplash.com/800x600/?boat" alt="" class="materialboxed responsive-img"></div>--}}
{{--                <div class="col s3 m3 z-depth-4"><img src="https://source.unsplash.com/800x600/?cruise" alt="" class="materialboxed responsive-img"></div>--}}

{{--                <div class="col s12 m2">--}}
{{--                    <img class="z-depth-4" src="https://source.unsplash.com/800x600/?beach" alt="" class="materialboxed responsive-img">--}}
{{--                </div>--}}
{{--                <div class="col s12 m2">--}}
{{--                    <img class="z-depth-4" src="https://source.unsplash.com/800x600/?beach" alt="" class="materialboxed responsive-img">--}}
{{--                </div>--}}
{{--                <div class="col s12 m2">--}}
{{--                    <img class="z-depth-4" src="https://source.unsplash.com/800x600/?beach" alt="" class="materialboxed responsive-img">--}}
{{--                </div>--}}
{{--                <div class="col s12 m2">--}}
{{--                    <img class="z-depth-4" src="https://source.unsplash.com/800x600/?beach" alt="" class="materialboxed responsive-img">--}}
{{--                </div>--}}
{{--                <div class="col s12 m2">--}}
{{--                    <img class="z-depth-4" src="https://source.unsplash.com/800x600/?beach" alt="" class="materialboxed responsive-img">--}}
{{--                </div>--}}

{{--            </div>--}}
{{--        </div>--}}


        <div class="container ">

            <div class="row card" style="margin-top: 40px; margin-bottom: 40px;">

                @foreach($data as $row)

                <div class="col s12 m6 l4">
                    <img src="{{URL($row->image)}}" alt="" class="materialboxed responsive-img card">
                </div>
                @endforeach
{{--                <div class="col s12 m6 l4">--}}
{{--                    <img src="https://source.unsplash.com/800x600/?beach" alt="" class="materialboxed responsive-img card">--}}
{{--                </div>--}}
{{--                <div class="col s12 m6 l4">--}}
{{--                    <img src="https://source.unsplash.com/800x600/?beach" alt="" class="materialboxed responsive-img card">--}}
{{--                </div>--}}


{{--                <div class="col s12 m6 l4">--}}
{{--                    <img src="https://source.unsplash.com/800x600/?beach" alt="" class="materialboxed responsive-img card">--}}
{{--                </div>--}}

{{--                <div class="col s12 m6 l4">--}}
{{--                    <img src="https://source.unsplash.com/800x600/?beach" alt="" class="materialboxed responsive-img card">--}}
{{--                </div>--}}
{{--                <div class="col s12 m6 l4">--}}
{{--                    <img src="https://source.unsplash.com/800x600/?beach" alt="" class="materialboxed responsive-img card">--}}
{{--                </div>--}}

            </div>

        </div>
    </div>
    </div>
@endsection
