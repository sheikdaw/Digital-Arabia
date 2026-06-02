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

<section class="inner-header wbbaner style-5">
  <div class="container">
      <div class="content">
          
        <h1> Website Maintenance </h1>
          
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
                              We at Digital Arabia are aware that maintaining your internet presence is a significant asset. We take delight in ensuring that your website continues to be a potent instrument for the expansion of your business as a top provider of web maintenance services.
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
                <h3 class="text-capitalize text-center mb-20"> What do our website maintenance services include?</h3>
                <div class="row d-flex justify-content-center">
                  <div class="col-lg-4 col-6 my-3 px-lg-4 px-2">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/wm1.webp')}}" class="siconsiz" alt="Website">
                        <h4 class=" text-center">Website Security Services</h4>
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-4 col-6 my-3 px-lg-4 px-2 ">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/wm2.webp')}}" class="siconsiz" alt="Maintenance">
                        <h4 class="text-center">Custom Website Maintenance Service</h4>
                        </p>  
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-4 col-6 my-3 px-lg-4 px-2 ">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/wm3.webp')}}" class="siconsiz" alt="Website">
                        <h4 class="text-center">Ecommerce Website Maintenance Service</h4>
                        </p>
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-4 col-6 my-3 px-lg-4 px-2 ">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/wm3.webp')}}" class="siconsiz" alt="Maintenance">
                        <h4 class="text-center">Full Web Maintenance</h4>
                        </p>
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-4 col-6 my-3 px-lg-4 px-2 ">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/wm5.webp')}}" class="siconsiz" alt="maintenance">
                        <h4 class="text-center">WordPress maintenance</h4>
                        </p>
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-4 col-6 my-3 px-lg-4 px-2 ">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/wm6.webp')}}" class="siconsiz" alt="Repairs">
                        <h4 class="text-center">Site Updates and Repairs</h4>
                        </p>
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-4 col-6 my-3 px-lg-4 px-2 ">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/wm7.webp')}}" class="siconsiz" alt="Services">
                        <h4 class="text-center">Managed Support Services</h4>
                        </p>
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-4 col-6 my-3 px-lg-4 px-2 ">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/wm8.webp')}}" class="siconsiz" alt="Optimization">
                        <h4 class="text-center">Optimization and Speed</h4>
                        </p>
                      </div>  
                    </div>    
                  </div>
                  
                   <div class="col-lg-4 col-6 my-3 px-lg-4 px-2 ">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/wm4.webp')}}" class="siconsiz" alt="support">
                        <h4 class="text-center">Tech support</h4>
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
              <div class="row mt-0 mt-lg-2 mb-2">
              <div class="col-lg-12 mt-0 mt-lg-4">
                <h3 class="text-capitalize text-center mb-20"> What regular updates Our maintenance services include?</h3>
                <div class="row d-flex justify-content-center">
                  <div class="col-lg-3 col-6 my-3 px-4">
                    <div class="row xsh2">
                      <div class="col-lg-12  text-center">
                          <h4 class=" text-center">Product or service updates
                          </h4>
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-3 col-6 my-3 px-4">
                    <div class="row xsh2">
                      <div class="col-lg-12  text-center">
                          <h4 class=" text-center">Online specials </h4>
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-3 col-6 my-3 px-4">
                    <div class="row xsh2">
                      <div class="col-lg-12  text-center">
                          <h4 class=" text-center">Interactivity maintenance </h4>
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-3 col-6 my-3 px-4">
                    <div class="row xsh2">
                      <div class="col-lg-12  text-center">
                          <h4 class=" text-center">Performance Optimization </h4>
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-3 col-6 my-3 px-4">
                    <div class="row xsh2">
                      <div class="col-lg-12  text-center">
                          <h4 class=" text-center">Fixes & Improvements </h4>
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-3 col-6 my-3 px-4">
                    <div class="row xsh2">
                      <div class="col-lg-12  text-center">
                          <h4 class=" text-center">Hack & Virus Proof </h4>
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-3 col-6 my-3 px-4">
                    <div class="row xsh2">
                      <div class="col-lg-12  text-center">
                          <h4 class=" text-center">Content & Backup </h4>
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-3 col-6 my-3 px-4">
                    <div class="row xsh2">
                      <div class="col-lg-12  text-center">
                          <h4 class=" text-center">Functionality Check </h4>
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
              <div class="row justify-content-center mt-0 mt-lg-2 mb-2">
              <div class="col-lg-12 mt-0 mt-lg-4">
                <h3 class="text-capitalize text-center mb-20"> Benefits Of Opting For Our Website Maintenance Services</h3>
                <div class="row d-flex justify-content-center">
                  <div class="col-lg-4 my-3 px-4">
                    <div class="row xsh2">
                      <div class="col-lg-12  text-center">
                          <h4 class=" text-center">Website Analytics </h4>
                          <p>We thoroughly analyse your website using several analytics technologies in search of various metrics.</p>
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-4 my-3 px-4">
                    <div class="row xsh2">
                      <div class="col-lg-12  text-center">
                          <h4 class=" text-center">Fast Turnaround </h4>
                          <p>We understand the importance of a website, and our services include promised turnaround times.</p>
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-4 my-3 px-4">
                    <div class="row xsh2">
                      <div class="col-lg-12  text-center">
                          <h4 class=" text-center">Content Updates</h4>
                          <p>The most important component of your website is its content, which we analyse and update as needed.</p>
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-4 my-3 px-4">
                    <div class="row xsh2">
                      <div class="col-lg-12  text-center">
                          <h4 class=" text-center">Professional Service </h4>
                          <p>We take care of all the headaches associated with managing your website by offering professional website maintenance services.</p>
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-4 my-3 px-4">
                    <div class="row xsh2">
                      <div class="col-lg-12  text-center">
                          <h4 class=" text-center">Certified Specialists </h4>
                          <p>Our team comprises certified website maintenance specialists who work by adhering to various standards.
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
          <div class="container-fluid bgwa">
            <div class="container">
              <div class="row mb-4">
                  <div class="col-lg-12 text-center m-0">
                      <h3 class="text-capitalize">Why Should You Choose Digital Arabia?

                      </h3>
                  </div>
                 
                  </div>
                  <div class="row">
                      
                      <div class="col-lg-12 mb-2">
                        <div class="rndboxa">
                          <h4>High-Quality Service</h4>
                          <p>A company like ours that offers website maintenance services always takes customer satisfaction extremely seriously. We don't skimp on quality and guarantee complete satisfaction with our services. We are aware of our client's demands and offer solutions that help them achieve their goals.
                          </p>
                        </div>
                      </div>
  
                      
                      <div class="col-lg-12 mb-2">
                        <div class="rndboxa">
                          <h4>Quick Support
                          </h4>
                          <p>Our web maintenance services are simple to use and provide prompt assistance for your company. Through straightforward contact methods like chats, phone conversations, Skype, emails, and our own Project Management System, you can quickly get in touch with our professionals.
                          </p>
                        </div>
                      </div>
  
                      <div class="col-lg-12 mb-2">
                        <div class="rndboxa">
                          <h4>Affordable Services
                          </h4>
                          <p>We favour win-win outcomes, so we've made our site maintenance services reasonable for a variety of enterprises. You can select from various plans to easily access a wide range of website maintenance services.
                          </p>
                        </div>
                      </div>
  
                      
                      <div class="col-lg-12 mb-2">
                        <div class="rndboxa">
                          <h4>Well-Experienced Team</h4>
                    <p>Our tech experts have a lot of skills and experience. They are knowledgeable about the most important technical aspects of websites and provide clients with the best solutions. As your website maintenance firm, we efficiently meet your needs.
                    </p>
                        </div>
                      </div>


                      <div class="col-lg-12 mb-2">
                        <div class="rndboxa">
                          <h4>Hassle-Free Process
                          </h4>
                          <p>Our experts provide hassle-free website maintenance, and they communicate with you frequently throughout the process. They also respond to your questions and offer prompt support anytime you need it. You get timely assistance from our professionals to fix your problems.
                          </p>
                        </div>
                      </div>

                      <div class="col-lg-12 mb-2">
                        <div class="rndboxa">
                          <h4>Regular Updates</h4>
                    <p>To ensure that your website is completely secure and user-friendly, our developers regularly update it. Whether you want to rapidly add photographs, edit a link, remove a copy of a page, or do anything else, our specialists can help. We provide end-to-end maintenance services because we are a comprehensive web maintenance company.
                    </p>
                        </div>
                      </div>

                      
  
                      
  
                    </div>
                </div>
              </div>
        {{-- end new --}}

            <div class="container-fluid bgwa">
              
                  <div class="container">
                    <div class="content">
                        <div class="row gx-5">
                            <div class="col-lg-12">
                                <div class="main-info">
                            <h3 class="text-capitalize text-center mb-10"> Why Your Website Needs Maintenance? </h3>

                            <p class="mb-20">
                                One of your essential needs is to present your company to potential customers. You can use it to propel your company's expansion and growth. You must have a website to accomplish this. You require a fully functional and built website. To get it done according to your niche, contact a website development business. You have a better chance of expanding your potential audience after your website is complete. However, your work is not yet finished; you still need to periodically review it to see if there are any problems.

                            </p>
                            <ul>
                                <li>You'll benefit from increased traffic as a result</li>
                                <li>You'll be able to start using new ideas right away</li>
                                
                            </ul>

                            <div class="dibgr text-center mb-4 mt-4">
                            <h3 class="text-capitalize mb-10"> Our Way of Work </h3>

                              <p class="mb-20">
                                Our Web Maintenance company services entail analysis work that keeps your website and its content current with emerging trends even years after it was created. Call US NOW to get a website maintenance plan!
                                @include('layouts.contatus')
                              </p>
                            </div>

                            <h3 class="text-capitalize mt-4 text-center mb-20">Frequently Asked Question   </h3>
                            <div class="accordion mb-4" id="accordionExample">
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                        Why is web maintenance important?
                                    </button>
                                  </h2>
                                  <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        Web maintenance is essential to keep your website up-to-date, secure, and user-friendly. Regular maintenance ensures that your website remains relevant in the ever-changing digital landscape.
                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                        How often should I perform web maintenance?
                                    </button>
                                  </h2>
                                  <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        The frequency of web maintenance depends on factors like the complexity of your website, the volume of content updates, and the level of security required. Generally, regular monthly or quarterly maintenance is recommended.

                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                        Can I perform web maintenance on my own?
                                    </button>
                                  </h2>
                                  <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        While some basic maintenance tasks can be done by website owners, comprehensive web maintenance requires technical expertise. A professional web maintenance company ensures that all aspects are addressed properly.
                                    </div>
                                  </div>
                                </div>

                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingfour">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefour" aria-expanded="false" aria-controls="collapsefour">
                                        How does web maintenance improve website security?
                                    </button>
                                  </h2>
                                  <div id="collapsefour" class="accordion-collapse collapse" aria-labelledby="headingfour" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        Web maintenance involves applying security patches, updating software, and implementing security measures to safeguard your website against threats, vulnerabilities, and cyberattacks.
                                    </div>
                                  </div>
                                </div>

                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingfive">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefive" aria-expanded="false" aria-controls="collapsefive">
                                        Will my website's design be altered during maintenance?
                                    </button>
                                  </h2>
                                  <div id="collapsefive" class="accordion-collapse collapse" aria-labelledby="headingfive" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        Maintenance tasks like updating software and plugins may not affect the design. However, if design updates are necessary, a reputable web maintenance company will inform you and discuss any changes before implementation.
                                    </div>
                                  </div>
                                </div>


                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingsix">
                                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsesix" aria-expanded="false" aria-controls="collapsesix">
                                        Can web maintenance improve my website's performance?
                                      </button>
                                    </h2>
                                    <div id="collapsesix" class="accordion-collapse collapse" aria-labelledby="headingsix" data-bs-parent="#accordionExample">
                                      <div class="accordion-body">
                                        Yes, web maintenance includes performance optimization tasks like image compression, cache management, and code optimization, which can significantly improve your website's loading speed and overall performance.
                                      </div>
                                    </div>
                                  </div>
                                  <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingsvn">
                                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsesvn" aria-expanded="false" aria-controls="collapsesvn">
                                        Can web maintenance improve user experience?

                                      </button>
                                    </h2>
                                    <div id="collapsesvn" class="accordion-collapse collapse" aria-labelledby="headingsvn" data-bs-parent="#accordionExample">
                                      <div class="accordion-body">
                                        Absolutely. Performance optimization, bug fixes, and content updates—all part of web maintenance—contribute to a smoother and more enjoyable user experience.
                                      </div>
                                    </div>
                                  </div>
                            </div>


                            {{-- <div class="dibgr text-center">
                                <h2 class="text-capitalize text-dark mb-20"> Take Your Business To The Next Level With Custom Web Development Services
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

