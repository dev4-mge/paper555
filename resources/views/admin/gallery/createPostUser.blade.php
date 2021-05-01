@extends('admin.master')

@section('body')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card alert alert-secondary">
                <div class="card-header">{{ __('Create Post User') }}</div>

                <div class="card-body">
                    <form id="changePasswordForm">
                        @csrf 

                        <div class="form-group row">
                            <label  class="col-md-4 col-form-label text-md-right">Name</label>

                            <div class="col-md-6">
                                <input  type="text" class="form-control" name="name" required>

                                
                            </div>
                        </div>

                        <div class="form-group row">
                            <label  class="col-md-4 col-form-label text-md-right">Phone</label>

                            <div class="col-md-6">
                                <input  type="number" class="form-control" name="phone" required>

                                
                            </div>
                        </div>
                         <div class="form-group row">
                            <label  class="col-md-4 col-form-label text-md-right">Email</label>

                            <div class="col-md-6">
                                <input  type="email" class="form-control" name="email" required>

                                
                            </div>
                        </div>

                        <div class="form-group row">
                            <label  class="col-md-4 col-form-label text-md-right">Image</label>

                            <div class="col-md-6">
                                <input  type="file" class="form-control" name="image" required>

                                
                            </div>
                        </div>

                        <div class="form-group row">
                            <label  class="col-md-4 col-form-label text-md-right">Password</label>

                            <div class="col-md-6">
                                <input  type="password" class="form-control" name="password" required>

                                
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-4 col-form-label text-md-right">Confirm Password</label>

                            <div class="col-md-6">
                                <input  type="password" class="form-control" name="password_confirmation" required >
                                
                            </div>
                        </div>

                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <input type="submit" name="upload" id="upload" class="btn btn-primary rounded" value="Submit">
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>
    <script>
        $(document).ready(function () {
			$('#changePasswordForm').on('submit', function (event) {
			                event.preventDefault();
			                $.ajax({
			                    url: '{{URL('/admin/save/post-users')}}',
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
                                        window.location.href = "{{URL::to('/admin/all/post-users')}}"
                                    }
			                        
			                        $('#message').css('display', 'block');
			                        $('#message').html(data.message);
			                        $('#message').addClass(data.class_name);
			                        // $('#uploaded_image').html(data.uploaded_image);
			                        $("#upload").prop('disabled', false);
			                        $('#upload').prop('value', 'Submit');
			                        $.notify("" + data.message + "", data.class_name);
			                        $('#changePasswordForm').trigger("reset");
			                    }
			                })
			            });

        });
    </script>

@endsection()