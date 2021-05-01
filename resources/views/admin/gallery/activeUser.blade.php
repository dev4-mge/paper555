@extends('admin.master')

@section('body')
    <div class="card pd-20 pd-sm-40">
        {{--        <div class="row">--}}
        {{--            <div class="col-md-10"><h6 class="card-body-title">All images</h6></div>--}}
        {{--            <div class="col-md-2"><a href="{{URL('/admin/add/image')}}" class="btn btn-primary text-white rounded">Add new</a></div>--}}
        {{--        </div>--}}
        <br>
        <br>


        <div class="table-wrapper text-black">
            <table id="datatable1" class="table table-active table-responsive">
                <thead>
                <tr>
                    <th >Name</th>
                    <th >Phone</th>
                    <th >Expiry</th>
                    <th >Bkash Num</th>
                    <th >Trans Id</th>
                    <th >Status</th>
                    <th >Action</th>

                </tr>
                </thead>
                <tbody>
                @foreach($data as $row)
                    <tr>
                        <td>{{$row->full_name}}</td>
                        <td>{{$row->phone}}</td>
                        <td>{{$row->plan-$row->exp}} days</td>
                        <td>{{$row->bkash_number}}</td>
                        <td>{{$row->trans_id}}</td>
                        <td>@if($row->status==1)<span class="badge badge-success">Active</span>
                            @else <span class="badge badge-danger">Pending</span>
                            @endif
                        </td>



                        <td style="display: inline !important;">
                            @if($row->status==0)<a href="{{URL('/admin/pending/activate/'.$row->id)}}"><span class="badge badge-success">Activate</span></a>
                            @else <a href="{{URL('/admin/users/deactivate/'.$row->id)}}"><span class="badge badge-danger">Deactivate</span></a>
                            @endif
                            <a href="{{URL('/admin/active/user/change-password/'.$row->id)}}">Change Password</a>
                        </td>

                    </tr>

                @endforeach
                </tbody>
            </table>
        </div><!-- table-wrapper -->
    </div>

@endsection()
