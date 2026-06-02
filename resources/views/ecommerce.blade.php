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
<section class="inner-header indadbaner4 style-5">
  <div class="container">
      <div class="content">
          
        <h1>Elevating E-Commerce with Digital Arabia</h1>
          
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
                              Digital Arabia is your partner on this big change trip, making your online shop soar to new top levels of success. Digital marketing serves as the guide that steers companies to find and connect with the right people at just the perfect time.
                            </p>



                            <h3 class="text-capitalize mb-20">Our E-commerce Solutions
                            </h3>
                            <p class="mb-20">
                              Your e-commerce brand should make more money. Our e-commerce marketing for will match your brand's target and will also draw in shoppers and increase sales.
                            </p>
                            <div class="row">
                                <div class="col-lg-4 col-6 p-2"><div class="btn-yel2"><img src="{{asset('img/sicon/eo1.webp')}}" class="siconsiz" alt="Social Media"> <br><h4 class="my-2"> E-commerce Social Media Marketing</h4></div></div>
                                <div class="col-lg-4 col-6 p-2"><div class="btn-yel2"><img src="{{asset('img/sicon/eo2.webp')}}" class="siconsiz" alt="PPC"> <br><h4 class="my-2"> E-commerce PPC</h4></div></div>
                                <div class="col-lg-4 col-6 p-2"><div class="btn-yel2"><img src="{{asset('img/sicon/eo3.webp')}}" class="siconsiz" alt="Influencer"> <br><h4 class="my-2"> Influencer Marketing</h4></div></div>
                                <div class="col-lg-4 col-6 p-2"><div class="btn-yel2"><img src="{{asset('img/sicon/eo4.webp')}}" class="siconsiz" alt="Conversion"> <br><h4 class="my-2"> Conversion Rate Optimization</h4></div></div>
                                <div class="col-lg-4 col-6 p-2"><div class="btn-yel2"><img src="{{asset('img/sicon/eo5.webp')}}" class="siconsiz" alt="Sales"> <br><h4 class="my-2"> E-commerce Sales Funnel</h4></div></div>
                                <div class="col-lg-4 col-6 p-2"><div class="btn-yel2"><img src="{{asset('img/sicon/eo6.webp')}}" class="siconsiz" alt="Marketing"> <br><h4 class="my-2"> E-commerce Marketing Automation</h4></div></div>
                              </div>
                           

                            <h2 class="text-capitalize text-center mt-4 mb-4">Our Specialities
                            </h2>
                            <div class="row">
                                <div class="col-lg-4 col-6 p-2"><div class="btn-yel2"><img src="{{asset('img/sicon/eo7.webp')}}" class="siconsiz" alt="Outdoor"> <br><h4 class="my-2"> Outdoor Brands</h4></div></div>
                                <div class="col-lg-4 col-6 p-2"><div class="btn-yel2"><img src="{{asset('img/sicon/eo8.webp')}}" class="siconsiz" alt="Pet"> <br><h4 class="my-2"> Pet Brands</h4></div></div>
                                <div class="col-lg-4 col-6 p-2"><div class="btn-yel2"><img src="{{asset('img/sicon/eo9.webp')}}" class="siconsiz" alt="Travel"> <br><h4 class="my-2"> Travel & Tourism</h4></div></div>
                                <div class="col-lg-4 col-6 p-2"><div class="btn-yel2"><img src="{{asset('img/sicon/eo10.webp')}}" class="siconsiz" alt="Natural"> <br><h4 class="my-2"> Natural Products</h4></div></div>
                                <div class="col-lg-4 col-6 p-2"><div class="btn-yel2"><img src="{{asset('img/sicon/eo11.webp')}}" class="siconsiz" alt="Fashion"> <br><h4 class="my-2"> Fashion & Apparel</h4></div></div>
                                <div class="col-lg-4 col-6 p-2"><div class="btn-yel2"><img src="{{asset('img/sicon/eo12.webp')}}" class="siconsiz" alt="Health"> <br><h4 class="my-2"> Health & Wellness</h4></div></div>
                                <div class="col-lg-4 col-6 p-2"><div class="btn-yel2"><img src="{{asset('img/sicon/eo13.webp')}}" class="siconsiz" alt="Home"> <br><h4 class="my-2"> Home Goods</h4></div></div>
                                <div class="col-lg-4 col-6 p-2"><div class="btn-yel2"><img src="{{asset('img/sicon/eo14.webp')}}" class="siconsiz" alt="Food"> <br><h4 class="my-2">Food Brands</h4></div></div>
                                <div class="col-lg-4 col-6 p-2"><div class="btn-yel2"><img src="{{asset('img/sicon/eo15.webp')}}" class="siconsiz" alt="B2B"> <br><h4 class="my-2"> B2B Ecommerce</h4></div></div>
                                <div class="col-lg-4 col-6 p-2"><div class="btn-yel2"><img src="{{asset('img/sicon/eo16.webp')}}" class="siconsiz" alt="Custom"> <br><h4 class="my-2"> Custom Products</h4></div></div>
                                <div class="col-lg-4 col-6 p-2"><div class="btn-yel2"><img src="{{asset('img/sicon/eo17.webp')}}" class="siconsiz" alt="Beauty"> <br> <h4 class="my-2">Beauty Products</h4></div></div>
                              </div>
                           
                            


                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- new --}}
        <div class="container-fluid bigboex2 px-lg-2 p-3">
            <div class="container">    
                <div class="row">
                    <div class="col-lg-12">
                        <h3 class="text-center text-black-100 mb-3">Why Digital Marketing For E-Commerce?</h3>
                    </div>
                    
                    <div class="col-lg-6 mb-0">
                        
                        <div class="boxyle"><ul><li class="blim">95% of purchases are through eCommerce</li></ul></div>
                        <div class="boxyle"><ul><li class="blim ">76% of consumers value convenience the most</li></ul></div>
                        <div class="boxyle"><ul><li class="blim ">43% of the eCommerce traffic comes from Google’s organic traffic</li></ul></div>
                    </div>
                    <div class="col-lg-6 mb-5 ">
                      <img src="{{asset('img/ecomsii1.webp')}}" class="img-fluid" alt="Marketing">
                    </div>
                    <div class="col-lg-12">
                        <p class="mb-20">
                          The give-and-take between eCommerce and digital marketing has come out as the main advantage for business success. In the fast-moving world of eCommerce, where each click might mean more growth, digital marketing isn't just an edge – it's a must. It's what lets you find the right audience, connect with realness, and turn them into buyers with skill.
                        </p>
                    </div>
                </div>
            </div>
        </div>
        @include('layouts.centerform')
        <div class="container-fluid bgwa">
            <div class="container">
              <div class="row mt-2 mb-2">
              <div class="col-lg-12 mt-4">
                <h3 class="text-capitalize text-center mb-20">Our Comprehensive E-Commerce Marketing Services</h3>
                <div class="row d-flex justify-content-center">
                  <div class="col-lg-4 my-3 px-4">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/eco1.webp')}}" class="img-fluid" alt="Reach">
                        <h4 class=" text-center">Targeted Audience Reach</h4>
                        <p class="px-2">We run very focused campaigns that highlight your goods to the right people, bringing in visits and sales.</p>  
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-4 my-3 px-4 ">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/eco2.webp')}}" class="img-fluid" alt="Optimization">
                        <h4 class="text-center">Conversion Optimization</h4>
                        <p class="px-2">Strategies to make shopping online better, lower carts left behind, and get people to buy again.
                        </p>  
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-4 my-3 px-4 ">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/eco3.webp')}}" class="img-fluid" alt="Converts">
                        <h4 class="text-center">Content That Converts</h4>
                        <p class="px-2">Writing that pulls people in, photos that grab eyes, and videos that show why your content is worth it. 

                        </p>
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-4 my-3 px-4 ">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/eco4.webp')}}" class="img-fluid" alt="Integration">
                        <h4 class="text-center">Social Media Integration</h4>
                        <p class="px-2">Using social platforms to let people know your brand, chat with customers, and get visits to your e-commerce site.
                        </p>
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-4 my-3 px-4 ">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/eco5.webp')}}" alt="Visibility">
                        <h4 class="text-center">Search Engine Visibility</h4>
                        <p class="px-2">Using SEO tactics so your goods come up high in search results, bringing in more free visits.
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
    
                            
                           
    
                            <h3 class="text-capitalize text-white text-center mt-2 mb-2"> Our Unique Approach To E-Commerce Marketing</h3>
                            <div class="row">
                              <div class="col-lg-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/eo23.webp')}}" class="siconsiz" alt="Strategic"> <br> <h4 class="text-dark">Strategic Alignment</h4><p>Our group works closely to plan tactics lined up with your brand's look, who you want to reach, and how your field looks.
                              </p></div></div>
                              <div class="col-lg-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/eo19.webp')}}" class="siconsiz" alt="Compelling"> <br> <h4>Compelling Storytelling</h4><p>We use storytelling to make brand tales that people feel, building trust, and lasting links.</p></div></div>
                              <div class="col-lg-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/eo22.webp')}}" class="siconsiz" alt="Personalized"> <br> <h4>Personalized Engagement</h4><p>With data-driven insights, we make custom paths that take customers all the way from finding a product to buying it.</p></div></div>
                              <div class="col-lg-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/eo21.webp')}}" class="siconsiz" alt="Optimized"> <br> <h4>Optimized User Experience</h4><p>We make websites easy to move through, quick to load, and change shape well, so customers can look and shop with no trouble.</p></div></div>

                              <div class="col-lg-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/eo18.webp')}}" class="siconsiz" alt="Captivating"> <br> <h4>Captivating Visual Storytelling</h4><p>We use strong, eye-catching pictures to engaging videos to show what your brand and products are all about. These images don't just make your online shop look good – they also reach out to shoppers, getting them involved and turning them into buyers.</p></div></div>

                              <div class="col-lg-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/eo20.webp')}}" class="siconsiz" alt="Dynamic"> <br> <h4>Dynamic Social Engagement</h4><p>We don't just plan when to post – we build real ties with people through fun content online, and we get back to comments and messages fast.
                              </p></div></div>
                             
                              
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
                                <div class="main-info">

                                    <h3 class="text-capitalize text-center mt-4 mb-20">Digital Arabia Symbiosis of E-Commerce and Digital Marketing</h3>
                                    <p class="mb-20">
                                      Digital marketing and e-commerce aren't just tools – they're key parts that fit together to keep an online shop thriving. Digital marketing lets online shops find new buyers, keep talking to the ones they have, and spread the word about the brand by running specialized ads that hit home on different web spaces.

                                    </p>    

                                    <h3 class="text-capitalize text-center mt-4 mb-20">Join the E-Commerce Revolution with Digital Arabia</h3>
                                    <p class="mb-20">
                                      As the world of e-commerce grows, so do we. At our place, Digital Arabia, we're in the game, not just watching. We keep changing our game to show we're all in for you winning. Let's take on the online world together, making your e-commerce trip not just great but game-changing.
                                      @include('layouts.contatus')
                                    </p>    

                            <h3 class="text-capitalize mt-4 text-center mb-20">Frequently Asked Question</h3>
                            <div class="accordion mb-4" id="accordionExample">
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                      Why do e-commerce businesses need digital marketing?
                                    </button>
                                  </h2>
                                  <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      Digital marketing is key for online shops to find their people online. It builds up your brand, gets future buyers interested, brings more people to your site, and turns them into customers. In the digital world of today, you need to plan your online presence well to grow your business.
                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                      Is digital marketing suitable for small e-commerce businesses?
                                    </button>
                                  </h2>
                                  <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      Yes, digital marketing is perfect for small online shops. It's a money-saving way to reach more people and hold your own against big names. Custom plans can make small shops stand out online and connect with their target customers effectively.
                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                      How does digital marketing enhance customer relationships in e-commerce?
                                    </button>
                                  </h2>
                                  <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      Digital marketing builds better ties with customers by giving personal chats, interesting stuff, and direct talk. Social sites give instant connecting, while emails let you send targeted messages, tips, and special deals helping build trust and loyalty.
                                    </div>
                                  </div>
                                </div>

                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingfor">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefor" aria-expanded="false" aria-controls="collapsefor">
                                      What role does data play in e-commerce digital marketing?
                                    </button>
                                  </h2>
                                  <div id="collapsefor" class="accordion-collapse collapse" aria-labelledby="headingfor" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      Data is a must-have for winning digital marketing in e-commerce. It shows what buyers do, like, and are into. Looking at data makes shops get their audience more, make their plans better, fix up ads, and choose smart moves that get results.
                                    </div>
                                  </div>
                                </div>

                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingfive">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefive" aria-expanded="false" aria-controls="collapsefive">
                                      Is digital marketing a one-time effort for e-commerce businesses?
                                    </button>
                                  </h2>
                                  <div id="collapsefive" class="accordion-collapse collapse" aria-labelledby="headingfive" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      No, digital marketing is an ongoing effort. The digital landscape is dynamic, and customer behaviour evolves over time. E-commerce businesses need to consistently update their strategies, stay adaptable to industry trends, and refine approaches to enhance their online presence.
                                    </div>
                                  </div>
                                </div>


                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingfive">
                                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsesix" aria-expanded="false" aria-controls="collapsesix">
                                        How can Digital Arabia elevate e-commerce digital marketing efforts?

                                      </button>
                                    </h2>
                                    <div id="collapsesix" class="accordion-collapse collapse" aria-labelledby="headingfive" data-bs-parent="#accordionExample">
                                      <div class="accordion-body">
                                        Our team of specialists stands out in fields such as search engine optimization, digital marketing, creating content, working with influencers, and analyzing data. We collaborate with companies to enhance their digital footprint, interact with clients, and generate ongoing online sales growth.

                                      </div>
                                    </div>
                                  </div>




                            </div>


                            {{-- <div class="dibgr text-center">
                                <h2 class="text-capitalize text-dark mb-20">Boost Your Ecommerce Revenue With Digital Arabia
                                </h2>
                                <p class="mb-10 text-center">
                                    Elevate your ecommerce marketing efforts with Digital Arabia. Contact us today to unlock the full potential of your online store and achieve sustainable growth.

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

