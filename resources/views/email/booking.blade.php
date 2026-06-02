<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body style="margin:0; padding:0;">
<div style="margin:0; padding:0; width:100%; display:block;" >
<div style="background-color:#be1d2a; padding:10px; width:100%; color:white; font-family:arial; font-weight:bold; font-size:18px; text-align:center;">Booking Details</div>

<div style="background-color:white;  padding:10px; width:100%; color:black; font-family:arial; font-weight:bold; font-size:18px; text-align:left;">{{$contact_data['taxitype']}}</div>

<div style="display:flex; width:100%;">

<div style="display:block; font-family:arial; line-height:30px;   padding:10px; ">
<div>Pickup Place : {{$contact_data['pickupplace']}}</div>
<div>Drop Place : {{$contact_data['dropoffloc']}}</div>
<div>Pickup Date : {{$contact_data['pidat']}}</div>
<div>Pickup Time : {{$contact_data['pttim']}}</div>
<div>Trip Type : {{$contact_data['triyp']}}</div>
<div>Name : {{$contact_data['name']}}</div>
<div>Phone : {{$contact_data['phone']}}</div>
<div>Email : {{$contact_data['email']}}</div>
<div>Vehicle Type : {{$contact_data['vehicletype']}}</div>
</div>

</div>

</div>
</body>
</html>