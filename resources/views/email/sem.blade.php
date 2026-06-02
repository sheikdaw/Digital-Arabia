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
<!-- ====== start header ====== -->
<header class=" section-padding bdgrsa border-1 style-1 ">
    <div class="container">
        <div class="content">
            <div class="row">
                
                <div class="col-lg-7 m-auto p-lg-0 p-3">
                    <div class="info">
                        <div class="section-head">
  
                            <h1>
                              Professional SEM Company in Dubai 
  
                            </h1>
                            
                            <div class="text">
                              Trust Our SEM company in Dubai.
                            </div>
                            <a href="" data-bs-toggle="modal" data-bs-target=".ctaModal" class="btn mkcta">GET STARTED NOW</a>
                        </div>
  
                       
  
                    </div>
                </div>
                <div class="col-lg-5 p-2">
                    <div style="width:500px;max-width:100%;"><div style="">
                       <img src="{{asset('img/sem.webp')}}" class="img-fluid" alt="SEM"></div>
                        
                </div>
                </div>
            </div>
        </div>
    </div>
  
  </header>
  <!-- ====== end header ====== -->

<main class="services-details-page style-5">

    <!-- ====== start careers-features ====== -->
    <section class="ser-details section-padding overflow-hidden">
        <div class="container-fluid bigboex2 px-lg-2 p-1 p-lg-3">
            <div class="container">    
                <div class="row">
                    <div class="col-lg-12">
                        <h1 class="text-capitalize text-center mb-50"> Digital Arabia-Search Engine Marketing Agency </h1>
                        <h3 class="text-center text-black-100 mb-3">Benefits of our SEM Services</h3>
                        <p>Digital Arabia is the best Search Engine Marketing agency in dubai with a high client retention rate. The SEM services offered by our experts benefit your business in the following way</p>
                    </div>
                    
                    <div class="col-lg-6 mb-2">
                        
                        <div class="boxyle"><ul><li class="blim"> Increased Brand Awareness</li></ul></div>
                        <div class="boxyle"><ul><li class="blim "> Increased traffic through ad visibility</li></ul></div>
                        <div class="boxyle"><ul><li class="blim "> Drive quality leads</li></ul></div>
                        <div class="boxyle"><ul><li class="blim "> Pay only per action</li></ul></div>
                        <div class="boxyle"><ul><li class="blim "> Reach your clients instantly</li></ul></div>
                        <div class="boxyle"><ul><li class="blim "> Highly flexible and quick implementation</li></ul></div>
                        
                    </div>
                    <div class="col-lg-6 mb-2 ">
                        <img src="{{asset('img/semb5.webp')}}" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
 <!--Contents-->
 
