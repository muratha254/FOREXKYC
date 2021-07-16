@extends('layouts.app')
@section('header')
<div class="header" style="padding:20px;">
	
	<div class="row">
		<div class="col-sm-9"><h5 style="font-weight: 600;"><i class="fa fa-table"></i> Money transfer transactions </h5></div>
		<div class="col-sm-3" style="text-align: right;"><h6>{{$transfers->total()}} item(s) in filtered collection</h6></div>
	</div>
<div class="row">
<div class="col-sm-9">
	<form action="{{url('/')}}/filterTransfer" method="POST">
		@csrf
		<div class="form-row">
		<div class="form-group col-sm-4" style="padding:0px; padding-right: 5px;">
			<label>Select date range</label>
			<input class="form-control" type="text" name="datetimes" value="{{$date['startDate']}} {{$date['startTime']}} - {{$date['endDate']}} {{$date['endTime']}}" autocomplete="off" style="padding: 3px; padding-left: 5px; font-size: 14px; border-color: #aaa !important;" />
        </div>
        <div class="form-group col-sm-2">
        	<label>Select Branch</label>
        	<select name="branch_id" class="form-control">
        		<option value="All">All branches</option>
        		@foreach(Auth::user()->branches as $branch)
        		@if($branch->id == $filters['branch_id'])
        		<option value="{{$branch->id}}" selected="selected">{{$branch->name}}</option>
        		@else
        		<option value="{{$branch->id}}">{{$branch->name}}</option>
        		@endif
        		@endforeach
        	</select>
        </div>

        <div class="form-group col-sm-2">
        	<label>Transaction Type</label>
        	<select name="type" class="form-control">
        		<option value="All">All types</option>
        		@if($filters['type'] == 'Sending Funds')
        		<option value="Sending Funds" selected="selected">Sending Funds</option>
        		@else
        		<option value="Sending Funds">Sending Funds</option>
        		@endif

        		@if($filters['type'] == 'Receiving Funds')
        		<option value="Receiving Funds" selected="selected">Receiving Funds</option>
        		@else
        		<option value="Receiving Funds">Receiving Funds</option>
        		@endif
        	</select>
        </div>
        <div class="form-group col-sm-2">
        	<label>Transfer provider</label>
        	<select name="provider" class="form-control">
        		<option value="All">All providers</option>
        		@if($filters['provider'] == 'Money Gram')
        		<option value="Money Gram" selected="selected">Money Gram</option>
        		@else
        		<option value="Money Gram">Money Gram</option>
        		@endif

        		@if($filters['provider'] == 'Western Union')
        		<option value="Western Union" selected="selected">Western Union</option>
        		@else
        		<option value="Western Union">Western Union</option>
        		@endif
        	</select>
        </div>
        <div class="form-group col-sm-2">
        	<button class="btn btn-md btn-warning" style="margin-top: 30px;"><i class="fa fa-filter"></i> Filter</button>
        </div>
		</div>
	</form>
</div>
<div class="col-sm-3 totals">
	<table class="table no-border table-condensed">
		<tr>
			<th>Sending</th>
			<td>Kes.{{number_format($totalSending,2)}}</td>
		</tr>
		<tr>
			<th>Receiving</th>
			<td>Kes.{{number_format($totalReceiving,2)}}</td>
		</tr>
	</table>
	 @can('generate_excel_reports', auth()->user())
	 <a href="{{url('/')}}/transfer/excel/{{$date['startDate']}}/{{$date['startTime']}}/{{$date['endDate']}}/{{$date['endTime']}}/{{$filters['branch_id']}}/{{$filters['type']}}/{{$filters['provider']}}" class="btn btn-info btn-sm"  target="_blank"> <i class="fa fa-table"></i> Generate excel export</a>
	 <a href="{{url('/')}}/importTransfer" class="btn btn-warning btn-sm mt-1"> <i class="fa fa-upload"></i> Import transactions</a>
	 @endcan
</div>
</div>

</div>
@endsection
@section('content')
<div class="row">
	<div class="col-sm-12">
		<table class="table table-condensed table-bordered table-striped">
			<thead>
				<tr>
					<th>#</th>
					<th>Date</th>
					<th>Customer</th>
					<th>Branch</th>
					<th>Type</th>
					<th>Provider</th>
					<th>Amount in KES</th>
					<th>User</th>
					<th></th>
				</tr>
			</thead>
			<tbody>
				<?php $x = ($transfers->currentpage()-1) * $transfers->perpage() +1 ?>
				@foreach($transfers as $transfer)
				<tr>
					<td>{{$x}}</td>
					<td>{{date_format(date_create($transfer->date.' '.$transfer->time),'D dS M Y h:i:sa')}}</td>
					<td>{{$transfer->customer->name}}

					@if(!isset($transfer->customer->idDocument))
					<a href="{{url('/')}}/customer/{{$transfer->customer->id}}/idDocument" class="text-danger ml-3" target="_blank"><i class="fa fa-plus"></i> Add ID Document</a>
					@endif

						@if(!isset($transfer->supporting_evidence))
						<a href="{{url('/')}}/transfer/{{$transfer->id}}/edit" class="btn btn-sm btn-warning"><i class="fa fa-edit"></i>  Upload Supporting Documents</a>
						{{-- <a href="{{url('/')}}/customer/{{$customer->id}}/idDocument" class="text-danger ml-3" target="_blank"><i class="fa fa-plus"></i> Upload Supporting Documents</a> --}}
						@endif
				</td>
					<td>{{$transfer->branch->name}}</td>
					<td>{{$transfer->type}}</td>
					<td>{{$transfer->transfer_provider}}</td>
					<td>Kes.{{number_format($transfer->amount,2)}}</td>
					<td>{{$transfer->user->name}}</td>
					<td><a class="btn btn-info btn-sm" href="{{url('/')}}/transfer/{{$transfer->id}}"><i class="fa fa-eye"></i> view</a></td>
				</tr>
				<?php $x++; ?>
				@endforeach
			</tbody>
		</table>
		{{$transfers->links()}}
	</div>
</div>
@endsection