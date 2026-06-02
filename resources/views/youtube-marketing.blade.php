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
   
<section class="inner-header yobaner style-5">
  <div class="container">
      <div class="content">
          
        <h1> Youtube Marketing </h1>
          
      </div>
  </div>
</section>
<!-- ====== end inner-header style-5 ====== -->

<!--Contents-->
<main class="services-details-page style-5">

    <!-- ====== start careers-features ====== -->
    <section class="ser-details section-padding overflow-hidden">
        <div class="container">
            <div class="content">
                <div class="row gx-5">
                    <div class="col-lg-12">
                        <div class="main-info">

                            <h3 class="text-capitalize text-center mb-10"> Why You Need To Be On Youtube?  </h3>
                            <p class="mb-20">
                              Next to its owner, Google, YouTube is the top place to look things up now. Video is a strong way to get more shares and attention, but with YouTube getting over 500 hours of videos every minute, only a few win big. On this site, when your life is out for all to see, you need to be creative, ready to change, and real.

                                <br><br>
                                The fame of the influencer owes a lot to YouTube. They can give out many kinds of video content like reviews, video blogs, tasks, unboxing, and tutorials. Their subscribers will also receive notifications when new videos are up on their page.
                            </p>

                            <h3 class="text-capitalize mb-10 text-center"> Increase Conversions With YouTube Influencers </h3>
                            <p class="mb-20">
                              As buyers want real tips and stories more, teaming up with influencers lets brands use this trust, turning YouTube influencer Marketing into a organic way to get more sales.

                            </p>
                            <ul>
                                <li>Authenticity is Key</li>
                                <li>Targeted Reach</li>
                                <li>Captivating Content</li>
                                <li>Authority and Credibility</li>
                            </ul>
                           
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- new --}}
        <div class="container-fluid bgwa">
            <div class="container">
              <div class="row mb-2">
              <div class="col-lg-12 ">
                <h3 class="text-capitalize text-center mb-0 mb-lg-2">Our YouTube Marketing Services</h3>
                
                <div class="row d-flex justify-content-center">
                  <div class="col-lg-6 my-3 px-4">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/yo1.webp')}}" class="siconsiz" alt="Development">
                        <h4 class=" text-center">Strategy Development</h4>
                        <p class="px-0 px-lg-4">We make a full YouTube plan that fits your target, with ideas for content, when to post, and ways to talk to people.
                        </p>  
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-6 my-3 px-4 ">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/yo2.webp')}}" class="siconsiz" alt="Creation">
                        <h4 class="text-center">Content Creation</h4>
                        <p class="px-0 px-lg-4">Our team makes eye-catching videos that your crowd will like. Our content aims to grab attention and stick in their minds.

                        </p>  
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-6 my-3 px-4 ">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/yo3.webp')}}" class="siconsiz" alt="Optimization">
                        <h4 class="text-center">SEO And Optimization</h4>
                        <p class="px-0 px-lg-4">Being seen is key, and our team makes sure your videos are easy to find online. With good keywords, right tags, and eye-catching titles, we help you get noticed more.

                        </p>
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-6 my-3 px-4 ">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/yo4.webp')}}" class="siconsiz" alt="Titles">
                        <h4 class="text-center">Engaging Thumbnails And Titles</h4>
                        <p class="px-0 px-lg-4">Our team creates thumbnails and titles that make people want to watch, so your content pops out amid other videos.

                        </p>
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-6 my-3 px-4 ">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/yo5.webp')}}" class="siconsiz" alt="Engagement">
                        <h4 class="text-center">Audience Engagement</h4>
                        <p class="px-0 px-lg-4">We talk back to comments, initiate conversations, and push viewers to join in, making them feel part of a group and loyal.

                        </p>
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-6 my-3 px-4 ">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/yo6.webp')}}" class="siconsiz" alt="Marketing">
                        <h4 class="text-center">Influencer Marketing</h4>
                        <p class="px-0 px-lg-4">We work with YouTube influencers whose fans fit your kind of people. They can give an honest endorsement to your brand, boosting action and sales.
                        </p>
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-6 my-3 px-4 ">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/yo7.webp')}}" class="siconsiz" alt="Advertising">
                        <h4 class="text-center">Paid Advertising</h4>
                        <p class="px-0 px-lg-4">We build and handle paid campaigns to make your brand more known. From in-stream ads to discovery ads, we craft plans that meet your needs and what you can spend.
                        </p>
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-6 my-3 px-4 ">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/yo8.webp')}}" class="siconsiz" alt="Reporting">
                        <h4 class="text-center">Analytics And Reporting</h4>
                        <p class="px-0 px-lg-4">We give you full updates on how you're doing on YouTube, showing how our plans work, content engagement, and conversion rates.

                        </p>
                      </div>  
                    </div>    
                  </div>


                </div>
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
                                    <h3 class="text-capitalize mt-4 text-center mb-10">How we are different from others?</h3>
                                    <p class="mb-20">
                                      We don't just go with what's in; we start new things. We don't just carry out plans; we make dreams real. If you need a partner that introduces new strategies, plans and passion, Digital Arabia is the change you've been looking for.

                                        <br><br>
                                        The intelligent members of our team pay attention to every minute detail in every video we create. We never miss a step in making or sharing the video, not even when we're overwhelmed. Our job is to take care of your brand's buzz with new tech and smart ideas. With our on-demand YouTube marketing services, your brand can bloom with our know-how.

                                    </p>
                                    
                                    <div class="row">
                                        <div class="col-lg-6 mb-1">
                                            
                                            <div class="bigboex mb-2"><ul><li class="blim"> Strategic Innovation</li></ul></div>
                                            <div class="bigboex mb-2"><ul><li class="blim ">Experianced Team</li></ul></div>
                                            <div class="bigboex mb-2"><ul><li class="blim ">Tailored Approach</li></ul></div>
                                            <div class="bigboex mb-2"><ul><li class="blim "> Local Expertise, Global Vision</li></ul></div>
                                            <div class="bigboex mb-2"><ul><li class="blim "> Creativity that Connects</li></ul></div>
                                            <div class="bigboex mb-2"><ul><li class="blim "> Results That Resonate</li></ul></div>
                                        </div>
                                        <div class="col-lg-6 mb-1">
                                          <img src="{{asset('img/yousi1.webp')}}" class="img-fluid" alt="Innovation">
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
                                    
                                   
                                    <div class="dibgr text-center mb-4 mt-4">
                                    <h3 class="text-capitalize mt-2 mb-10">Your Youtube Marketing Partner</h3>
                                    <p class="mb-20">
                                      Boost your name with Digital Arabia – your dedicated YouTube marketing partner. We mix creative brilliance and strategic precision to make eye-catching videos that pull in viewers, get them talking, and crank up sales. Let us lead you in making the most of YouTube to lift your brand's story sky-high with clout and effect.
                                      @include('layouts.contatus')
                                    </p>
                                    </div>

                                    <h3 class="text-capitalize mt-4 text-center mb-20">Frequently Asked Question</h3>
                            <div class="accordion mb-4" id="accordionExample">
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                      Is YouTube marketing a fit for all business types?

                                    </button>
                                  </h2>
                                  <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      Yes, YouTube marketing can help lots of businesses, big or small. Visuals allow businesses to display products, teach things, and talk to people, which makes it a good tool for many fields.
                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                      What kinds of videos are good for YouTube marketing?

                                    </button>
                                  </h2>
                                  <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      Many videos do well on YouTube, like product showcases, step-by-step instructions, learning clips, daily life videos, entertaining pursuits, and sneak peeks. Make videos that your viewers find interesting and helpful.

                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                      How do I make my YouTube videos easy to find?
                                    </button>
                                  </h2>
                                  <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      To make videos easier to find, choose good titles, descriptions, and tags with the right words. Make catchy thumbnails, add captions, and encourage engagement by asking for likes, comments, and shares.
                                    </div>
                                  </div>
                                </div>

                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingfor">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefor" aria-expanded="false" aria-controls="collapsefor">
                                      Can YouTube marketing boost my brand's search rank?

                                    </button>
                                  </h2>
                                  <div id="collapsefor" class="accordion-collapse collapse" aria-labelledby="headingfor" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      Yes, YouTube videos can push up your brand's search rank. Google shows YouTube videos in its search results, which lets more people find your content.

                                    </div>
                                  </div>
                                </div>

                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingfive">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefive" aria-expanded="false" aria-controls="collapsefive">
                                      How can YouTube marketing lead to more sales?
                                    </button>
                                  </h2>
                                  <div id="collapsefive" class="accordion-collapse collapse" aria-labelledby="headingfive" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      YouTube can boost sales by making connections and trust with viewers. Helpful videos can get people to your site, show them what you sell, and maybe get them to buy.

                                    </div>
                                  </div>
                                </div>


                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingsix">
                                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsesix" aria-expanded="false" aria-controls="collapsesix">
                                        How do I pick the best YouTube influencers for my brand?

                                      </button>
                                    </h2>
                                    <div id="collapsesix" class="accordion-collapse collapse" aria-labelledby="headingsix" data-bs-parent="#accordionExample">
                                      <div class="accordion-body">
                                        Pick influencers by looking at those who match your brand's feel, audience, and area. Find influencers with active and fitting followers and start a two-way deal that helps you both.
                                      </div>
                                    </div>
                                </div>


                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingsvn">
                                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsesvn" aria-expanded="false" aria-controls="collapsesvn">
                                        How can Digital Arabia boost my YouTube marketing?

                                      </button>
                                    </h2>
                                    <div id="collapsesvn" class="accordion-collapse collapse" aria-labelledby="headingsvn" data-bs-parent="#accordionExample">
                                      <div class="accordion-body">
                                        Digital Arabia is your go-to for YouTube marketing. We're good at making and tuning content, working with influencers, checking numbers, and creating full web plans that make your brand pop online.
                                      </div>
                                    </div>
                                </div>



                            </div>


                            {{-- <div class="dibgr text-center">
                                <h2 class="text-capitalize text-dark mb-20"> Take Your Business To The Next Level With Youtube Marketing Services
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

