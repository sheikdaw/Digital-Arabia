<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Support\Facades\Hash;
use Illuminate\Routing\Controller as BaseController;
use App\Mail\contactmi;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Auth;
use App\Models\Metpage;
use App\Models\Headerfooter;
use App\Models\Blog;
use App\Models\Blogimg;
use App\Models\User;
class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function action(Request $request)
    {
        $data = $request->all();

        $query = $data['query'];

        $filter_data = Blog::where('blog_title', 'LIKE', '%'.$query.'%')
                        ->get();
       
                        $dataModified = array();
                        foreach ($filter_data as $data)
                        {
                          $dataModified[] = $data->blog_title;
                        }
                         $rdata =  $dataModified;    
                   
        return response()->json($rdata);
   
        
    }
    
    public function bloglist()
    {
        $data = Blog::all();
        return view('admin.blog',compact('data'));
    }

    public function blognew()
    {
        return view('admin.blognew');
    }

public function blogadddb(Request $request)
{
    $validator = Validator::make($request->all(), [
        'title' => 'required|string|max:255',
        'mesg' => 'required',
        'imgf' => 'required|mimes:jpeg,png,webp,jpg,gif'
    ]);
    
    if ($validator->fails()) {
        return redirect()->to(url('blogadd'))->withErrors($validator)->withInput();
    }

    try {
        $data = new Blog();

        $data->blog_title = $request->title;

        // ✅ CLEAN CONTENT (fix for special characters error)
        $content = $request->mesg;
        $content = str_replace(
            ['’','‘','“','”','—','–','→'],
            ["'","'","\"","\"","-","-","->"],
            $content
        );
        $data->blog_content = $content;

        $data->metatitle = $request->mettitle;
        $data->metadescription = $request->metdesc;
        $data->slug = $request->pageslug;
        $data->keyword = $request->keyword;
        $data->category = $request->categ;

        // ✅ FIX DATE FORMAT (important)
        if ($request->pbda) {
            try {
                $data->publishdate = \Carbon\Carbon::createFromFormat('d/m/Y', $request->pbda)
                                                    ->format('Y-m-d');
            } catch (\Exception $e) {
                $data->publishdate = now();
            }
        }

        // ✅ IMAGE UPLOAD
        if ($request->hasFile('imgf')) {
            $image = $request->file('imgf');
            $name1 = $image->getClientOriginalName();
            $names1 = pathinfo($name1, PATHINFO_FILENAME);
            $payslip1 = $names1 . time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('/images/blog'), $payslip1);
            $data->imgfold = $payslip1;
        }

        // ✅ AUTHOR
        $data->blog_author = $request->autor ?? Auth::user()->name ?? 'Admin';

        // ✅ SAVE
        if ($data->save()) {
            session()->flash('success', 'Blog Added Successfully!');
            return redirect()->to(url('blogadd'));
        } else {
            session()->flash('error', 'Failed to save blog data!');
            return redirect()->to(url('blogadd'))->withInput();
        }

    } catch (\Exception $e) {
        \Log::error('Blog creation failed: ' . $e->getMessage());
        session()->flash('error', 'Failed to add blog: ' . $e->getMessage());
        return redirect()->to(url('blogadd'))->withInput();
    }
}

    public function blog_info($id)
    {
        $data = Blog::where('id', $id)->first();
        return view('admin.blogedit',compact('data'));
    }


    public function blogaddupdb(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'imgf' => 'mimes:jpeg,webp,png,jpg,gif'
        
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()->with('success', 'Image Not Support!');;
        }
        $data = Blog::find($request->id);
        $data->blog_title=$request->title;
        $data->blog_content=$request->mesg;
        
        $data->category=$request->categ;
        $data->keyword=$request->keyword;
        
        $data->metatitle=$request->mettitle;
        $data->metadescription=$request->metdesc;
        $data->slug=$request->pageslug;

        if($request->imgf){
        $name1 = $request->imgf->getClientOriginalName();
        $names1=pathinfo($name1, PATHINFO_FILENAME);
        $payslip1 = $names1.time().'.'.$request->imgf->getClientOriginalExtension();
        $request->imgf->move(public_path('/images/blog'), $payslip1);


        $data->imgfold=$payslip1;
        }
        $data->blog_author=$request->autor;
        $data->publishdate=$request->pbda;
        $data->update();

        return redirect()->back()->with('success', 'Blog Updated Successfully!');
    }

    public function delete_blog($id)
    {
        $data = Blog::find($id);
        $data->delete();
        return redirect()->back()->with('success', 'Blog Deleted Successfully!');
    }
    
    public function blogimgadd()
    {
        $data = Blogimg::all();
        return view('admin.blogimgnew', compact('data'));
    }

    public function blogimgadddb(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'imgf' => 'required|mimes:jpeg,png,webp,jpg,gif'
        
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()->with('success', 'Image Not Support!');;
        }
        $data = new Blogimg();
        $name1 = $request->imgf->getClientOriginalName();
        $names1=pathinfo($name1, PATHINFO_FILENAME);
        $payslip1 = $names1.time().'.'.$request->imgf->getClientOriginalExtension();
        $request->imgf->move(public_path('/images/blog'), $payslip1);

        $data->imgname = $request->imgname;
        $data->blogimg=$payslip1;
        $data->save();

        return redirect()->back()->with('success', 'Blog Image Added Successfully!');
    }
    public function delete_blogimg($id)
    {
        $data = Blogimg::find($id);
        $data->delete();
        return redirect()->back()->with('dsuccess', 'Blog Image Deleted Successfully!');
    }

    public function notfound() 
    { 
        return view('errors.404'); 
    }

    public function passwordchange()
    {
        return view('admin.passwordc');
    }

    public function passchang(Request $request)
    {
        $this->validate($request, [
            'passw' => 'min:6',
            'confirpass' => 'required_with:passw|same:passw|min:6'
        ]);

        $data = User::find(Auth::user()->id);
        $data->password=Hash::make($request->passw);
        $data->update();
        return redirect()->back()->with('success', 'Password Changed Successfully!');
    }



    public function index()
    {
        $datalat = Blog::orderBy('id', 'DESC')->limit(8)->get();
        $meta = Metpage::where('pagename', 'home')->first();
        return view('index', compact('datalat', 'meta'));
    }

    public function blog()
    {
        $datas = Blog::orderBy('id', 'DESC')->get();
        $cate = Blog::groupBy('category')
    ->distinct('category')
    ->select('category')->get();
        $datalat = Blog::orderBy('id', 'DESC')->limit(4)->get();
        $meta = Metpage::where('pagename', 'blog')->first();
        return view('blog', compact('datas', 'datalat','cate', 'meta'));
    }
    
    public function blogcateg($category)
    {
        $cat = str_replace('-', ' ', $category);
        $datas = Blog::where('category', $cat)->get();
        if(count($datas) > 0)
        {
        $cate = Blog::groupBy('category')
    ->distinct('category')
    ->select('category')->get();
        $datalat = Blog::orderBy('id', 'DESC')->limit(4)->get();
        $meta = Metpage::where('pagename', $cat)->first();
        return view('blog', compact('datas', 'datalat','cate', 'meta'));
        }
        else{
            return view('errors.404');
        }
    }

    public function sblogdetails($slug)
    {
        $data = Blog::where('slug', $slug)->first();
        $datas = Blog::orderBy('id', 'DESC')->limit(3)->get();
        $datasl = Blog::orderBy('id', 'DESC')->limit(6)->get();
        if($data != null){
        return view('blogdetails', compact('data', 'datas', 'datasl'));
        }
        else{
            return view('errors.404'); 
        }
    }

