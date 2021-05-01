@extends('admin.master')

@section('body')
    <div class="card pd-20 pd-sm-40">
        <div class="row">
            <div class="col-md-10"><h6 class="card-body-title">All images</h6></div>
            <div class="col-md-2"><a href="{{URL('/admin/add/image')}}" class="btn btn-primary text-white rounded">Add new</a></div>
        </div>
        <br>
        <br>


        <div class="table-wrapper text-black">
            <table id="datatable1" class="table table-active table-responsive">
                <thead>
                <tr>
                    <th class="wd-15p">Date</th>
                    <th class="wd-15p">Type</th>
                    <th class="wd-15p">Expiry</th>
                    <th class="wd-20p">Image</th>
                    <th class="wd-20p">Action</th>

                </tr>
                </thead>
                <tbody>
                @foreach($data as $row)
                    <tr>
                        <td>{{$row->date}}</td>
                        <td>{{$row->section}}</td>
                        <td>{{$row->expiry}}</td>
                        <td><img src="{{URL($row->image)}}" height="70px" width="70px" /></td>


                        <td>
                            <a href="{{URL('/admin/image/delete/'.$row->id)}}" id="myButton"  >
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
