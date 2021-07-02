@extends('layouts.app')
@section('header')
<div class="header" style="padding:20px;">
	<div class="row">
		<div class="col-sm-7">
			<h5 style="font-weight: 600;"><i class="fa fa-table"></i> System users </h5>
		</div>
		<div class="col-sm-5">

			@can('user_permissions', auth()->user())
			<a href="{{url('/')}}/user/create" class="btn btn-sm btn-success"><i class="fa fa-plus"></i> Create user</a>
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
					<th>Email</th>
					<th>Phone</th>
					<th>Role</th>
					<th>Status</th>
					<th></th>
				</tr>
			</thead>
			<tbody>
				<?php $x = ($users->currentpage()-1) * $users->perpage() +1 ?>
				@foreach($users as $user)
				<tr>
					<td>{{$x}}</td>
					<td>{{$user->name}}</td>
					<td>{{$user->email}}</td>
					<td>{{$user->phone}}</td>
					<td>{{$user->role}}</td>
					<td>{{$user->status}}</td>
					<td><a class="btn btn-info btn-sm" href="{{url('/')}}/user/{{$user->id}}"><i class="fa fa-eye"></i> view</a></td>
				</tr>
				<?php $x++; ?>
				@endforeach
			</tbody>
		</table>
		{{$users->links()}}
	</div>
</div>
@endsection