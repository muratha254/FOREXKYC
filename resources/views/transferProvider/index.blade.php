@extends('layouts.app')
@section('header')
<div class="header" style="padding:20px;">
<div class="row">
<div class="col-sm-10"><h5 style="font-weight: 600;"><i class="fas fa-dollar-sign"></i> Transfer Providers </h5></div>
<div class="col-sm-2">
<a href="{{url('/')}}/transferProvider/create" class="btn btn-sm btn-info"><i class="fa fa-plus"></i> Add transferProvider</a>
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
					<th>Name</th>
					<th>Tel</th>
					<th>Email</th>
					<th></th>
				</tr>
			</thead>
			<tbody>
				<?php $x = ($transferProviders->currentpage()-1) * $transferProviders->perpage() +1 ?>
				@foreach($transferProviders as $transferProvider)
				<tr>
					<td>{{$x}}</td>
					<td>{{$transferProvider->name}}</td>
					<td>{{$transferProvider->phone}}</td>
					<td>{{$transferProvider->email}}</td>
					<td><a class="btn btn-info btn-sm" href="{{url('/')}}/transferProvider/{{$transferProvider->id}}"><i class="fa fa-eye"></i> view</a></td>
				</tr>
				<?php $x++; ?>
				@endforeach
			</tbody>
		</table>
		{{$transferProviders->links()}}
	</div>
</div>
@endsection