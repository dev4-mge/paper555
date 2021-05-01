@extends('frontend.master')

@section('front')

    <div class="container">

        <h4>Write your post</h4>
        @if(session('mes'))
            <div class="materialert success">{{session('mes')}}</div>
        @endif
            @if ($errors->any())
                <div class="materialert danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>
                                <div class="material-icons">error_outline</div>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        <div class="row">
            <form action="{{URL('/post/save')}}" method="post" class="col s12" enctype="multipart/form-data">
                @csrf


                <label>Title</label>
                <div class="row">
                    <div class="input-field col s12">
                        <input name="title" id="first_name2" type="text" class="validate" required>

                    </div>
                </div>
                <label>Image</label>
                <div class="row">
                    <div class="input-field col s12">
                        <input type="file" name="image"  class="validate" required>

                    </div>
                </div>
                <label for="email">Post</label>
                <div class="row">
                    <div class="input-field col s12">
                        <textarea name="post" id="editor" required></textarea>

                    </div>
                </div>


                {{--            <div class="row">--}}
                {{--                <div class="input-field col s6">--}}
                {{--                    <input value="Alvin" id="first_name2" type="text" class="validate">--}}
                {{--                    <label class="active" for="first_name2">First Name</label>--}}
                {{--                </div>--}}
                {{--            </div>--}}
                {{--            <div class="row">--}}
                {{--                <label>Post</label>--}}
                {{--                <div class="input-field col s6">--}}
                {{--                    <textarea id="editor"></textarea>--}}

                {{--                </div>--}}
                {{--            </div>--}}
                {{--            <div class="col s6">--}}
                {{--                <textarea id="editor"></textarea>--}}
                {{--                <label for="editor">Post</label>--}}
                {{--            </div>--}}
                <div class="modal-footer">
                    <button type="submit" class="waves-effect waves-light btn">Submit</button>
                </div>
            </form>
        </div>
    </div>





    <script src="https://cdn.ckeditor.com/4.13.0/standard/ckeditor.js"></script>
    <script>
        CKEDITOR.replace('editor');
    </script>
@endsection
