@extends('layouts.app')

@section('header')
<div class="header" style="padding:20px;">
<div class="row">
	<div class="col-sm-2">
		<h5 style="font-weight: 600;"><i class="fa fa-table"></i> Customers </h5>
	</div>
		<div class="col-sm-6">
	<form action="{{url('/')}}/customerSearch" method="POST">
		@csrf
		<div class="form-group">
			<div class="input-group">
				<select class="form-control" name="type">
					<option>Name</option>
					<option>ID Number</option>
					<option>Email</option>
					<option>Phone</option>
				</select>
				<input type="text" name="query" class="form-control">
				<div class="input-group-append">
				<button type="submit" class="btn btn-sm btn-warning"><i class="fa fa-search"></i> Search </button>
			</div>
			</div>
		</div>
	</form>
	</div>
	<div class="col-sm-4">
		<div class="btn-group">
		@can('create_customer', auth()->user())
		<a href="{{url('/')}}/customer/create" class="btn btn-sm btn-success"><i class="fa fa-plus"></i> Add customer</a> 
		@endcan

		 @can('generate_excel_reports', auth()->user())
		 <a href="{{url('/')}}/customer/excel" class="btn btn-info btn-sm" target="_blank"> <i class="fa fa-table"></i> Generate excel export</a>
		 @endcan

		</div>
	</div>
</div>
</div>
@endsection

@section('content')
<div class="row">
	<div class="col-sm-12">
		<table class="table table-condensed table-bordered">
			<thead>
				<tr>
					<th>#</th>
					<th>Name</th>
					<th>Created on</th>
					<th>Last KYC date</th>
					<th>KYC Done By</th>
					<th></th>
				</tr>
			</thead>
			<tbody>
				<?php $x = ($customers->currentpage()-1) * $customers->perpage() +1 ?>
				@foreach($customers as $customer)
				<tr>
					<td>{{$x}}</td>
					<td>{{$customer->name}} 
						@if(!isset($customer->idDocument))
						<a href="{{url('/')}}/customer/{{$customer->id}}/idDocument" class="text-danger ml-3" target="_blank"><i class="fa fa-plus"></i> Add ID Document</a>
						@endif

					</td>
					<td>{{date_format(date_create($customer->created_at),'D dS M Y h:i:sa')}}</td>
					<td>{{date_format(date_create($customer->last_kyc),'D dS M Y')}}</td>
					<td>{{$customer->kycUser->name}}</td>
					<td><a href="{{url('/')}}/customer/{{$customer->id}}" class="btn btn-sm btn-info"><i class="fa fa-eye"></i> view</a></td>
				</tr>
				<?php $x++; ?>
				@endforeach
			</tbody>
		</table>
		{{$customers->links()}}
	</div>
</div>
@endsection