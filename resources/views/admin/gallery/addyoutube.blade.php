@extends('admin.master')

@section('body')



<div class="container">
        <div class="card">
	<br/>
	<h3 align="center">Notice upload</h3>
        <br/>
    <div class="container">
	   <form id="noticeForm" action="/admin/save/youtube" enctype="multipart/form-data">
	   	{{ csrf_field() }}

           <label for="exampleInputEmail1"><input type="radio" name="upvideo" class="upvideo" value="youtube" checked> Write your youtube video here</label>  <br>
           <label for="exampleInputEmail1"><input type="radio" name="upvideo"  class="upvideo" value="upload"> Upload video</label>
	  <div class="form-group">
	             <textarea class="form-control" name="link" id="youtubelink" placeholder="Youtube link"></textarea>


               <input type="file" name="uploadvideo"  id="uploadvideo" >
           </div>

	  <input type="submit" name="upload" id="upload" class="btn btn-primary rounded" value="Upload">

    </form>



    </div>
    <br/>
    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#uploadvideo').hide();
            $('.upvideo').change(function(){
                   $('#youtubelink').val('');
                   $('#uploadvideo').val('');
                 if($(this).val() == 'youtube') { $('#youtubelink').show();  $('#uploadvideo').hide();  }
                if($(this).val() == 'upload') { $('#youtubelink').hide();  $('#uploadvideo').show();}
            })
        	console.log('hello');
			$('#noticeForm').on('submit', function (event) {
			                event.preventDefault();
			                $.ajax({
			                    url: '{{URL('/admin/save/youtube')}}',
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
			                    	if(data.class_name=='success'){
			                    		window.location.href = "{{URL::to('/admin/all/youtube')}}";

			                       		 $('#upload_form').trigger("reset");
			                    	}

			                        $('#message').css('display', 'block');
			                        $('#message').html(data.message);
			                        $('#message').addClass(data.class_name);
			                        // $('#uploaded_image').html(data.uploaded_image);
			                        $("#upload").prop('disabled', false);
			                        $('#upload').prop('value', 'Upload');
			                        $.notify("" + data.message + "", data.class_name);
			                    }
			                })
			            });

        });
    </script>


@endsection()