<!--End-Contents-->
        <div class="container-fluid bgwa">
            <div class="container">
              <div class="row mt-1 mb-2">
              <div class="col-lg-12 mt-1">
                <h3 class="text-capitalize text-center mb-20">Our Search Engine Marketing Services Include</h3>
              
                
                <div class="row d-flex justify-content-center">
                  <div class="col-lg-6 my-3 px-0 px-lg-4">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/sem1.webp')}}" class="siconsiz" alt="Campaigns">
                        <h4 class=" text-center">SEM Campaigns</h4>
                        <p class="px-lg-4 px-2">We can design effective Search Engine Marketing campaigns for particular products, promotions, or target audiences by using the appropriate terms, phrases, and keywords.</p>  
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-6 my-3 px-0 px-lg-4 ">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/sem2.webp')}}" class="siconsiz" alt="Search">
                        <h4 class="text-center">Geo-Targeted Search Ad</h4>
                        <p class="px-lg-4 px-2">You have the choice to target individuals based on their location with our SEM company. Identify and target particular nations, areas, and cities anywhere in the world.
                        </p>  
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-6 my-3 px-0 px-lg-4 ">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/sem3.webp')}}" class="siconsiz" alt="Action">
                        <h4 class="text-center">Pay Per Action</h4>
                        <p class="px-lg-4 px-2">Once you've created advertisements, they start running for free, and you only have to pay when someone clicks on them. As a result, you receive free visibility and brand recognition.
                        </p>
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-6 my-3 px-0 px-lg-4 ">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/sem4.webp')}}" class="siconsiz" alt="CTR">
                        <h4 class="text-center">Better CTR</h4>
                        <p class="px-lg-4 px-2">In comparison to other kinds of digital marketing, our paid SEM Services are significantly more likely to help you move forward for your business, with an average click-through rate of 2%.
                        </p>
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-6 my-3 px-0 px-lg-4 ">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/sem5.webp')}}" class="siconsiz" alt="Awareness">
                        <h4 class="text-center">Brand Awareness</h4>
                        <p class="px-lg-4 px-2">With the use of paid search advertising, especially when they show up at the top of Google search results, we assist you in promoting high brand recognition.
                        </p>
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-6 my-3 px-0 px-lg-4 ">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/sem6.webp')}}" class="siconsiz" alt="Analysis">
                        <h4 class="text-center">Testing And Analysis</h4>
                        <p class="px-lg-4 px-2">We evaluate each campaign's performance continuously by testing the effectiveness of the ads. Then, based on the objectives of your campaign, we evaluate your performance in order to improve future optimisation and outcomes.
                        </p>
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-6 my-3 px-0 px-lg-4 ">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/sem7.webp')}}" class="siconsiz" alt="Management">
                        <h4 class="text-center">Bing & Google Ads Management</h4>
                        <p class="px-lg-4 px-2">Our Agency can assist you in managing your entire ad campaign, including portfolio maintenance, budgets, monitoring activities, audience targeting, bidding analysis, and more, in Google and Bing.
                        </p>
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-6 my-3 px-0 px-lg-4 ">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/sem8.webp')}}" class="siconsiz" alt="Service">
                        <h4 class="text-center">Local Service Ads</h4>
                        <p class="px-lg-4 px-2">With the help of local services ads, you may reach out to people who are looking for your services on Google. Customers in your neighbourhood will see your adverts, and you only pay if a lead comes in from the ad.
                        </p>
                      </div>  
                    </div>    
                  </div>


                </div>
              </div>
              </div>
            </div>
          </div>
          </main>
          <main class="services-page style-5">


    <!-- ====== start features ====== -->
    <section class="features section-padding pt-50 style-5">
        <div class="container-fluid px-2 px-lg-5">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="section-head text-center mb-60 style-5">
                        <h2 class="mb-20 text-white"> Search Engine  Marketing  </h2>
                        
                    </div>
                </div>
            </div>
            <div class="content">
                <div class="row">
                    {{-- <div class="col-lg-2"></div> --}}
                    <div class="col-lg-3">
                        <a href="{{ url('pay-per-click-advertising')}}" class="features-card mb-30 style-5">
                            <div class="icon">
                                <img src="{{asset('img/servicesimg/sem1.jpg')}}" alt="Pay Per Click Advertising">
                            </div>
                            <div class="info">
                                <h5 class="card-title">
                                    Pay Per Click Advertising
                                </h5>
                                <p class="text">
                                    Digital Arabia offers various digital marketing services in Dubai and UAE
                                </p>
                                <span class="mklj">Read more</span>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3">
                        <a href="{{ url('search-advertising-company')}}" class="features-card mb-30 style-5">
                            <div class="icon">
                                <img src="{{asset('img/servicesimg/sem4.jpg')}}" alt="Search Advertising Company">
                            </div>
                            <div class="info">
                                <h5 class="card-title">
                                    Search Advertising Company
                                </h5>
                                <p class="text">
                                    In the digital world, at every stage or step of your digital business
                                </p>
                                <span class="mklj">Read more</span>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3">
                        <a href="{{ url('display-advertising-company')}}" class="features-card mb-30 style-5">
                            <div class="icon">
                                <img src="{{asset('img/servicesimg/sem2.jpg')}}" alt="Display Advertising Company">
                            </div>
                            <div class="info">
                                <h5 class="card-title">
                                    Display Advertising Company
                                </h5>
                                <p class="text">
                                    Are you looking for a professional display advertising company
                                </p>
                                <span class="mklj">Read more</span>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3">
                        <a href="{{ url('remarketing-and-retargeting-ads')}}" class="features-card mb-30 style-5">
                            <div class="icon">
                                <img src="{{asset('img/servicesimg/sem3.jpg')}}" alt="Remarketing and Retargeting Ads">
                            </div>
                            <div class="info">
                                <h5 class="card-title">
                                    Remarketing and Retargeting Ads
                                </h5>
                                <p class="text">
                                    It's most important to advertise your brand or services on potential
                                </p>
                                <span class="mklj">Read more</span>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-2"></div>

                </div>
            </div>
        </div>
    </section>
    <!-- ====== end features ====== -->

    <!-- ====== start services ====== -->
    
    <!-- ====== end services ====== -->





