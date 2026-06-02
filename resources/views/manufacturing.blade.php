@extends('layouts.apps')
@section('metadetails')
<title>{{$meta->pagetitle}}</title>
<meta name="description" content="{{ strip_tags($meta->metadescription)}}" />
<meta name="keywords" content="{{$meta->keyword}}" />

<!-- Facebook Meta Tags -->
<meta property="og:url" content="<?php echo url()->current(); ?>">
<meta property="og:type" content="website">
<meta property="og:title" content="{{$meta->pagetitle}}">
<meta property="og:description" content="{{ strip_tags($meta->metadescription)}}">


<!-- Twitter Meta Tags -->
<meta name="twitter:card" content="summary_large_image">
<meta property="twitter:domain" content="digitalarabia.ae">
<meta property="twitter:url" content="<?php echo url()->current(); ?>">
<meta name="twitter:title" content="{{$meta->pagetitle}}">
<meta name="twitter:description" content="{{ strip_tags($meta->metadescription)}}">

@endsection
@section('content')

   <!-- ====== start inner-header style-5 ====== -->
<section class="inner-header indadbaner5 style-5">
    <div class="container">
        <div class="content">
            
            <h1> Digital Marketing for <br>Manufacturing Industry Digital Arabia </h1>
            
        </div>
    </div>
  </section>
<!-- ====== end inner-header style-5 ====== -->

