@extends('frontend.master')

@section('front')
<br>
<div class="container">
 <div class="row">
              <div class="col s12 m12">
                <div class="card">
                  <div class="card-content">
                    <span class="card-title"><h3>Change Profile </h3><span style="color:red;">(Please keep it blank if you dont want to change)</span></span>
                      <form id="changePasswordForm">
                      	@csrf
                        <div class = "row">
                          <div class="input-field col m6">
                            <input id="name" type="text" name="name" value="{{$user->full_name}}" class="validate">
                            <label for="name">Name</label>
                          </div>
                          <div class="input-field col m6">
                            <input id="phone" type="number" value="{{$user->phone}}" name="phone"  class="validate">
                            <label for="phone">Phone</label>
                          </div>
                          <div class="input-field col m6">
                            <input id="email" type="email" name="email" value="{{$user->email}}"  class="validate">
                            <label for="email">Email</label>
                          </div>
                          <div class="input-field col m6">
                            <input id="password" type="password" name="password"  class="validate">
                            <label for="password">Password</label>
                          </div>
                          <input type="hidden" name="id" value="{{$user->id}}">
                          <div class="input-field col m6">
                            <input id="password_confirmation" type="password" name="password_confirmation"  class="validate">
                            <label for="password_confirmation">Confirm Password</label>
                          </div>
                          <div class="input-field col m12">
                            <button id="upload" class="btn waves-effect waves-light" type="submit" name="action">
                              Change <i class="material-icons right">send</i>
                            </button>
                            <!-- <input type="submit" name="upload" id="upload" class="btn waves-effect waves-light" value="Change Password"> -->
                          </div>
                        </div>
                      </form>


                  </div>

                </div>
              </div>
            </div>
            </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>
    <script src="{{asset('backend/js/notify.js')}}"></script>
    <script>
        $(document).ready(function () {
			$('#changePasswordForm').on('submit', function (event) {
			                event.preventDefault();
			                $.ajax({
			                    url: '{{URL('/user/change/password/save')}}',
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
                            console.log('hellow ')
                            if(data.class_name=='error'){
                              $.notify("" + data.message + "", data.class_name);
                            }else{
                              $.notify("" + data.message + "", data.class_name);
                              window.location.href = "{{URL::to('/')}}"
                            }
			                        
			                        
			                        // $('#uploaded_image').html(data.uploaded_image);
			                        $("#upload").prop('disabled', false);
			                        $('#upload').prop('value', 'Change Password');
			                        
			                        // $('#changePasswordForm').trigger("reset");
			                    }
			                })
			            });

        });
    </script>
@endsection()