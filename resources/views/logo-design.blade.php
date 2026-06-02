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

<section class="inner-header logbaner style-5">
  <div class="container">
      <div class="content">
          
        <h1> Premium Logo Design Company <br> Dubai Since 2016 </h1>
        <h5>Convert your brand identity to logo with our stunning logo designers.</h5>
          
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

                            
                            <p class="mb-20">
                              Digital Arabia is the Best Logo Design Company Dubai with over 60 professional logo designers. We committed to delivering stunning eye catchy logos to every client's individual needs and preferences. Our professional designers are dedicated to creating logos that not only capture attention but also tell a deep story about your brand with symbols.
                            </p>
                            <p class="mb-20">
                              We know the logo is a picture that shows what your business stands for, its vibe, and what it aims to do. The heart of your work gets turned into an eye-catching logo by our strong drive for fresh ideas and creative ways, making sure it sticks in people's minds.

                            </p>
                            <p class="mb-40">
                              Our creative designers come with millions of logo designing ideas and so far 200+ clients have benefited from us! We assure your brand logo image will attract your target audience and stand the test of time. 

                            </p>

                            <h3 class="text-capitalize text-center mb-20"> Why should you trust Digital Arabia to create a logo?</h3>
                            <p>Firstly we ask the client needs, preferable logo colour, font type then selecting the right type of logo for your brand, whether you prefer 2D or 3D designs we also give the exact design you expect.</p>
                            <div class="row pb-5">
                              <div class="col-lg-3 p-0 mb-3"><div class="xsh bg-white text-center"><img src="{{asset('img/sicon/l2.webp')}}" class="siconsiz" alt="Innovative"> <br> <h4 class="px-2"> Innovative Approach</h4></div></div>
                              <div class="col-lg-3 p-0 mb-3"><div class="xsh bg-white text-center"><img src="{{asset('img/sicon/l3.webp')}}" class="siconsiz" alt="Customization"> <br> <h4>Customization to Your Brand</h4></div></div>
                              <div class="col-lg-3 p-0 mb-3"><div class="xsh bg-white text-center"><img src="{{asset('img/sicon/l4.webp')}}" class="siconsiz" alt="Strategic"> <br> <h4>Strategic Thinking</h4></div></div>
                              <div class="col-lg-3 p-0 mb-3"><div class="xsh bg-white text-center"><img src="{{asset('img/sicon/l7.webp')}}" class="siconsiz" alt="Timely"> <br> <h4>Timely Delivery</h4></div></div>
                              <div class="col-lg-3 p-0 mb-3"><div class="xsh bg-white text-center"><img src="{{asset('img/sicon/l1.webp')}}" class="siconsiz" alt="Expert"> <br> <h4>Expert knowledge <br> and Experience </h4></div></div>

                              <div class="col-lg-3 p-0 mb-3"><div class="xsh bg-white text-center"><img src="{{asset('img/sicon/l5.webp')}}" class="siconsiz" alt="Transparent"> <br> <h4>Transparent <br> Communication</h4></div></div>
                              <div class="col-lg-3 p-0 mb-3"><div class="xsh bg-white text-center"><img src="{{asset('img/sicon/l6.webp')}}" class="siconsiz" alt="Flexible"> <br> <h4>Flexible and <br> strong Designs</h4></div></div>
                              <div class="col-lg-3 p-0 mb-3"><div class="xsh bg-white text-center"><img src="{{asset('img/sicon/l8.webp')}}" class="siconsiz" alt="brands"> <br> <h4>We grow brands, not just make logos</h4></div></div>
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
                  <h3 class="text-capitalize text-center mb-20"> How do we tailor our logo design company dubai services?</h3>
                  <div class="row d-flex justify-content-center">
                    <div class="col-lg-12 my-3 px-4">
                      <div class="row xsh pt-1">
                        <div class="col-lg-2 m-auto text-center"><img src="{{asset('img/sicon/l9.webp')}}" class="siconsiz2" alt="Knowledge"></div>  
                        <div class="col-lg-10 m-lg-auto m-0">
                          <h4 class="text-lg-start text-center">Deep Brand Knowledge</h4>
                          <p>We start by learning about your brand's world. Our team of logo designers studies hard to know your brand's past, what it stands for, who it wants to reach, and the field it plays in.  </p>  
                        </div>  
                      </div>    
                    </div>

                    <div class="col-lg-12 my-3 px-4 ">
                      <div class="row xsh pt-1">
                        <div class="col-lg-2 m-auto text-center"><img src="{{asset('img/sicon/l10.webp')}}" class="siconsiz2" alt="Together"></div>  
                        <div class="col-lg-10 m-lg-auto m-0">
                          <h4 class="text-lg-start text-center">Working Together</h4>
                          <p>We think working together is key. We team up with you to get what you see for the logo, what you aim to do, and what you hope for. Your thoughts are key on the path to make a logo.

                          </p>  
                        </div>  
                      </div>    
                    </div>

                    <div class="col-lg-12 my-3 px-4 ">
                      <div class="row xsh pt-1">
                        <div class="col-lg-2 m-auto text-center"><img src="{{asset('img/sicon/l11.webp')}}" class="siconsiz2" alt="Designs"></div>  
                        <div class="col-lg-10 m-lg-auto m-0">
                          <h4 class="text-lg-start text-center">Unique Designs for You</h4>
                          <p>No two brands are the same, so logos shouldn't be, either. Our creators make many logo ideas, all to show the different sides of your brand.

                          </p>
                        </div>  
                      </div>    
                    </div>

                    <div class="col-lg-12 my-3 px-4 ">
                      <div class="row xsh pt-1">
                        <div class="col-lg-2 m-auto text-center"><img src="{{asset('img/sicon/l12.webp')}}" class="siconsiz2" alt="Creation"></div>  
                        <div class="col-lg-10 m-lg-auto m-0">
                          <h4 class="text-lg-start text-center">Step-by-Step Creation</h4>
                          <p>What you say matters. We listen to your thoughts and change the designs as per what you say. This step-by-step way makes sure the final logo shows what your brand is about.
                          </p>
                        </div>  
                      </div>    
                    </div>

                    <div class="col-lg-12 my-3 px-4 ">
                      <div class="row xsh pt-1">
                        <div class="col-lg-2 m-auto text-center"><img src="{{asset('img/sicon/l13.webp')}}" class="siconsiz2" alt="Choice"></div>  
                        <div class="col-lg-10 m-lg-auto m-0">
                          <h4 class="text-lg-start text-center">Color Meaning and Font Choice</h4>
                          <p>We pick colors that fit your brand's feel and stir the right feelings. Just as carefully, we choose fonts that show your brand's style and voice.
                          </p>
                        </div>  
                      </div>    
                    </div>

                    <div class="col-lg-12 my-3 px-4 ">
                      <div class="row xsh pt-1">
                        <div class="col-lg-2 m-auto text-center"><img src="{{asset('img/sicon/l14.webp')}}" class="siconsiz2" alt="Picks"></div>  
                        <div class="col-lg-10 m-lg-auto m-0">
                          <h4 class="text-lg-start text-center">Smart Design Picks</h4>
                          <p>Every part of your logo is picked with a smart plan. From shapes that send clear signs to match your brand's voice, our designs are made with care to talk well to your audience.</p>  
                        </div>  
                      </div>    
                    </div>

                    <div class="col-lg-12 my-3 px-4 ">
                      <div class="row xsh pt-1">
                        <div class="col-lg-2 m-auto text-center"><img src="{{asset('img/sicon/l15.webp')}}" class="siconsiz2" alt="Approach"></div>  
                        <div class="col-lg-10 m-lg-auto m-0">
                          <h4 class="text-lg-start text-center">Consultative Approach</h4>
                          <p>All through the work, we talk with you, explaining why we chose certain designs and helping you make choices. Making you happy and your satisfaction is very important to us.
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
            <div class="container-fluid bgwa pt-lg-auto pt-0">
              <div class="container">
                <div class="row mt-lg-2 mt-0 mb-2">
                  
                <div class="col-lg-12 mt-lg-4 mt-0">
                  <h3 class="text-capitalize text-center mb-5"> How We Make Your Logo?</h3>
                </div>
                
                

                <div class="col-lg-12">
                  <div class="row">
                    
                    <div class="col-lg-6 mb-2">
                      <div class="rndboxa mihe">
                        <h4>Learning and Studying</h4>
                        <p>We start by deep diving into your company's story, what it stands for, and what it aims for. We look at your work field, those you compete with, and the people you want to attract to get the full picture.
                        </p>
                      </div>
                    </div>

                    
                    <div class="col-lg-6 mb-2">
                      <div class="rndboxa mihe">
                        <h4>Thinking and Making Ideas
                        </h4>
                        <p>With knowledge in hand, our designers think up and shape ideas. We make many logo plans, each made to show what your company is about and its charm.
                        </p>
                      </div>
                    </div>
                    
                    <div class="col-lg-6 mb-2">
                      <div class="rndboxa mihe">
                        <h4>Drawing and Picturing
                        </h4>
                        <p>Our artists turn ideas from simple drawings into full digital pictures. Picturing the logo in use helps us polish and pick the one that fits your company best.
                        </p>
                      </div>
                    </div>

                    
                    
                    <div class="col-lg-6 mb-2">
                      <div class="rndboxa mihe">
                        <h4>Making Better and Trying Again</h4>
                  <p>Your thoughts matter to us. We work with you, adding what you think and want to the logo. Doing this over and over makes sure the logo we end up with is something we both built.

                  </p>
                      </div>
                    </div>
                    
                    <div class="col-lg-6 mb-2">
                      <div class="rndboxa mihe">
                        <h4>Picking Fonts and Colors
                        </h4>
                  <p>The right font and color are key to show your company's feel. We choose ones that go with your company's voice and speak to your people.</p>

                      </div>
                    </div>

                    
                    
                    <div class="col-lg-6 mb-2">
                      <div class="rndboxa mihe">
                        <h4>Wrapping Up and Delivery</h4>
                      <p>Once we've paid attention to every little thing, we give you the logo that shows your company's heart. We make sure the logo is all set to be seen everywhere your company shows up.
                      </p>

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
                      <h3 class="text-capitalize text-white text-center mb-20"> What makes our way of making logos stand out?
                      </h3>
                  </div>
                  <div class="col-lg-6 text-white">
                    <div class="gtbs"><span><i class="fas fa-check-circle"></i></span> Knowing the Brand</div>
                    <div class="gtbs"><span><i class="fas fa-check-circle"></i></span> Creative Storytelling</div>
                    <div class="gtbs"><span><i class="fas fa-check-circle"></i></span> Working Together
                    </div>
                    <div class="gtbs"><span><i class="fas fa-check-circle"></i></span> Smart Blend</div>
                    <div class="gtbs"><span><i class="fas fa-check-circle"></i></span> Innovation with Tradition
                    </div>
                    <div class="gtbs"><span><i class="fas fa-check-circle"></i></span> Feeling a Connection</div>
                  </div>
                  <div class="col-lg-6">
                    <img src="{{asset('img/logosid1.webp')}}" class="img-fluid" alt="Connection">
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
                              <h2 class="text-capitalize text-dark mb-20">  Get in Touch Right Away! </h2>
                              <p>Reach out to Digital Arabia now and see the big change when our logo creations give your brand a new look, share its tale, and stick in the minds of your viewers. Pick Digital Arabia, the top Logo Design Company Dubai that goes beyond the usual and turns ordinary into extraordinary expressions of your brand.
                                @include('layouts.contatus')
                              </p>

                              
                          </div>
                            <h3 class="text-capitalize text-center mb-20"> Frequently Asked Question</h3>
                            <div class="accordion mb-4" id="accordionExample">
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                      How many ways can you use the logos from Digital Arabia?

                                    </button>
                                  </h2>
                                  <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      Our logos can be used in many ways and places. They work well on computer screens, printed stuff, signs, or things you sell. Our logos keep their strong look everywhere.
                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                      Can Digital Arabia make my old logo look new?
                                    </button>
                                  </h2>
                                  <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      Sure can. Our team is great at updating logos and giving them a new style. We can make your old logo look fresh but still keep its main feel, so it fits with today's design looks.
                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                      What if I don't know what I want my logo to look like?
                                    </button>
                                  </h2>
                                  <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      No problem! Our skilled designers will help you out. We'll learn about what your brand means, what's important to it, and what you want to do. Then we'll show you design ideas that go with your brand's story.

                                    </div>
                                  </div>
                                </div>

                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefor" aria-expanded="false" aria-controls="collapsefor">
                                      How do I start making a logo with Digital Arabia?
                                    </button>
                                  </h2>
                                  <div id="collapsefor" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      Easy! Just get in touch with us on our site, by email, or by phone. We will set up a talk to learn about your brand and what you want. Then, we'll show you how to begin making your logo.
                                    </div>
                                  </div>
                                </div>

                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingfiv">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefiv" aria-expanded="false" aria-controls="collapsefiv">
                                      Can I ask for changes to the logo design if I want to?
                                    </button>
                                  </h2>
                                  <div id="collapsefiv" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      Yes. We want you to love your logo. We work with you and listen to your ideas. You can tell us what you think and ask for changes until the logo is just right for you.
                                    </div>
                                  </div>
                                </div>

                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingsix">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsesix" aria-expanded="false" aria-controls="collapsesix">
                                      Do I own the logo after it's done?
                                    </button>
                                  </h2>
                                  <div id="collapsesix" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      Yes, when you finish paying for it, the logo and all the legal rights to it are yours. You can use it for all the things that show off your brand.



                                    </div>
                                  </div>
                                </div>
                              </div>





                              <div class="dibgr text-center">
                                <h2 class="text-capitalize text-dark mb-20"> Let’s Design Your Dream Business Logo Together! Today! </h2>
                                <p class="mb-10 text-center">
                                    Give us a call or share the details via email to hear from our team within the next 24 hours.
                                </p>
                                <a href="#" class="btn btn-primary">Call Us</a>
                                <a href="#" class="btn btn-primary">Email Us</a>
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