public function secategorypage( Request $request)
    {
        $catename = $request->catename;
        $data = Blog::where('blog_title',  str_replace('-', ' ', $catename))->first();
        $datas = Blog::orderBy('id', 'DESC')->limit(3)->get();
        $datasl = Blog::orderBy('id', 'DESC')->limit(6)->get();
        return view('blogdetails', compact('data', 'datas', 'datasl'));

    }

    public function bookform(Request $request)
    {
    //     $contact_datas =[];
    //     $contact_datas['name']=$request->FName;
    //     $contact_datas['cname']=$request->CName;
    //     $contact_datas['phone']=$request->phone;
    //     $contact_datas['email']=$request->email;
    //     $contact_datas['serv']=$request->pmls;
    //     $contact_datas['msg']=$request->msg;
        
        

    //   Mail::to('info@digital-arabia.com')->cc(['midhun@digitalarabia.ae', 'shahid@digital-arabia.com'])->send(new contactmi($contact_datas));
                
    //             return redirect('thankyou');
            
             $to = "shahid@digital-arabia.com";
    $subject = "Inquiry From Digital Arabia";
    $name = $request->FName;
    $cname = $request->CName;
    $email = $request->email;
    $phone = $request->phone;
    $serv = $request->pmls;
    $msg = $request->msg;
    $message="Name:".$name. "\r\n" . 
    "Company Name:".$cname. "\r\n" .
    "Email:".$email. "\r\n" .
    "Phone:".$phone. "\r\n" .
    "Service:".$serv. "\r\n" .
    "Message:".$msg. "\r\n" ;
    
    $headers = "From: noreply@digitalarabia.ae". "\r\n" .
"CC: midhun@digitalarabia.ae"; 
if(mail($to,$subject,$message,$headers))
    {

        return redirect('thankyou');
    }
    else{

                return redirect()->back()->with('msgsend', 'Your Message Not Send');
    }
    }
    
    
     public function planform(Request $request)
    {
   
            
             $to = "shahid@digital-arabia.com";
    $subject = "Plan Request From Digital Arabia";
    $name = $request->name;
    $cname = $request->coname;
    $email = $request->email;
    $phone = $request->phone;
    $serv = $request->pmls;
    $msg = $request->msg;
    $message="Name:".$name. "\r\n" . 
    "Company Name:".$cname. "\r\n" .
    "Email:".$email. "\r\n" .
    "Phone:".$phone. "\r\n" .
    "Plan:".$serv. "\r\n" .
    "Message:".$msg. "\r\n" ;
    
    $headers = "From: noreply@digitalarabia.ae". "\r\n" .
"CC: midhun@digitalarabia.ae"; 
if(mail($to,$subject,$message,$headers))
    {

        return redirect('thankyou');
    }
    else{

                return redirect()->back()->with('msgsend', 'Your Message Not Send');
    }
    }

    public function metlist(Request $request)
    {
        $data = Metpage::all();
        return view('admin.metlist', compact('data'));
    }




    public function newmetlist()
    {
        return view('admin.newmetlist');
    }

    public function newmetlistadddb(Request $request)
    {
        $data = new Metpage();
        $data->pagename = $request->pagename;
        $data->pagetitle=$request->title;

        // $data->metaname=$request->metname;
        $data->metadescription=$request->metdesc;
        $data->keyword=$request->keyword;
        $data->save();

        return redirect()->back()->with('success', 'Page Added Successfully!');
    }

    public function newmetlist_info($id)
    {
        $data = Metpage::where('id', $id)->first();
        return view('admin.newmetedit',compact('data'));
    }


    public function newmetlistupdb(Request $request)
    {
        $data = Metpage::find($request->id);
        $data->pagename = $request->pagename;
        $data->pagetitle=$request->title;
        // $data->metaname=$request->metname;
        $data->metadescription=$request->mesg;
        $data->keyword=$request->keyword;
        $data->update();

        return redirect()->back()->with('success', 'Page Updated Successfully!');
    }

    public function delete_metpage($id)
    {
        $data = Metpage::find($id);
        $data->delete();
        return redirect()->back()->with('success', 'Page Deleted Successfully!');
    }

    public function hedrfotr()
    {
        $data = Headerfooter::where('id', 1)->first();
        return view('admin.hadefoter',compact('data'));
    }

    public function headerupddb(Request $request)
    {
        $data = Headerfooter::find($request->id);
        $data->header = $request->header;
        $data->foter = $request->foter;
        $data->update();
        return redirect()->back()->with('success', 'Script Updated Successfully!');
    }
    
    // pages
    
     public function aboutus()
    {
        $meta = Metpage::where('pagename', 'About Us')->first();
        return view('about', compact('meta'));
    }
    public function websitedesigncompany()
    {
        $meta = Metpage::where('pagename', 'Web Development')->first();
        return view('web-development', compact('meta'));
    }
    public function automotive()
    {
        $meta = Metpage::where('pagename', 'automotive')->first();
        return view('automotive', compact('meta'));
    }
    public function b2bmarketing()
    {
        $meta = Metpage::where('pagename', 'b2b')->first();
        return view('b2b-marketing', compact('meta'));
    }
    public function career()
    {
        $meta = Metpage::where('pagename', 'career')->first();
        return view('career', compact('meta'));
    }
    public function contacts()
    {
        $meta = Metpage::where('pagename', 'contacts')->first();
        return view('contact', compact('meta'));
    }
    public function customweb()
    {
        $meta = Metpage::where('pagename', 'custom web')->first();
        return view('custom-webdevelopment', compact('meta'));
    }
    public function socialmedia()
    {
        $meta = Metpage::where('pagename', 'smm')->first();
        return view('digital-marketing', compact('meta'));
    }
    public function displayadvertisingcompany()
    {
        $meta = Metpage::where('pagename', 'display advertising')->first();
        return view('display-advertising-company', compact('meta'));
    }
    public function ecommercewebsitedevelopment()
    {
        $meta = Metpage::where('pagename', 'ecommerce development')->first();
        return view('ecommerce-development', compact('meta'));
    }
    public function ecommerceseo()
    {
        $meta = Metpage::where('pagename', 'ecommerce seo')->first();
        return view('ecommerce-seo', compact('meta'));
    }
    public function ecommerce()
    {
        $meta = Metpage::where('pagename', 'ecommerce')->first();
        return view('ecommerce', compact('meta'));
    }
   public function education()
    {
        $meta = Metpage::where('pagename', 'education')->first();
        return view('education', compact('meta'));
    }
  
    public function emailmarketing()
    {
        $meta = Metpage::where('pagename', 'email')->first();
        return view('email-marketing', compact('meta'));
    }
    public function facebookmarketing()
    {
        $meta = Metpage::where('pagename', 'facebook')->first();
        return view('facebook-marketing', compact('meta'));
    }
    public function franchiseseo()
    {
        $meta = Metpage::where('pagename', 'franchise')->first();
        return view('franchise-seo', compact('meta'));
    }
    public function healthcare()
    {
        $meta = Metpage::where('pagename', 'healthcare')->first();
        return view('healthcare', compact('meta'));
    }
    public function industries()
    {
        $meta = Metpage::where('pagename', 'industries')->first();
        return view('industries', compact('meta'));
    }
    public function influncermarketing()
    {
        $meta = Metpage::where('pagename', 'influencer')->first();
        return view('influencer-marketing', compact('meta'));
    }
    public function instagrammarketing()
    {
        $meta = Metpage::where('pagename', 'Instagram')->first();
        return view('instagram-marketing', compact('meta'));
    }
    public function linkbuilding()
    {
        $meta = Metpage::where('pagename', 'Link Building')->first();
        return view('link-building', compact('meta'));
    }
    public function linkedinmarketing()
    {
        $meta = Metpage::where('pagename', 'LinkedIn')->first();
        return view('linkedin-marketing', compact('meta'));
    }
    public function localseo()
    {
        $meta = Metpage::where('pagename', 'Local SEO')->first();
        return view('local-seo', compact('meta'));
    }
    public function logodesign()
    {
        $meta = Metpage::where('pagename', 'Logo Design')->first();
        return view('logo-design', compact('meta'));
    }
    public function manufacturings()
    {
        $meta = Metpage::where('pagename', 'Manufacturing')->first();
        return view('manufacturing', compact('meta'));
    }
    public function mobileappdevelopment()
    {
        $meta = Metpage::where('pagename', 'Mobile App')->first();
        return view('mobile-development', compact('meta'));
    }
    public function payperclick()
    {
        $meta = Metpage::where('pagename', 'Pay Per')->first();
        return view('pay-per-click-advertising', compact('meta'));
    }
    public function phpwebdevelopment()
    {
        $meta = Metpage::where('pagename', 'PHP web')->first();
        return view('php-development', compact('meta'));
    }
    public function seopackagesdubai()
    {
        $meta = Metpage::where('pagename', 'SEO Packages')->first();
        return view('plans', compact('meta'));
    }
    public function ourportfolio()
    {
        $meta = Metpage::where('pagename', 'Portfolio')->first();
        return view('portfolio', compact('meta'));
    }
    public function privacypolicy()
    {
        $meta = Metpage::where('pagename', 'Privacy Policy')->first();
        return view('privacy-policy', compact('meta'));
    }
    public function realestate()
    {
        $meta = Metpage::where('pagename', 'Real Estate')->first();
        return view('realestate', compact('meta'));
    }
    public function remarketingretargetingads()
    {
        $meta = Metpage::where('pagename', 'Remarketing')->first();
        return view('remarketing-and-retargeting-ads', compact('meta'));
    }
    public function requeststrategy()
    {
        $meta = Metpage::where('pagename', 'Request')->first();
        return view('request', compact('meta'));
    }
    public function retailbrands()
    {
        $meta = Metpage::where('pagename', 'Retail')->first();
        return view('retail-brands', compact('meta'));
    }
    public function searchadvertisingcompany()
    {
        $meta = Metpage::where('pagename', 'Search Advertising')->first();
        return view('search-advertising-company', compact('meta'));
    }
    public function searchenginemarketing()
    {
        $meta = Metpage::where('pagename', 'sem')->first();
        return view('sem', compact('meta'));
    }
    public function seocompanydubai()
    {
        $datalat = Blog::where('category', 'Search Engine Optimization')->orderBy('id', 'DESC')->limit(8)->get();
        $meta = Metpage::where('pagename', 'seo')->first();
        return view('seo', compact('meta','datalat'));
    }
    public function shopifywebdesign()
    {
        $meta = Metpage::where('pagename', 'Shopify')->first();
        return view('shopify', compact('meta'));
    }
    public function smsmarketing()
    {
        $meta = Metpage::where('pagename', 'sms')->first();
        return view('sms-marketing', compact('meta'));
    }
    public function snapchatmarketing()
    {
        $meta = Metpage::where('pagename', 'Snapchat')->first();
        return view('snapchat-marketing', compact('meta'));
    }
    public function technicalseo()
    {
        $meta = Metpage::where('pagename', 'Technical SEO')->first();
        return view('technical-seo', compact('meta'));
    }
    public function tiktokmarketing()
    {
        $meta = Metpage::where('pagename', 'Tiktok')->first();
        return view('tiktok-marketing', compact('meta'));
    }
    public function tipstricks()
    {
        $meta = Metpage::where('pagename', 'Tips')->first();
        return view('tips', compact('meta'));
    }
    public function twittermarketing()
    {
        $meta = Metpage::where('pagename', 'Twitter')->first();
        return view('twitter-marketing', compact('meta'));
    }
    public function webdevelopmentagency()
    {
        $meta = Metpage::where('pagename', 'Twitter')->first();
        return view('twitter-marketing', compact('meta'));
    }
    public function webmaintenancecompany()
    {
        $meta = Metpage::where('pagename', 'Web Maintenance')->first();
        return view('website-maintenance', compact('meta'));
    }
    public function websiteredesigncompany()
    {
        $meta = Metpage::where('pagename', 'Website Redesign')->first();
        return view('website-redesign', compact('meta'));
    }
    public function wordpressdevelopment()
    {
        $meta = Metpage::where('pagename', 'Wordpress')->first();
        return view('wordpress-development', compact('meta'));
    }
    public function youtubemarketing()
    {
        $meta = Metpage::where('pagename', 'Youtube')->first();
        return view('youtube-marketing', compact('meta'));
    }
    public function leadgenerationcompany()
    {
        $meta = Metpage::where('pagename', 'Lead Generation')->first();
        return view('lead-generation', compact('meta'));
    }
    
    
    public function jobfom(Request $request)
    {
         $name1 = $request->file('fle')->getClientOriginalName();
        
        $names1=pathinfo($name1, PATHINFO_FILENAME);
        $payslip1 = $names1.time().'.'.$request->fle->getClientOriginalExtension();
        $request->fle->move(public_path('/images/resume'), $payslip1);
            
 $filenameee =  $_FILES['fle']['name'];
    $fileName = $_FILES['fle']['tmp_name']; 
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $cname = $_POST['jr'];
    $serv = $_POST['yoe'];
    $msg = $_POST['qualification'];
    
    

    
    $message ="Name = ". $name . "\r\n Email = " . $email . "\r\n Phone = " . $phone . "\r\n Qualification = " . $msg ."\r\n Job Role = " . $cname . "\r\n Experience =" . $serv  ;
    
    $subject ="Job Request From Digital Arabia";
    $fromname ="Job Digital Araabia";
    $fromemail = 'noreply@digitalarabia.ae';  //if u dont have an email create one on your cpanel
    $mailto = 'thejass@digitalarabia.ae';  //the email which u want to recv this email
    $content = file_get_contents('https://www.digitalarabia.ae/public/images/resume/'.$payslip1);
    $content = chunk_split(base64_encode($content));
    // a random hash will be necessary to send mixed content
    $separator = md5(time());
    // carriage return type (RFC)
    $eol = "\r\n";
    // main header (multipart mandatory)
    $headers = "From: ".$fromname." <".$fromemail.">" . $eol;
    $headers .= "MIME-Version: 1.0" . $eol;
    $headers .= "Content-Type: multipart/mixed; boundary=\"" . $separator . "\"" . $eol;
    $headers .= "Content-Transfer-Encoding: 7bit" . $eol;
    $headers .= "This is a MIME encoded message." . $eol;
    // message
    $body = "--" . $separator . $eol;
    $body .= "Content-Type: text/plain; charset=\"iso-8859-1\"" . $eol;
    $body .= "Content-Transfer-Encoding: 8bit" . $eol;
    $body .= $message . $eol;
    // attachment
    $body .= "--" . $separator . $eol;
    $body .= "Content-Type: application/octet-stream; name=\"" . $filenameee . "\"" . $eol;
    $body .= "Content-Transfer-Encoding: base64" . $eol;
    $body .= "Content-Disposition: attachment" . $eol;
    $body .= $content . $eol;
    $body .= "--" . $separator . "--";
    
    
    
  


if(mail($mailto,$subject,$body,$headers))
    {

        return redirect('thankyou');
    }
    else{

                return redirect()->back()->with('msgsend', 'Your Message Not Send');
    }
    }
}
