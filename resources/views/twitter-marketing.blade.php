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
   <section class="inner-header twbaner style-5">
    <div class="container">
        <div class="content">
            
            <h1> Twitter Marketing </h1>
            
        </div>
    </div>
  </section>
<!-- ====== end inner-header style-5 ====== -->

<!--Contents-->
<main class="services-details-page style-5">

    <!-- ====== start careers-features ====== -->
    <section class="ser-details pt-4 overflow-hidden">

        {{-- new --}}
        <div class="container-fluid bgwa">
            <div class="container">
              <div class="row mt-2 mb-2">
              <div class="col-lg-12 mt-0">
                <h3 class="text-capitalize text-center mb-0">Benefits Of Twitter Marketing</h3>
                <div class="row d-flex justify-content-center">
                  <div class="col-lg-4 my-3 px-4">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/tw1.webp')}}" class="siconsiz" alt="Brand Visibility">
                        <h4 class=" text-center">Brand Visibility And Recognition</h4>
                        <p class="px-2">Twitter enables you to rapidly participate in conversations and popular topics with its live approach. By consistently sharing valuable content, you become well-known and sticks in people's minds who you want to reach.</p>  
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-4 my-3 px-4 ">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/tw2.webp')}}" class="siconsiz" alt="Engagement">
                        <h4 class="text-center">Engagement And Interaction</h4>
                        <p class="px-2">With Twitter, you can talk directly to people by replying, liking, resharing, and tagging. This creates real bonds, makes people stick to your brand, and keeps the chat going.
                        </p>  
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-4 my-3 px-4 ">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/tw3.webp')}}" class="siconsiz" alt="Customer">
                        <h4 class="text-center">Customer Support And Feedback</h4>
                        <p class="px-2">With Twitter, you can talk directly to people by replying, liking, resharing, and tagging. This creates real bonds, makes people stick to your brand, and keeps the chat going.

                        </p>
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-4 my-3 px-4 ">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/tw4.webp')}}" class="siconsiz" alt="Leadership">
                        <h4 class="text-center">Thought Leadership</h4>
                        <p class="px-2">When you share insightful thoughts, the latest news, and what you think, your brand will appear to be a prominent authority. This boosts trust and makes people see your brand as a go-to place for knowledge.

                        </p>
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-4 my-3 px-4 ">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/tw5.webp')}}" class="siconsiz" alt="Conversions">
                        <h4 class="text-center">Driving Traffic And Conversions</h4>
                        <p class="px-2">Smart tweets with strong hooks can pull followers to your web pages, provide positions, or shop online, boosting visits and maybe leading to more sales.
                        </p>
                      </div>  
                    </div>    
                  </div>
                  
                 

                </div>
              </div>
              </div>
            </div>
        </div>
        

        <div class="container-fluid bgwa">
            <div class="container">
              <div class="row mt-2 mb-2">
                
              <div class="col-lg-12 mt-4">
                <h3 class="text-capitalize text-center mb-5">Our Twitter Marketing Services</h3>
              </div>
              
              
    
              <div class="col-lg-12">
                <div class="row">
                  
                  <div class="col-lg-12 mb-3">
                    <div class="rndboxa">
                      <h4>Twitter Strategy Development</h4>
                      <p>We look deep into the market to spot trends, see what rivals do, and understand what people like. This knowledge makes the base of a plan for making content, timing posts, ways to connect with people, and how to check how well things are going.
                      </p>
                    </div>
                  </div>
    
                  
                 
                  <div class="col-lg-12 mb-3">
                    <div class="rndboxa">
                      <h4>Content Creation And Optimization
                      </h4>
                      <p>Our team makes brief and catchy tweets that grab eyes, give worth, and push folks to talk. Be it expert tips, deals, or fun votes, we make sure each tweet fits how your brand sounds and sticks with the people you want to reach.
                      </p>
                    </div>
                  </div>
                  
                  <div class="col-lg-12 mb-3">
                    <div class="rndboxa">
                      <h4>Hashtag Strategy
                      </h4>
                      <p>Hashtags are strong helpers that spread your word and link you with people who like the same stuff. We make a smart hashtag plan with hashtags for your field of work and audience preferences. This makes your tweets easier to find and puts your brand in the right chats.

                      </p>
                    </div>
                  </div>
    
                  
                 
                  <div class="col-lg-12 mb-3">
                    <div class="rndboxa">
                      <h4>Visual Content Enhancement</h4>
                <p>Our talented team generates stunning photographs, moving pics, and short movies that go well with your tweets. Pictures grab people's eyes and also make it easy to get your point across in a few letters.

                </p>
                    </div>
                  </div>
                  
                  <div class="col-lg-12 mb-3">
                    <div class="rndboxa">
                      <h4>Engagement Management</h4>
                        <p>We keep a close eye on your Twitter and answer fast to shout-outs, talk-back, and direct messages.</p>
    
                    </div>
                  </div>

                  <div class="col-lg-12 mb-3">
                    <div class="rndboxa">
                      <h4>Trend Analysis And Participation</h4>
                        <p>We watch for hot topics linked to what you do and send out updates that gets included in these chats. This smart move makes more people see your tweets and shows your brand is in tune and chatty in your area.
                        </p>
    
                    </div>
                  </div>

                  <div class="col-lg-12 mb-3">
                    <div class="rndboxa">
                      <h4>Follower Growth And Community Building</h4>
                        <p>We use simple ways to organically grow your Twitter follower count by talking to people who fit well with your target group.</p>
    
                    </div>
                  </div>

                  <div class="col-lg-12 mb-3">
                    <div class="rndboxa">
                      <h4>Twitter Advertising Management</h4>
                        <p>Our team makes and runs paid ad drives that match your target. We use Twitter's targeting tool to find the right people and make the most of your ad spend.</p>
    
                    </div>
                  </div>

                  <div class="col-lg-12 mb-3">
                    <div class="rndboxa">
                      <h4>Continuous Optimization</h4>
                        <p>We look at how each tweet, engagement tactic, and strategy element does. We make changes based on facts to keep your Twitter ads working well and hitting the mark.
                        </p>
    
                    </div>
                  </div>
                  
    
                </div>
              </div>
              
              </div>
            </div>
          </div>
          @include('layouts.centerform')
          <div class="container-fluid bigboex2 px-lg-2 p-3">
            <div class="container">    
                <div class="row">
                    <div class="col-lg-12">
                        <h3 class="text-center text-black-100 mb-3">What Makes Digital Arabia Different?</h3>
                    </div>
                    
                    <div class="col-lg-6 mb-5">
                        
                        <div class="boxyle"><ul><li class="blim"> Strategic Personalization</li></ul></div>
                        <div class="boxyle"><ul><li class="blim "> Data-Driven Excellence</li></ul></div>
                        <div class="boxyle"><ul><li class="blim "> Engagement with Purpose</li></ul></div>
                        <div class="boxyle"><ul><li class="blim "> Trendsetters, Not Followers</li></ul></div>
                        <div class="boxyle"><ul><li class="blim "> Transparency and Collaboration</li></ul></div>
                        <div class="boxyle"><ul><li class="blim "> Proven Track Record</li></ul></div>
                        <div class="boxyle"><ul><li class="blim "> Your Success, Our Priority</li></ul></div>
                        
                    </div>
                    <div class="col-lg-6 mb-5">
                      <img src="{{asset('img/twtsi1.webp')}}" class="img-fluid" alt="Different">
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
                                        <h3 class="text-capitalize  text-center mb-20">Have a Project in Mind?</h3>
                                          <p class="mb-2">
                                            Are you fired up to use all your brand's power on Twitter? Do you want to grab the strength of data-driven insights, eye-catching posts, and fact-based tips? If you're thinking of a plan and are keen to boost your Twitter ads, Digital Arabia is here for you.
                                            <br><br>
                                            Contact us now. Let's discuss your brand's aspirations for success and how our team at Digital Arabia can assist you in dominating the dynamic realm of Twitter Marketing.
                                            @include('layouts.contatus')
                                          </p>
                                    </div>

                            <h3 class="text-capitalize mt-4 text-center mb-20">Frequently Asked Question   </h3>
                            <div class="accordion mb-4" id="accordionExample">
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                      Is Twitter Marketing good for marketing products for various companies?
                                    </button>
                                  </h2>
                                  <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      Yes, Twitter Marketing is good for marketing products for firms big and small, from new ones to big names. The platform has lots of different users which lets you talk to your main buyers, no matter how big your firm is.
                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                      How do hashtags impact Twitter marketing?
                                    </button>
                                  </h2>
                                  <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      Hashtags sort stuff and help users find conversations on things they like. Using the right hashtag can help more people see your posts, get you more viewers, and up your chats with others.

                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                      How does Twitter Marketing help with looking after buyers?
                                    </button>
                                  </h2>
                                  <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      Twitter Marketing is great for quickly dealing with customer inquiries, concerns, and feedback. Fast answers show you care about making buyers happy and can switch bad times into good ones.
                                    </div>
                                  </div>
                                </div>

                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingfor">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefor" aria-expanded="false" aria-controls="collapsefor">
                                      Can Twitter ads bring in more sales leads?
                                    </button>
                                  </h2>
                                  <div id="collapsefor" class="accordion-collapse collapse" aria-labelledby="headingfor" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      Yes, Twitter Marketing can be a good tool for getting more leads. By posting good content and giving things like e-books or online classes, you can get users to give you their info. This lets you keep talking to leads and build a connection with them.

                                    </div>
                                  </div>
                                </div>

                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingfive">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefive" aria-expanded="false" aria-controls="collapsefive">
                                      How can Digital Arabia help me with Twitter ads?
                                    </button>
                                  </h2>
                                  <div id="collapsefive" class="accordion-collapse collapse" aria-labelledby="headingfive" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      Digital Arabia can guide you in mastering Twitter ads. We're skilled in making strategies and making content, to getting people involved and using data to get better. We understand how Twitter works and adapts to fit what your brand needs, helping you stand out online.
                                    </div>
                                  </div>
                                </div>


                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingsix">
                                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsesix" aria-expanded="false" aria-controls="collapsesix">
                                        Do I need lots of followers to do well in Twitter ads?
                                      </button>
                                    </h2>
                                    <div id="collapsesix" class="accordion-collapse collapse" aria-labelledby="headingsix" data-bs-parent="#accordionExample">
                                      <div class="accordion-body">
                                        Having lots of followers is good, but it's more important to have followers who really care and interact with what you post. We believe in making a group of followers who really like your content and what you have to offer.
                                      </div>
                                    </div>
                                </div>


                                



                            </div>


                            {{-- <div class="dibgr text-center">
                                <h2 class="text-capitalize text-dark mb-20"> Take Your Business To The Next Level With Twitter Marketing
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

