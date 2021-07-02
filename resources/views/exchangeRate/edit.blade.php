@extends('layouts.app')

@section('header')
<div class="header" style="padding:20px;">
<h5 style="font-weight: 600;"><div class="currency-flag currency-flag-{{str_replace(' ', '', strtolower($exchangeRate->currency->code))}}"></div> {{$exchangeRate->currency->name}} <span class="badge badge-info badge-sm">{{$exchangeRate->currency->code}}</span></h5>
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
		<form action="{{url('/')}}/exchangeRate/{{$exchangeRate->id}}" method="POST">
			{{csrf_field()}}
			<input type="hidden" name="currency_id" value="{{$exchangeRate->currency->id}}">
			<input type="hidden" name="_method" value="PUT">
			<div class="form-group">
			<label>Buying</label>
			<input type="text" name="buying" class="form-control @error('buying') is-invalid @enderror" value="{{$exchangeRate->buying}}" required="required">
			</div>
			<div class="form-group">
			<label>Selling</label>
			<input type="text" name="selling" class="form-control @error('selling') is-invalid @enderror" value="{{$exchangeRate->selling}}" required="required">
			</div>
			<button type="submit" class="btn btn-sm btn-success">UPDATE EXCHANGE RATE</button>
		</form>
	</div></div>
		
	</div>
</div>
@endsection


