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
                    <th width="15%">Name</th>
                    <th width="15%">Phone</th>
                    <th width="10%">Expiry</th>
                    <th width="10%">Plan</th>
                    <th width="15%">Bkash Number</th>
                    <th width="15%">Trans Id</th>
                    <th width="10%"> Action</th>

                </tr>
                </thead>
                <tbody>
                @foreach($data as $row)
                    <tr>
                        <td>{{$row->full_name}}</td>
                        <td>{{$row->phone}}</td>
                        <td>{{$row->date}}</td>
                        <td>{{$row->plan}} days</td>
                        <td>{{$row->bkash_number}}</td>
                        <td>{{$row->trans_id}}</td>



                        <td>
                            @if($row->date=="pending")<a href="{{URL('/admin/pending/activate-pending/'.$row->id)}}"><span class="badge badge-success">Activate</span></a>
                            @else <a href="{{URL('/admin/users/deactivate/'.$row->id)}}"><span class="badge badge-danger">Deactivate</span></a>
                            @endif
                        </td>

                    </tr>

                @endforeach
                </tbody>
            </table>
        </div><!-- table-wrapper -->
    </div>

@endsection()
