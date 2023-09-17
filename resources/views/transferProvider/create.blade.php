@extends('layouts.app')
@section('header')
<div class="header" style="padding:20px;">
<h5 style="font-weight: 600;"><i class="fas fa-dollar-sign"></i> Create Transfer Provider</h5>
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
		<form action="{{url('/')}}/transferProvider" method="POST">
			@csrf
			<div class="form-group">
				<label>Name</label>
				<input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" >
			</div>
			<div class="form-group">
				<label>Description</label>
				<textarea name="description" class="form-control">{{ old('description') }}</textarea>
			</div>
			<div class="form-group">
				<label>Phone</label>
				<input type="text" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" >
			</div>
			<div class="form-group">
				<label>Email</label>
				<input type="text" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" >
			</div>
			<div class="form-group">
				<button type="submit" class="btn btn-sm btn-warning"> <i class="fa fa-save"></i> Create </button>
			</div>
		</form>
	</div>
</div>
</div>
</div>
@endsection