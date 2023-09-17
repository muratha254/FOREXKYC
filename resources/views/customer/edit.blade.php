@extends('layouts.app')
@section('header')
<div class="header" style="padding:20px;">
<h5 style="font-weight: 600;"><i class="fa fa-edit"></i> Update Customer </h5>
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
		<form action="{{url('/')}}/customer/{{$customer->id}}" method="POST">
			@csrf
			<input type="hidden" name="_method" value="PUT">
			<div class="form-row">
			<div class="form-group col-sm-4">
				<label>First Name</label>
				<input type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror" value="{{$customer->first_name}}">
			</div>
			<div class="form-group col-sm-4">
				<label>Middle Name</label>
				<input type="text" name="middle_name" value="{{$customer->middle_name}}" class="form-control @error('middle_name') is-invalid @enderror">
			</div>
			<div class="form-group col-sm-4">
				<label>Last Name</label>
				<input type="text" name="last_name" class="form-control @error('last_name') is-invalid @enderror" value="{{$customer->last_name}}">
			</div>
			</div>
			<div class="form-group">
				<label>Email</label>
				<input type="text" name="email" class="form-control @error('email') is-invalid @enderror" value="{{$customer->email}}">
			</div>
			<div class="form-group">
				<label>Phone</label>
				<input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{$customer->phone}}">
			</div>
			<div class="form-group">
				<label>Occupation</label>
				@include('includes/occupations-full')
			</div>
			<div class="form-group">
				<label>Address</label>
				<textarea name="address" class="form-control @error('address') is-invalid @enderror">
					{{$customer->address}}
				</textarea>
			</div>
			<div class="form-group">
				<label>Comment</label>
				<textarea name="comment" class="form-control @error('comment') is-invalid @enderror">{{$customer->comment}}</textarea>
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
@section('scripts')
<script type="text/javascript">
	$('#occupation').select2();
</script>
@endsection