@extends('layouts.app')

@section('header')
<div class="header" style="padding:20px;">
<div class="row">
	<div class="col-sm-2">
		<h5 style="font-weight: 600;"><i class="fa fa-table"></i> Blacklist </h5>
	</div>
	<div class="col-sm-6">
	<form action="{{url('/')}}/blacklistSearch" method="POST">
		@csrf
		<div class="form-group">
			<div class="input-group">
				<select class="form-control" name="type">
					<option>Name</option>
					<option>ID Number</option>
					<option>Alias</option>
					<option>Phone</option>
				</select>
				<input type="text" name="query" class="form-control">
				<div class="input-group-append">
				<button type="submit" class="btn btn-sm btn-warning"><i class="fa fa-search"></i> Search</button>
			</div>
			</div>
		</div>
	</form>
	</div>
	<div class="col-sm-4 right">

		<div class="btn-group">
		@can('is_admin', auth()->user())
		<a href="{{url('/')}}/blacklist/create" class="btn btn-sm btn-info"><i class="fa fa-plus"></i> Add to blacklist</a>
		@endcan
	</div>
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
					<th>First Name</th>
					<th>Last Name</th>
					<th>ID Number</th>
					<th>Phone</th>
					<th>Country</th>
					<th></th>
				</tr>
			</thead>
			<tbody>
				<?php $x = ($blacklists->currentpage()-1) * $blacklists->perpage() +1 ?>
				@foreach($blacklists as $blacklist)
				<tr>
					<td>{{$x}}</td>
					<td>{{$blacklist->Name1}}</td>
					<td>{{$blacklist->Name2}}</td>
					<td>{{$blacklist->ID_NUM}}</td>
					<td>{{$blacklist->Phone1}}</td>
					<td>{{$blacklist->Country}}</td>
					<td><a class="btn btn-info btn-sm" href="{{url('/')}}/blacklist/{{$blacklist->id}}"><i class="fa fa-eye"></i> view</a></td>
				</tr>
				<?php $x++; ?>
				@endforeach
			</tbody>
		</table>
		{{$blacklists->links()}}
	</div>
</div>
@endsection