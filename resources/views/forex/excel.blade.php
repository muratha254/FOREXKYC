<table class="table table-condensed table-bordered">
					<tr>
						<th>Date</th>
						<td>{{date_format(date_create($forex->date.' '.$forex->time),'D dS M Y h:i:sa')}}</td>
					</tr>
					<tr>
						<th>Customer</th>
						<td>{{$forex->customer->name}}</td>
					</tr>
					<tr>
						<th>Branch</th>
						<td>{{$forex->branch->name}}</td>
					</tr>
					<tr>
						<th>Type of transaction</th>
						<td>{{$forex->type}}</td>
					</tr>
					<tr>
						<th>From</th>
						<td>{{$forex->fromCurrency->code.'. '.number_format($forex->from_amount,2)}}</td>
					</tr>
					<tr>
						<th>To</th>
						<td>{{$forex->toCurrency->code.'. '.number_format($forex->to_amount,2)}}</td>
					</tr>

					<tr>
						<th>Comments</th>
						<td>{{$forex->comments}}</td>
					</tr>

					<tr>
						<th>Created on</th>
						<td>{{date_format(date_create($forex->created_at),'D dS M Y h:i:sa')}}</td>
					</tr>
					<tr>
						<th>Created By</th>
						<td>{{$forex->user->name}}</td>
					</tr>
				</table>