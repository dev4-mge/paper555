@extends('admin.master')

@section('body')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

<style>
	.checked {
  color: red;
}

.rating_bar:hover > span:before {
    color: red;
}

.rating_bar > span:hover ~ span:before {
    color: black;
}

</style>


<div class="container">
        <div class="card">
	<br/>
	<h3 align="center">All User Ratings</h3>
        <br/>
    <div class="container">
	   

    <div class="table-wrapper text-black">
            <table id="datatable1" class="table table-active table-responsive">
                <thead>
                <tr>
                    <th class="wd-15p">Name</th>
                    <th class="wd-15p">Ratings</th>
                    

                </tr>
                </thead>
                <tbody>
                @foreach($data as $row)
                    <tr>
                        <td>{{$row->full_name}}</td>
                        <td id="<?php echo $row->id ?>" class="rating_bar">
                        	<?php $i=$row->ratings; $j=1; ?>
                        	<span id="<?php echo $row->id ?>_1" class="fa fa-star <?php if($j<=$i){ echo "checked"; } $j+=1; ?>"></span>
							<span id="<?php echo $row->id ?>_2" class="fa fa-star <?php if($j<=$i){ echo "checked"; } $j+=1; ?>"></span>
							<span id="<?php echo $row->id ?>_3" class="fa fa-star <?php if($j<=$i){ echo "checked"; } $j+=1; ?>"></span>
							<span id="<?php echo $row->id ?>_4" class="fa fa-star <?php if($j<=$i){ echo "checked"; } $j+=1; ?>"></span>
							<span id="<?php echo $row->id ?>_5" class="fa fa-star <?php if($j<=$i){ echo "checked"; } $j+=1; ?>"></span>
							<span id="<?php echo $row->id ?>_6" class="fa fa-star <?php if($j<=$i){ echo "checked"; } $j+=1; ?>"></span>
							<span id="<?php echo $row->id ?>_7" class="fa fa-star <?php if($j<=$i){ echo "checked"; } $j+=1; ?>"></span>
                        </td>
                    </tr>

                @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <br/>
    </div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>
    <script>
    	$(document).on('click', 'span', function () {
    		// alert(this.id);
    		$.ajax({
  				url: '{{URL('/admin/change/rating/')}}'+"/"+this.id,
  				method: "GET",
  				success: function(response){
    				window.location.href = "{{URL::to('/admin/manage/ratings')}}";
  					}
				});
		});
    </script>

@endsection()