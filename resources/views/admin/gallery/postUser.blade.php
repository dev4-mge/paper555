@extends('admin.master')

@section('body')
    <div class="card pd-20 pd-sm-40">
        <div class="row">
            <div class="col-md-10"><h6 class="card-body-title">All notice</h6></div>
            <div class="col-md-2"><a href="{{URL('/admin/notice')}}" class="btn btn-primary text-white rounded">Add new</a></div>
        </div>
        <br>
        <br>


        <div class="table-wrapper text-black">
            <table id="datatable1" class="table table-active table-responsive">
                <thead>
                <tr>
                    <th class="wd-15p">Name</th>
                    <th class="wd-20p">Phone</th>
                    <th class="wd-20p">Password</th>

                </tr>
                </thead>
                <tbody>
                @foreach($data as $row)
                    <tr>
                        <td>{{$row->notice}}</td>
                        <td>{{$row->notice}}</td>
                        <td>{{$row->notice}}</td>


                        <td>
                            <a href="{{URL('/admin/delete/notice/'.$row->id)}}" id="myButton"  >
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
