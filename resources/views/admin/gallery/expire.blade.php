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
                    <th >Email</th>

                </tr>
                </thead>
                <tbody>
                @foreach($data as $row)
                    <tr>
                        <td>{{$row->full_name}}</td>
                        <td>{{$row->phone}}</td>
                        <td>{{$row->email}}</td>


                    </tr>

                @endforeach
                </tbody>
            </table>
        </div><!-- table-wrapper -->
    </div>

@endsection()
