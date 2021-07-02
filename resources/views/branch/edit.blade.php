@extends('layouts.app')
@section('header')
<div class="header" style="padding:20px;">
<h5 style="font-weight: 600;"><i class="fas fa-dollar-sign"></i> Update branch </h5>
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
		<form action="{{url('/')}}/branch/{{$branch->id}}" method="POST">
			@csrf
			<input type="hidden" name="_method" value="PUT">
			<div class="form-group">
				<label>Name</label>
				<input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{$branch->name}}">
			</div>
			<div class="form-group">
				<label>Location</label>
				<input type="text" name="location" class="form-control @error('location') is-invalid @enderror" value="{{$branch->location}}">
			</div>
			<div class="form-group">
				<label>Phone</label>
				<input type="text" name="tel" class="form-control @error('tel') is-invalid @enderror" value="{{$branch->tel}}">
			</div>
			<div class="form-group">
				<label>Email</label>
				<input type="text" name="email" class="form-control @error('email') is-invalid @enderror" value="{{$branch->email}}">
			</div>
			<div class="form-group">
				<button type="submit" class="btn btn-sm btn-warning"> <i class="fa fa-edit"></i> Update </button>
			</div>
		</form>
	</div>
</div>
</div>
</div>
@endsection