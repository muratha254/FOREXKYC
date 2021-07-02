@extends('layouts.app')
@section('header')
<div class="header" style="padding:20px;">
<h5 style="font-weight: 600;"><i class="fa fa-edit"></i> Update user </h5>
</div>
@endsection
@section('content')
<div class="row">
	<div class="col-sm-6">
		<div class="card mb-3">
			<div class="card-body">
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif				
		<form action="{{url('/')}}/user/{{$user->id}}" method="POST">
			@csrf
			<input type="hidden" name="_method" value="PUT">
			<div class="form-group">
				<label>Name</label>
				<input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{$user->name}}">
			</div>
			<div class="form-group">
				<label>Email</label>
				<input type="text" name="email" class="form-control @error('email') is-invalid @enderror" value="{{$user->email}}">
			</div>
			<div class="form-group">
				<label>Phone</label>
				<input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{$user->phone}}">
			</div>
			<div class="form-group">
				<label>Password <small>Leave empty if you do not intend to change it</small></label>
				<input type="text" name="password" class="form-control @error('password') is-invalid @enderror">
			</div>
			<div class="form-group">
				<label>Role</label>
				<select name="role" class="form-control @error('role') is-invalid @enderror">
					@if($user->role == 'Adminstrator')
					<option selected="selected">Adminstrator</option>
					@else
					<option>Adminstrator</option>
					@endif

					@if($user->role == 'User')
					<option selected="selected">User</option>
					@else
					<option>User</option>
					@endif
				</select>
			</div>
			<div class="form-group">
				<label>Status</label>
				<select name="status" class="form-control @error('status') is-invalid @enderror">
					@if($user->status == 'Active')
					<option selected="selected">Active</option>
					@else
					<option>Active</option>
					@endif
					@if($user->status == 'Deactivated')
					<option selected="selected">Deactivated</option>
					@else
					<option>Deactivated</option>
					@endif
				</select>
			</div>

			<legend>Select Branches</legend>
			@foreach($branches as $branch)
			<div class="form-check">
				@if(in_array($branch->id, explode(',' , $user->permission->branches)))
				<input class="form-check-input" type="checkbox" value="{{$branch->id}}" name="branches[]" checked="checked">
				@else
				<input class="form-check-input" type="checkbox" value="{{$branch->id}}" name="branches[]">
				@endif
  			<label class="form-check-label">
    			{{$branch->name}}
  			</label>
			</div>
			@endforeach

			<legend>Select Permissions</legend>
			<div class="form-check">
				<input type="hidden" name="create_customer" value="0">
				@if($user->permission->create_customer == 1)
				<input class="form-check-input" type="checkbox" value="1" name="create_customer" checked="checked">
				@else
				<input class="form-check-input" type="checkbox" value="1" name="create_customer">
				@endif
  			
  			<label class="form-check-label">
    			Create Customer
  			</label>
			</div>

			<div class="form-check">
				<input type="hidden" name="edit_customer" value="0">
				@if($user->permission->edit_customer == 1)
				<input class="form-check-input" type="checkbox" value="1" name="edit_customer" checked="checked">
				@else
				<input class="form-check-input" type="checkbox" value="1" name="edit_customer">
				@endif
  			
  			<label class="form-check-label">
    			Edit customer
  			</label>
			</div>

			<div class="form-check">
				<input type="hidden" name="delete_customer" value="0">
				@if($user->permission->delete_customer == 1)
				<input class="form-check-input" type="checkbox" value="1" name="delete_customer" checked="checked">
				@else
				<input class="form-check-input" type="checkbox" value="1" name="delete_customer">
				@endif
  			
  			<label class="form-check-label">
    			Delete customer
  			</label>
			</div>
			
			<div class="form-check">
				<input type="hidden" name="create_transaction" value="0">
				@if($user->permission->create_transaction == 1)
				<input class="form-check-input" type="checkbox" value="1" name="create_transaction" checked="checked">
				@else
				<input class="form-check-input" type="checkbox" value="1" name="create_transaction">
				@endif
  			
  			<label class="form-check-label">
    			Create transaction
  			</label>
			</div>

			<div class="form-check">
				<input type="hidden" name="edit_transaction" value="0">
				@if($user->permission->edit_transaction == 1)
				<input class="form-check-input" type="checkbox" value="1" name="edit_transaction" checked="checked">
				@else
				<input class="form-check-input" type="checkbox" value="1" name="edit_transaction">
				@endif
  			
  			<label class="form-check-label">
    			Edit transaction
  			</label>
			</div>

			<div class="form-check">
				<input type="hidden" name="delete_transaction" value="0">
				@if($user->permission->delete_transaction == 1)
				<input class="form-check-input" type="checkbox" value="1" name="delete_transaction" checked="checked">
				@else
				<input class="form-check-input" type="checkbox" value="1" name="delete_transaction">
				@endif
  			
  			<label class="form-check-label">
    			Delete transaction
  			</label>
			</div>
			
			<div class="form-check">
				<input type="hidden" name="generate_excel_reports" value="0">
				@if($user->permission->generate_excel_reports == 1)
				<input class="form-check-input" type="checkbox" value="1" name="generate_excel_reports" checked="checked">
				@else
				<input class="form-check-input" type="checkbox" value="1" name="generate_excel_reports">
				@endif
  			
  			<label class="form-check-label">
    			Generate Reports
  			</label>
			</div>

			<div class="form-check">
				<input type="hidden" name="mark_as_suspicious" value="0">
				@if($user->permission->mark_as_suspicious == 1)
				<input class="form-check-input" type="checkbox" value="1" name="mark_as_suspicious" checked="checked">
				@else
				<input class="form-check-input" type="checkbox" value="1" name="mark_as_suspicious">
				@endif
  			
  			<label class="form-check-label">
    			Mark transactions as suspicious
  			</label>
			</div>

			<div class="form-check">
				<input type="hidden" name="branch_permissions" value="0">
				@if($user->permission->branch_permissions == 1)
				<input class="form-check-input" type="checkbox" value="1" name="branch_permissions" checked="checked">
				@else
				<input class="form-check-input" type="checkbox" value="1" name="branch_permissions">
				@endif
  			
  			<label class="form-check-label">
    			Branch settings 
  			</label>
			</div>

			<div class="form-check">
				<input type="hidden" name="user_permissions" value="0">
				@if($user->permission->user_permissions == 1)
				<input class="form-check-input" type="checkbox" value="1" name="user_permissions" checked="checked">
				@else
				<input class="form-check-input" type="checkbox" value="1" name="user_permissions">
				@endif
  			
  			<label class="form-check-label">
    			User settings
  			</label>
			</div>

			@if(config('app.local') == true)
			<input type="hidden" name="local" value="1">
			@endif
			<div class="form-group">
				<button type="submit" class="btn btn-sm btn-warning"> <i class="fa fa-edit"></i> Update </button>
			</div>
		</form>
	</div>
</div>
	</div>
</div>
@endsection