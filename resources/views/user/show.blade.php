@extends('layouts.app')
@section('header')
<div class="header" style="padding:20px;">
<h5 style="font-weight: 600;"><i class="fa fa-table"></i> User Details </h5>
</div>
@endsection
@section('content')
<div class="row">
	<div class="col-sm-4">
		<div class="card">
			<div class="card-body">
				<table class="table table-condensed table-bordered">
					<tr>
						<th>Name</th>
						<td>{{$user->name}}</td>
					</tr>
					<tr>
						<th>Email</th>
						<td>{{$user->email}}</td>
					</tr>
					<tr>
						<th>Phone</th>
						<td>{{$user->phone}}</td>
					</tr>
					<tr>
						<th>Role</th>
						<td>{{$user->role}}</td>
					</tr>
					<tr>
						<th>Status</th>
						<td>{{$user->status}}</td>
					</tr>
				</table>
				@can('user_permissions', auth()->user())

		<form action="{{url('/')}}/user/{{$user->id}}" method="POST">
			@csrf
			<input type="hidden" name="_method" value="DELETE">
			<div class="btn-group">
			<a href="{{url('/')}}/user/{{$user->id}}/edit" class="btn btn-sm btn-warning"><i class="fa fa-edit"></i> Edit</a>
			<button type="submit" class="btn btn-sm btn-danger"><i class="fa fa-trash"></i> Delete </button>
			</div>
		</form>
		@endcan
			</div>
		</div>

		<div class="card mt-2">
			<div class="card-header">Branch Permissions</div>
			<div class="card-body">
				<table class="table table-condensed">
					@foreach($user->branches as $branch)
					<tr>
						<td><i class="fa fa-check"></i></td>
						<th>{{$branch->name}}</th>
					</tr>
					@endforeach
				</table>
			</div>
		</div>

		<div class="card mt-2 mb-3">
			<div class="card-header">User Permissions</div>
			<div class="card-body">
				<table class="table table-condensed">
					<tr>
						<th></th>
						<td>@if($user->permission->create_customer == 1)
							<i class="fa fa-check"></i>
							@else
							<i class="fa fa-times"></i>
							@endif
						</td>
						<td>Create customer</td>
					</tr>
					<tr>
						<th></th>
						<td>@if($user->permission->edit_customer == 1)
							<i class="fa fa-check"></i>
							@else
							<i class="fa fa-times"></i>
							@endif
						</td>
						<td>Edit customer</td>
					</tr>
					<tr>
						<th></th>
						<td>@if($user->permission->delete_customer == 1)
							<i class="fa fa-check"></i>
							@else
							<i class="fa fa-times"></i>
							@endif
						</td>
						<td>Delete customer</td>
					</tr>
					<tr>
						<th></th>
						<td>@if($user->permission->create_transaction == 1)
							<i class="fa fa-check"></i>
							@else
							<i class="fa fa-times"></i>
							@endif
						</td>
						<td>Create transaction</td>
					</tr>
					<tr>
						<th></th>
						<td>@if($user->permission->edit_transaction == 1)
							<i class="fa fa-check"></i>
							@else
							<i class="fa fa-times"></i>
							@endif
						</td>
						<td>Edit transaction</td>
					</tr>
					<tr>
						<th></th>
						<td>@if($user->permission->delete_transaction == 1)
							<i class="fa fa-check"></i>
							@else
							<i class="fa fa-times"></i>
							@endif
						</td>
						<td>Delete transaction</td>
					</tr>
					<tr>
						<th></th>
						<td>@if($user->permission->generate_excel_reports == 1)
							<i class="fa fa-check"></i>
							@else
							<i class="fa fa-times"></i>
							@endif
						</td>
						<td>Generate excel reports</td>
					</tr>
					<tr>
						<th></th>
						<td>@if($user->permission->mark_as_suspicious == 1)
							<i class="fa fa-check"></i>
							@else
							<i class="fa fa-times"></i>
							@endif
						</td>
						<td>Mark as suspicious</td>
					</tr>
					<tr>
						<th></th>
						<td>@if($user->permission->branch_permissions == 1)
							<i class="fa fa-check"></i>
							@else
							<i class="fa fa-times"></i>
							@endif
						</td>
						<td>Branch permissions</td>
					</tr>
					<tr>
						<th></th>
						<td>@if($user->permission->user_permissions == 1)
							<i class="fa fa-check"></i>
							@else
							<i class="fa fa-times"></i>
							@endif
						</td>
						<td>User permissions</td>
					</tr>
				</table>
			</div>
		</div>
	</div>
</div>
@endsection