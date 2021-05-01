@extends('admin.master')

@section('body')
    <div class="card pd-20 pd-sm-40">
        {{--        <div class="row">--}}
        {{--            <div class="col-md-10"><h6 class="card-body-title">All images</h6></div>--}}
        {{--            <div class="col-md-2"><a href="{{URL('/add/image')}}" class="btn btn-primary text-white rounded">Add new</a></div>--}}
        {{--        </div>--}}
        <br>
        <br>


        <div class="table-wrapper text-black">
            <table id="datatable1" class="table table-active table-responsive">
                <thead>
                <tr>
                    <th class="wd-15p">Title</th>
                    <th class="wd-15p">Post</th>

                    <th class="wd-20p">Action</th>

                </tr>
                </thead>
                <tbody>
                @foreach($data as $row)
                    <tr>
                        <td>{{$row->title}}</td>
                        <td>
                            <div>
                                <img src="{{$row->image}}" width="150px" height="150px">
                            </div>
                            {!! $row->post !!}
                        </td>




                        <td >
                            <a style="display: inline-block;" href="{{URL('/admin/post/delete/'.$row->id)}}" id="myButton"  >
                                <div><i name="remove" class="fa fa-trash" style="font-size:24px;color:darkblue"></i></div>
                            </a>
                            @if($row->status=="0")<a style="display: inline-block;" href="{{URL('/admin/approve/post/'.$row->id)}}"><span class="badge badge-success">Approve</span></a>
                            @else <a style="display: inline-block;" href="{{URL('/admin/deactive/post/'.$row->id)}}"><span class="badge badge-danger">Deactivate</span></a>
                            @endif
                        </td>

                    </tr>

                @endforeach
                </tbody>
            </table>
        </div><!-- table-wrapper -->
    </div>

@endsection()
