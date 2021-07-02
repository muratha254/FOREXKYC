@extends('layouts.app')
@section('header')
<div class="header" style="padding:20px;">
<h5 style="font-weight: 600;"><i class="fa fa-edit"></i> Update Forex Transaction </h5>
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
		<form action="{{url('/')}}/forex/{{$forex->id}}" method="POST">
			@csrf
			<input type="hidden" name="_method" value="PUT">
			<div class="form-group">
				<label>Customer</label>
				<select name="customer_id" class="form-control @error('customer_id') is-invalid @enderror">
					<option value="{{$forex->customer->id}}" selected="selected">{{$forex->customer->name}}</option>
				</select>
			</div>
			<div class="form-group">
				<label>Branch</label>
				<select name="branch_id" class="form-control @error('branch_id') is-invalid @enderror">
					@foreach(Auth::user()->branches as $branch)
					@if($forex->branch_id==$branch->id)
					<option value="{{$branch->id}}" selected="selected">{{$branch->name}}</option>
					@else
					<option value="{{$branch->id}}">{{$branch->name}}</option>
					@endif
					@endforeach
				</select>
			</div>
			<div class="form-group">
				<label>Type of transaction</label>
				<select name="type" id="type" class="form-control @error('type') is-invalid @enderror">
					@if($forex->type=='Buying')
					<option selected="selected">Buying</option>
					@else
					<option>Buying</option>
					@endif
					@if($forex->type=='Selling')
					<option selected="selected">Selling</option>
					@else
					<option>Selling</option>
					@endif
				</select>
			</div>
			<div class="form-row">
			<div class="form-group col-sm-6">
				<label>Date</label>
				<input type="date" name="date" class="form-control @error('date') is-invalid @enderror" value="{{$forex->date}}">
			</div>
			<div class="form-group col-sm-6">
				<label>Time</label>
				<input type="time" name="time" class="form-control @error('time') is-invalid @enderror" value="{{$forex->time}}">
			</div>
			</div>
			<div class="form-row">
			<div class="form-group col-sm-6">
				<label>From Currency</label>
				<div id="currencyFrom"></div>
			</div>
			<div class="form-group col-sm-6">
				<label>Amount</label>
				<div id="amountFrom"></div>
				
			</div>
			</div>
			
			<div class="form-row">
			<div class="form-group col-sm-6">
				<label>To Currency</label>
				<div id="currencyTo"></div>
			</div>
			<div class="form-group col-sm-6">
				<label>Amount</label>
				<div id="amountTo"></div>
				
			</div>
			</div>
			<div class="form-group">
			<div id="exchangeRate" class="text-danger"></div>
			</div>
			<div class="form-group">
				<label>Comments</label>
				<textarea name="comments" class="form-control @error('comments') is-invalid @enderror">{{$forex->comments}}</textarea>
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

	$(document).ready(function() {
		setCurrency();
		getRate();
	});

	$(document).on('change', '#type', function(){
    	setCurrency();
    	getRate();
    });

	function setCurrency(){
	var type=$('#type').val();
	var from_currency;
	var to_currency;
	var from_amount;
	var to_amount;
	if(type=='Buying'){
		from_currency='<select name="from_currency" id="from_currency" class="form-control @error("from_currency") is-invalid @enderror"><option value="20">Kenyan Shillings</option></select>';
		to_currency='<select name="to_currency" id="to_currency" class="form-control @error("to_currency") is-invalid @enderror">@foreach($currencies as $currency)@if($forex->to_currency==$currency->id)<option value="{{$currency->id}}" selected="selected">{{$currency->name}}</option> @else <option value="{{$currency->id}}">{{$currency->name}}</option> @endif @endforeach</select>';
		from_amount='<input type="number" name="from_amount" id="from_amount" class="form-control @error("from_amount") is-invalid @enderror" value="{{$forex->from_amount}}">';
		to_amount='<input type="number" name="to_amount" id="to_amount" class="form-control @error("to_amount") is-invalid @enderror" readonly="readonly" value="{{$forex->to_amount}}">';
	}
	else if(type == 'Selling'){

		from_currency='<select name="from_currency" id="from_currency" class="form-control @error("from_currency") is-invalid @enderror">@foreach($currencies as $currency)@if($forex->from_currency==$currency->id)<option value="{{$currency->id}}" selected="selected">{{$currency->name}}</option>@else<option value="{{$currency->id}}">{{$currency->name}}</option>@endif @endforeach</select>';
		to_currency='<select name="to_currency" id="to_currency" class="form-control @error('to_currency') is-invalid @enderror"><option value="20">Kenyan Shillings</option></select>';
		from_amount='<input type="number" name="from_amount" id="from_amount" class="form-control @error("from_amount") is-invalid @enderror" value="{{$forex->from_amount}}">';
		to_amount='<input type="number" name="to_amount" id="to_amount" class="form-control @error("to_amount") is-invalid @enderror" readonly="readonly" value="{{$forex->to_amount}}">';

	}

	$('#currencyTo').html(to_currency);
	$('#currencyFrom').html(from_currency);
	$('#amountTo').html(to_amount);
	$('#amountFrom').html(from_amount);
	}
	


	$(document).on('change', '#from_amount', function(){
    	getRate();
    });
    $(document).on('change', '#to_amount', function(){
    	getRate();
    });
    $(document).on('change', '#from_currency', function(){
    	getRate();
    });
    $(document).on('change', '#to_currency', function(){
    	getRate();
    });

    var rootPath='{{url('/')}}';
	function getRate(){

		var type=$('#type').val();
		var currency_id;

		if(type=='Buying'){
			currency_id=$('#to_currency').val();
		}
		else if(type == 'Selling'){
			currency_id=$('#from_currency').val();
		}

        $.ajax({
                url: rootPath + '/currencyRate/'+currency_id,
                type: "GET", 
                success: function(data){
                    $data = $(data);
                    var to_amount=$('#to_amount').val();
					var from_amount=$('#from_amount').val();
                    if(type=='Buying'){
                    	$('#to_amount').val(Math.round(from_amount/data['buying']));
                    	$('#exchangeRate').html('Exchange rate is <b>'+data['currency']+'. 1 = KES. '+ data['buying']+'</b>');
					}
					else if(type == 'Selling'){
						$('#to_amount').val(Math.round(from_amount*data['selling']));
						$('#exchangeRate').html('Exchange rate is <b>'+data['currency']+'. 1 = KES. '+ data['selling']+'</b>')
					}
					
           
                }
            });
 }

</script>
@endsection