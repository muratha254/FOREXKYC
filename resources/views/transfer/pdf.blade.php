@extends('layouts.pdf')
@section('css')
<style type="text/css">
	tr,td{
		word-wrap: break-word;
	}
</style>
@endsection
@section('content')
<div class="row">
	<table class="table">
		<tr><td style="border: none; text-align: center;"><img src="img/FOREX-NEW.png" style="width:250px;"></td>
			</tr> 
	</table>
</div>
<div class="row">
<table class="table table-bordered table-condensed">
			<tr>
				<th>Date</th>
				<td>{{date_format(date_create($transfer->date.' '.$transfer->time),'D dS M Y h:i:sa')}}</td>
			</tr>
			<tr>
				<th>Customer</th>
				<td>{{$transfer->customer->name}}</td>
			</tr>
			<tr>
				<th>Branch</th>
				<td>{{$transfer->branch->name}}</td>
			</tr>
			<tr>
				<th>Type of transaction</th>
				<td>{{$transfer->type}}</td>
			</tr>
			<tr>
				<th>Transfer provider</th>
				<td>{{$transfer->transferProvider->name??'Not Set'}}</td>
			</tr>
			<tr>
				<th>Transaction number</th>
				<td>{{$transfer->number}}</td>
			</tr>
			<tr>
				<th>Amount in KES.</th>
				<td>KES. {{number_format($transfer->amount,2)}}</td>
			</tr>
			@if($transfer->type =='Sending Funds')
			<tr>
				<th>Sending to address</th>
				<td>{{$transfer->sending_to_address}}</td>
			</tr>
			<tr>
				<th>Phone</th>
				<td>{{$transfer->sending_to_phone}}</td>
			</tr>
			<tr>
				<th>Email</th>
				<td>{{$transfer->sending_to_email}}</td>
			</tr>
			@endif
			@if($transfer->type =='Receiving Funds')
			<tr>
				<th>Receiving From Address</th>
				<td>{{$transfer->receiving_from_address}}</td>
			</tr>
			<tr>
				<th>Phone</th>
				<td>{{$transfer->receiving_from_phone}}</td>
			</tr>
			<tr>
				<th>Email</th>
				<td>{{$transfer->receiving_from_email}}</td>
			</tr>
			@endif
		</table>
</div>
<div class="row">
		<table class="table">
			<tr>
				<td style="border: none; text-align: center;">
				<p>Generated {{date('D dS M Y h:i:sa')}} by {{Auth::user()->name}}</p></td>
			</tr>
			<tr>
				<td style="border:none; text-align: center;">
				<h5>Junction Forex Bureau</h5>
				<h6> {{$transfer->branch->name}} Branch. <br> <b>Location: </b>{{$transfer->branch->location}} <br> <b>Tel:</b> {{$transfer->branch->tel}}, <br> {{$transfer->branch->email}}</h6></td>
			</tr>
					
				</table>
</div>
@endsection