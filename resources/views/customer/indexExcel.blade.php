<table class="table table-condensed table-bordered">
			<thead>
				<tr>
					<th>#</th>
					<th>Name</th>
					<th>Email</th>
					<th>Phone</th>
					<th>Created on</th>
					<th></th>
				</tr>
			</thead>
			<tbody>
				<?php $x =1; ?>
				@foreach($customers as $customer)
				<tr>
					<td>{{$x}}</td>
					<td>{{$customer->name}}</td>
					<td>{{$customer->email}}</td>
					<td>{{$customer->phone}}</td>
					<td>{{date_format(date_create($customer->created_at),'D dS M Y h:i:sa')}}</td>
				</tr>
				<?php $x++; ?>
				@endforeach
			</tbody>
		</table>