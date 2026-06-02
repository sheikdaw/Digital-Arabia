<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use App\Mail\contactmi;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function bookform(Request $request)
    {
        // $contact_datas =[];
        // $contact_datas['name']=$request->name;
        // $contact_datas['cname']=$request->compname;
        // $contact_datas['phone']=$request->phone;
        // $contact_datas['email']=$request->email;
        // $contact_datas['msg']=$request->message;

        // Mail::to('thejass@digitalarabia.ae')->send(new contactmi($contact_datas));

        // return redirect()->back()->with('msgsend', 'Your Message Send Successfully');
        
        
        $to = "leads@digitalarabia.ae";
    $subject = "Inquiry From digitalarabia landingpage";
    $name = $request->name;
    $email = $request->email;
    $phone = $request->phone;
    $subject = $request->compname;
    $msg = $request->message;
    $message="Name:". $name. "\r\n" . "Company Name:". $subject. "\r\n" ."Email:". $email. "\r\n" .
    "Phone:". $phone. "\r\n" .
    
    "Message:". $msg. "\r\n" ;
    
    $headers = "From: noreply@digitalarabia.ae". "\r\n" .
"CC: midhun@digitalarabia.ae, shahid@digitalarabia.ae"; 
if(mail($to,$subject,$message,$headers))
    {

        // return redirect()->back()->with('msgsend', 'Your Message Send Successfully');
        return redirect('thankyou');
    }
    else{

                return redirect()->back()->with('msgsend', 'Your Message Not Send');
    }
    }   
}
