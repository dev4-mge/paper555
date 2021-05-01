@extends('admin.master')

@section('body')
    <div class="card pd-20 pd-sm-40">
        <div class="row">
            <div class="col-md-10"><h6 class="card-body-title">All notice</h6></div>
            <div class="col-md-2"><a href="{{URL('/admin/add/youtube')}}" class="btn btn-primary text-white rounded">Add new</a></div>
        </div>
        <br>
        <br>


        <div class="table-wrapper text-black">
            <table id="datatable1" class="table table-active table-responsive">
                <thead>
                <tr>
                    <th class="wd-15p">Yoube Video</th>
                    <th class="wd-20p">Action</th>

                </tr>
                </thead>
                <tbody>
                @foreach($data as $row)
                    <tr>
                        <td>


                          @if($row->fileType == 'upload')
                            <video controls width="200">

                                <source src="{{$row->link}}"
                                        type="video/ogg">

                                <source src="{{$row->link}}"
                                        type="video/mp4">

                                Sorry, your browser doesn't support embedded videos.
                            </video>
                           @else
                                <iframe width="200px" height="150" src="{{'https://www.youtube.com/embed/'.$row->link}}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>

                            @endif
                        </td>


                        <td>
                            @if($row->status==0)<a href="{{URL('/admin/active/youtube/'.$row->id)}}"><span class="badge badge-success">Activate</span></a>
                            @else <a><span class="badge badge-danger">Activated</span></a>
                            @endif
                        </td>

                    </tr>

                @endforeach
                </tbody>
            </table>
        </div><!-- table-wrapper -->
    </div>

@endsection()
