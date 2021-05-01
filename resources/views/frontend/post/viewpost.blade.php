@extends('frontend.master')

@section('front')

    <div class="">



    	<div class="row">
    		<div class="col s12 m6 l6">
                    <div class="card" style="margin: 20px;padding: 20px">
	                <div ><h4>{{$data->title}}</h4></div>
                    <p>Author : <span style="color: blue"><img class="imgclass" src="{{URL($data->user_photo)}}" alt="img">{{$data->user_name}}</span></p>
	        <div>
	            <img  class="postImage" src="{{URL($data->image)}}" alt="" class="materialboxed responsive-img card">
	        </div>
	        <div style="padding-bottom: 30px">
	            {!! $data->post !!}
	        </div>
            </div>
        </div>

        <div class="col s12 m6 l6">
                <div class="card" style="margin: 20px;padding: 20px;">

                    <h4>All Comments</h4>

                    <div class="row">
                        @foreach($comment as $row)

                            <div>
                            	<h5><img class="imgclass" src="{{URL($data->user_photo)}}" alt="img"><span style="color: blue">{{$row->user_name}}</span></h5>
                            	<p>{!! $row->comment !!}</p>
                            </div>
                            @endforeach

                            <div>
                            	<p style="color: green;font-weight: bold">Make a comment</p>
                            	<div>
                            		<form  id="commentForm" >
                            			{{ csrf_field() }}
                            			<input type="hidden" name="post_id" value="{{$data->id}}">
                            			<div><textarea id="text" required name="comment"></textarea></div>
                                        <div class="emotion expression">
                                            <i class="icon icon-emoticon-smile"></i>
                                            <i class="far fa-surprise"></i>
                                            <i class="far fa-smile-wink"></i>
                                            <i class="far fa-smile-beam"></i>
                                            <i class="far fa-sad-tear"></i>
                                            <i class="far fa-sad-cry"></i>
                                            <i class="far fa-meh-rolling-eyes"></i>
                                            <i class="far fa-meh"></i>
                                            <i class="fal fa-grin-wink"></i>
                                            <i class="far fa-grin-stars"></i>
                                            <i class="fal fa-grin-squint-tears"></i>
                                            <i class="fal fa-grin-alt"></i>
                                            <i class="far fa-smile"></i>
                                            <i class="fal fa-laugh-wink"></i>
                                            <i class="far fa-grin-tongue"></i>
                                            <i class="far fa-frown"></i>
                                            <i class="fal fa-angry"></i>

                                        </div>
                            			<!-- <input type="submit" class="btn" id="upload" /> -->
                            			<div><input type="submit" name="upload" id="upload" class="btn btn-primary rounded" value="Upload"></div>

                            		</form>
                            	</div>
                                <style>
                                    .inline li{list-style: none; display: inline-block}
                                    .emotion i{ cursor: pointer;}
                                </style>

                              <!-- <div class="row center-align">
                                 {{$comment->links()}}
                              </div> -->






                                <div class="pagination" style="margin: 30px;padding-left: 63px;">
                                    {{-- Previous Page Link --}}
                                    @if ($comment->onFirstPage())
                                    <li class="disabled"><a href="#!"><i class="material-icons">chevron_left</i></a></li>
                                    @else
                                    <li class="waves-effect"><a href="{{ $comment->previousPageUrl() }}"><i class="material-icons">chevron_left</i></a></li>
                                    @endif

                                    {{-- Page Number Links --}}
                                    @for($i=1; $i<=$comment->lastPage(); $i++)
                                        @if($i==$comment->currentPage())
                                            <li class="active"><a href="?page={{$i}}">{{$i}}</a></li>
                                        @else
                                            <li class="waves-effect"><a href="?page={{$i}}">{{$i}}</a></li>
                                        @endif
                                    @endfor

                                    {{-- Next Page Link --}}
                                    @if ($comment->hasMorePages())
                                    <li class="waves-effect"><a href="{{ $comment->nextPageUrl() }}"><i class="material-icons">chevron_right</i></a></li>
                                    @else
                                    <li class="disabled"><a href="#!"><i class="material-icons">chevron_right</i></a></li>
                                    @endif

                                </div>









                    </div>
                </div>
            </div>
        </div>
    	</div>

</div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>
    <script>
        $(document).ready(function () {
            $('.emotion i').click(function(){
                   iconclass =   $(this).attr('class');
                  icon = '<i class="'+iconclass+'"></i>';
                  $('#text').val(icon)
                $('#commentForm').submit();
            })

			$('#commentForm').on('submit', function (event) {
			                event.preventDefault();
			                $.ajax({
			                    url: '{{URL('/save/post/comment')}}',
			                    method: "POST",
			                    data: new FormData(this),
			                    dataType: 'JSON',
			                    contentType: false,
			                    cache: false,
			                    processData: false,
			                    beforeSend: function () {
			                        $("#upload").prop('disabled', true);
			                        $('#upload').prop('value', 'Please wait....');
			                    },
			                    success: function (data) {
			                    	$('#text').val('');
			                        window.location.href = "{{URL::to('/post/view/'.$data->id)}}"
			                        $('#message').css('display', 'block');
			                        $('#message').html(data.message);
			                        $('#message').addClass(data.class_name);
			                        // $('#uploaded_image').html(data.uploaded_image);
			                        $("#upload").prop('disabled', false);
			                        $('#upload').prop('value', 'Upload');
			                        $.notify("" + data.message + "", data.class_name);
			                        // $('#commentForm').trigger("reset");
			                    }
			                })
			            });

        });
    </script>
@endsection
