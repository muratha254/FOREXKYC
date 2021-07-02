@extends('layouts.app')
@section('header')
<div class="header" style="padding:20px;">
<h5 style="font-weight: 600;"><i class="fa fa-table"></i> Suspicious Transactions </h5>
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
					<th>Transaction</th>
					<th>Reason</th>
					<th>User</th>
					<th></th>
				</tr>
			</thead>
			<tbody>
				<?php $x = ($suspiciouss->currentpage()-1) * $suspiciouss->perpage() +1 ?>
				@foreach($suspiciouss as $suspicious)
				<tr>
					<td>{{$x}}</td>
					<td>{{date_format(date_create($suspicious->created_at),'D dS M Y h:i:sa')}}</td>
					@if(isset($suspicious->forex_id))
					<td>FOREX - {{$suspicious->forex_id}}</td>
					@else
					<td>TRANSFER - {{$suspicious->transfer_id}}</td>
					@endif
					<td>{{$suspicious->reason}}</td>
					<td>{{$suspicious->user->name}}</td>
					@if(isset($suspicious->forex_id))
					<td><a href="{{url('/')}}/forex/{{$suspicious->forex_id}}" class="btn btn-sm btn-info"> <i class="fa fa-eye"></i> view transaction</td>
					@else
					<td><a href="{{url('/')}}/transfer/{{$suspicious->transfer_id}}" class="btn btn-sm btn-info"> <i class="fa fa-eye"></i> view transaction</td>
					@endif
				</tr>
				<?php $x++; ?>
				@endforeach
			</tbody>
		</table>
		{{$suspiciouss->links()}}
	</div>
</div>
@endsection