</main>
<main class="services-page style-5">
          @include('layouts.centerform')

          <div class="container-fluid py-3 bg-dark">
            <div class="container">
                <div class="row gx-5">
                    <div class="col-lg-12">
                        <div class="main-info">
    
                            
                           
    
                            <h3 class="text-capitalize text-white text-center mt-2 mb-2"> Why Choose Us As Our Preferred SEM Consultants?</h3>
                            <div class="row">
                              <div class="col-lg-4 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/sem9.webp')}}" class="siconsiz" alt="SEM"> <br> <h4 class="text-dark my-3">Tailor-Made SEM Services</h4><p>We create unique SEM strategies while taking into account the requirements and objectives of each firm we work with. Our SEM services are made to help our clients achieve their goals.</p></div></div>
                              <div class="col-lg-4 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/sem10.webp')}}" class="siconsiz" alt="Delivery"> <br> <h4 class="my-3">On-Time Delivery</h4><p>We respect our client’s time and have always put a priority on giving them high-quality services on time.</p></div></div>
                              <div class="col-lg-4 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/sem11.webp')}}" class="siconsiz" alt="Awareness"> <br> <h4 class="my-3">Brand Awareness</h4><p>Increased brand awareness is one of the key advantages of SEM services; our marketers will put tactics into practice and conduct campaigns that will raise brand awareness.</p></div></div>
                             
                              
                            </div>
    
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- end new --}}
        <div class="container">
            <div class="content">
                <div class="row gx-5">
                    <div class="col-lg-12">
                        <div class="main-info ">

                          
                          


                        


                            <div class="dibgr text-center mb-3 mt-4">
                                <h3 class="text-capitalize text-center mb-10">Ready? Let’s work together! </h3>
                                <p class="mb-40">
                                    Are you eager to leverage the immense power of a dedicated Search Engine Marketing agency in dubai to skyrocket your brand's online visibility and drive conversions like never before? Well, the time has come to join forces with Digital Arabia – your ultimate partner in conquering the digital realm. Contact us today, and let's make your brand shine brighter than ever before in Dubai's digital landscape. Your success story begins with Digital Arabia.
                                    @include('layouts.contatus')
                                </p>
                            </div>


                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

      

    <div class="row services-details-page style-5">
        <div class="container">
            <div class="main-info ">
        <h3 class="text-capitalize mt-5 text-center mb-20">Frequently Asked  Question</h3>
        <div class="accordion mb-4" id="accordionExample">
            <div class="accordion-item">
            <h2 class="accordion-header" id="headingOne">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                    What platforms do you use for SEM campaigns?
                </button>
            </h2>
            <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                <div class="accordion-body">
                    We primarily utilize platforms like Google Ads, which includes Google Search Network and Google Display Network, to run our SEM campaigns. Depending on your target audience and goals, we may also explore other platforms like Bing Ads or social media advertising.

                </div>
            </div>
            </div>
            <div class="accordion-item">
            <h2 class="accordion-header" id="headingTwo">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                    Do you also offer organic SEO services or just paid SEM campaigns?
                </button>
            </h2>
            <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                <div class="accordion-body">
                    While our focus is on SEM, we understand the importance of a holistic digital strategy. We can provide recommendations and insights related to organic SEO practices, but our primary expertise lies in running effective paid SEM campaigns.
                </div>
            </div>
            </div>
            <div class="accordion-item">
            <h2 class="accordion-header" id="headingThree">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                    Can I choose the budget for my SEM campaigns?
                </button>
            </h2>
            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                <div class="accordion-body">
                    Yes, one of the advantages of SEM is that you have control over your budget. You can set a daily or monthly budget based on your affordability and business goals. We work closely with you to optimize your campaigns within your specified budget.
                </div>
            </div>
            </div>

            <div class="accordion-item">
            <h2 class="accordion-header" id="headingfor">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefor" aria-expanded="false" aria-controls="collapsefor">
                    Can SEM complement other digital marketing strategies?
                </button>
            </h2>
            <div id="collapsefor" class="accordion-collapse collapse" aria-labelledby="headingfor" data-bs-parent="#accordionExample">
                <div class="accordion-body">
                    Yes, SEM can work synergistically with other digital marketing strategies such as SEO, social media marketing, and content marketing. Integrating SEM with other strategies creates a holistic approach that maximizes your brand's visibility and impact.
                </div>
            </div>
            </div>

            <div class="accordion-item">
            <h2 class="accordion-header" id="headingfive">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefive" aria-expanded="false" aria-controls="collapsefive">
                    Can you help with optimizing landing pages for better conversion rates?

                </button>
            </h2>
            <div id="collapsefive" class="accordion-collapse collapse" aria-labelledby="headingfive" data-bs-parent="#accordionExample">
                <div class="accordion-body">
                    Yes, optimizing landing pages is a crucial aspect of successful SEM campaigns. We provide recommendations and assistance in optimizing landing pages to ensure they are user-friendly, relevant, and encourage visitors to take desired actions.
                </div>
            </div>
            </div>


            <div class="accordion-item">
                <h2 class="accordion-header" id="headingsix">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsesix" aria-expanded="false" aria-controls="collapsesix">
                        Can SEM be paused or adjusted during specific times of the year?
                    </button>
                </h2>
                <div id="collapsesix" class="accordion-collapse collapse" aria-labelledby="headingsix" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        Yes, SEM campaigns can be adjusted and scheduled according to your business needs. For example, if your business experiences seasonal fluctuations, we can tailor campaigns to align with peak periods and adjust them during slower times.
                    </div>
                </div>
                </div>


                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingsix">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsesvn" aria-expanded="false" aria-controls="collapsesvn">
                            What if my competitors are also using SEM in Dubai? How can I stand out?
                        </button>
                    </h2>
                    <div id="collapsesvn" class="accordion-collapse collapse" aria-labelledby="headingsix" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            Competitor presence is common in SEM. To stand out, we focus on creating unique and compelling ad copies, selecting targeted keywords, and leveraging ad extensions to provide additional value to users. Our strategies aim to highlight your brand's unique selling points.
                        </div>
                    </div>
                    </div>








        </div>
        </div>
    </div>
@endsection

