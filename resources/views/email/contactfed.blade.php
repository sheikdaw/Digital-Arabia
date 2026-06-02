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
<div style="background-color:#000; padding:10px; width:100%; color:f0e50d; font-family:arial; font-weight:bold; font-size:18px; text-align:center;">Enquiry From Digital Arabia</div>


<div style="display:flex; width:100%;">

<div style="display:block; font-family:arial; line-height:30px;   padding:10px; ">
<div>Name : {{$contact_datas['name']}}</div>
<div>Company Name : {{$contact_datas['cname']}}</div>
<div>Phone : {{$contact_datas['phone']}}</div>
<div>Email : {{$contact_datas['email']}}</div>
<div>Service : {{$contact_datas['serv']}}</div>

<div>Message : {{$contact_datas['msg']}}</div>

</div>

</div>

</div>
</body>
</html>
