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
<section class="inner-header indadbaner8 style-5">
  <div class="container">
      <div class="content">
          
        <h1> Digital Marketing for <br>Real Estate - Digital Arabia </h1>
          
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
                              People looking to buy or sell homes use online platforms more and more to find options and make smart choices. At Digital Arabia, we get the tricky parts of selling homes and use our expertise to make custom web marketing plans. These plans help showcase homes better, sell more and change how customers feel.
                            </p>



                            <h3 class="text-capitalize text-center mb-20">Our Working Process</h3>

                            <div class="row">
                              <div class="col-lg-3 col-6 p-2"><div class="btn-yel2"><img src="{{asset('img/sicon/rl1.webp')}}" class="siconsiz" alt="Planning"> <br> <h4 class="my-3"> Planning</h4></div></div>
                              <div class="col-lg-3 col-6 p-2"><div class="btn-yel2"><img src="{{asset('img/sicon/rl2.webp')}}" class="siconsiz" alt="Research"> <br> <h4 class="my-3">Research</h4></div></div>
                              <div class="col-lg-3 col-6 p-2"><div class="btn-yel2"><img src="{{asset('img/sicon/rl3.webp')}}" class="siconsiz" alt="Optimizing"> <br> <h4 class="my-3">Optimizing</h4></div></div>
                              <div class="col-lg-3 col-6 p-2"><div class="btn-yel2"><img src="{{asset('img/sicon/rl4.webp')}}" class="siconsiz" alt="Results"> <br> <h4 class="my-3">Results</h4></div></div>
                            </div>


                          </div>
                        </div>
                    </div>
                </div>
            </div>
            @include('layouts.centerform')
            {{-- new --}}
            <div class="container-fluid bgwa">
              <div class="container">
                <div class="row mt-2 mb-2">
                <div class="col-lg-12 mt-4">
                  <h3 class="text-capitalize text-center mb-lg-2 mb-0">Our Real Estate Digital Marketing Services:</h3>
                  <div class="row d-flex justify-content-center">
                    <div class="col-lg-4 my-3 px-4">
                      <div class="row xsh">
                        <div class="col-lg-12  text-center">
                          <img src="{{asset('img/sicon/rl5.webp')}}" class="siconsiz" alt="SEO">
                          <h4 class=" text-center">Real Estate SEO Services</h4>
                          <p class="px-2">We tailor our Search Engine Optimization (SEO) for real estate to make your site show up more in search results. Our good tricks make sure you get seen by more people who want to buy or sell.
                          </p>  
                        </div>  
                      </div>    
                    </div>
  
                    <div class="col-lg-4 my-3 px-4 ">
                      <div class="row xsh">
                        <div class="col-lg-12  text-center">
                          <img src="{{asset('img/sicon/rl6.webp')}}" class="siconsiz" alt="PPC">
                          <h4 class="text-center">Real Estate PPC Services</h4>
                          <p class="px-2">Our pay-per-click (PPC) for real estate finds the specific keywords and people. We make sure your home ads show up first when people search.

                          </p>  
                        </div>  
                      </div>    
                    </div>
  
                    <div class="col-lg-4 my-3 px-4 ">
                      <div class="row xsh">
                        <div class="col-lg-12  text-center">
                          <img src="{{asset('img/sicon/rl7.webp')}}" class="siconsiz" alt="SMM">
                          <h4 class="text-center">Real Estate SMM Services</h4>
                          <p class="px-2">We make content people like for social media, run ads that hit the mark, and get people talking. This helps sell your homes on big sites like Facebook, Instagram, and LinkedIn.
                          </p>
                        </div>  
                      </div>    
                    </div>
  
                    <div class="col-lg-4 my-3 px-4 ">
                      <div class="row xsh">
                        <div class="col-lg-12  text-center">
                          <img src="{{asset('img/sicon/rl8.webp')}}" class="siconsiz" alt="Email">
                          <h4 class="text-center">Email Marketing For Real Estate</h4>
                          <p class="px-2">Our email marketing tell people about new homes, what's going on in the market, and tips. This helps us keep in touch with people and makes them want to stay with us a long time.
                          </p>
                        </div>  
                      </div>    
                    </div>
  
                    <div class="col-lg-4 my-3 px-4 ">
                      <div class="row xsh">
                        <div class="col-lg-12  text-center">
                          <img src="{{asset('img/sicon/rl9.webp')}}" class="siconsiz" alt="Optimization">
                          <h4 class="text-center">Local Search Optimization</h4>
                          <p class="px-2">We make your homes easy to find on the web for people nearby. This brings more people in and gets the phone ringing.
                          </p>
                        </div>  
                      </div>    
                    </div>
                    
                    <div class="col-lg-4 my-3 px-4 ">
                      <div class="row xsh">
                        <div class="col-lg-12  text-center">
                          <img src="{{asset('img/sicon/rl10.webp')}}" class="siconsiz" alt="Digital">
                          <h4 class="text-center">Step Up Your Real Estate Digital Marketing Efforts Today!</h4>
                          <p class="px-2">Digital Arabia an established real estate digital marketing agency knows about selling homes on the web. We give residential and commercial real estate agents who sell homes and offices with specialised real estate digital marketing services help to get their work out there and find more buyers.

                          </p>
                        </div>  
                      </div>    
                    </div>

                    <div class="col-lg-12 mt-4">
                      <p>Learn more about how our real estate digital marketing company can improve the online visibility of your real estate business. Get a price on your project by scheduling a conversation with one of our real estate digital marketing specialists.
                      </p>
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
    
                            
                           
    
                            <h3 class="text-capitalize text-white text-center mt-2 mb-2"> Why Digital Arabia Is The First & The Best Choice?</h3>
                            <div class="row">
                              <div class="col-lg-4 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/rl11.webp')}}" class="siconsiz" alt="Custom"> <br> <h4 class="text-dark">Custom Solutions</h4><p>We don't think all plans work for everyone. Your store is different. We make plans just for you that push your brand the most.</p></div></div>
                              <div class="col-lg-4 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/rl12.webp')}}" class="siconsiz" alt="Global"> <br> <h4>Global Perspective, Local Execution</h4><p>With a global outlook, we have a keen understanding of diverse markets. Yet, we also excel in executing local strategies that resonate deeply with regional audiences.</p></div></div>
                              <div class="col-lg-4 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/rl13.webp')}}" class="siconsiz" alt="Ethical"> <br> <h4>Ethical Practices</h4><p>We do our digital marketing the right way and follow the rules. Trust us to look after your brand the right way.
                              </p></div></div>
                              <div class="col-lg-4 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/rl14.webp')}}" class="siconsiz" alt="Measurable"> <br> <h4>Measurable ROI</h4><p>We focus on results. Our plans don't just make you more seen online. They really help you earn more for what you spend.</p></div></div>
                              <div class="col-lg-4 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/rl15.webp')}}" class="siconsiz" alt="Outstanding"> <br> <h4>Outstanding Team</h4><p>Our team is comprised of individuals who are passionate about digital marketing. Your suggestions, dedication, and drive for excellence motivate us to perform at our best and deliver results for you.</p></div></div>
                              <div class="col-lg-4 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/rl16.webp')}}" class="siconsiz" alt="Guaranteed"> <br> <h4>Guaranteed Satisfaction</h4><p>We win when you do. If you're not glad, neither are we. With Digital Arabia at your side, you can trust that true professionals who genuinely care about your success will handle your digital marketing needs.</p></div></div>
                             
                              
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
                            
                          
                           

                            <h3 class="text-capitalize text-center mt-4 mb-20">Digital Arabia Advantage </h3>
                            <p class="mb-20">
                              93% of home buyers use online websites as their primary source of information during their property search journey. This fact shows why those selling houses must nail their Digital Marketing. Digital Arabia knows more than just the old ways of selling. We get that each house has its own tale, and we make custom web marketing plans to make these tales stand out. This draws in those who may buy and makes deals happen.

                            </p>

                            <div class="dibgr text-center mb-4 mt-4">
                            <h3 class="text-capitalize mb-20">Why Wait? Let’s Collaborate! </h3>
                            <p class="mb-20">
                              Stop putting off your web win. Let's team up and use the strength of digital marketing to lift your brand up high.
                              <br><br>
                              With Digital Arabia as your ally, you'll open new chances, boost growth, and make an online mark that speaks to your crowd. Now's the time to jump at a shiny digital future – we'll turn what you want into something real. Call us now, and let's begin this fun ride of collaboration and win!
                              @include('layouts.contatus')
                            </p>
                            </div>




                            <h3 class="text-capitalize mt-4 text-center mb-20">Frequently Asked Question</h3>
                            <div class="accordion mb-4" id="accordionExample">
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                      How can PPC campaigns be effective for real estate marketing?

                                    </button>
                                  </h2>
                                  <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      Pay-per-click (PPC) ads put your message in search engines and on social networks. They aim at chosen words and groups, bring fast web visitors, and make leads.
                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                      How do you ensure the success of real estate digital marketing campaigns?
                                    </button>
                                  </h2>
                                  <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      Success comes from strategic planning, facts, catchy content, and keeping things fresh. Our team at Digital Arabia make custom plans, watches how they do, and tweaks them to fit new trends for the best effect.

                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                      How do you integrate real estate branding into digital marketing strategies?

                                    </button>
                                  </h2>
                                  <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      We match our digital marketing strategies with your brand's look, core ideas, and talk. This makes sure your brand shows up the same everywhere online and makes it known to the people you want to reach.
                                    </div>
                                  </div>
                                </div>

                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingfor">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefor" aria-expanded="false" aria-controls="collapsefor">
                                      How does Digital Arabia use retargeting to re-engage potential buyers who have shown interest in properties?
                                    </button>
                                  </h2>
                                  <div id="collapsefor" class="accordion-collapse collapse" aria-labelledby="headingfor" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      Retargeting involves displaying ads to users who have previously visited your website. If a potential buyer browsed a specific property, we can retarget them with ads showcasing the same property, encouraging them to reconsider and make inquiries.
                                    </div>
                                  </div>
                                </div>

                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingfive">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefive" aria-expanded="false" aria-controls="collapsefive">
                                      How do you keep real estate digital marketing strategies aligned with ever-changing market trends?

                                    </button>
                                  </h2>
                                  <div id="collapsefive" class="accordion-collapse collapse" aria-labelledby="headingfive" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      We stay updated on industry trends, algorithm changes, and emerging technologies. This proactive approach allows us to adapt our strategies promptly, ensuring your real estate digital marketing campaigns remain relevant and effective.


                                    </div>
                                  </div>
                                </div>



                                






                            </div>


                            {{-- <div class="dibgr text-center">
                                <h2 class="text-capitalize text-dark mb-20"> Boost Your Conversions and Revenue in Real Estate Marketing

                                </h2>
                                <p class="mb-10 text-center">
                                    Elevate your real estate marketing efforts in Dubai with Digital Arabia. Contact us today to discuss how we can help you achieve your marketing goals and drive success in the competitive real estate market.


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

