@extends('admin.master')

@section('body')



<div class="container">
        <div class="card">
	<br/>
	<h3 align="center">Notice upload</h3>
        <br/>
    <div class="container">
	   <form id="noticeForm">
	   	{{ csrf_field() }}
	  <div class="form-group">
	    <label for="exampleInputEmail1">Write your notice here</label>
	    <textarea class="form-control" name="notice" id="exampleInputEmail1" placeholder="notice"></textarea>
	    
	  </div>
	  
	  <input type="submit" name="upload" id="upload" class="btn btn-primary rounded" value="Upload">

    </form>
    </div>
    <br/>
    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>
    <script>
        $(document).ready(function () {
        	console.log('hello');
			$('#noticeForm').on('submit', function (event) {
			                event.preventDefault();
			                $.ajax({
			                    url: '{{URL('/admin/save/notice')}}',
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
			                        window.location.href = "{{URL::to('/admin/all/notice')}}"
			                        $('#message').css('display', 'block');
			                        $('#message').html(data.message);
			                        $('#message').addClass(data.class_name);
			                        // $('#uploaded_image').html(data.uploaded_image);
			                        $("#upload").prop('disabled', false);
			                        $('#upload').prop('value', 'Upload');
			                        $.notify("" + data.message + "", data.class_name);
			                        $('#upload_form').trigger("reset");
			                    }
			                })
			            });

        });
    </script>














<!-- <div class="card">
	<br/>
	<h3 align="center">Notice upload</h3>
        <br/>
    <div class="container">
	   <form id="noticeForm" method="post">
	   	{{ csrf_field() }}
	  <div class="form-group">
	    <label for="exampleInputEmail1">Write your notice here</label>
	    <textarea class="form-control" id="exampleInputEmail1" placeholder="notice"></textarea>
	    
	  </div>
	  
	  <input type="submit" name="upload" id="upload" class="btn btn-primary rounded" value="Upload">

    </form>
    </div>
    <br/>
    </div> -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>
    <script>
        // $(document).ready(function () {
        // 	console.log('hello');

        	// $('#noticeForm').on('submit', function (event) {
         //        event.preventDefault();
         //        $.ajax({
         //            url: '{{URL('/admin/save/notice')}}',
         //            method: "POST",
         //            data: new FormData(this),
         //            dataType: 'JSON',
         //            contentType: false,
         //            cache: false,
         //            processData: false,
         //            beforeSend: function () {
         //                $("#upload").prop('disabled', true);
         //                $('#upload').prop('value', 'Please wait....');
         //            },
         //            success: function (data) {
         //                console.log(data.ext)
         //                window.location.href = "{{URL::to('/admin/image/list')}}"
         //                $('#message').css('display', 'block');
         //                $('#message').html(data.message);
         //                $('#message').addClass(data.class_name);
         //                // $('#uploaded_image').html(data.uploaded_image);
         //                $("#upload").prop('disabled', false);
         //                $('#upload').prop('value', 'Upload');
         //                $.notify("" + data.message + "", data.class_name);
         //                $('#upload_form').trigger("reset");
         //            }
         //        })
         //    });
        }
    </script>

@endsection()