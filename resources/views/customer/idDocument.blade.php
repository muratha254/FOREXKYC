@extends('layouts.app')
@section('header')
<div class="header" style="padding:20px;">
<h5 style="font-weight: 600;"><i class="fa fa-plus"></i> Update Customer ID Document </h5>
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
		<form action="{{url('/')}}/idDocument" method="POST" enctype="multipart/form-data">
        	@csrf
        	<input type="hidden" name="customer_id" value="{{$customer->id}}">
        	<div class="form-group">
        		<label>Type</label>
        		<select name="type" class="form-control">
        			<option>National ID</option>
        			<option>Military ID</option>
        			<option>Passport</option>
        			<option>Refugee Card</option>
        		</select>
        	</div>
        	<div class="form-group">
        		<label>Number</label>
        		<input type="text" name="number" class="form-control">
        	</div>
        	<div class="form-group">
        		<label>Scan</label>
        		<input type="file" name="file" class="form-control-file">
        	</div>
        	@if(config('app.local') == true)
			<input type="hidden" name="local" value="1">
			@endif
			<div class="form-group">
				<button type="submit" class="btn btn-sm btn-danger"> <i class="fa fa-save"></i> Upload </button>
			</div>
        </form>


	</div>
</div>
	</div>
</div>
@endsection