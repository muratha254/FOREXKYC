<table class="table table-condensed table-bordered table-striped">
			<thead>
				<tr>
					<th>#</th>
					<th>Date</th>
					<th>Customer</th>
					<th>Branch</th>
					<th>Type</th>
					<th>From</th>
					<th>To</th>
					<th>User</th>
					<th></th>
				</tr>
			</thead>
			<tbody>
				<?php $x = 1; ?>
				@foreach($forexes as $forex)
				<tr>
					<td>{{$x}}</td>
					<td>{{date_format(date_create($forex->date.' '.$forex->time),'D dS M Y h:i:sa')}}</td>
					<td>{{$forex->customer->name}}</td>
					<td>{{$forex->branch->name}}</td>
					<td>{{$forex->type}}</td>
					<td>{{$forex->fromCurrency->code.'. '.number_format($forex->from_amount,2)}}</td>
					<td>{{$forex->toCurrency->code.'. '.number_format($forex->to_amount,2)}}</td>
					<td>{{$forex->user->name}}</td>
				</tr>
				<?php $x++; ?>
				@endforeach
			</tbody>
		</table>