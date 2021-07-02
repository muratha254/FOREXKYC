<table class="table table-condensed table-bordered">
	<thead>
				<tr>
					<th>#</th>
					<th>Customer Name</th>
					<th>Branch</th>
					<th>From</th>
					<th>To</th>
					<th>Date</th>
				</tr>
			</thead>

	<tbody>
		<?php $x =1; ?>
		@foreach($forex as $forex)
		<tr>
			<td>{{$x}}</td>
			<td>{{$forex->customer->name}}</td>
			<td>{{$forex->branch->name}}</td>
			<td>{{$forex->from_currency}}</td>
			<td>{{$forex->to_amount}}</td>
			<td>{{$forex->date}}</td>
		</tr>
		<?php $x++; ?>
		@endforeach
	</tbody>
</table>

