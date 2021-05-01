@extends('frontend.master')

@section('front')


<head>
    
    <link rel="preconnect" href="https://fonts.gstatic.com">
<link href="https://fonts.googleapis.com/css2?family=Acme&display=swap" rel="stylesheet">
</head>



    <div class="row">

       

        <div class="col s12 m6 l6">
            <div class="">
                <div class="card" style="margin: 20px;padding: 20px">

                    <h4>Registration</h4>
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

                    @if(session('mes'))
                        <div class="materialert success">{{session('mes')}}</div>
                    @endif
                    @if(isset($error))
                        <div class="materialert danger">{{$error}}</div>
                    @endif
                    <div class="row">
                        <form action="{{URL('/vuser/save')}}" method="post" enctype="multipart/form-data" class="col s12">
                            @csrf
                            <div class="row">
                                <div class="input-field col s6">
                                    <input id="fullname" name="full_name" type="text" class="validate" required>
                                    <label for="fullname">Full Name</label>
                                </div>

                                <div class="input-field col s6">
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
                                    <input id="userimg" type="file" name="image"  class="validate">
                                    <label for="userimg">Image</label>
                                </div>
                                <div class="input-field col s12">
                                    <select style="margin-bottom: 8px;    background-color: #ddd;border-radius: 5px;    outline: none;height: 2.3rem;
    width: 100%;
    font-size: 16px;" class="browser-default" name="plan" required>
                                        <option value="" disabled selected>Plan</option>
                                        <option value="15">15 days(One game)</option>
                                        <option value="30">30 days(Two game)</option>
                                        <option value="45">45 days(Three game)</option>
                                    </select>
                                    <label for="bkashnumber">Plan</label>
                                </div>
                                <div class="input-field col s12">
                                    <input id="email" type="email" name="email" class="validate" required>
                                    <label for="email">Email</label>
                                </div>
                                <div class="input-field col s12">
                                    <input id="password" type="password" name="password" class="validate" required>
                                    <label for="password">Password</label>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="waves-effect waves-light btn">Submit</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
        
         <div class="col s12 m6 l6">
            <div class="">
                <div class="card" style="margin: 20px;padding: 20px; height: 650px">
                    <!--<img style="height: 120px;" src="{{asset('frontend/images/BKASH-LOGO.')}}">-->
                    <div style="font-family: 'Acme', sans-serif; font-size:30px;">
                       
                        Welcome to<b> PAPER555.com </b>. This is a Thailottery Magazine Paper site. You can get all kind of Magazine Paper for Free. Stay With us
                        <br/>
                        <br/>
                        <!--<br/>-->
                        <!--This is not buy and try product, after account activation course fee is not refundable.-->
                        <!--<br/>-->
                        <!--<br/>-->
                        <!--For further help contact with course manager -->
                    </div>

                </div>
            </div>
        </div>
        
    </div>

    </div>




@endsection()
