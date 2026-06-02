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
   <section class="inner-header insbaner style-5">
    <div class="container">
        <div class="content">
            
            <h1> Instagram Marketing </h1>
            
        </div>
    </div>
</section>
<!-- ====== end inner-header style-5 ====== -->

<!--Contents-->
<main class="services-details-page style-5">

    <!-- ====== start careers-features ====== -->
    <section class="ser-details pt-4 overflow-hidden">
        {{-- new --}}
        <div class="container-fluid py-3 bg-dark">
            <div class="container">
                <div class="row gx-5">
                    <div class="col-lg-12">
                        <div class="main-info">
    
                            
                           
    
                            <h3 class="text-capitalize text-white text-center mt-2 mb-2"> Why Instagram Marketing Matters?</h3>
                            <div class="row">
                              <div class="col-lg-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/ins1.webp')}}" class="img-fluid" alt="Visual"> <br> <h4 class="text-dark">Visual Storytelling</h4><p>Instagram is all about pictures and quick clips. It lets you share your company's story, show feelings, and make a strong link with your fans.</p></div></div>
                              <div class="col-lg-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/ins2.webp')}}" class="img-fluid" alt="Audience"> <br> <h4>Audience Engagement</h4><p>The app's fun tools like likes, comments, and direct messages help create conversations between businesses and their customers. This builds a group that truly likes what you sell.
                              </p></div></div>
                              <div class="col-lg-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/ins3.webp')}}" class="img-fluid" alt="Brand"> <br> <h4>Brand Authenticity</h4><p>Instagram lets you show the real side of your business. When you share genuine content, it makes your company seem real and safe to your audience.
                              </p></div></div>
                              <div class="col-lg-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/ins4.webp')}}" class="img-fluid" alt="Commerce"> <br> <h4>E-Commerce Potential</h4><p>With stuff like shoppable posts and Instagram Checkout, the app makes it easy to shop. People can buy stuff right there without leaving.</p></div></div>
                              
                              
                            </div>
    
                        </div>
                    </div>
                </div>
            </div>
        </div>
       
        <div class="container">
            <div class="content">
                <div class="row gx-5">
                    <div class="col-lg-12">
                        <div class="main-info pt-3 pb-3">

                           


                            <h3 class="text-capitalize text-center ">Your Vision, Our Commitment </h3>
                            <p class="mb-20">
                              Digital Arabia, the Instagram Marketing agency in dubai, unites based on your visions and goals. We work with you on each part, from planning to making content and checking how well it does. Your Vision guides us, making you a key piece in the trip to win at Instagram ads.
                            </p>

                            

                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="container-fluid bigboex2 px-lg-2 p-3">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <h2 class="text-center mb-3">Why Should You Advertise On Instagram?</h2>
                    
                    
                    </div>
                    
                    <div class="col-lg-6 mb-1">
                        
                        <div class="boxyle"><ul><li class="blim"> 75% of Instagram users say that they will take action on ad campaigns they see on their news feed.</li></ul></div>
                        <div class="boxyle"><ul><li class="blim ">More than 75% of active users have used Instagram to buy a product online.</li></ul></div>
                        <div class="boxyle"><ul><li class="blim ">500 million active users utilize Instagram Stories every day.
                        </li></ul></div>
                        <div class="boxyle"><ul><li class="blim "> 200 million Instagram users say that they visit at least one business Instagram account on a daily basis.</li></ul></div>
                        <div class="boxyle"><ul><li class="blim "> 83% of Instagram users stated that they discover new products or services on the platform.</li></ul></div>
                    </div>
                    <div class="col-lg-6 mb-1">
                      <img src="{{asset('img/inssi1.webp')}}" class="img-fluid" alt="Campaign">
                    </div>
                    <div class="col-lg-12">
                        <h4 class="text-center">This makes Instagram an effective tool for your marketing Campaign.</h4>
                    </div>
                </div>
            </div>
        </div>
        @include('layouts.centerform')
        <div class="container-fluid bgwa">
            <div class="container">
              <div class="row mt-2 mb-2">
              <div class="col-lg-12 mt-4">
                <h3 class="text-capitalize text-center mb-20">Our Instagram Marketing Services</h3>
                
                <div class="row d-flex justify-content-center">
                  <div class="col-lg-4 my-3 px-4">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/in1.webp')}}" class="siconsiz" alt="Marketing">
                        <h4 class=" text-center">Analytics</h4>
                        <p class="px-lg-4 px-0">Our data professionals dig deep analyzing the data, extracting critical factors that influence our strategy. From how many follow and click-through rates, we interpret the data to refine our strategy.
                        </p>  
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-4 my-3 px-4 ">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/in2.webp')}}" class="siconsiz" alt="Identification">
                        <h4 class="text-center">Audience Identification</h4>
                        <p class="px-lg-4 px-0">By examining and excavating, we spot who you're aiming for, what they do, and what they like. This knowledge helps us develop content that strikes a chord, gets people involved, and builds strong ties.
                        </p>  
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-4 my-3 px-4 ">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/in3.webp')}}" class="siconsiz" alt="Strategy">
                        <h4 class="text-center">Strategy</h4>
                        <p class="px-lg-4 px-0">The marketing plans we create for Instagram are specifically crafted to mirror your brand's exclusive appearance and aims. We present a detailed strategy to attain genuine results.

                        </p>
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-4 my-3 px-4 ">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/in4.webp')}}" class="siconsiz" alt="Monitoring">
                        <h4 class="text-center">Monitoring</h4>
                        <p class="px-lg-4 px-0">We watch your account close, fast to reply to comments, direct messages, and shout-outs. This quick talk grows a group feeling and makes sure your brand is easy to reach for your audience.
                        </p>
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-4 my-3 px-4 ">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/in5.webp')}}" class="siconsiz" alt="Paid">
                        <h4 class="text-center">Paid Ads</h4>
                        <p class="px-lg-4 px-0">Our Instagram advertising experts create and run plans that fit your goals. Using Instagram's targeting options, we make sure your ad money works hard.
                        </p>
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-4 my-3 px-4 ">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/in6.webp')}}" class="siconsiz" alt="Creation">
                        <h4 class="text-center">Content Creation</h4>
                        <p class="px-lg-4 px-0">Our creative team dreams up and makes content that shows what your brand is all about. From stunning pictures to great videos, our content gets people to stop scrolling and start talking.

                        </p>
                      </div>  
                    </div>    
                  </div>


                </div>
              </div>
              </div>
            </div>
          </div>
         {{-- end new --}}
            <div class="container-fluid bgwa">
              <div class="container">
                <div class="row mb-2">
                    

                    
                    <div class="col-lg-6 mt-5 mb-5 insid2">
                    </div>
                    <div class="col-lg-6 mt-5 mb-5">
                        <h3 class="text-capitalize mb-10"> Enrich your brand’s image with Instagram
                        </h3>
                            <h4 class="text-capitalize ">Increase Awareness
                            </h4>
                            <p class="mb-20">
                              Grab the eyes and minds of the audience all around.

                            </p>

                            <h4 class="text-capitalize "> Build Consideration
                            </h4>
                            <p class="mb-20">
                              Engage and grow your crowd with appealing content that receives engagement.

                            </p>

                            <h4 class="text-capitalize "> Earn Conversions
                            </h4>
                            <p class="mb-20">
                              Direct curious individuals to your site to make transactions or to get your app.
                            </p>

                        </div>
                    </div>
                  </div>
                </div>
                  <div class="container">
                    <div class="content">
                        <div class="row gx-5">
                            <div class="col-lg-12">
                                <div class="main-info">
                                    <div class="dibgr text-center mb-4 mt-4">
                            <h3 class="text-capitalize mb-1">Get in Touch with Digital Arabia
                            </h3>
                            <p class="mb-20">
                              Getting started on your high-quality digital trip is a breeze – just say hi to us. We can't wait to guide you through the busy digital marketing world and push your brand up high. If you need Strategic advice on marketing with Instagram, Digital Arabia, the top Instagram Marketing agency in dubai, is ready to join you on this big change.
                              @include('layouts.contatus')
                            </p>
                                    </div>

                            <h3 class="text-capitalize text-center mt-4 mb-20">Frequently Asked Question   </h3>
                            <div class="accordion mb-4" id="accordionExample">
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                      Why Instagram is an effective marketing platform?

                                    </button>
                                  </h2>
                                  <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      Instagram draws people in with its eye-catching photos and active users. It's a strong place to sell because you can use features like Stories, IGTV, and tags on products to show off goods, share your company's story, and even make instant sales.

                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                      How will you pick the best Instagram plan for my company?
                                    </button>
                                  </h2>
                                  <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      We choose a plan by learning about what makes your brand special, who you want to reach, and what you aim to do. We look at what your field, rivals, and the most recent trends to make a plan that fits with how you see your brand and your targets.

                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                      Are you able to manage Instagram posts that are organic and paid ads?
                                    </button>
                                  </h2>
                                  <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      Yes, we can handle all parts of Instagram marketing, both making posts organic and paid ads. We know how to make and run ads that speak to your followers and use your money in the best way.
                                    </div>
                                  </div>
                                </div>

                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingfor">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefor" aria-expanded="false" aria-controls="collapsefor">
                                      In what ways can Digital Arabia help with my Instagram Marketing?
                                    </button>
                                  </h2>
                                  <div id="collapsefor" class="accordion-collapse collapse" aria-labelledby="headingfor" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      Digital Arabia is your go-to for Instagram marketing in Dubai. We are familiar with the inner workings of the app and stay updated on new features. We're here to help with making a strategy, putting together posts, sustaining followers' engagement, and using numbers to keep making things better, all to make your brand known on Instagram.
                                    </div>
                                  </div>
                                </div>

                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingfive">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefive" aria-expanded="false" aria-controls="collapsefive">
                                      How can I determine if utilizing Instagram is beneficial for my brand's advertisements?

                                    </button>
                                  </h2>
                                  <div id="collapsefive" class="accordion-collapse collapse" aria-labelledby="headingfive" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      Ads on Instagram might work very well for brands that want to show nice pictures and talk to people who like such things. If people you want to reach use Instagram a lot and like good-looking posts, this platform could really help your brand's ad work.

                                    </div>
                                  </div>
                                </div>


                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingsix">
                                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsesix" aria-expanded="false" aria-controls="collapsesix">
                                        What do I need to do to start working with Digital Arabia for Instagram ads?
                                      </button>
                                    </h2>
                                    <div id="collapsesix" class="accordion-collapse collapse" aria-labelledby="headingsix" data-bs-parent="#accordionExample">
                                      <div class="accordion-body">
                                        To start is easy. Just get in touch with us on our site or phone. We will set up a time to talk about what your brand wants, target audience, and your big dreams. Our first meeting will help make a custom Instagram ad plan that will help your brand do well.
                                      </div>
                                    </div>
                                </div>


                                



                            </div>


                            {{-- <div class="dibgr text-center">
                                <h2 class="text-capitalize text-dark mb-20"> Take Your Business To The Next Level With Instagram Marketing Services
                                </h2>
                                <p class="mb-10 text-center">
                                    Reach out to Digital Arabia and Schedule a Call To Get Started Today.
                                </p>
                                <a href="#" class="btn btn-primary">Call Us</a>
                                <a href="#" class="btn btn-primary">Email Us</a>
                            </div> --}}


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
                                <img src="{{asset('img/mob1.png')}}" alt="Quote" class="mob">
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

