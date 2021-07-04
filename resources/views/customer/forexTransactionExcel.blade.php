<table class="table table-condensed table-bordered">
	<thead>
				<tr>
					<th>#</th>
					<th>Branch </th>
					<th>Customer Name</th>
					<th>Date-</th>
					<th>Type of Transaction</th>
					<th>From Currency</th>
					<th>From Amount</th>
					<th>To Currency</th>
					<th>To Amount</th>
					<th>Comments</th>
				
					<th>Created by</th>
				</tr>
			</thead>

	<tbody>
		<?php $x =1; ?>
		@foreach($forexes as $forex)
		<tr>
			<td>{{$x}}</td>
			<td>{{$forex->branch->name}}</td>
			<td>{{$forex->customer->name}}</td>
			<td>{{$forex->date}}</td>
			<td>{{$forex->type}}</td>
			<td>{{$forex->fromCurrency->code.'. '.number_format($forex->from_currency,2)}}</td>
			<td>{{$forex->fromCurrency->code.'. '.number_format($forex->from_amount,2)}}</td>
			<td>{{$forex->toCurrency->code.'. '.number_format($forex->to_currency,2)}}</td>
			<td>{{$forex->toCurrency->code.'. '.number_format($forex->to_amount,2)}}</td>
			<td>{{$forex->comments}}</td>
			<td>{{$forex->user->name}}</td>
			
		
		</tr>
		<?php $x++; ?>
		@endforeach
	</tbody>
</table>
