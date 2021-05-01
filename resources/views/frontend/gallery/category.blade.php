@extends('frontend.master')

@section('front')
    <div class="container">
    <div class="row" style="margin-top: 30px" >



        @foreach($data as $row)
            <a href="{{URL('/image/firstpaper/'.$name.'/'.$row->date)}}">
            <div class="col m3 l3 s12"><div class="offset-l3 fade-item">
                    <div class="card-panel grey lighten-5 z-depth-1">
                        <div class="row valign-wrapper">
                            <div class="col s2" style="margin-top: 17px">
                                <i class="small material-icons">apps</i> <!-- notice the "circle" class -->
                            </div>
                            <div class="col s10" >
              <span class="black-text">
                <h5>{{ date('d/m/Y',strtotime($row->date))}}</h5>
              </span>
                            </div>
                        </div>
                    </div>
                </div></div>
            </a>
        @endforeach

    </div>
    </div>
    <script>

    </script>

@endsection
