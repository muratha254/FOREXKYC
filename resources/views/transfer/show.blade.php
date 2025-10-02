@extends('layouts.app')
@section('header')
<div class="header" style="padding:20px;">
<h5 style="font-weight: 600;"><i class="fas fa-dollar-sign"></i> Money transfer details </h5>
</div>
@endsection

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

<div class="row">
	<div class="col-sm-7">
		<div class="card mb-3">
			<div class="card-header">
				<div class="row">
					<div class="col-sm-4">Transaction details</div>
					<div class="col-sm-8">
			<form action="{{url('/')}}/transfer/{{$transfer->id}}" method="POST">
			@csrf
			<input type="hidden" name="_method" value="DELETE">
			<div class="btn-group">
			
			<a href="{{url('/')}}/transfer/{{$transfer->id}}/pdf" class="btn btn-sm btn-info" target="_blank"> <i class="fa fa-download"></i> PDF </a>
						<a href="{{url('/')}}/transfer/{{$transfer->id}}/excel" class="btn btn-sm btn-primary" target="_blank"> <i class="fa fa-download"></i> Excel </a>
			@if(!isset($transfer->suspicious))
			<a class="btn btn-sm btn-secondary" style="color: #FFF;" data-toggle="modal" data-target="#suspicious"><i class="fa fa-exclamation-triangle"></i> Suspicious </a>
			@endif
			@can('edit_transaction', auth()->user())
			<a href="{{url('/')}}/transfer/{{$transfer->id}}/edit" class="btn btn-sm btn-warning"><i class="fa fa-edit"></i> Edit</a>
			@endcan
			
			@can('delete_transaction', auth()->user())<button type="submit" class="btn btn-sm btn-danger"><i class="fa fa-trash"></i> Delete </button>
			@endcan
			</div>
		</form>

					</div>
				</div>
			</div>

			<div class="card-body">
				
				@if(isset($transfer->suspicious))
				<div class="alert-light text-danger mb-3" style="border: 1px solid #F00; padding: 5px; border-radius:5px;">
					<span style="font-weight: 600;"><i class="fa fa-exclamation-triangle"></i> Flagged as suspicious</span> <span style="font-size: 11px; display:block;">{{date_format(date_create($transfer->suspicious->created_at),'D dS M Y h:i:sa')}} by {{$transfer->suspicious->user->name}}</span>
				<span class="text-dark"><b>Reason:</b> {{$transfer->suspicious->reason}}</span>
				</div>
				@endif
			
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
				<th>Sending to (Name)</th>
				<td>{{$transfer->sending_to_name}}</td>
			</tr>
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
				<th>Receiving From (Name)</th>
				<td>{{$transfer->receiving_from_name}}</td>
			</tr>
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
			<tr>
				<th>Souce of funds</th>
				<td>{{$transfer->source_of_funds}}</td>
			</tr>
			<tr>
				<th>Purpose of transfer</th>
				<td>{{$transfer->purpose_of_transfer}}</td>
			</tr>
			<tr>
				<th>Relationship</th>
				<td>{{$transfer->relationship}}</td>
			</tr>
			<tr>
				<th>How long have they known each other? <small>(include time period)</th>
				<td>{{$transfer->length_of_relationship}}</td>
			</tr>
			<tr>
				<th>When and where did they last physically meet?</th>
				<td>{{$transfer->last_physical_meet}}</td>
			</tr>
			<tr>
				<th>For in- law relationship-(name of relative married to sender/receiver)</th>
				<td>{{$transfer->inlaw_relative_name}}</td>
			</tr>
			<tr>
				<th>WHAT IS THE NAME OF THE ACTUAL SENDER? <small>(e.g. Middle East domestic workers sending through employer)</small></th>
				<td>{{$transfer->actual_sender}}</td>
			</tr>
			<tr>
				<th>Reason for frequent send/receive transactions</th>
				<td>{{$transfer->frequent_send_receive_reason}}</td>
			</tr>

			<tr>
				<th>Supporting Evidence</th>
				<td>
					@if($transfer->supporting_evidence)
						<a href="{{url('/')}}/{{$transfer->supporting_evidence}}" target="_blank"> <i class="fa fa-file-pdf"></i> Supporting Evidence </a>
					@else
						<span class="text-muted">No supporting evidence uploaded</span>
						@can('edit_transaction', auth()->user())
							<br><small><a href="{{url('/')}}/transfer/{{$transfer->id}}/edit" class="text-warning"><i class="fa fa-upload"></i> Upload Document</a></small>
						@else
							<br>
							<form action="{{url('/')}}/transfer/{{$transfer->id}}/upload-document" method="POST" enctype="multipart/form-data" class="mt-2">
								@csrf
								<div class="input-group input-group-sm">
									<input type="file" name="supporting_evidence" class="form-control form-control-sm" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" required>
									<div class="input-group-append">
										<button type="submit" class="btn btn-sm btn-success"><i class="fa fa-upload"></i> Upload</button>
									</div>
								</div>
								<small class="text-muted">Accepted formats: PDF, JPG, PNG, DOC, DOCX</small>
							</form>
						@endcan
					@endif
				</td>
			</tr>
			<tr>
				<th>Additional Comments</th>
				<td>{{$transfer->comments}}</td>
			</tr>
			<tr>
				<th>Compliance comments</th>
				<td>{{$transfer->compliance_comments}}</td>
			</tr>
			<tr>
				<th>Created on</th>
				<td>{{date_format(date_create($transfer->created_at),'D dS M Y h:i:sa')}}</td>
			</tr>
			<tr>
				<th>Created By</th>
				<td>{{$transfer->user->name}}</td>
			</tr>
		</table>

	</div>
</div>
	</div>

	<div class="col-sm-4">
		<div class="card">
			<div class="card-header">Customer details</div>
			<div class="card-body">
				<table class="table table-condensed table-bordered">
					<tr>
						<th>Name</th>
						<td>{{$transfer->customer->name}}</td>
					</tr>
					<tr>
						<th>Email</th>
						<td>{{$transfer->customer->email}}</td>
					</tr>
					<tr>
						<th>Phone</th>
						<td>{{$transfer->customer->phone}}</td>
					</tr>
				</table>
				<a href="{{url('/')}}/customer/{{$transfer->customer->id}}" class="btn btn-sm btn-info"><i class="fa fa-eye"></i> Customer details</a>
			</div>
		</div>
	</div>

</div>

<!-- Modal -->
<div class="modal fade" id="suspicious" tabindex="-1" role="dialog" aria-labelledby="suspiciousLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="suspiciousLabel">Mark as suspicious</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form action="{{url('/')}}/suspicious" method="POST">
        	@csrf
        	<input type="hidden" name="transfer_id" value="{{$transfer->id}}">
        	<div class="form-group">
        		<label>Reason</label>
        		<textarea class="form-control" name="reason"></textarea>
        	</div>
        	@if(config('app.local') == true)
			<input type="hidden" name="local" value="1">
			@endif
			<div class="form-group">
				<button type="submit" class="btn btn-sm btn-danger"> <i class="fa fa-save"></i> Save </button>
			</div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection