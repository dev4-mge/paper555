@extends('admin.master')

@section('body')
    <div class="card pd-20 pd-sm-40">
        <div class="row">
            <div class="col-md-10"><h6 class="card-body-title">All visitors ip-address</h6></div>
        </div>
        <br>
        <br>


        <div class="table-wrapper text-black">
            <table id="datatable1" class="table table-active table-responsive">
                <thead>
                <tr>
                    <th class="wd-15p">Ip Address</th>
                    <th class="wd-20p">Action</th>

                </tr>
                </thead>
                <tbody>
                @foreach($data as $row)
                    <tr>
                        <td>{{$row->ip_address}}</td>


                        <td>
                            <a href="{{URL('/admin/Ipaddress/delete/'.$row->id)}}" id="myButton"  >
                                <div><i name="remove" class="fa fa-trash" style="font-size:24px;color:darkblue"></i></div>
                            </a>
                        </td>

                    </tr>

                @endforeach
                </tbody>
            </table>
        </div><!-- table-wrapper -->
    </div>

@endsection()
