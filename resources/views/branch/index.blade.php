@extends('layouts.app')
@section('header')
<div class="header" style="padding:20px;">
<div class="row">
<div class="col-sm-10"><h5 style="font-weight: 600;"><i class="fas fa-dollar-sign"></i> Branches </h5></div>
<div class="col-sm-2">
@can('branch_permissions', auth()->user())
<a href="{{url('/')}}/branch/create" class="btn btn-sm btn-info"><i class="fa fa-plus"></i> Add branch</a>
@endcan
</div>
</div>
</div>
@endsection
@section('content')
<div class="row">
	<div class="col-sm-12">
		<table class="table table-condensed table-bordered table-striped">
			<thead>
				<tr>
					<th>#</th>
					<th>Name</th>
					<th>Location</th>
					<th>Tel</th>
					<th>Email</th>
					<th></th>
				</tr>
			</thead>
			<tbody>
				<?php $x = ($branches->currentpage()-1) * $branches->perpage() +1 ?>
				@foreach($branches as $branch)
				<tr>
					<td>{{$x}}</td>
					<td>{{$branch->name}}</td>
					<td>{{$branch->location}}</td>
					<td>{{$branch->tel}}</td>
					<td>{{$branch->email}}</td>
					<td><a class="btn btn-info btn-sm" href="{{url('/')}}/branch/{{$branch->id}}"><i class="fa fa-eye"></i> view</a></td>
				</tr>
				<?php $x++; ?>
				@endforeach
			</tbody>
		</table>
		{{$branches->links()}}
	</div>
</div>
@endsection