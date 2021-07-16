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
				<label>Face Amount</label>
				<div id="to_amount"></div>
				
			</div>
			</div>
			<div class="form-group">
				<label>Method of transfer</label>
				<select name="transfer_provider" value="{{ old('transfer_provider') }}" class="form-control @error('transfer_provider') is-invalid @enderror">
					<option>Money Gram</option>
					<option>Western Union</option>
				</select>
			</div>
			<div>
				<label for="chkUploadTransfer">
    				<input type="checkbox" id="chkUploadTransfer" name="excelUpload" value="1" />
   				 Upload money transfer
				</label>
			</div>
			<div>
				<div id="dvForm" >
			<div class="form-group">
				<label>Transaction Code</label>
				<input type="text" name="number" value="{{ old('number') }}" class="form-control @error('number') is-invalid @enderror">
			</div>

			<div class="form-group">
				<label>Amount in KES</label>
				<input type="text" name="amount" value="{{ old('amount') }}" class="form-control @error('amount') is-invalid @enderror">
			</div>

			<div id="address"></div>
			
			<div class="form-group">
				<label>Source of Funds</label>
				<input type="text" name="source_of_funds" value="{{ old('source_of_funds') }}" class="form-control @error('source_of_funds') is-invalid @enderror">
			</div>
			<div class="form-group">
				<label>Purpose of Transfer</label>
				<input type="text" name="purpose_of_transfer" value="{{ old('purpose_of_transfer') }}" class="form-control @error('purpose_of_transfer') is-invalid @enderror">
			</div>
		<div class="form-group">
				<label>Reference_number</label>
				<input type="text" name="reference_number" value="{{ old('reference_number') }}" class="form-control @error('reference_number') is-invalid @enderror">
			</div>

		
			<div class="form-group">
				<label>Occupation</label>
				<input type="text" name="occupation" value="{{ old('occupation') }}" class="form-control @error('occupation') is-invalid @enderror">
			</div>
			<div class="form-group">
				<label>Upload Supporting documents</label>
				<input type="file" name="supporting_evidence" value="{{ old('supporting_evidence') }}" class="form-control-file @error('supporting_evidence') is-invalid @enderror">
			</div>
			<div class="form-group">
				<label>Comments</label>
				<textarea name="comments" value="{{ old('comments') }}" class="form-control @error('comments') is-invalid @enderror"></textarea>
			</div>
			

			@if(config('app.local') == true)
			<input type="hidden" name="local" value="1">
			@endif
			<div class="form-group">
				<button type="submit" class="btn btn-sm btn-warning"> <i class="fa fa-save"></i> Save transaction </button>
			</div>
			</div>
			</div>
			<div id="dvUploadTransfer" style="display: none">
			<div class="form-group">
				<label>Upload File</label>
				<input type="file" name="file" class="form-control-file">
			</div>
			<button type="submit" class="btn btn-sm btn-success"><i class="fa fa-upload"></i> Upload transactions</button>
		</div>
		</form>
	</div>
