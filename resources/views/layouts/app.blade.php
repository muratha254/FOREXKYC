<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
    <!-- Styles -->
    <link href="{{ asset('css/daterangepicker.css') }}" rel="stylesheet">
    <link href="{{ asset('css/croppie.css') }}" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">

    <link href="{{ asset('css/currency-flags-master/dist/currency-flags.css') }}" rel="stylesheet">
    <!-- Stylesheets -->
        <link href="{{ asset('css/select2.min.css') }}" rel="stylesheet" />
        <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.2/css/all.css" integrity="sha384-oS3vJWv+0UjzBfQzYUhtDYW+Pj2yciDJxpsK1OYPAYjqT085Qq/1cq5FLXAZQ7Ay" crossorigin="anonymous">
    @yield('css')
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm fixed-top">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}" style="padding: 0px;">
                    <img src="{{ asset('/img/FOREX-NEW.png') }}" style="height:70px;">
                </a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav mr-auto">

                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ml-auto">
                        <!-- Authentication Links -->
                        @guest
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                            </li>
                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }} <span class="caret"></span>
                                </a>

                                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

<div class="row" style="width:100%">
    <div class="sidebar" style="">
        <ul class="sidebar-menu" style="list-style: none; padding: 0px;">
            
           
            <li><a href="{{url('/')}}/home" class="navio"> Dashboard</a></li>
            
            @can('create_customer', auth()->user())
            <li><a href="{{url('/')}}/customer" class="navio"> Customers</a></li>
            @endcan
            
            @can('create_transaction', auth()->user())
            <li><a href="{{url('/')}}/transfer" class="navio"> Money Transfer </a></li>
            @endcan
            
            @can('create_transaction', auth()->user())
            <li><a href="{{url('/')}}/forex" class="navio"> Forex Transactions</a></li>
            @endcan
            
            @can('mark_as_suspicious', auth()->user())
            <li><a href="{{url('/')}}/escalated/transfer/filtered/{{date('Y-m-01')}}/{{'00:00:00'}}/{{date('Y-m-d')}}/{{'23:59:59'}}/All/All/All" class="navio"> Escalated Transactions</a></li>
            @endcan

            @can('mark_as_suspicious', auth()->user())
            <li><a href="{{url('/')}}/suspicious" class="navio"> Suspicious Transactions</a></li>
            @endcan
            
            @can('create_customer', auth()->user())
            <li><a href="{{url('/')}}/blacklist" class="navio"> Blacklist </a></li>
            @endcan
            
            @can('create_customer', auth()->user())
            <li><a href="https://namescan.io/FreeSanctionsCheck.aspx?gclid=CjwKCAjwztL2BRATEiwAvnALcp_iaGmZPDsTOCemJACCaV8FpCmo-d_afyGQnUqxaW8ePYOzsqGYARoC4fsQAvD_BwE" class="navio" target="_blank"> Namescan.io </a></li>
            @endcan
            
            @can('is_admin', auth()->user())
            <li><a href="{{url('/')}}/currency" class="navio"> Currencies</a></li>
            @endcan
            
            @can('branch_permissions', auth()->user())
            <li><a href="{{url('/')}}/branch" class="navio"> Branches</a></li>
            @endcan

            @can('branch_permissions', auth()->user())
            <li><a href="{{url('/')}}/transferProvider" class="navio"> Providers</a></li>
            @endcan
            
            @can('user_permissions', auth()->user())
            <li><a href="{{url('/')}}/user" class="navio"> Users</a></li>
            @endcan

        </ul>
    </div>
    <div  style="width:calc(100% - 200px);  margin-left:200px; float:left; margin-top: 86px;">

        <marquee behavior="scroll" direction="left" class="marquee">
            <div style="margin-left: -100%">
                        <?php $currencies=session('currencies'); ?>
                        @foreach($currencies as $currency)
                        <div style="padding: 5px; padding-left: 20px; padding-right: 20px; display: inline-block; border-right: 1px solid #DDD;">
                        <div class="currency-flag currency-flag-{{str_replace(' ', '', strtolower($currency->code))}}"></div> 
                        <b>{{$currency->name}}</b>
                        Buying <badge class="badge badge-sm badge-light">{{number_format($currency->buying,2)}}</badge> 
                        Selling <badge class="badge badge-sm badge-light">{{number_format($currency->selling,2)}}</badge>
                        </div>
                        @endforeach
                    </div>
                    </marquee>

    <div class="cont" style="">
        @yield('header')
        @yield('content')
    </div>
    <div class="footer">Copyright &copy;2019 - {{date('Y')}} Junction forex.              
     @can('is_admin', auth()->user())
        <a href="{{url('/')}}/docs"> Documentation</a>
    @endcan 
    </div>
    </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    <script src="{{ asset('js/jquery.marquee.min.js') }}"></script>
    <script src="{{ asset('js/jquery.pause.js') }}"></script>
    <script src="{{ asset('js/moment.min.js') }}"></script>
    <script src="{{ asset('js/popper.min.js') }}"></script>
    <script src="{{ asset('js/croppie.js') }}"></script>
    <script src="{{ asset('js/daterangepicker.js') }}"></script>
    <script src="{{ asset('js/select2.min.js') }}"></script>

    <script type="text/javascript">
      $(document).ready(function() {
  $('.sidebar a[href^="{{url('/')}}/' + location.pathname.split("/")[1] + '"]').addClass('active');
});
    </script>

    <script type="text/javascript">
      $(function() {
    @if(isset($date['startDate']))
    var start=moment('{{$date['startDate']}} {{$date['startTime']}}');
    var end=moment('{{$date['endDate']}} {{$date['endTime']}}');

    @else
    var start = moment().startOf('day');
    var end = moment();
    @endif

    function cb(start, end) {
        $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
    }


  $('input[name="datetimes"]').daterangepicker({
    timePicker: true,
    alwaysShowCalendars: true,
    showWeekNumbers: true,
    timePicker: true,
    timePicker24Hour: true,
    timePickerIncrement: 30,
    locale: {
      format: 'YYYY-MM-DD HH:mm:ss'
    },
    startDate: start,
    endDate: end,
    ranges: {
           'Today': [moment(), moment()],
           'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
           'Last 7 Days': [moment().subtract(6, 'days'), moment()],
           'Last 30 Days': [moment().subtract(29, 'days'), moment()],
           'This Month': [moment().startOf('month'), moment().endOf('month')],
           'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
    }
  }, cb);

cb(start, end);
});
</script>

    @yield('scripts')
</body>
</html>
