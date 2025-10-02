@extends('layouts.app')

@section('header')
<div class="header" style="padding:20px;">
<h5 style="font-weight: 600;"><i class="fas fa-dollar-sign"></i> Edit Currency </h5>
</div>
@endsection

@section('content')

<div class="row">
	<div class="col-sm-6 mt-3">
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

@if(session('status'))
    <div class="alert alert-success">
        {{ session('status') }}
    </div>
@endif

		<form action="{{url('/')}}/currency/{{$currency->id}}" method="post" class="mt-3">
			{{csrf_field()}}
			<input type="hidden" name="_method" value="PUT">
			
			<div class="form-group">
				<label>Currency Name</label>
				<input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{old('name', $currency->name)}}" required>
				@error('name')
					<div class="invalid-feedback">{{ $message }}</div>
				@enderror
			</div>

			<div class="form-group">
				<label>Country</label>
				<input type="text" name="country" class="form-control @error('country') is-invalid @enderror" value="{{old('country', $currency->country)}}" required>
				@error('country')
					<div class="invalid-feedback">{{ $message }}</div>
				@enderror
			</div>

			<div class="form-group">
				<label>Currency Code</label>
				<input type="text" name="code" class="form-control @error('code') is-invalid @enderror" value="{{old('code', $currency->code)}}" maxlength="3" style="text-transform: uppercase;" required>
				@error('code')
					<div class="invalid-feedback">{{ $message }}</div>
				@enderror
			</div>

			<div class="form-group">
				<label>Display Order</label>
				<input type="number" name="order" class="form-control @error('order') is-invalid @enderror" value="{{old('order', $currency->order)}}" min="1">
				@error('order')
					<div class="invalid-feedback">{{ $message }}</div>
				@enderror
			</div>

			<div class="btn-group">
				<button type="submit" class="btn btn-sm btn-success"><i class="fa fa-save"></i> Update Currency</button>
				<a href="{{url('/')}}/currency/{{$currency->id}}" class="btn btn-sm btn-secondary"><i class="fa fa-times"></i> Cancel</a>
			</div>
		</form>
	</div>
</div>

<div class="col-sm-6 mt-3">
	<div class="card">
		<div class="card-header">
			<div class="currency-flag currency-flag-{{str_replace(' ', '', strtolower($currency->code))}}"></div> 
			{{$currency->name}} <span class="badge badge-info badge-sm">{{$currency->code}}</span>
		</div>
		<div class="card-body">
			<div class="row">
				<div class="third">
					<span class="currency-title">BUYING</span>
					<span class="currency-value">{{number_format($currency->buying,2)}}</span>
				</div>
				<div class="third">
					<span class="currency-title">SELLING</span>
					<span class="currency-value">{{number_format($currency->selling,2)}}</span>
				</div>
				<div class="third">
					<span class="currency-title">MEAN</span>
					<span class="currency-value">{{number_format($currency->mean,2)}}</span>
				</div>
			</div>
		</div>
	</div>
</div>

</div>
@endsection

@section('scripts')
<script type="text/javascript">
	// Convert currency code to uppercase as user types
	$('input[name="code"]').on('input', function() {
		this.value = this.value.toUpperCase();
	});
</script>
@endsection



