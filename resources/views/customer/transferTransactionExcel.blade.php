<table class="table table-condensed table-bordered">
	<thead>
				<tr>
					<th>#</th>
					<th>Customer </th>
					<th>Branch </th>
					<th>Type</th>
					
				</tr>
			</thead>

	<tbody>
		<?php $x =1; ?>

		@foreach($transfers as $transfer)
			<tr>
			<td>{{$x}}</td>
			    <td>{{$transfer->customer->name}}</td>
				<td>{{$transfer->branch->name}}</td>
				<td>{{$transfer->type}}</td>
		
			</tr>
		<?php $x++; ?>
		@endforeach
	</tbody>
</table>
