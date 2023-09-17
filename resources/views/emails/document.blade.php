<link href="https://fonts.googleapis.com/css?family=Open+Sans" rel="stylesheet">
<style type="text/css"> 
body{
  font-family: 'Open Sans', sans-serif;
}
</style>
  <div style="width:100%; background-color: #1581B0;
      color: #000 !important; padding: 50px;">
        <div style="max-width: 800px; margin: auto; border-radius: 10px; background-color: #FFF; display: block;">
          <div style=" background-color: #DDDDDD; border-top-left-radius: 10px; border-top-right-radius: 10px;
      color: #000 !important; width: 100%; font-size: 16px; font-weight: 600; padding: 20px;">
       {{ $subject }}
        </div>
        <div style="width: calc(100% - 100px); padding:50px; font-size: 16px; color: #000;">
          {!! html_entity_decode($content) !!}
        </div>
        <div style="width: 100%; padding:20px; background-color:#CAD2D9; color: #000; font-size: 12px;">
          <p style="font-size: 10px;">Disclaimer: Information contained in this email is private and confidential. Unless you are the intended recipient (or authorized to receive for the intended recipient), you may not read, print, retain, use, copy, distribute or disclose to anyone this email or any information contained in the message</p>
           <img src="https://junctionforex.co.ke/kyc/img/FOREX-NEW.png" style="display: block; margin-top: 20px; margin-bottom:20px;  width: 200px;">
          <p>Generated on {{date_format(date_create(date('Y-m-d H:i:s')),"D dS M Y H:i:s") }} <br> Powered by Junction Forex Bureau (www.junctionforex.co.ke)</p>
        </div>
      </div>
    </div>