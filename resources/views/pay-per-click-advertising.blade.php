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
  <section class="inner-header paypbaner style-5">
  <div class="container">
      <div class="content">
          
        <h1> Pay Per Click Advertising </h1>
          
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

                            <h3 class="text-capitalize text-center mb-20"> Grow Your Revenue With Digital Arabia PPC Advertising</h3>
                            <h4 class="text-capitalize text-center mb-10"> Why PPC advertising is essential? </h4>
                            <p class="mb-20">
                                A report shows that 79% of marketers find paid search marketing beneficial to their business. Consequently, approximately 62 % of industry players said they would continue to increase their PPC ads budget in the coming years to draw new customers looking for their services.
                            </p>

                            <p class="mb-20">
                                According to Social Media Today, more than 7 million advertisers spent a total of $10.01 billion for Pay Per Click ads in 2017 alone. Evidently, pay per click has become one of the most widely used marketing frameworks for generating higher ROI. 
                            </p>
                       </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- new --}}
        <div class="container-fluid bgwa">
          <div class="container">
            <div class="row mt-2 mb-2">
            <div class="col-lg-12 mt-4">
              <h3 class="text-capitalize text-center mb-20">Our PPC Advertising Services</h3>
              <div class="row d-flex justify-content-center">
                <div class="col-lg-4 my-3 px-4">
                  <div class="row xsh">
                    <div class="col-lg-12  text-center">
                      <img src="{{asset('img/sicon/ppc1.webp')}}" class="img-fluid" alt="Advertising">
                      <h4 class=" text-center">Search Ads</h4>
                      <p class="px-lg-2 px-0">Pay Per Click advertisements are appropriate for fast sales cycles. Our pay per click agency advises search advertising to companies looking to generate leads from new clients.</p>  
                    </div>  
                  </div>    
                </div>

                <div class="col-lg-4 my-3 px-4 ">
                  <div class="row xsh">
                    <div class="col-lg-12  text-center">
                      <img src="{{asset('img/sicon/ppc2.webp')}}" class="img-fluid" alt="Display">
                      <h4 class="text-center">Display Ads</h4>
                      <p class="px-lg-2 px-0">To capture and encourage online consumers to act, display advertising makes the most of their attention when seeing photographs and texts. Companies with long sales cycles should consider display advertising.
                      </p>  
                    </div>  
                  </div>    
                </div>

                <div class="col-lg-4 my-3 px-4 ">
                  <div class="row xsh">
                    <div class="col-lg-12  text-center">
                      <img src="{{asset('img/sicon/ppc3.webp')}}" class="img-fluid" alt="Social">
                      <h4 class="text-center">Social Ads</h4>
                      <p class="px-lg-2 px-0">Social adverts Social media sites like Facebook, LinkedIn, and Twitter feature social adverts. Social media advertising is appropriate for firms with a large social media following and a niche audience.
                      </p>
                    </div>  
                  </div>    
                </div>

                <div class="col-lg-4 my-3 px-4 ">
                  <div class="row xsh">
                    <div class="col-lg-12  text-center">
                      <img src="{{asset('img/sicon/ppc4.webp')}}" class="img-fluid" alt="Google">
                      <h4 class="text-center">Google Shopping Ads</h4>
                      <p class="px-lg-2 px-0">Google Shopping advertisements are appropriate for websites with a lot of products. For E-Commerce companies looking to connect with clients who have a clear intention to buy, our PPC agency suggests Google Shopping.
                      </p>
                    </div>  
                  </div>    
                </div>

                <div class="col-lg-4 my-3 px-4 ">
                  <div class="row xsh">
                    <div class="col-lg-12  text-center">
                      <img src="{{asset('img/sicon/ppc5.webp')}}" alt="Ads">
                      <h4 class="text-center">In-Stream Ads</h4>
                      <p class="px-lg-2 px-0">In-stream ads are also called YouTube ads. YouTube ads give your brand a distinctive and memorable presentation. Facebook recently introduced in-stream adverts, which let businesses run commercials.
                      </p>
                    </div>  
                  </div>    
                </div>
                
                <div class="col-lg-4 my-3 px-4 ">
                  <div class="row xsh">
                    <div class="col-lg-12  text-center">
                      <img src="{{asset('img/sicon/ppc6.webp')}}" alt="Promotions">
                      <h4 class="text-center">Gmail Sponsored Promotions (GSP)</h4>
                      <p class="px-lg-2 px-0">Direct response leads can be generated efficiently using Gmail sponsored campaigns. With GSP, you may directly contact prospective lead’s email inboxes. Your GSP is configured by our PPC firm to maximise targeting potential and produce high-quality clicks.
                      </p>
                    </div>  
                  </div>    
                </div>
                <div class="col-lg-4 my-3 px-4 ">
                  <div class="row xsh">
                    <div class="col-lg-12  text-center">
                      <img src="{{asset('img/sicon/ppc7.webp')}}" alt="Services">
                      <h4 class="text-center">Local Services Ads</h4>
                      <p class="px-lg-2 px-0">Pay per lead advertising is used for local service adverts. In order to increase the visibility of local service providers among their target markets, our PPC company works with them in partnership.
                      </p>
                    </div>  
                  </div>    
                </div>

              </div>
            </div>
            </div>
          </div>
      </div>

      <div class="container-fluid py-3 bg-dark">
        <div class="container">
            <div class="row gx-5">
                <div class="col-lg-12">
                    <div class="main-info">

                        
                       

                        <h3 class="text-capitalize text-white text-center mt-2 mb-2"> Why Pay Per Click Marketing Works For Your Business?</h3>
                        <div class="row">
                          <div class="col-lg-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/pp1.webp')}}" class="siconsiz" alt="Barrier"> <br> <h4 class="text-dark">Low Barrier To Entry</h4><p>A step-by-step tutorial for creating ads is provided by paid search marketing for beginners and marketers. With aid from our reputable PPC advertising agency, you can launch your campaign quickly.</p></div></div>
                          <div class="col-lg-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/pp2.webp')}}" class="siconsiz" alt="Improved"> <br> <h4>Improved Brand Visibility</h4><p>PPC advertising captures the awareness phase of your marketing funnel and gets more traffic and high-converting customers to notice your brand.</p></div></div>
                          <div class="col-lg-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/pp3.webp')}}" class="siconsiz" alt="Results"> <br> <h4>Fast Results</h4><p>One of the biggest advantages of pay per click advertising services is you can get immediate results upon campaign launch. To get more favourable results, you need to acquire valuable data and continuously improve your campaign’s overall performance.</p></div></div>
                          <div class="col-lg-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/pp4.webp')}}" class="siconsiz" alt="Immediate"> <br> <h4>Immediate And Consistent Traffic</h4><p>PPC management works effectively with SEO in enhancing brand exposure and driving targeted traffic to your website. PPC is the fastest method to run paid search campaigns and get clicks and immediate traffic from interested customers.</p></div></div>
                         
                          
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
        {{-- endnew --}}
            
                  
    <div class="container-fluid bgwa">
      <div class="container">
        <div class="row mt-2 mb-2">

           
            
          
          
        </div>
      </div>
    </div>
      <div class="container">
        <div class="content">
            <div class="row gx-5">
                <div class="col-lg-12">
                    <div class="main-info">
                      <div class="dibgr text-center mb-4 mt-4">
            <h3 class="text-capitalize mb-20">Partner with us </h3>
            <p class="mb-20">
                Are you ready to harness the incredible potential of Pay-Per-Click (PPC) advertising to propel your brand to the forefront of your industry? Look no further than Digital Arabia, your trusted partner. We don't just deliver clicks; we deliver clicks that convert, making your investment count. Reach out to us today, and let Digital Arabia be the driving force behind your digital triumph. Your success story begins with us!
                @include('layouts.contatus')
            </p>
                      </div>

                            <h3 class="text-capitalize mb-20 text-center mt-4">Frequently Asked Question   </h3>
                            <div class="accordion mb-4" id="accordionExample">
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                        Why is PPC advertising important for businesses?
                                    </button>
                                  </h2>
                                  <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        PPC advertising offers several benefits, including immediate visibility on search engines and social media platforms, precise audience targeting, measurable results, and the ability to control budget and ad placements. It's a powerful tool for driving traffic and generating leads.

                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                        Which platforms can I run PPC ads on?
                                    </button>
                                  </h2>
                                  <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        PPC ads can be run on search engines like Google and Bing, as well as on social media platforms such as Facebook, Instagram, Twitter, LinkedIn, and more. The choice of platforms depends on your target audience and campaign goals.

                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                        How do you determine the budget for a PPC campaign?
                                    </button>
                                  </h2>
                                  <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        Budget allocation depends on factors like your industry, competition, campaign goals, and your willingness to invest. Our experts conduct thorough research to recommend a budget that maximizes your ROI while staying within your means.

                                    </div>
                                  </div>
                                </div>

                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingfor">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefor" aria-expanded="false" aria-controls="collapsefor">
                                        How do you ensure my ads are shown to the right audience?
                                    </button>
                                  </h2>
                                  <div id="collapsefor" class="accordion-collapse collapse" aria-labelledby="headingfor" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        Audience targeting is a crucial aspect of PPC advertising. We use various targeting options such as keywords, demographics, location, interests, and behaviour to ensure your ads reach the most relevant audience for your business.

                                    </div>
                                  </div>
                                </div>

                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingfive">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefive" aria-expanded="false" aria-controls="collapsefive">
                                        Can I adjust my PPC campaign during its duration?

                                    </button>
                                  </h2>
                                  <div id="collapsefive" class="accordion-collapse collapse" aria-labelledby="headingfive" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        Yes, PPC campaigns are highly flexible. We continuously monitor campaign performance and make necessary adjustments based on data. This ensures that your campaigns are optimized for better results.

                                    </div>
                                  </div>
                                </div>


                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingsix">
                                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsesix" aria-expanded="false" aria-controls="collapsesix">
                                        Can I set a daily budget for my PPC campaign?

                                      </button>
                                    </h2>
                                    <div id="collapsesix" class="accordion-collapse collapse" aria-labelledby="headingsix" data-bs-parent="#accordionExample">
                                      <div class="accordion-body">
                                        Yes, you can set a daily budget for your PPC campaign to ensure that your spending remains within your specified limits. This budget can be adjusted over time based on campaign performance and your goals.


                                      </div>
                                    </div>
                                  </div>

                                  <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingsvn">
                                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsesvn" aria-expanded="false" aria-controls="collapsesvn">
                                        What happens if my ads are not generating clicks?
                                      </button>
                                    </h2>
                                    <div id="collapsesvn" class="accordion-collapse collapse" aria-labelledby="headingsvn" data-bs-parent="#accordionExample">
                                      <div class="accordion-body">
                                        If your ads are not generating clicks, it could be due to various factors such as ad relevance, targeting, or competition. Our team continuously monitors campaign performance and makes adjustments to improve ad visibility and engagement.
                                      </div>
                                    </div>
                                  </div>





                            </div>


                            {{-- <div class="dibgr text-center">
                                <h2 class="text-capitalize text-dark mb-20"> Take Your Business To The Next Level With Pay Per Click Services
                                </h2>
                                <p class="mb-10 text-center">
                                    Reach out to Digital Arabia and Schedule a Call To Get Started Today.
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




</main>
<!--End-Contents-->

@endsection

