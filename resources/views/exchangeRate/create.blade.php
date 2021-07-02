@extends('layouts.app')

@section('header')
<div class="header" style="padding:20px;">
<h5 style="font-weight: 600;"><div class="currency-flag currency-flag-{{str_replace(' ', '', strtolower($currency->code))}}"></div> {{$currency->name}} <span class="badge badge-info badge-sm">{{$currency->code}}</span></h5>
</div>
@endsection


@section('content')

<div class="row">
	<div class="col-sm-4 mt-3">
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
		<form action="{{url('/')}}/exchangeRate" method="POST">
			{{csrf_field()}}
			<input type="hidden" name="currency_id" value="{{$currency->id}}">
			<div class="form-group">
			<label>Buying</label>
			<input type="text" name="buying" value="{{ old('buying') }}" class="form-control @error('buying') is-invalid @enderror" required="required">	
			</div>
			<div class="form-group">
			<label>Selling</label>
			<input type="text" name="selling" value="{{ old('selling') }}" class="form-control @error('selling') is-invalid @enderror" required="required">	
			</div>
			<button type="submit" class="btn btn-sm btn-success">ADD EXCHANGE RATE</button>
		</form>
		</div></div>
	</div>
</div>
@endsection
