<table class="table table-condensed table-bordered table-striped">
			<thead>
				<tr>
					<th>#</th>
					<th>Reference Number</th>
					<th>Event Type </th>
					<th>Face Amount</th>
					<th>Date</th>
					@if($type =='send')
					<th>Sender Name</th>
					<th>Sender Address</th>
					<th>Sender Phone</th>
					<th>Receiver Name</th>
					<th>Receiver Address</th>
					<th>Receiver Phone</th>
					@else
					<th>Sender Name</th>
					<th>Sender Address</th>
					<th>Sender Phone</th>
					<th>Receiver Name</th>
					<th>Receiver Address</th>
					<th>Receiver Phone</th>
					@endif
					<th>Branch</th>
					<th>Reference Number</th>
					<th>Occupation</th>
					<th>Provider</th>
					<th>Amount in KES</th>
					<th>User</th>
					<th></th>
				</tr>
			</thead>
			<tbody>
				<?php $x = 1; ?>
				@foreach($transfers as $transfer)
				<tr>
					<td>{{$x}}</td>
					<td>{{$transfer->number}}</td>
					<td>{{$transfer->type}}</td>
					<td>{{$transfer->face_amount}}</td>
					<td>{{date_format(date_create($transfer->date.' '.$transfer->time),'D dS M Y h:i:sa')}}</td>
					@if($type =='send')
					<td>{{$transfer->customer->name}}</td>
					<td>{{$transfer->customer->address}}</td>
					<td>{{$transfer->customer->phone}}</td>
					<td>{{$transfer->sending_to_name}}</td>
					<td>{{$transfer->sending_to_address}}</td>
					<td>{{$transfer->sending_to_phone}}</td>
					@else
					<td>{{$transfer->receiving_from_name}}</td>
					<td>{{$transfer->receiving_from_address}}</td>
					<td>{{$transfer->receiving_from_phone}}</td>
					<td>{{$transfer->customer->name}}</td>
					<td>{{$transfer->customer->address}}</td>
					<td>{{$transfer->customer->phone}}</td>
					@endif
					<td>{{$transfer->branch->name ?? ''}}</td>	
					<td>{{$transfer->reference_number}}</td>
					<td>{{$transfer->occupation}}</td>
					<td>{{$transfer->transfer_provider}}</td>
					<td>Kes.{{number_format($transfer->amount,2)}}</td>
					<td>{{$transfer->user->name}}</td>
				</tr>
				<?php $x++; ?>
				@endforeach
			</tbody>
		</table>
