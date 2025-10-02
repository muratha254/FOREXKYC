@extends('layouts.app')
@section('header')
<div class="header" style="padding:20px;">
<h5 style="font-weight: 600;"><i class="fas fa-dollar-sign"></i> Create Money Transfer </h5>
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
		<form action="{{url('/')}}/transfer" method="POST" enctype="multipart/form-data" >
			@csrf
			<div class="form-group">
				<label>Customer</label>
				<select name="customer_id" value="{{ old('customer_id') }}" class="form-control @error('customer_id') is-invalid @enderror">
					<option value="{{$customer->id}}" selected="selected">{{$customer->name}}</option>
				</select>
			</div>
			<div class="form-group">
				<label>Branch</label>
				<select name="branch_id" value="{{ old('branch_id') }}" class="form-control @error('branch_id') is-invalid @enderror">
					@foreach(Auth::user()->branches as $branch)
					<option value="{{$branch->id}}">{{$branch->name}}</option>
					@endforeach
				</select>
			</div>

			<div class="form-group">
				<label>Type of transaction</label>
				<select name="type" value="{{ old('type') }}" class="form-control @error('type') is-invalid @enderror" id="type">
					<option>Sending Funds</option>
					<option>Receiving Funds</option>
				</select>
			</div>
			<div class="form-row">
			<div class="form-group col-sm-6">
				<label>Date</label>
				<input type="date" name="date" value="{{ old('date') ?? date('Y-m-d') }}" class="form-control @error('date') is-invalid @enderror">
			</div>
			<div class="form-group col-sm-6">
				<label>Time</label>
				<input type="time" name="time" value="{{ old('time') ?? date('H:i:s') }}" class="form-control @error('time') is-invalid @enderror">
			</div>
			</div>

			<div class="form-group">
				<label>Method of transfer</label>
				<select name="transfer_provider_id" value="{{ old('transfer_provider') }}" class="form-control @error('transfer_provider_id') is-invalid @enderror">
					<option value="">Select provider</option>
					@foreach($transferProviders as $transferProvider)
					<option value="{{$transferProvider->id}}">{{$transferProvider->name}}</option>
					@endforeach
				</select>
			</div>
			<div>
			<div class="form-group">
				<label>Transaction Code</label>
				<input type="text" name="number" value="{{ old('number') }}" class="form-control @error('number') is-invalid @enderror">
			</div>

			<div class="form-row">
				<div class="form-group col-sm-6">
					<label>From Currency</label>
					<div id="currencyFrom"></div>
				</div>
				<div class="form-group col-sm-6">
					<label>To Currency</label>
					<div id="currencyTo"></div>
				</div>
			</div>

			<div class="form-row">
				<div class="form-group col-sm-6">
					<label>From Amount</label>
					<div id="amountFrom"></div>
				</div>
				<div class="form-group col-sm-6">
					<label>To Amount</label>
					<div id="amountTo"></div>
				</div>
			</div>

			<div class="form-group">
				<label>Amount in KES</label>
				<input type="text" name="amount" value="{{ old('amount') }}" class="form-control @error('amount') is-invalid @enderror">
			</div>

			<div id="exchangeRate" class="alert alert-info" style="display:none;"></div>

			<div id="address"></div>
			<div class="form-row">
				<div class="col-sm-6">
					<div class="form-group">
				<label>Country</label>
				<input type="text" name="country" value="{{ old('country') }}" class="form-control @error('country') is-invalid @enderror">
			</div>
				</div>
				<div class="col-sm-6">
					<div class="form-group">
				<label>Operator</label>
				<input type="text" name="operator" value="{{ old('operator') }}" class="form-control @error('operator') is-invalid @enderror">
			</div>
				</div>
				
			</div>
			
			<div class="form-group">
				<label>Source of Funds</label>
				<input type="text" name="source_of_funds" value="{{ old('source_of_funds') }}" class="form-control @error('source_of_funds') is-invalid @enderror">
			</div>
			<div class="form-group">
				<label>Purpose of Transfer</label>
				<input type="text" name="purpose_of_transfer" value="{{ old('purpose_of_transfer') }}" class="form-control @error('purpose_of_transfer') is-invalid @enderror">
			</div>
		
			<div class="form-group">
				<label>Occupation</label>
				<input type="text" name="occupation" value="{{ old('occupation') }}" class="form-control @error('occupation') is-invalid @enderror">
			</div>
			<div class="form-group">
				<label>Relationship</label>
				<input type="text" name="relationship" class="form-control @error('relationship') is-invalid @enderror" value="{{ old('relationship') }}">
			</div>
			<legend>Complete if there is no sender receiver relationship</legend>
			<div class="form-group">
				<label>How long have they known each other? <small>(include time period)</small></label>
				<input type="text" name="length_of_relationship" value="{{ old('length_of_relationship') }}" class="form-control @error('length_of_relationship') is-invalid @enderror">
			</div>
			<div class="form-group">
				<label>When and where did they last physically meet? <small>(town, city, country location where they last physically met)</small></label>
				<input type="text" name="last_physical_meet" value="{{ old('last_physical_meet') }}" class="form-control @error('last_physical_meet') is-invalid @enderror">
			</div>			

			<div class="form-group">
				<label>For in- law relationship- <small>(name of relative married to sender/receiver)</small></label>
				<input type="text" name="inlaw_relative_name" value="{{ old('inlaw_relative_name') }}" class="form-control @error('inlaw_relative_name') is-invalid @enderror">
			</div>

			<div class="form-group">
				<label>WHAT IS THE NAME OF THE ACTUAL SENDER?<small>(e.g. Middle East domestic workers sending through employer)</small></label>
				<input type="text" name="actual_sender" value="{{ old('actual_sender') }}" class="form-control @error('actual_sender') is-invalid @enderror">
			</div>

			<legend>If frequent send</legend>
			<div class="form-group">
				<label>Reason for frequent send/receive transactions <small>(can the client explain?)</small></label>
				<textarea name="frequent_send_receive_reason" class="form-control @error('frequent_send_receive_reason') is-invalid @enderror">{{ old('frequent_send_receive_reason') }}</textarea>
			</div>

			<div class="form-group">
				<label>Upload Supporting documents</label>
				<input type="file" name="supporting_evidence" value="{{ old('supporting_evidence') }}" class="form-control-file @error('supporting_evidence') is-invalid @enderror">
			</div>
			<div class="form-group">
				<label>Additional comments <small>e.g. Reasons for reporting transaction as suspicious.</small></label>
				<textarea name="comments" class="form-control @error('comments') is-invalid @enderror">{{ old('comments') }}</textarea>
			</div>
			<div class="form-group">
				<label>Compliance comments <small>(escalation response I.E approved/declined/to be monitored/to provide which supporting  documents next time)</small></label>
				<textarea name="compliance_comments" class="form-control @error('compliance_comments') is-invalid @enderror">{{ old('compliance_comments') }}</textarea>
			</div>

			
			

			@if(config('app.local') == true)
			<input type="hidden" name="local" value="1">
			@endif
			<div class="form-group">
				<button type="submit" class="btn btn-sm btn-warning"> <i class="fa fa-save"></i> Save transaction </button>
			</div>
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
		setAddress();
		setCurrency();
	});

	$(document).on('change', '#type', function(){
    	setAddress();
    	setCurrency();
    });


	function setAddress(){
	var type=$('#type').val();
	var typeAddress;
	if(type=='Sending Funds'){
		typeAddress='<div class="form-group"><label>Sending To</label><input type="text" name="sending_to_name" value="{{ old("sending_to_name") }}" class="form-control @error("sending_to_name") is-invalid @enderror"></div><div class="form-row"><div class="form-group col-sm-4"><label>Client Address</label><input type="text" name="sending_to_address" value="{{ old("sending_to_address") }}" class="form-control @error("sending_to_address") is-invalid @enderror"></div><div class="form-group col-sm-4"><label>Phone</label><input type="text" name="sending_to_phone" value="{{ old("sending_to_phone") }}" class="form-control @error("sending_to_phone") is-invalid @enderror"></div><div class="form-group col-sm-4"><label>Email</label><input type="text" name="sending_to_email" value="{{ old("sending_to_email") }}" class="form-control @error("sending_to_email") is-invalid @enderror"></div></div>';
	}
	else if(type == 'Receiving Funds'){
		typeAddress='<div class="form-group"><label>Receiving From</label><input type="text" name="receiving_from_name" value="{{ old("receiving_from_name") }}" class="form-control @error("receiving_from_name") is-invalid @enderror"></div><div class="form-row"><div class="form-group col-sm-4"><label>Client Address</label><input type="text" name="receiving_from_address" value="{{ old("receiving_from_address") }}" class="form-control @error("receiving_from_address") is-invalid @enderror"></div><div class="form-group col-sm-4"><label>Phone</label><input type="text" name="receiving_from_phone" value="{{ old("receiving_from_phone") }}" class="form-control @error("receiving_from_phone") is-invalid @enderror"></div><div class="form-group col-sm-4"><label>Email</label><input type="text" name="receiving_from_email" value="{{ old("receiving_from_email") }}" class="form-control @error("receiving_from_email") is-invalid @enderror"></div></div>';		
	}

	$('#address').html(typeAddress);
	}
	  
	  function setCurrency(){
	var type=$('#type').val();
	var from_currency;
	var to_currency;
	var from_amount;
	var to_amount;
	if(type=='Sending Funds'){
		from_currency='<select name="from_currency" id="from_currency" value="{{ old('from_currency') }}" class="form-control @error("from_currency") is-invalid @enderror"><option value="1">Kenyan Shillings</option></select>';
		to_currency='<select name="to_currency" id="to_currency" value="{{ old("to_currency") }}" class="form-control @error("to_currency") is-invalid @enderror">@foreach($currencies as $currency)<option value="{{$currency->id}}">{{$currency->name}}</option>@endforeach</select>';
		from_amount='<input type="number" name="from_amount" id="from_amount" value="{{ old("from_amount") }}" class="form-control @error("from_amount") is-invalid @enderror" value="0">';
		to_amount='<input type="number" name="to_amount" id="to_amount" value="{{ old('to_amount') }}" class="form-control @error("to_amount") is-invalid @enderror" readonly="readonly" value="0">';
	}
	else if(type == 'Receiving Funds'){

		from_currency='<select name="from_currency" id="from_currency" value="{{ old('from_currency') }}" class="form-control @error("from_currency") is-invalid @enderror">@foreach($currencies as $currency)<option value="{{$currency->id}}">{{$currency->name}}</option>@endforeach</select>';
		to_currency='<select name="to_currency" id="to_currency" value="{{ old("to_currency") }}" class="form-control @error("to_currency") is-invalid @enderror"><option value="1">Kenyan Shillings</option></select>';
		from_amount='<input type="number" name="from_amount" id="from_amount" value="{{ old('from_amount') }}" class="form-control @error("from_amount") is-invalid @enderror" value="0">';
		to_amount='<input type="number" name="to_amount" id="to_amount" value="{{ old("to_amount") }}" class="form-control @error("to_amount") is-invalid @enderror" readonly="readonly" value="0">';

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
