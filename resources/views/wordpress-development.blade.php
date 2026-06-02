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
<section class="inner-header wpbaner style-5">
  <div class="container">
      <div class="content">
          
        <h1> WordPress Development </h1>
          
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

                            
                            <p class="mb-10">
                              We elevate WordPress development by creating digital experiences that expertly balance creativity, usability, and beauty. Join us in order to explore the world of WordPress and learn how Wordpress Development company Digital Arabia is changing the way that websites are developed.
                            </p>

                           
                        </div>
                        <div class="main-info">
                        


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
            <h3 class="text-capitalize text-center mb-20"> Why Choose Us?</h3>
            <div class="row d-flex justify-content-center">
              <div class="col-lg-6 my-3 px-4">
                <div class="row xsh">
                 
                  <div class="col-lg-12">
                    <h4 class=" text-center">Performant Outputs</h4>
                    <p>All of the websites we create are incredibly quick and well-optimized. We make sure that all best practises are adhered properly during the creation of a custom WordPress site, increasing user interaction and conversion. </p>  
                  </div>  
                </div>    
              </div>

              <div class="col-lg-6 my-3 px-4 ">
                <div class="row xsh">
                   
                  <div class="col-lg-12">
                    <h4 class=" text-center">Simple, Clean & Functional Websites</h4>
                    <p>We make use of sophisticated frameworks. Our coding procedures are clearly documented using widely used naming standards. That is what you might expect from a reliable WordPress website development company.
                    </p>  
                  </div>  
                </div>    
              </div>

              <div class="col-lg-6 my-3 px-4 ">
                <div class="row xsh">
                  
                  <div class="col-lg-12">
                    <h4 class=" text-center">SEO Web Solutions</h4>
                    <p>Our basic SEO implementation, which is search engine-optimized, consists of header tags, meta tags, image optimisation, Alt text, etc., followed by strategies that enable more effective execution. Without any further work, this jumpstarts marketing. 
                    </p>
                  </div>  
                </div>    
              </div>

              <div class="col-lg-6 my-3 px-4 ">
                <div class="row xsh">
                    
                  <div class="col-lg-12">
                    <h4 class=" text-center">Tech For Non-Tech</h4>
                    <p>Due of its usability, WordPress powers 43% of the internet. Additionally, as a skilled WordPress website development company, we create websites with user-friendly interfaces that are easy, dynamic, and welcoming to all visitors.
                    </p>
                  </div>  
                </div>    
              </div>

              <div class="col-lg-6 my-3 px-4 ">
                <div class="row xsh">
                  
                  <div class="col-lg-12">
                    <h4 class=" text-center">Seamlessly Upgradeable & Secure</h4>
                    <p>Our websites can be readily upgraded and are immune to cyberattacks. To keep the website safe and secure, we adhere to the proper file permissions, spam prevention, form validations, configuration settings, etc.</p>
                  </div>  
                </div>    
              </div>

              

            </div>
            

            

            
          </div>
          
          
          
          </div>
        </div>
      </div>


      <div class="container-fluid bigboex2 px-lg-2 p-3">
        <div class="container">    
            <div class="row">
                <div class="col-lg-12">
                    <h2 class="text-center mb-3">WordPress Development Services We Offer</h2>
                </div>
                
                <div class="col-lg-6 mb-5">
                    
                    <div class="boxyle"><ul><li class="blim"> Custom WordPress Website Development</li></ul></div>
                    <div class="boxyle"><ul><li class="blim ">Theme Development & Customization</li></ul></div>
                    <div class="boxyle"><ul><li class="blim ">WordPress Plugin Development Services</li></ul></div>
                    <div class="boxyle"><ul><li class="blim "> Blog Development</li></ul></div>
                    <div class="boxyle"><ul><li class="blim "> API Integration & Customization</li></ul></div>
                </div>
                <div class="col-lg-6 mb-5 ">
                  <img src="{{asset('img/wordpsi1.webp')}}" class="img-fluid" alt="WordPress Development">
                </div>
            </div>
        </div>
    </div>


    <div class="container-fluid py-3 bg-dark">
        <div class="container">
            <div class="row gx-5">
                <div class="col-lg-12">
                    <div class="main-info">

                        
                       

                        <h3 class="text-capitalize text-white text-center mt-2 mb-2"> Benefits Of Our WordPress Development Services</h3>
                        <div class="row">
                          <div class="col-lg-4 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/wo1.webp')}}" class="siconsiz" alt="Maintenance"> <br> <h4 class="text-dark">Maintenance</h4><p>Get trustworthy help with managing and maintenance services.</p></div></div>
                          <div class="col-lg-4 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/wo2.webp')}}" class="siconsiz" alt="Upgradation"> <br> <h4>Upgradation</h4><p>We assist you in easily updating your WordPress website.</p></div></div>
                          <div class="col-lg-4 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/wo3.webp')}}" class="siconsiz" alt="Time"> <br> <h4>On Time</h4><p>Every little thing we do daily, monthly, or daily is done flawlessly.</p></div></div>
                          <div class="col-lg-4 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/wo4.webp')}}" class="siconsiz" alt="Flexible"> <br> <h4>Flexible</h4><p>We are always open to hearing our clients' demands and responding quickly.</p></div></div>
                          <div class="col-lg-4 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/wo5.webp')}}" class="siconsiz" alt="Creative"> <br> <h4>Creative</h4><p>We believe that a cutting-edge design strategy will stand out more.</p></div></div>
                          
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container py-3">
        <div class="content">
            <div class="row gx-5">
                <div class="col-lg-12">
                    <div class="main-info">

                        
                       

                        <h3 class="text-capitalize text-center mb-20"> Why Wordpress For Your Web Development?</h3>
                        <div class="row">
                          <div class="col-lg-3 col-6 p-lg-2 p-0 mb-lg-auto mb-3"><div class="xsh2 text-center"><img src="{{asset('img/sicon/wo6.webp')}}" class="siconsiz" alt="Interface"> <br> <h4 class="px-2 pb-0 pb-lg-3 hoe2 my-2">User-Friendly Interface</h4></div></div>
                          <div class="col-lg-3 col-6 p-lg-2 p-0 mb-lg-auto mb-3"><div class="xsh2 text-center"><img src="{{asset('img/sicon/wo7.webp')}}" class="siconsiz" alt="Flexibility"> <br> <h4 class="px-2 pb-0 pb-lg-3 hoe2 my-2">Customization Flexibility</h4></div></div>
                          <div class="col-lg-3 col-6 p-lg-2 p-0 mb-lg-auto mb-3"><div class="xsh2 text-center"><img src="{{asset('img/sicon/wo8.webp')}}" class="siconsiz" alt="Advantages"> <br> <h4 class="px-2 pb-0 pb-lg-3 hoe2 my-2">SEO Advantages</h4></div></div>
                          <div class="col-lg-3 col-6 p-lg-2 p-0 mb-lg-auto mb-3"><div class="xsh2 text-center"><img src="{{asset('img/sicon/wo9.webp')}}" class="siconsiz" alt="Responsive"> <br> <h4 class="px-2 pb-0 pb-lg-3 hoe2 my-2">Responsive Design</h4></div></div>

                          <div class="col-lg-3 col-6 p-lg-2 p-0 mb-lg-auto mb-3"><div class="xsh2 text-center"><img src="{{asset('img/sicon/wo10.webp')}}" class="siconsiz" alt="Solution"> <br> <h4 class="px-2 pb-0 pb-lg-3 hoe2 my-2">Cost-Effective Solution</h4></div></div>
                          <div class="col-lg-3 col-6 p-lg-2 p-0 mb-lg-auto mb-3"><div class="xsh2 text-center"><img src="{{asset('img/sicon/wo11.webp')}}" class="siconsiz" alt="Integration"> <br> <h4 class="px-2 pb-0 pb-lg-3 hoe2 my-2">Integration Possibilities</h4></div></div>
                          <div class="col-lg-3 col-6 p-lg-2 p-0 mb-lg-auto mb-3"><div class="xsh2 text-center"><img src="{{asset('img/sicon/wo12.webp')}}" class="siconsiz" alt="Rapid"> <br> <h4 class="px-2 pb-0 pb-lg-3 hoe2 my-2">Rapid Development</h4></div></div>
                          
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('layouts.centerform')
    <div class="container-fluid bgwa">
        <div class="container">
          <div class="row mt-2 mb-2">
            
          <div class="col-lg-12 mt-0">
            <h3 class="text-capitalize text-center mb-4">Why We Are The Best?</h3>
          </div>
          
          

          <div class="col-lg-12">
            <div class="row">
              
              <div class="col-lg-12 mb-2">
                <div class="rndboxa">
                  <h4>Experienced Developers</h4>
                  <p>We have a group of expert WordPress developers that are quite knowledgeable about the software. Whatever the intricacy, our staff can complete any WordPress development job to the utmost precision.
                  </p>
                </div>
              </div>

              
              
              <div class="col-lg-12 mb-2">
                <div class="rndboxa">
                  <h4>Lightning Fast Pages
                  </h4>
                  <p>To ensure a quicker page load time, we optimise your website's graphics, fonts, and other elements. We take care of everything, from website optimisation to server tuning, as part of our WordPress development services to provide a site that loads quickly.
                  </p>
                </div>
              </div>
              
              
              <div class="col-lg-12 mb-2">
                <div class="rndboxa">
                  <h4>Intuitive Admin Panel
                  </h4>
                  <p>We design admin panels that are user-friendly for webmasters and straightforward and intuitive. The unique admin panel we offer with our WordPress website design service makes managing and maintaining websites simple.
                  </p>
                </div>
              </div>

              
              
              <div class="col-lg-12 mb-2">
                <div class="rndboxa">
                  <h4>WordPress Support & Maintenance</h4>
            <p>We are a trustworthy WordPress development business that not only offers the best development services, but also resolves your problems. Contact us, and we'll take care of any issues you notice with your website.
            </p>
                </div>
              </div>
              
              <div class="col-lg-12 mb-2">
                <div class="rndboxa">
                  <h4>SEO-friendly Websites</h4>
            <p>While coding your WordPress website, our engineers adhere to the most recent regulations. In order to make sure that your website is search engine friendly, we also take care of other website aspects and do essential optimisation.</p>

                </div>
              </div>

              
              
              <div class="col-lg-12 mb-2">
                <div class="rndboxa">
                  <h4>Proven Methodologies</h4>
                <p>We have a wealth of expertise in providing WordPress website development services, and along the course of our development adventure, we tested several reliable approaches. We create cutting-edge solutions for our clients.</p>

                </div>
              </div>
              
              <div class="col-lg-12 mb-2">
                <div class="rndboxa">
                  <h4>Unparalleled Quality</h4>
            <p>Digital Arabia, a reputable Wordpress Development company, ensures the highest level of performance and quality for WordPress websites. Our programmers follow a variety of standards and create the best solutions for customers.</p>

                </div>
              </div>

            </div>
          </div>
          
          </div>
        </div>
      </div>
    {{-- end new --}}
        <div class="container-fluid bgwa p-0">
          
                 
                    
                              <div class="container">
                                <div class="content">
                                    <div class="row gx-5">
                                        <div class="col-lg-12">
                                            <div class="main-info">
                                              <div class="dibgr text-center">
                                                <h2 class="text-capitalize text-dark mb-20"> Create a Beautiful WordPress Website For Your Business Today  </h2>
                                                <p class="mb-10 text-center">
                                                    Contact the WordPress development team at Digital Arabia to bring your visionary business website to life today.
                
                                                </p>
                                                @include('layouts.contatus')
                                            </div>
                            <h3 class="text-capitalize text-center mt-4 mb-20">Frequently Asked Question</h3>
                            <div class="accordion mb-4" id="accordionExample">
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                        What is WordPress, and why should I choose it for my website?
                                    </button>
                                  </h2>
                                  <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        WordPress is a popular content management system (CMS) that empowers users to create and manage websites with ease. It offers user-friendly interfaces, extensive customization options, SEO advantages, and scalability, making it a versatile choice for businesses of all sizes.

                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                        What kind of websites can you create with WordPress?

                                    </button>
                                  </h2>
                                  <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        Our WordPress development services cater to a wide range of websites, including but not limited to business websites, blogs, e-commerce stores, portfolio sites, informational sites, and more. The flexibility of WordPress allows us to tailor solutions to your specific needs.

                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                        Do you provide custom WordPress development?

                                    </button>
                                  </h2>
                                  <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        Absolutely. We specialize in custom WordPress development, crafting websites that align perfectly with your brand's identity and functionality requirements. Our experienced developers can create custom themes, plugins, and features to meet your unique needs.

                                    </div>
                                  </div>
                                </div>

                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefor" aria-expanded="false" aria-controls="collapsefor">
                                        Can you redesign my existing WordPress website?

                                    </button>
                                  </h2>
                                  <div id="collapsefor" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        Yes, we can certainly help with a website redesign. Whether you need a complete overhaul of your website's design and functionality or a refresh to align with current trends, our team can breathe new life into your existing WordPress site.

                                    </div>
                                  </div>
                                </div>

                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefiv" aria-expanded="false" aria-controls="collapsefiv">
                                        Will my WordPress website be mobile-responsive?

                                    </button>
                                  </h2>
                                  <div id="collapsefiv" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        Absolutely. Mobile responsiveness is a cornerstone of modern web development. We ensure that your WordPress website functions flawlessly on various devices, providing a seamless user experience and improving search engine visibility.

                                    </div>
                                  </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingThree">
                                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsesix" aria-expanded="false" aria-controls="collapsesix">
                                        Will I have control over my WordPress website's content?
                                      </button>
                                    </h2>
                                    <div id="collapsesix" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                      <div class="accordion-body">
                                        Absolutely. One of the strengths of WordPress is its user-friendly content management system. We provide support to ensure you can easily manage and update your website's content, images, and pages.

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