</div>
	</div>
	   <div class="col-sm-6" id="dvInstraction"  style="display: none">
		<div class="card">
			<div class="card-header">
				<h5 style="font-weight: 600;"> Instructions</h5>
			</div>
			<div class="card-body">
				<p><b>Warning!!</b> This action is final and cannot be undone once it has started.
				</p>
				<ul>
					<li>The file to uploaded should be a single page excel document (.xls)</li>
					<li>For  transaction upload  the excel collumns should be in the following order
						<b>CUSTOMER EMAIL,CUSTOMER PROFILE/ OCCUPATION,Sending to name,Sending to address,Phone,Email,SOURCE OF FUNDS (Senders only to provide),PURPOSE OF THE CASH TRANSFER ACTIVITY,RELATIONSHIP BETWEEN SENDER(S) & RECEIVER(S),SUPPORTING EVIDENCE (Yes/ No)-DOCUMENTATION PROVIDED,ADDITIONAL COMMENTS e.g. Reasons for reporting transaction as suspicious.]</b>
					</li>
					<li>
						<b>Click <a href="{{url('/')}}/downloadFile">Here</a> to download the sample data</b>
					</li>
				</ul>
				<div>				
				</div>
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
		typeAddress='<div class="form-group"><label>Sending To</label><input type="text" name="sending_to_name" value="{{ old("sending_to_name") }}" class="form-control @error("sending_to_name") is-invalid @enderror"></div><div class="form-row"><div class="form-group col-sm-4"><label>Sending To Address</label><input type="text" name="sending_to_address" value="{{ old("sending_to_address") }}" class="form-control @error("sending_to_address") is-invalid @enderror"></div><div class="form-group col-sm-4"><label>Phone</label><input type="text" name="sending_to_phone" value="{{ old("sending_to_phone") }}" class="form-control @error("sending_to_phone") is-invalid @enderror"></div><div class="form-group col-sm-4"><label>Email</label><input type="text" name="sending_to_email" value="{{ old("sending_to_email") }}" class="form-control @error("sending_to_email") is-invalid @enderror"></div></div>';
	}
	else if(type == 'Receiving Funds'){
		typeAddress='<div class="form-group"><label>Receiving From</label><input type="text" name="receiving_from_name" value="{{ old("receiving_from_name") }}" class="form-control @error("receiving_from_name") is-invalid @enderror"></div><div class="form-row"><div class="form-group col-sm-4"><label>Receiving From Address</label><input type="text" name="receiving_from_address" value="{{ old("receiving_from_address") }}" class="form-control @error("receiving_from_address") is-invalid @enderror"></div><div class="form-group col-sm-4"><label>Phone</label><input type="text" name="receiving_from_phone" value="{{ old("receiving_from_phone") }}" class="form-control @error("receiving_from_phone") is-invalid @enderror"></div><div class="form-group col-sm-4"><label>Email</label><input type="text" name="receiving_from_email" value="{{ old("receiving_from_email") }}" class="form-control @error("receiving_from_email") is-invalid @enderror"></div></div>';		
	}

	$('#address').html(typeAddress);
	}
	  $(function () {
        $("#chkUploadTransfer").click(function () {
            if ($(this).is(":checked")) {
                $("#dvUploadTransfer").show();
                $("#dvInstraction").show();   
                $("#dvForm").hide();

            } else {
                $("#dvUploadTransfer").hide();
                $("#dvForm").show();
                $("#dvInstraction").hide();
            }
        });
    });
	  function setCurrency(){
	var type=$('#type').val();
	var from_currency;
	var to_currency;
	var from_amount;
	var to_amount;
	if(type=='Sending Funds'){
		from_currency='<select name="from_currency" id="from_currency" value="{{ old('from_currency') }}" class="form-control @error("from_currency") is-invalid @enderror"><option value="20">Kenyan Shillings</option></select>';
		to_currency='<select name="to_currency" id="to_currency" value="{{ old("to_currency") }}" class="form-control @error("to_currency") is-invalid @enderror">@foreach($currencies as $currency)<option value="{{$currency->id}}">{{$currency->name}}</option>@endforeach</select>';
		from_amount='<input type="number" name="from_amount" id="from_amount" value="{{ old("from_amount") }}" class="form-control @error("from_amount") is-invalid @enderror" value="0">';
		to_amount='<input type="number" name="to_amount" id="to_amount" value="{{ old('to_amount') }}" class="form-control @error("to_amount") is-invalid @enderror" readonly="readonly" value="0">';
	}
	else if(type == 'Receiving Funds'){

		from_currency='<select name="from_currency" id="from_currency" value="{{ old('from_currency') }}" class="form-control @error("from_currency") is-invalid @enderror">@foreach($currencies as $currency)<option value="{{$currency->id}}">{{$currency->name}}</option>@endforeach</select>';
		to_currency='<select name="to_currency" id="to_currency" value="{{ old("to_currency") }}" class="form-control @error("to_currency") is-invalid @enderror"><option value="20">Kenyan Shillings</option></select>';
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
