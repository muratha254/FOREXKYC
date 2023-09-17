@extends('layouts.app')
@section('header')
<div class="header" style="padding:20px;">
<h5 style="font-weight: 600;"><i class="fa fa-plus"></i> Create Customers </h5>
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
		<form action="{{url('/')}}/customer" method="POST" enctype="multipart/form-data">
			@csrf
			<div class="form-row">
			<div class="form-group col-sm-4">
				<label>First Name</label>
				<input type="text" name="first_name" value="{{ old('first_name') }}" class="form-control @error('first_name') is-invalid @enderror">
			</div>
			<div class="form-group col-sm-4">
				<label>Middle Name</label>
				<input type="text" name="middle_name" value="{{ old('middle_name') }}" class="form-control @error('middle_name') is-invalid @enderror">
			</div>
			<div class="form-group col-sm-4">
				<label>Last Name</label>
				<input type="text" name="last_name" value="{{ old('last_name') }}" class="form-control @error('last_name') is-invalid @enderror">
			</div>
			</div>

			<div class="form-group">
				<label>Email</label>
				<input type="text" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror">
			</div>
			<div class="form-group">
				<label>Phone</label>
				<input type="text" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror">
			</div>
			<div class="form-group">
				<label>Occupation</label>
				@include('includes/occupations-full')
			</div>
			<div class="form-row">
				<legend style="font-size: 16px; margin-left: 10px;">ID DOCUMENT</legend>
			<div class="form-group col-sm-4">
        		<label>Type</label>
        		<select name="type" class="form-control @error('type') is-invalid @enderror">
        			<option>National ID</option>
        			<option>Military ID</option>
        			<option>Passport</option>
        			<option>Refugee Card</option>
        		</select>
        	</div>
        	<div class="form-group col-sm-4">
        		<label>Number</label>
        		<input type="text" name="number" value="{{ old('number') }}" class="form-control @error('number') is-invalid @enderror">
        	</div>
        	<div class="form-group col-sm-4">
        		<label>Attach Scan</label>
        		<input type="file" name="file" value="{{ old('file') }}" class="form-control-file @error('file') is-invalid @enderror-file">
        	</div>
			</div>
			<div class="form-group">
				<label>Address</label>
				<textarea name="address" class="form-control @error('address') is-invalid @enderror">
					{{ old('address') }}
				</textarea>
			</div>
			<div class="form-group">
				<label>Comment</label>
				<textarea name="comment" value="{{ old('comment') }}" class="form-control @error('comment') is-invalid @enderror"></textarea>
			</div>
			@if(config('app.local') == true)
			<input type="hidden" name="local" value="1">
			@endif

			<div class="form-group">
				<button type="submit" class="btn btn-sm btn-warning"> <i class="fa fa-save"></i> Save </button>
			</div>
		</form>
	</div>
</div>
	</div>
</div>
@endsection