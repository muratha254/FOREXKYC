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
				<?php $x = 1; ?>
				@foreach($transfers as $transfer)
				<tr>
					<td>{{$x}}</td>
					<td>{{date_format(date_create($transfer->date.' '.$transfer->time),'D dS M Y h:i:sa')}}</td>
					<td>{{$transfer->customer->name}}</td>
					<td>{{$transfer->branch->name}}</td>
					<td>{{$transfer->type}}</td>
					<td>{{$transfer->transfer_provider}}</td>
					<td>Kes.{{number_format($transfer->amount,2)}}</td>
					<td>{{$transfer->user->name}}</td>
				</tr>
				<?php $x++; ?>
				@endforeach
			</tbody>
		</table>