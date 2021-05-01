@extends('frontend.master')

@section('front')

    <div class="row">
        <div class="col s12 m6 l6">
            <div class="">
                <div class="card" style="margin: 20px;padding: 20px; height: 468px">
                    <img style="height: 120px;" src="{{asset('frontend/images/BKASH-LOGO.png')}}">
                    <div>
                        <p style="font-weight: bold; color: red;">Your account has been expired</p>
                        <br/>
                        <br/>
                        <br/>
                        This is not buy and try product, after account activation course fee is not refundable.
                        <br/>
                        <br/>
                        For further help contact with course manager 
                    </div>

                </div>
            </div>
        </div>
        <div class="col s12 m6 l6">
            <div class="">
                <div class="card" style="margin: 20px;padding: 20px">

                    <h4>Renew your account</h4>
                    
                    <div class="row">
                        <form id="renewForm" class="col s12">
                            @csrf
                            <div class="row">

                                <div class="input-field col s12">
                                    <input id="phone" name="phone" type="tel" class="validate" required>
                                    <label for="phone">Phone</label>
                                </div>

                                <div class="input-field col s6">
                                    <input id="bkashnumber" name="bkash_number" type="tel" class="validate" required>
                                    <label for="bkashnumber">Bkash Number</label>
                                </div>
                                <div class="input-field col s6">
                                    <input id="transictionid" name="transiction_id" type="text" class="validate"
                                           required>
                                    <label for="transictionid">Transiction Id</label>
                                </div>
                                <div class="input-field col s12">
                                    <select style="margin-bottom: 8px;    background-color: #ddd;border-radius: 5px;    outline: none;height: 2.3rem;
    width: 100%;
    font-size: 16px;" class="browser-default" name="plan">
                                        <option value="" disabled selected>Plan</option>
                                        <option value="15">15 days(One game)</option>
                                        <option value="30">30 days(Two game)</option>
                                        <option value="45">45 days(Three game)</option>
                                    </select>
                                    <label for="bkashnumber">Plan</label>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button id="upload" type="submit" class="waves-effect waves-light btn">Submit</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
        
    </div>

    </div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>
    <script>
        $(document).ready(function () {
            console.log('hello');
            $('#renewForm').on('submit', function (event) {
                            event.preventDefault();
                            $.ajax({
                                url: '{{URL('/save/renew/vip')}}',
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
                                    $('#upload').prop('value', 'Upload');
                                    $.notify("" + data.message + "", data.class_name);
                                    $('#renewForm').trigger("reset");
                                }
                            })
                        });

        });
    </script>


@endsection()
