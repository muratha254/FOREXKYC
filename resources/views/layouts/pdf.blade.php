<!DOCTYPE html>
<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">

<link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
<link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
<style type="text/css">
    /*PDF STYLES*/
    body{
    	font-family: "Nunito", sans-serif;
        font-size: 12px !important;
        line-height: 12px;
    }

    .table{
        border-collapse: collapse;
        width:100%;
    }
    .table tr th,.table tr td{
        text-align: left;
        border:1px solid #DDD;
        padding: 5px ;}
    h5{
        font-size: 22px;
        margin: 0px;
        margin-top: 0px;
        margin-bottom: 0px;
        padding: 0px;
        font-weight: 700;
        }
    h6{ 
        font-size: 16px;
        margin:0px;
        margin-top: 0px;
        margin-bottom: 0px;
        padding: 0px;
        font-weight: 400; }
    .block{
            width: 100%
        }
</style>
@yield('css')
    
</head>
<body>
<div class="content">
@yield('content')
</div>
<script type="text/php">
        if ( isset($pdf) ) {
            $x = 280;
            $y = 820;
            $text = "Page {PAGE_NUM} of {PAGE_COUNT}";
            $font = $fontMetrics->get_font("helvetica", "bold");
            $size = 10;
            $color = array(0,0,0);
            $word_space = 0.0;  //  default
            $char_space = 0.0;  //  default
            $angle = 0.0;   //  default
            $pdf->page_text($x, $y, $text, $font, $size, $color, $word_space, $char_space, $angle);
        }
    </script>

</body>
</html>