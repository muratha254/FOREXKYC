@extends('layouts.app')
@section('header')
<div class="header" style="padding:20px;">
	<div class="row">
	<div class="col-sm-4">
		<h5 style="font-weight: 600;"><i class="fa fa-table"></i> Blacklist details </h5>
</div>
	<div class="col-sm-4">
	<form action="{{url('/')}}/blacklistSearch" method="POST">
		@csrf
		<div class="form-group">
			<div class="input-group">
				<select class="form-control" name="type">
					<option>ID Number</option>
					<option>Name</option>
					<option>Alias</option>
					<option>Phone</option>
				</select>
				<input type="text" name="query" class="form-control">
				<button type="submit" class="btn btn-sm btn-light"><i class="fa fa-search"></i></button>
			</div>
		</div>
	</form>
	</div>
<div class="col-sm-4 right">
	<div class="btn-group">
<a href="{{url('/')}}/blacklist" class="btn btn-sm btn-warning"><i class="fa fa-chevron-left"></i> Back to blacklist</a>
<a href="{{url('/')}}/blacklist/create" class="btn btn-sm btn-success"><i class="fa fa-plus"></i> Add to blacklist</a>
</div>
</div>
</div>
</div>
@endsection
@section('content')
<div class="row">
	<div class="col-sm-5">
		<div class="card mb-3">
			<div class="card-body">
				<table class="table table-condensed table-bordered">
					<tr>
						<th>First Name</th>
						<td>{{$blacklist->Name1}}</td>
					</tr>
					<tr>
						<th>Last Name</th>
						<td>{{$blacklist->Name2}}</td>
					</tr>
					<tr>
						<th>ID Number</th>
						<td>{{$blacklist->ID_NUM}}</td>
					</tr>
					<tr>
						<th>Phone</th>
						<td>{{$blacklist->Phone1}}</td>
					</tr>
					<tr>
						<th>Alias 1</th>
						<td>{{$blacklist->ALIAS1}}</td>
					</tr>
					<tr>
						<th>Alis 2</th>
						<td>{{$blacklist->ALIAS2}}</td>
					</tr>
					<tr>
						<th>Alias 3</th>
						<td>{{$blacklist->ALIAS3}}</td>
					</tr>
					<tr>
						<th>Date of Birth</th>
						<td>{{$blacklist->DOB}}</td>
					</tr>
					<tr>
						<th>Country</th>
						<td>{{$blacklist->Country}}</td>
					</tr>
					<tr>
						<th>Lists</th>
						<td>{{$blacklist->List}}</td>
					</tr>
					<tr>
						<th>Memo</th>
						<td>{{$blacklist->Memo}}</td>
					</tr>
				</table>
@can('is_admin', auth()->user())
		<form action="{{url('/')}}/blacklist/{{$blacklist->id}}" method="POST">
			@csrf
			<input type="hidden" name="_method" value="DELETE">
			<div class="btn-group">
			<a href="{{url('/')}}/blacklist/{{$blacklist->id}}/edit" class="btn btn-sm btn-warning"><i class="fa fa-edit"></i> Edit</a>
			<button type="submit" class="btn btn-sm btn-danger"><i class="fa fa-trash"></i> Delete </button>
			</div>
		</form>
@endcan
			</div>
		</div>
	</div>
</div>
@endsection