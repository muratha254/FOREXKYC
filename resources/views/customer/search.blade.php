@extends('layouts.app')

@section('header')
<div class="header" style="padding:20px;">
<div class="row">
	<div class="col-sm-4">
		<h5 style="font-weight: 600;"><i class="fa fa-table"></i> Customer search results </h5>
		<h6>{{$customers->total()}} item(s) in search result</h6>
	</div>
		<div class="col-sm-6">
	<form action="{{url('/')}}/customerSearch" method="POST">
		@csrf
		<div class="form-group">
			<div class="input-group">
				<select class="form-control" name="type">
					@if($input['type']=='Name')
					<option selected="selected">Name</option>
					@else
					<option>Name</option>
					@endif

					@if($input['type']=='ID Number')
					<option selected="selected">ID Number</option>
					@else
					<option>ID Number</option>
					@endif

					@if($input['type']=='Email')
					<option selected="selected">Email</option>
					@else
					<option>Email</option>
					@endif

					@if($input['type']=='Phone')
					<option selected="selected">Phone</option>
					@else
					<option>Phone</option>
					@endif
				</select>
				<input type="text" name="query" class="form-control" value="{{$input['query']}}">
				<div class="input-group-append">
				<button type="submit" class="btn btn-sm btn-warning"><i class="fa fa-search"></i> Search</button>
			</div>
			</div>
		</div>
	</form>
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
					<th>Name</th>
					<th>Created on</th>
					<th>Last KYC date</th>
					<th>KYC Done By</th>
					<th></th>
				</tr>
			</thead>
			<tbody>
				@foreach($customers as $customer)
				<tr>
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
				@endforeach
			</tbody>
		</table>
		{{$customers->links()}}
	</div>
</div>
@endsection