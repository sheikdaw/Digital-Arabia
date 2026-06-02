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
   {{-- <section class="inner-header  style-5">
    <div class="container-fluid">
        <img src="{{asset('img/fbaner.webp')}}" class="img-fluid" alt="facebook">
    </div>
</section> --}}
<section class="inner-header fbbaner style-5">
  <div class="container">
      <div class="content">
          
          <h1> Facebook Marketing </h1>
          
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

                            <p class="mb-20">
                                Are you ready to take your business's digital presence to the next level? Look no further than Digital Arabia, your trusted Facebook Marketing agency in dubai. Facebook can propel your business towards unprecedented growth and success.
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
                    <h3 class="text-capitalize text-center mt-3 mb-10">Maximize Your Ad Spend With Us</h3>
                           
                    <div class="col-lg-12 mt-lg-5 mt-0 mb-5">
                        <div class="row">
                            <div class="col-lg-4">
                                <div class="sdnk">
                                    <img src="{{asset('img/sicon/fb6.webp')}}" class="img-fluid" alt="Traffic">    
                                    <h4 class="text-capitalize text-white mb-10">Drive Immediate Traffic  </h4>
                                    <p class="mb-20">
                                        Do you want to drive more visitors to your website or landing page? That is exactly what a clever Facebook advertisement can achieve. Web traffic can be increased by using Facebook marketing campaigns with compelling ads.
                                    </p>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="sdnk">
                                    <img src="{{asset('img/sicon/fb7.webp')}}" class="img-fluid" alt="Sales">    
                                    <h4 class="text-capitalize text-white mb-10">Influence Leads and Sales</h4>
                                    <p class="mb-20">
                                        Using Facebook ads makes it simpler to create more leads and sales. Your Facebook ads will be converted-optimized with the aid of our Facebook advertising agency.
                                    </p>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="sdnk">
                                    <img src="{{asset('img/sicon/fb8.webp')}}" class="img-fluid" alt="Attribution">    
                                        <h4 class="text-capitalize text-white mb-10">Increase Attribution
                                        </h4>
                                        <p class="mb-20">
                                            The Facebook users who have viewed your page or expressed interest in what you have to offer shouldn't be lost. Utilise Facebook Retargeting Ads to remain in front of clients with strong intent.
                                        </p>
                                </div>
                            </div>
                        </div>
                    </div>
                   

                </div>
            </div>

            
           
          </div>
        </div>

        <div class="container">
            <div class="main-info">
            <h3 class="text-capitalize text-center mb-10 mt-20"> Why Is Facebook Advertising Important? </h3>
                            <p class="mb-20">
                                Facebook advertising is a fantastic approach to expand your customer base and developing your company. It's among the best ways to build your brand online.
                                <br><br>
                                With users spending several hours a week on the platform, the largest social media network counts over 2 billion, active members. It is also among the most economical kind of advertising used today. Using a Facebook ad account, the CPM, or cost per thousand impressions, goes from $5 to $10. This implies that you can literally reach over 1,000 people—1,000 people who are specifically targeted—for less than $10.
                            </p>

            <h3 class="text-capitalize mb-10 text-center mt-20"> How Do We Work?</h3>

            <div class="row justify-content-center">
                <div class="col-lg-4 col-6 p-2"><div class="btn-yel2"><img src="{{asset('img/sicon/fb1.webp')}}" class="siconsiz" alt="Discovery"> <br> Facebook Ad Discovery</div></div>
                <div class="col-lg-4 col-6 p-2"><div class="btn-yel2"><img src="{{asset('img/sicon/fb2.webp')}}" class="siconsiz" alt="Development"> <br> Facebook Ad Development</div></div>
                <div class="col-lg-4 col-6 p-2"><div class="btn-yel2"><img src="{{asset('img/sicon/fb3.webp')}}" class="siconsiz" alt="Optimization"> <br> Facebook Ad Optimization</div></div>
                <div class="col-lg-4 col-6 p-2"><div class="btn-yel2"><img src="{{asset('img/sicon/fb4.webp')}}" class="siconsiz" alt="Monitoring"> <br> Facebook Monitoring</div></div>
                <div class="col-lg-4 col-6 p-2"><div class="btn-yel2"><img src="{{asset('img/sicon/fb5.webp')}}" class="siconsiz" alt="Reporting"> <br> Facebook Reporting</div></div>
              </div>
            </div>
        </div>
        @include('layouts.centerform')
        <div class="container-fluid bigboex2 px-lg-2 p-3">
            <div class="container">    
                <div class="row">
                    <div class="col-lg-12">
                        <h3 class="text-center text-black-100 mb-3">What Makes Our Facebook Ad Agency The Better Choice?</h3>
                    </div>
                    
                    <div class="col-lg-6 mb-5">
                        
                        <div class="boxyle"><ul><li class="blim"> Strategic Expertise</li></ul></div>
                        <div class="boxyle"><ul><li class="blim "> Data-Driven Approach</li></ul></div>
                        <div class="boxyle"><ul><li class="blim "> Customized Solutions</li></ul></div>
                        <div class="boxyle"><ul><li class="blim "> Transparent Reporting</li></ul></div>
                        <div class="boxyle"><ul><li class="blim "> Local Expertise</li></ul></div>
                        <div class="boxyle"><ul><li class="blim "> Proven Track Record</li></ul></div>
                        
                    </div>
                    <div class="col-lg-6 mb-5 ">
                      <img src="{{asset('img/fbsi1.webp')}}" class="img-fluid" alt="Facebook Ad Agency">
                    </div>
                </div>
            </div>
        </div>


        <div class="container-fluid  bgwa">
            <div class="container">
              <div class="row mt-2 mb-2">
                
              <div class="col-lg-12 mt-0">
                <h3 class="text-capitalize text-center mb-5">What Facebook Marketing Services Do We Offer?</h3>
              </div>
              
              
    
              <div class="col-lg-12">
                <div class="row">
                  
                  <div class="col-lg-12 mb-3">
                    <div class="rndboxa">
                      <h4>Extensive Research</h4>
                      <p>To get a head start, we look at industry trends, analyse competitors on social media, and look at previous campaigns.
                      </p>
                    </div>
                  </div>
    
                  
                 
                  <div class="col-lg-12 mb-3">
                    <div class="rndboxa">
                      <h4>Results-Driven Facebook Ad Development
                      </h4>
                      <p>Our team creates compelling and Facebook ads that are designed to increase conversions using the data we've gathered. To engage your target audience, we use top-notch graphics and idea illustrations.
                      </p>
                    </div>
                  </div>
                  
                  <div class="col-lg-12 mb-3">
                    <div class="rndboxa">
                      <h4>Facebook Optimization
                      </h4>
                      <p>We track the development and make adjustments after your ads are live. We make sure your ads get clicks by fine-tuning your campaign objectives and optimising your ad schedule.
                      </p>
                    </div>
                  </div>
    
                  
                 
                  <div class="col-lg-12 mb-3">
                    <div class="rndboxa">
                      <h4>Facebook Management And Analysis</h4>
                <p>In order to reduce mistakes, establish important correlations for upcoming social media efforts, and maintain the course, our team continuously implements new methods and keeps up with insights.
                </p>
                    </div>
                  </div>
                  
                  <div class="col-lg-12 mb-3">
                    <div class="rndboxa">
                      <h4>Comprehensive Reporting</h4>
                <p>We not only guarantee excellent outcomes but also carry them out. You receive thorough and timely progress reports so you can see exactly how your company is gaining from them.</p>
    
                    </div>
                  </div>
                  
    
                </div>
              </div>
              
              </div>
            </div>
          </div>

          <div class="container-fluid pt-5 pb-5 bg-dark">
            <div class="container">
              <div class="row">
                <div class="col-lg-12 text-white">
                    <h3 class="text-capitalize text-white text-center mb-20"> Why You Need To Invest In Facebook Advertising? </h3>
                </div>
                <div class="col-lg-6 text-white">
                  <div class="gtbs"><span><i class="fas fa-check-circle"></i></span> Get quick results at low prices</div>
                  <div class="gtbs"><span><i class="fas fa-check-circle"></i></span> Reach interested buyers with hyper-targeted ads</div>
                  <div class="gtbs"><span><i class="fas fa-check-circle"></i></span> Benefit from the largest targetable social media market</div>
                  <div class="gtbs"><span><i class="fas fa-check-circle"></i></span> Redirect social media customers to your website for better sales</div>
                  <div class="gtbs"><span><i class="fas fa-check-circle"></i></span> Your customers spend a substantial amount of time on Facebook every day</div>
                 
                </div>
                <div class="col-lg-6">
                  <img src="{{asset('img/fbsi2.webp')}}" class="img-fluid" alt="Facebook Advertising">
                </div>
              </div>
            </div>
          </div>
         {{-- end new --}}
          
            
                  <div class="container">
                    <div class="content">
                        <div class="row gx-5">
                            <div class="col-lg-12">
                                <div class="main-info">
                           
                                  <div class="dibgr text-center mb-4 mt-4">
                                    <h3 class="text-capitalize ">Partner With Us </h3>
                                      <p class="mb-10">
                                        Whether you're looking to revamp your website, enhance your social media strategy, optimize your search engine rankings, or explore new avenues for growth, Digital Arabia the best Facebook Marketing agency in dubai, we're here to partner with you every step of the way. Contact us today, and let's create a partnership that propels your business towards digital excellence. Your success is our priority, and we're excited to be a part of your journey.
                                        @include('layouts.contatus')
                                      </p>
                                  </div>

                            <h3 class="text-capitalize text-center mt-4 mb-20">Frequently Asked Question</h3>
                            <div class="accordion mb-4" id="accordionExample">
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                        What sets Digital Arabia's Facebook marketing apart from others?
                                    </button>
                                  </h2>
                                  <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        Our approach is rooted in data-driven decision-making, local expertise, creative innovation, and transparent reporting. We craft strategies that align with your business's unique needs and Dubai's market trends for optimal outcomes.
                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                        How does Digital Arabia target the right audience for my Facebook campaigns?

                                    </button>
                                  </h2>
                                  <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        We leverage Facebook's advanced targeting options, including demographics, interests, behaviours, and location, to ensure your ads reach the most relevant audience that's likely to engage and convert.
                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                        How does Digital Arabia ensure that my Facebook ads are performing well?
                                    </button>
                                  </h2>
                                  <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        We continuously monitor campaign metrics such as click-through rates, engagement rates, and conversions. This allows us to make real-time adjustments and optimize your ads for better performance.
                                    </div>
                                  </div>
                                </div>

                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingfor">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefor" aria-expanded="false" aria-controls="collapsefor">
                                        Will I receive reports on the performance of my Facebook marketing campaigns?
                                    </button>
                                  </h2>
                                  <div id="collapsefor" class="accordion-collapse collapse" aria-labelledby="headingfor" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        Absolutely. We provide transparent and detailed reports that showcase key performance indicators, allowing you to track the success of your campaigns and make informed decisions for future strategies.
                                    </div>
                                  </div>
                                </div>

                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingfive">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefive" aria-expanded="false" aria-controls="collapsefive">
                                        Is Facebook marketing suitable for businesses of all sizes?
                                    </button>
                                  </h2>
                                  <div id="collapsefive" class="accordion-collapse collapse" aria-labelledby="headingfive" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        Yes, Facebook marketing is versatile and can be tailored to suit businesses of various sizes. Whether you're a small local business or a larger enterprise, our strategies can be customized to meet your specific goals.
                                    </div>
                                  </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingfive">
                                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsesix" aria-expanded="false" aria-controls="collapsesix">
                                        Can Digital Arabia manage my Facebook ad budget effectively to maximize ROI?
                                      </button>
                                    </h2>
                                    <div id="collapsesix" class="accordion-collapse collapse" aria-labelledby="headingfive" data-bs-parent="#accordionExample">
                                      <div class="accordion-body">
                                        Yes, our experienced team understands how to allocate your budget strategically to achieve the best possible return on investment. We optimize campaigns based on performance data, ensuring that your budget is spent wisely.
                                      </div>
                                    </div>
                                  </div>


                                  <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingfive">
                                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsesvn" aria-expanded="false" aria-controls="collapsesvn">
                                        Is Facebook advertising cost-effective compared to other marketing channels?
                                      </button>
                                    </h2>
                                    <div id="collapsesvn" class="accordion-collapse collapse" aria-labelledby="headingfive" data-bs-parent="#accordionExample">
                                      <div class="accordion-body">
                                        Yes, Facebook advertising offers cost-effective options for businesses to reach a targeted audience. You have control over your budget, and our team ensures that your campaigns are optimized to deliver the best value for your investment.
                                      </div>
                                    </div>
                                  </div>






                            </div>

                         </div>
                    </div>
                    {{-- <div class="col-lg-4">
                        <div class="side-links mt-5 mt-lg-0">
                            <div class="links-card mb-40">
                                <h5> Service Category </h5>
                                <ul>

                                    <li>
                                        <a href="web-development"> <i class="far fa-angle-right icon"></i> Web Development </a>
                                    </li>
                                    <li>
                                        <a href="search-engine-optimization"> <i class="far fa-angle-right icon"></i> Search Engine Optimization </a>
                                    </li>
                                    <li>
                                        <a href="search-engine-marketing"> <i class="far fa-angle-right icon"></i> Search Engine Marketing </a>
                                    </li>
                                    <li>
                                        <a href="digital-marketing"> <i class="far fa-angle-right icon"></i> Digital Marketing </a>
                                    </li>
                                    <li>
                                        <a href="industries"> <i class="far fa-angle-right icon"></i> Industries </a>
                                    </li>
                                </ul>
                            </div>
                            <div class="banner1">
                                <div class="title">
                                    <h6> Call To Action </h6>
                                    <h3> Make An Custom Request </h3>
                                </div>
                                <a href="#" class="butn bg-white rounded-pill hover-blue5">
                                    <span> Get A Quote <i class="far fa-long-arrow-right ms-2"></i> </span>
                                </a>
                                <img src="{{asset('img/mob1.png')}}" alt="DA" class="mob">
                            </div>
                        </div>
                    </div> --}}
                </div>
            </div>
        </div>
    </section>
    <!-- ====== end careers-features ====== -->




</main>
<!--End-Contents-->

@endsection

