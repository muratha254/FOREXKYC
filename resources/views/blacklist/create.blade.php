@extends('layouts.app')
@section('header')
<div class="header" style="padding:20px;">
<h5 style="font-weight: 600;"><i class="fa fa-plus"></i> Add to Blacklist </h5>
</div>
@endsection
@section('content')
<div class="row">
	<div class="col-sm-6">
		 <div class="card">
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
		<form action="{{url('/')}}/blacklist" method="POST">
			@csrf
			<div class="form-row">
			<div class="form-group col-sm-6">
				<label>First name</label>
				<input type="text" name="Name1" value="{{ old('Name1') }}" class="form-control  @error('Name1') is-invalid @enderror">
			</div>
			<div class="form-group col-sm-6">
				<label>Last Name</label>
				<input type="text" name="Name2" value="{{ old('Name2') }}" class="form-control  @error('Name2') is-invalid @enderror">
			</div>
			</div>
			<div class="form-group">
				<label>ID Number</label>
				<input type="text" name="ID_NUM" value="{{ old('ID_NUM') }}" class="form-control  @error('ID_NUM') is-invalid @enderror">
			</div>
			<div class="form-group">
				<label>Phone</label>
				<input type="text" name="Phone1" value="{{ old('Phone1') }}" class="form-control  @error('Phone1') is-invalid @enderror">
			</div>
			<div class="form-row">
			<div class="form-group col-sm-4">
				<label>ALIAS 1</label>
				<input type="text" name="ALIAS1" value="{{ old('ALIAS1') }}" class="form-control  @error('ALIAS1') is-invalid @enderror">
			</div>
			<div class="form-group col-sm-4">
				<label>ALIAS 2</label>
				<input type="text" name="ALIAS2" value="{{ old('ALIAS2') }}" class="form-control  @error('ALIAS2') is-invalid @enderror">
			</div>
			<div class="form-group col-sm-4">
				<label>ALIAS 3</label>
				<input type="text" name="ALIAS3" value="{{ old('ALIAS3') }}" class="form-control  @error('ALIAS3') is-invalid @enderror">
			</div>
			</div>
			<div class="form-group">
				<label>Date of Birth</label>
				<input type="text" name="DOB" value="{{ old('DOB') }}" class="form-control  @error('DOB') is-invalid @enderror">
			</div>
			<div class="form-group">
				<label>Country</label>
				 @include('includes/countries')
			</div>
			<div class="form-group">
				<label>Lists</label>
				<textarea name="List" value="{{ old('List') }}" class="form-control  @error('List') is-invalid @enderror"></textarea>
			</div>
			<div class="form-group">
				<label>Memo</label>
				<textarea name="Memo" value="{{ old('Memo') }}" class="form-control  @error('Memo') is-invalid @enderror"></textarea>
			</div>
			@if(config('app.local') == true)
			<input type="hidden" name="local" value="1">
			@endif

			<div class="form-group">
				<button type="submit" class="btn btn-sm btn-warning"> <i class="fa fa-save"></i> Save</button>
			</div>
		</form>
	</div>
</div>
</div>
</div>
@endsection