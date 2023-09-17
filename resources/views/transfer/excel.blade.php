<table class="table table-bordered table-condensed">
	<tr><th colspan="2" style="text-align:center;">KYC Information Sheet</th></tr>
	<tr><th style="font-weight:600;">BRANCH/ LOCATION NAME</th><td>{{$transfer->branch->name}}</td></tr>
	<tr><th style="font-weight:600;">DATE</th><td>{{date_format(date_create($transfer->date.' '.$transfer->time),'D dS M Y h:i:sa')}}</td></tr>
	<tr><th style="font-weight:600;">TRANSACTION NUMBER (MTCN, REF NO. OR TRANSACTION ID)</th><td>{{$transfer->number}}</td></tr>
	<tr><th style="font-weight:600;">SEND/ RECEIVE COUNTRY</th><td>{{$transfer->type}} {{$transfer->country}}</td></tr>
	@if($transfer->type =='Sending Funds')
	<tr><th style="font-weight:600;">TRANSACTION TYPE</th><td> SEND:  KES {{number_format($transfer->amount,2)}}</td></tr>
	<tr><th style="font-weight:600;"></th><td> RECEIVE: </td></tr>
	@elseif($transfer->type =='Receiving Funds')
	<tr><th style="font-weight:600;">TRANSACTION TYPE</th><td> SEND:  </td></tr>
	<tr><th style="font-weight:600;"></th><td> RECEIVE: KES {{number_format($transfer->amount,2)}}</td></tr>
	@endif	

	<tr><th style="font-weight:600;">CUSTOMER FULL NAME</th><td>{{$transfer->customer->name}}</td></tr>
	@if($transfer->type =='Sending Funds')
	<tr><th style="font-weight:600;">RECEIVER/ SENDER DETAILS (NAME)</th><td>{{$transfer->sending_to_name}}</td></tr>
	<tr><th style="font-weight:600;"></th><td></td></tr>
	@elseif($transfer->type =='Receiving Funds')
	<tr><th style="font-weight:600;">RECEIVER/ SENDER DETAILS (NAME)</th><td>{{$transfer->receiving_from_name}}</td></tr>
	<tr><th style="font-weight:600;"></th><td></td></tr>
	@endif
	<tr><th style="font-weight:600;">CUSTOMER PHYSICAL ADDRESS</th><td>{{$transfer->customer->address}}</td></tr>
	<tr><th style="font-weight:600;">CUSTOMER TELEPHONE NUMBER </th><td>{{$transfer->customer->phone}}</td></tr>
	<tr><th style="font-weight:600;">CUSTOMER EMAIL ADDRESS</th><td>{{$transfer->customer->email}}</td></tr>
	<tr><th style="font-weight:600;">CUSTOMER PROFILE/ OCCUPATION</th><td>{{$transfer->customer->occupation}}</td></tr>
	<tr><th style="font-weight:600;">SOURCE OF FUNDS (Senders only to provide)</th><td>{{$transfer->source_of_funds}}</td></tr>
	<tr><th style="font-weight:600;">PURPOSE OF THE CASH TRANSFER ACTIVITY</th><td>{{$transfer->purpose_of_transfer}}</td></tr>
	<tr><th style="font-weight:600;">RELATIONSHIP BETWEEN SENDER(S) &amp; RECEIVER(S)</th><td>{{$transfer->relationship}}</td></tr>
	<tr><th colspan="2" style="font-weight:600; text-align: center; color: red; background-color: #f7f0e1;">COMPLETE BELOW, (IN RED) WHERE THERE IS NO SENDER/ RECEVER RELATIONSHIP:</th></tr>
	<tr><th style="font-weight:600; color: red; background-color: #f7f0e1;">HOW LONG HAVE THEY KNOWN EACH OTHER? (Include time period)</th><td style="background-color: #f7f0e1;">{{$transfer->length_of_relationship}}</td></tr>
	<tr><th style="font-weight:600; color: red; background-color: #f7f0e1;">WHEN AND WHERE DID THEY LAST PHYSICALLY MEET? (Town, City, Country location where they last physically met)</th><td style="background-color: #f7f0e1;">{{$transfer->last_physical_meet}}</td></tr>
	<tr><th style="font-weight:600; color: red; background-color: #f7f0e1;">FOR IN- LAW RELATIONSHIP- (name of relative married to sender/receiver)</th><td style="background-color: #f7f0e1;">{{$transfer->inlaw_relative_name}}</td></tr>
	<tr><th style="font-weight:600; color: red; background-color: #f7f0e1;">WHAT IS THE NAME OF THE ACTUAL SENDER? (e.g. Middle East domestic workers sending through employer)</th><td style="background-color: #f7f0e1;">{{$transfer->actual_sender}}</td></tr>
	<tr><th colspan="2" style="font-weight:600; color: blue; text-align: center;">COMPLETE BELOW (IN BLUE) FOR  FREQUENT RECEIVE/SEND TRANSACTIONS</th></tr>
	<tr><th style="font-weight:600; color: blue;">REASON FOR FREQUENT SEND/RECEIVE TRANSACTIONS -(can the client explain?)</th><td>{{$transfer->frequent_send_receive_reason}}</td></tr>
	<tr><th style="font-weight:600; color: blue;">SUPPORTING EVIDENCE  PROVIDED</th><td>{{$transfer->supporting_evidence}}</td></tr>
	<tr><th style="font-weight:600; color: blue;">ADDITIONAL COMMENTS e.g. Reasons for reporting transaction as suspicious.</th><td>{{$transfer->comments}}</td></tr>
	<tr><th style="font-weight:600;">COMPLIANCE COMMENTS (ESCALATION RESPONSE I.E APPROVED/DECLINED/TO BE MONITORED/TO PROVIDE WHICH SUPPORTING  DOCUMENTS NEXT TIME)</th><td>{{$transfer->compliance_comments}}</td></tr>
	<tr><th style="font-weight:600;">NAME OF PERSON CARRYING OUT KYC</th><td>{{$transfer->user->name}}</td></tr>
</table>