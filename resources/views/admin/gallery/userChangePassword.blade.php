@extends('admin.master')

@section('body')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card alert alert-secondary">
                <div class="card-header">{{ __('Change User Password') }}</div>

                <div class="card-body">
                    <form id="changePasswordForm">
                        @csrf 
                        <input type="hidden" name="id" value="{{$id}}">
                        <div class="form-group row">
                            <label for="password" class="col-md-4 col-form-label text-md-right">{{ __('New Password') }}</label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control" name="password" required>

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="password-confirm" class="col-md-4 col-form-label text-md-right">{{ __('Confirm Password') }}</label>

                            <div class="col-md-6">
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required >
                                @error('password_confirmation')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <input type="submit" name="upload" id="upload" class="btn btn-primary rounded" value="Change Password">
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
			                    url: '{{URL('/admin/active/user/password-change/save')}}',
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
			                        // window.location.href = "{{URL::to('/admin/all/notice')}}"
			                        $('#message').css('display', 'block');
			                        $('#message').html(data.message);
			                        $('#message').addClass(data.class_name);
			                        // $('#uploaded_image').html(data.uploaded_image);
			                        $("#upload").prop('disabled', false);
			                        $('#upload').prop('value', 'Change Password');
			                        $.notify("" + data.message + "", data.class_name);
			                        $('#changePasswordForm').trigger("reset");
			                    }
			                })
			            });

        });
    </script>

@endsection()