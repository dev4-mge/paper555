

@extends('frontend.master')

@section('front')

<?php

$gifArray=[
    'gif_1'=>'https://media.giphy.com/media/l1J9wXoC8W4JFmREY/giphy.gif',
    'gif_2'=>'https://media.giphy.com/media/TE66X5WGlWpq1edhOV/giphy.gif',
    'gif_3'=>'https://media.giphy.com/media/W2oKWbIYEioXgxVmEM/giphy.gif',
    'gif_4'=>'https://media.giphy.com/media/WU6cG51Jq1DNP2gD70/giphy.gif'
];

 ?>

<style>

</style>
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
            <div class="custom-review">
                <i id="<?= $row->id."_".'1' ?>" class="fas fa-thumbs-up like"></i>
                <i id="<?= $row->id."_".'2' ?>" class="fas fa-heart heart"></i>
                <i id="<?= $row->id."_".'3' ?>" class="fas fa-surprise surprise"></i>
                <i id="<?= $row->id."_".'4' ?>" class="fas fa-laugh laugh"></i>
                <span class="tooltip"><span id="count_reaction">{{$row->thumbs+$row->love+$row->surprise+$row->laough}}</span><span class="tooltiptext">
                    <i  class="fas fa-thumbs-up like"></i><span id="thumbs">{{$row->thumbs}}</span>
                    <i  class="fas fa-heart heart"></i><span id="love">{{$row->love}}</span>
                    <i  class="fas fa-surprise surprise"></i><span id="surprise">{{$row->surprise}}</span>
                    <i  class="fas fa-laugh laugh"></i><span id="laough">{{$row->laough}}</span>
                </span></span>
            </div>
	        <div style="padding-bottom: 30px">
	            
	        </div>
            


        </div>
        <div class="col s12 m6 l6">
                <div class="card" style="padding: 20px;">
                    <p class="comments-title">Comments</p>
                    <hr />
                    <?php

                    $comments=DB::table('comments')->where('post_id',$row->id)->orderBy('id','desc')->get();
                     ?>
                    <div class="row">
                        <div id="comment-section" class="comments-all custom-height">
                            @foreach($comments as $item)
                                <div class="row comment-p">
                                    <div class="col s3"><img class="imgclass" src="{{URL($item->user_photo)}}" alt="img"></div>
                                    <div class="col s9 comment-part">
                                        <p class="comment-title">{{$item->user_name}}</p>
                                        
                                            <?php if($item->comment=='gif_1' || $item->comment=='gif_2' || $item->comment=='gif_3' || $item->comment=='gif_4'){ ?>
                                                <img src="<?php echo $gifArray[$item->comment] ?>" alt="img" height="80" width="80">
                                            <?php }else{ ?> 
                                               <p>{{$item->comment}}</p>
                                           <?php } ?>
                                            
                                    </div>
                                </div>
                            @endforeach
                            
                        </div>
                        <p id="show-all-comment">Show all comment</p>
                        <p id="show-less">Show less</p>
                        <div class="all-gif">
                        <img id="gif_1" src="<?php echo $gifArray['gif_1']; ?>" height="50px" width="50px" />
                        <img id="gif_2" src="<?php echo $gifArray['gif_2']; ?>" height="50px" width="50px" />
                        <img id="gif_3" src="<?php echo $gifArray['gif_3']; ?>" height="50px" width="50px" />
                        <img id="gif_4" src="<?php echo $gifArray['gif_4']; ?>" height="50px" width="50px" />
                        </div>
                            <div>
                                <div>
                                    <form  id="commentForm" >
                                        {{ csrf_field() }}
                                        <input id="postId" type="hidden" name="post_id" value="{{$row->id}}">
                                        <div><textarea id="text-area" placeholder="write your comment here..." required name="comment"></textarea></div>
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
        @endforeach

        
    	</div>

</div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>
    <script>
        $(document).ready(function () {

            $('#upload').hide();

            $('#text-area').focus(function(){
                $('#upload').show();
            });

            // $('#text-area').focusout(function(){
            //     $('#upload').hide();
            // });

            $('#show-less').hide();

            $("#show-all-comment").click(function(event) {
                $('.comments-all').removeClass('custom-height');
                $("#show-all-comment").hide();
                $("#show-less").show();
            });

            $("#show-less").click(function(event) {
                $("#show-less").hide();
                $("#show-all-comment").show();
                $('.comments-all').addClass('custom-height');
            });

            $('.all-gif > img').click(function(event) {
                id=event.target.id;
                postId=$('#postId').val()
                $.ajax({
                url: '{{URL('/user/comment/gif/')}}'+"/"+id+"/"+postId,
                method: "GET",
                success: function(response){
                    let html = `
                                    <div class="row comment-p">
                                    <div class="col s3"><img class="imgclass" src="${response.userPhoto}" alt="img"></div>
                                    <div class="col s9 comment-part">
                                        <p class="comment-title">${response.userName}</p>
                                        <img src="${response.comment}" alt="img" height="80" width="80">
                                    </div>
                                </div> `;

                                    $('#comment-section').prepend(html);
                                    $.notify("" + response.message + "", response.class_name);
                    
                    // window.location.href = "{{URL::to('/admin/manage/ratings')}}";
                    // alert(response.message);
                    }
                });
            });


            $("i").click(function(event) {
                // alert(event.target.id);
                id=event.target.id;
                $.ajax({
                url: '{{URL('/user/ratings/reaction/')}}'+"/"+id,
                method: "GET",
                success: function(response){
                    $('#count_reaction').text(response.count)
                    $('#love').text(response.love)
                    $('#thumbs').text(response.thumbs)
                    $('#laough').text(response.laough)
                    $('#surprise').text(response.surprise)
                    // window.location.href = "{{URL::to('/admin/manage/ratings')}}";
                    // alert(response.message);
                    }
                });
            });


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
			                        // window.location.href = "{{URL::to('/post/view/')}}"

                                    let html = `
                                    <div class="row comment-p">
                                    <div class="col s3"><img class="imgclass" src="${data.userPhoto}" alt="img"></div>
                                    <div class="col s9 comment-part">
                                        <p class="comment-title">${data.userName}</p>
                                        <p>${data.comment}</p>
                                    </div>
                                </div> `;

                                    $('#comment-section').prepend(html);
			                        $('#message').css('display', 'block');
			                        $('#message').html(data.message);
			                        $('#message').addClass(data.class_name);
			                        // $('#uploaded_image').html(data.uploaded_image);
			                        $("#upload").prop('disabled', false);
			                        $('#upload').prop('value', 'Upload');
			                        $.notify("" + data.message + "", data.class_name);
                                    $('#upload').hide();
			                        $('#commentForm').trigger("reset");
                                    $('#text-area').val('');
			                    }
			                })
			            });

        });
    </script>
@endsection
