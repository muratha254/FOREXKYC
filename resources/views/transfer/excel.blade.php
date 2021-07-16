<table class="table table-bordered table-condensed">
			<tr>
				 <td colspan="2" style="text-align: center; font-weight: 900; background-color: #DDDDDD;">KYC Information Sheet</td>
				
			</tr>
			<tr>
				<th>BRANCHs/ LOCATION NAME:</th>
				<td>{{$transfer->branch->name}}</td>
			</tr>
			<tr>
				<th>TRANSACTION TYPE (SEND OR RECEIVE) and AMOUNT (in Kenya shillings)</th>
				<td>{{$transfer->type}} KES. {{number_format($transfer->amount,2)}}</td>
			</tr>
			<tr>
				<th>TRANSACTION NUMBER (MTCN, REF NO. or XPIN)</th>
				<td>{{$transfer->number}}</td>
			</tr>
			<tr>
				<th>Date</th>
				<td>{{date_format(date_create($transfer->date.' '.$transfer->time),'D dS M Y h:i:sa')}}</td>
			</tr>
			<tr>
				<th>CUSTOMER FULL NAME (Attach ID copy)</th>
				<td>{{$transfer->customer->name}}</td>
			</tr>
			<tr>
				<th>CUSTOMER PHONE</th>
				<td>p:{{$transfer->customer->phone}}</td>
			</tr>
			<tr>
				<th>CUSTOMER EMAIL</th>
				<td>{{$transfer->customer->email}}</td>
			</tr>
			<tr>
				<th>CUSTOMER PROFILE/ OCCUPATION</th>
				<td>{{$transfer->customer->occupation}}</td>
			</tr>
			@if($transfer->type =='Sending Funds')
			<tr>
				<th>Sending to name</th>
				<td>{{$transfer->sending_to_name}}</td>
			</tr>
			<tr>
				<th>Sending to address</th>
				<td>{{$transfer->sending_to_address}}</td>
			</tr>
			<tr>
				<th>Phone</th>
				<td>p:{{$transfer->sending_to_phone}}</td>
			</tr>
			<tr>
				<th>Email</th>
				<td>{{$transfer->sending_to_email}}</td>
			</tr>
			@endif
			@if($transfer->type =='Receiving Funds')
			<tr>
				<th>Receiving From name</th>
				<td>{{$transfer->receiving_from_name}}</td>
			</tr>
			<tr>
				<th>Receiving From Address</th>
				<td>{{$transfer->receiving_from_address}}</td>
			</tr>
			<tr>
				<th>Phone</th>
				<td>p:{{$transfer->receiving_from_phone}}</td>
			</tr>
			<tr>
				<th>Email</th>
				<td>{{$transfer->receiving_from_email}}</td>
			</tr>
			@endif
			<tr>
				<th>SOURCE OF FUNDS (Senders only to provide)</th>
				<td>{{$transfer->source_of_funds}}</td>
			</tr>
			<tr>
				<th>PURPOSE OF THE CASH TRANSFER ACTIVITY</th>
				<td>{{$transfer->purpose_of_transfer}}</td>
			</tr>
			<tr>
				<th>RELATIONSHIP BETWEEN SENDER(S) &amp; RECEIVER(S)</th>
				<td>{{$transfer->relationship}}</td>
			</tr>
			<tr>
				<th>SUPPORTING EVIDENCE (Yes/ No)-DOCUMENTATION PROVIDED</th>
				<td>{{$transfer->supporting_evidence}}</td>
			</tr>
			<tr>
				<th>ADDITIONAL COMMENTS e.g. Reasons for reporting transaction as suspicious.</th>
				<td>{{$transfer->comments}}</td>
			</tr>
			<tr>
				<th>Name of person carrying out KYC</th>
				<td>{{$transfer->user->name}}</td>
			</tr>
			<tr>
				<th>Created on</th>
				<td>{{date_format(date_create($transfer->created_at),'D dS M Y h:i:sa')}}</td>
			</tr>
		</table>