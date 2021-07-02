@extends('layouts.app')
@section('header')
<div class="header" style="padding:20px;">
<h5 style="font-weight: 600;"><i class="fas fa-dollar-sign"></i> Branch details </h5>
</div>
@endsection
@section('content')
<div class="row">
	<div class="col-sm-6">
		<div class="card">
			<div class="card-body">
				<table class="table table-condensed table-bordered">
					<tr>
						<th>Name</th>
						<td>{{$branch->name}}</td>
					</tr>
					<tr>
						<th>Location</th>
						<td>{{$branch->location}}</td>
					</tr>
					<tr>
						<th>Phone</th>
						<td>{{$branch->tel}}</td>
					</tr>
					<tr>
						<th>Email</th>
						<td>{{$branch->email}}</td>
					</tr>
				</table>
		@can('branch_permissions', auth()->user())
		<form action="{{url('/')}}/branch/{{$branch->id}}" method="POST">
			@csrf
			<input type="hidden" name="_method" value="DELETE">
			<div class="btn-group">
			<a href="{{url('/')}}/branch/{{$branch->id}}/edit" class="btn btn-sm btn-warning"><i class="fa fa-edit"></i> Edit</a>
			<button type="submit" class="btn btn-sm btn-danger"><i class="fa fa-trash"></i> Delete </button>
			</div>
		</form>
		@endcan
			</div>
		</div>
	</div>
</div>
@endsection