<!--Contents-->
<main class="services-details-page style-5">

    <!-- ====== start careers-features ====== -->
    <section class="ser-details pt-4 overflow-hidden">
        <div class="container">
            <div class="content">
                <div class="row gx-5">
                    <div class="col-lg-12">
                        <div class="main-info">

                            <p class="mb-40">
                              Traditional marketing ways to sell things are being swapped for the new world of Digital marketing. Digital Arabia is here to be your trusted partner in using online tricks to change how factories work.
                             
                            </p>


                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- new --}}
        <div class="container-fluid py-3 bg-dark">
            <div class="container">
                <div class="row gx-5">
                    <div class="col-lg-12">
                        <div class="main-info">
    
                            
                           
    
                            <h3 class="text-capitalize text-white text-center mt-2 mb-2"> Digital Services For Manufacturing</h3>
                            <div class="row">
                              <div class="col-lg-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/ma1.webp')}}" class="siconsiz" alt="Conversion"> <br> <h4 class="my-2 text-dark">Conversion Rate Optimization (CRO)</h4><p>Make your manufacturing website better for users, and get more people asking about your goods and leads. </p></div></div>
                              <div class="col-lg-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/ma2.webp')}}" class="siconsiz" alt="Influencer"> <br> <h4 class="my-2">Influencer Collaborations</h4><p>Team up with big names in the field to showcase your manufacturing expertise, goods, and innovations, making people trust you more. </p></div></div>
                              <div class="col-lg-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/ma3.webp')}}" class="siconsiz" alt="Video"> <br> <h4 class="my-2">Video Marketing</h4><p>Grab your viewers with lively videos that show how you make things, showcase what you sell, and share great stories about your brand. </p></div></div>
                              <div class="col-lg-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/ma4.webp')}}" class="siconsiz" alt="Search"> <br> <h4 class="my-2">Search Engine Optimization (SEO)</h4><p>We make sure your site is easy to find on search engines, so that when potential customers search for what you make, they can find you easily.</p></div></div>
                              <div class="col-lg-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/ma5.webp')}}" class="siconsiz" alt="Local"> <br> <h4 class="my-2">Local SEO</h4><p>Make sure people in your area can find your manufacturing business with SEO that focuses on where you are, bringing people and questions right to your door.</p></div></div>
                              <div class="col-lg-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/ma6.webp')}}" class="siconsiz" alt="Solutions"> <br> <h4 class="my-2">E-Commerce Solutions</h4><p>Grow your manufacturing reach with online selling, letting people buy your goods right off your website.</p></div></div>
                              <div class="col-lg-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/ma7.webp')}}" class="siconsiz" alt="Click"> <br> <h4 class="my-2">Pay-Per-Click (PPC) Advertising</h4><p>We use data to make PPC ads that get your factory noticed by people looking for what you offer.</p></div></div>
                              <div class="col-lg-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/ma8.webp')}}" class="siconsiz" alt="Campaigns"> <br> <h4 class="my-2">Email Campaigns</h4><p>Our tailor-made email campaigns nurture leads, teach folks who might buy, and keep your brand in their heads.</p></div></div>   
                             
                              
                            </div>
    
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- end new --}}
            <div class="container-fluid bgwa">
              <div class="container">
                <div class="row mt-2 mb-2">
                  
                   
                    <div class="col-lg-6 mt-5 msid2">
                    </div>
                    <div class="col-lg-6 mt-5">

                        <h4 class="text-capitalize mb-10">Digital Marketing Trends in Manufacturing Industry</h4>
                        <ul>
                            <li>69% of individuals in the manufacturing industry follow social media for their job solutions
                            </li>
                            <li>75% of web visits for manufacturer's solutions come from search engines
                            </li>
                            <li>70% of manufacturing marketers changed how they talk and target because of the  pandemic, according to a study by the Content Marketing Institute</li>
                        </ul>
                            <h4 class="text-capitalize mb-10">Manufacturing Industry Challenges </h4>
                            <ul>
                                <li>Figuring out how marketing activities on sales in a market where most deals happen offline.</li>
                                <li>Getting to the buyer, not the user In a field where the ones who use the product don't pick what to buy.</li>
                                <li>Staying up-to-date online in a sector that doesn't shift quickly.</li>
                                <li>Keeping buyers for a long time in a world used to quick joy and perks, it's hard to hold onto buyers for years.</li>

                            </ul>
                            <p class="mb-20">
                              Digital Arabia, a top Digital Marketing Agency for Manufacturing Industry, has a digital solution for all your troubles.
                            </p>
                    </div>
                    
                    </div>
                  </div>
                </div>



                <div class="container-fluid bigboex2 px-lg-2 p-3">
                    <div class="container">    
                        <div class="row">
                            <div class="col-lg-12">
                                <h2 class="text-center mb-3">What Can Our Digital Marketing for Manufacturers Do for You?</h2>
                                <p>Our Digital marketing agency helps manufacturers by:</p>
                            </div>
                            
                            <div class="col-lg-6 mb-5">
                                
                                <div class="boxyle"><ul><li class="blim"> Boosting sales with digital marketing for the industrial sector.</li></ul></div>
                                <div class="boxyle"><ul><li class="blim "> Customer communication strategy for customers online for manufacturing companies.</li></ul></div>
                                <div class="boxyle"><ul><li class="blim "> Using Digital marketing to grow the industry.</li></ul></div>
                                <div class="boxyle"><ul><li class="blim "> Doing Digital marketing for both small and big industry firms</li></ul></div>
                                <div class="boxyle"><ul><li class="blim "> Digital marketing needs for the industry.</li></ul></div>
                                <div class="boxyle"><ul><li class="blim "> Digital advertising for manufacturers</li></ul></div>
                               
                            </div>
                            <div class="col-lg-6 mb-5">
                              <img src="{{asset('img/manusi1.webp')}}" class="img-fluid" alt="manufacturers">
                            </div>
                        </div>
                    </div>
                </div>
                @include('layouts.centerform')

                  <div class="container">
                    <div class="content">
                        <div class="row gx-5">
                            <div class="col-lg-12">
                                <div class="main-info">
                          
                            
                            <h4 class="text-capitalize text-center mb-10">Why Choose Digital Arabia for Manufacturing? </h4>
                            <ul>
                                <li>Our expertise lies not only in but in understanding the intricacies of the manufacturing industry</li>
                                <li>We speak your language, comprehend your pain points, and design strategies that address your unique challenges</li>
                                <li>We have a history of making manufacturing businesses do well and we aim to take your brand into what comes next</li>
                            </ul>
                            <div class="dibgr text-center mb-4 mt-4">
                            <h4 class="text-capitalize mb-10"> Get Ready to Elevate Your Manufacturing Brand</h4>
                            <p class="mb-20">
                              It's time for the shift to Digital in manufacturing. Reach out to Digital Arabia to start a big change that brings your brand to the top of the game. We'll handle the web while you keep making great products.
                              @include('layouts.contatus')
                            </p>
                            </div>





                            <h3 class="text-capitalize mt-4 text-center mb-20">Frequently Asked Question</h3>
                            <div class="accordion mb-4" id="accordionExample">
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                      What role does content marketing play in manufacturing digital strategies?
                                    </button>
                                  </h2>
                                  <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      It's vital. It teaches buyers, showcases expertise, and builds trust. Good content makes manufacturing businesses look like leaders and helps with smart choices. 
                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                      How can digital marketing overcome technical jargon and complexities in manufacturing?
                                    </button>
                                  </h2>
                                  <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      Yes, good digital marketing in manufacturing involves translating technical language talk into easy words. They aim at problems, make hard things simple, and offer answers that resonate with decision-makers. 
                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                      How does Digital Arabia tailor digital strategies for the manufacturing sector?
                                    </button>
                                  </h2>
                                  <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      Digital Arabia digs deep into the manufacturing industry's unique challenges. Our team makes plans that fit with making goals and really speak to people.

                                    </div>
                                  </div>
                                </div>

                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingfor">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefor" aria-expanded="false" aria-controls="collapsefor">
                                      How does data analytics contribute to manufacturing digital marketing?
                                    </button>
                                  </h2>
                                  <div id="collapsefor" class="accordion-collapse collapse" aria-labelledby="headingfor" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      Knowing data shows what customers like and how ads are doing. It lets manufacturing businesses decide well, tweak plans with the latest data, and fine-tune their digital efforts for the best outcomes.
                                    </div>
                                  </div>
                                </div>

                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingfive">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefive" aria-expanded="false" aria-controls="collapsefive">
                                      Is social media marketing effective for the manufacturing industry?
                                    </button>
                                  </h2>
                                  <div id="collapsefive" class="accordion-collapse collapse" aria-labelledby="headingfive" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      Yes, social media is good for manufacturing businesses. Places like LinkedIn are good for meeting other industry professionals, sharing smart content, and growing a good circle in manufacturing.
                                    </div>
                                  </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingsix">
                                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsesix" aria-expanded="false" aria-controls="collapsesix">
                                        Can digital marketing help manufacturing businesses adapt to Industry 4.0 trends?</button>
                                    </h2>
                                    <div id="collapsesix" class="accordion-collapse collapse" aria-labelledby="headingsix" data-bs-parent="#accordionExample">
                                      <div class="accordion-body">
                                        Yes, digital marketing can play a vital role in helping manufacturing businesses adapt to Industry 4.0 trends. It allows businesses to showcase their adoption of advanced technologies, such as automation and IoT and positions them as leaders in the evolving landscape.
                                      </div>
                                    </div>
                                  </div>


                            </div>


                            {{-- <div class="dibgr text-center">
                                <h2 class="text-capitalize text-dark mb-20">Excellent Manufacturing Marketing Services
                                </h2>
                                <p class="mb-10 text-center">
                                    Choose Digital Arabia as your trusted partner in digital marketing in Dubai for the manufacturing industry. Contact us today to take your manufacturing business to new heights in the digital landscape.

                                </p>
                                <a href="#" class="btn btn-primary">Call Us</a>
                                <a href="#" class="btn btn-primary">Email Us</a>
                            </div> --}}


                         </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
    <!-- ====== end careers-features ====== -->

 <!-- ====== start testimonials ====== -->



<!-- ====== end testimonials ====== -->


</main>
<!--End-Contents-->

@endsection

