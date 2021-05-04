@extends('frontend.master')

@section('front')

    <div class="viewPost">



    	<div class="row">
            {{ $data->links() }}
            <div class="user-name-icons test">
                                   
                                   <div class="img">
                                        <span class="image-test"><img src="{{URL($user->image)}}" alt=""></span>
                                   </div>
                                   <div class="text-area">
                                        <span class="name"><a href="{{URL('/post/view/'.$user->user_id)}}">{{$user->full_name}}</a></span>
                                     <span class="reviews">
                                        <?php $i=$user->ratings; $j=1; ?>
                                        <span  class="fa fa-star <?php if($j<=$i){ echo "checked"; } $j+=1; ?>"></span>
                                     <span  class="fa fa-star <?php if($j<=$i){ echo "checked"; } $j+=1; ?>"></span>
                                     <span  class="fa fa-star <?php if($j<=$i){ echo "checked"; } $j+=1; ?>"></span>
                                     <span  class="fa fa-star <?php if($j<=$i){ echo "checked"; } $j+=1; ?>"></span>
                                     <span  class="fa fa-star <?php if($j<=$i){ echo "checked"; } $j+=1; ?>"></span>
                                     <span  class="fa fa-star <?php if($j<=$i){ echo "checked"; } $j+=1; ?>"></span>
                                     <span  class="fa fa-star <?php if($j<=$i){ echo "checked"; } $j+=1; ?>"></span>
                                    </span>
                                     
                                     <p>
                                     <span class="office"> <i class="Tiny material-icons">brightness_7</i> GOVERNMENT LOTTERY OFFICE</span>
                                     
                                     </p>
                            
                                   </div>
                                   
                                    
                                 </div> 
                                 <div class="view-post-bottom">
                                     <p>05 May 2021 Share and add wealth together</p>
                                     <p>April 22, 2021, 15:45:36</p>
                                 </div>
                                 </div>
            @foreach($data as $row)
    		<div class="col s12 m6 l6">
                
                    
	                
                    
	        <div>
	            <img  class="postImage" src="{{URL($row->image)}}" alt="" class="materialboxed responsive-img card">
	        </div>
	        <div style="padding-bottom: 30px">
	            
	        </div>
            

        </div>
        @endforeach

        <div class="col s12 m6 l6">
                <div class="card" style="padding: 20px;">

                    <h4>All Comments</h4>

                    <div class="row">
                       

                            <div>
                            	<p style="color: green;font-weight: bold">Make a comment</p>
                            	<div>
                            		<form  id="commentForm" >
                            			{{ csrf_field() }}
                            			<input type="hidden" name="post_id" value="">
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

                        









                    </div>
                </div>
            </div>
        </div>
    	</div>

</div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>
    <script>
        $(document).ready(function () {
            $('.pagination > :first-child > .page-link').text('Prev');
            $('.pagination > :last-child > .page-link').text('Next');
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
			                        window.location.href = "{{URL::to('/post/view/')}}"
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
