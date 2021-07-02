@extends('layouts.app')

@section('header')
<div class="header" style="padding:20px;">
<h5 style="font-weight: 600;"><i class="fas fa-dollar-sign"></i> Currencies </h5>

@can('is_admin', auth()->user())
<a href="{{url('/')}}/currency/create" class="btn btn-sm btn-info"><i class="fa fa-plus"></i> Add currency</a>
@endcan
</div>
@endsection


@section('content')
<div class="row">
	<div class="col-sm-12">
		
		<table class="table table-condensed" id="table">
			<thead>
				<tr>
				<th></th>
				<th></th>
				<th>Currency name</th>
				<th>Code</th>
				<th>Buying</th>
				<th>Selling</th>
				<th>Mean</th>
				<th></th>
			</tr>
			</thead>
			<tbody id="tablecontents">
				@foreach($currencies as $currency)
				<tr data-id="{{ $currency->id }}" class="row1">
					<td><i class="fa fa-arrows-alt"></i></td>
					<td><div class="currency-flag currency-flag-{{str_replace(' ', '', strtolower($currency->code))}}"></div></td>
					<td>{{$currency->name}}</td>
					<td>{{$currency->code}}</td>
					<td>{{$currency->buying}}</td>
					<td>{{$currency->selling}}</td>
					<td>{{$currency->mean}}</td>
					<td>
						<form action="{{url('/')}}/currency/{{$currency->id}}" method="POST">
							{{csrf_field()}}
							<input type="hidden" name="_method" value="DELETE">
						<div class="btn-group">
							<a href="{{url('/')}}/currency/{{$currency->id}}" class="btn btn-sm btn-info"><i class="fa fa-eye"></i> view</a>
							 @if(Auth::user()->role=='Administrator' || Auth::user()->role=='Rates Admin')
							<button type="submit" class="btn btn-sm btn-danger"><i class="fa fa-trash"></i></button>
							@endif
						</div>
						</form>
					</td>
				</tr>
				@endforeach
			</tbody>
		</table>
	</div>
</div>
@endsection
@section('scripts')
  <!-- Datatables Js-->
  <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.10.3/jquery-ui.min.js"></script>
  <script type="text/javascript" src="//cdn.datatables.net/v/dt/dt-1.10.12/datatables.min.js"></script>

  <script type="text/javascript">
  $(function () {
    $("#table").DataTable({searching: false, paging: false, info: false});
    $( "#tablecontents" ).sortable({
      items: "tr",
      cursor: 'move',
      opacity: 0.6,
      update: function() {
          sendOrderToServer();
      }
    });

    function sendOrderToServer() {

      var order = [];
      $('tr.row1').each(function(index,element) {
        order.push({
          id: $(this).attr('data-id'),
          position: index+1
        });
      });

      $.ajax({
        type: "POST", 
        dataType: "json", 
        url: "{{ url('currency/sortable') }}",
        data: {
          order:order,
          _token: '{{csrf_token()}}'
        },
        success: function(response) {
            if (response.status == "success") {
              console.log(response);
            } else {
              console.log(response);
            }
        }
      });

    }
  });

</script>
@endsection
