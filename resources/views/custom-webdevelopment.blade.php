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
<section class="inner-header custbaner style-5">
  <div class="container">
      <div class="content">
          
        <h1> Custom Web Development <br>Company </h1>
          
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
                              Digital Arabia is a trusted web development agency. For an unaltered online experience that connects you to your customers, we design and construct attractive, fully customisable websites. We are confident that your quest for a top web development business will finish here because we are a trustworthy, portfolio-rich, one-stop solution supplier.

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
                <h3 class="text-capitalize text-center mb-20"> What Makes Us Different?</h3>
                <p>We are not the average binary-solutions-providing web development company. Instead, we take pride in providing innovative, creative solutions that keep you one step ahead of the curve. Among the significant distinctions that make us stand out from the competitors are</p>
                <div class="row d-flex justify-content-center">
                  <div class="col-lg-6 my-3 px-4">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/cu1.webp')}}" class="siconsiz" alt="Team">
                        <h4 class=" text-center">Our Team</h4>
                        <p class="px-lg-4 px-0">Our team of web developers is made up of the most skilled, qualified, and committed individuals that are constantly prepared to go above and beyond to satisfy your needs. </p>  
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-6 my-3 px-4 ">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/cu2.webp')}}" class="siconsiz" alt="Processes">
                        <h4 class="text-center">Our Processes</h4>
                        <p class="px-lg-4 px-0">We use a structured and well-defined web development approach that enables us to produce high-quality products on schedule.
                        </p>  
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-6 my-3 px-4 ">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/cu3.webp')}}" class="siconsiz" alt="Technologies">
                        <h4 class="text-center">Our Technologies</h4>
                        <p class="px-lg-4 px-0">To build feature-rich, scalable, and secure web applications, we employ the most cutting-edge web development technology.
                        </p>
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-6 my-3 px-4 ">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/cu4.webp')}}" class="siconsiz" alt="Pricing">
                        <h4 class="text-center">Our Pricing</h4>
                        <p class="px-lg-4 px-0">We provide pricing that is extremely competitive without making any modifications that would subject you to additional expenses.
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
                  <div class="col-lg-12 text-center m-lg-4 m-0">
                      <h3 class="text-capitalize">Our Website Development Services
                      </h3>
                  </div>
                 
                  </div>
                  <div class="row">
                      
                      <div class="col-lg-12 mb-2">
                        <div class="rndboxa">
                          <h4>Web Strategy And Consultation</h4>
                          <p>With the correct blend of strategy, creativity, and technology, excellent execution may be achieved. To fully comprehend your company's aims and objectives, our team of web strategists, inventive designers, and website developers collaborate together with you. Based on that, we assist you in developing a thorough road plan that describes the entire development process and keeps you updated at every stage.
                          </p>
                        </div>
                      </div>
  
                      
                     
                      <div class="col-lg-12 mb-2">
                        <div class="rndboxa">
                          <h4>Custom Web Development
                          </h4>
                          <p>Compared to other web design businesses, we are more familiar with your industry. Therefore, if you want to create a website that fully embodies your business concepts and meets all of your requirements, only a custom web development solution will do. This motivates us to develop a feature-rich, captivating, and goal-driven website that offers your customers a cutting-edge experience.
                          </p>
                        </div>
                      </div>
                     
                      <div class="col-lg-12 mb-2">
                        <div class="rndboxa">
                          <h4>UI/UX Development
                          </h4>
                          <p>Best-in-class UI/UX designs are now required for your products to compete in the online sphere. Our knowledgeable UI/UX designers will work with you to provide your target audience with an exceptional design experience, from developing a thorough sitemap to producing high-quality prototypes.
                          </p>
                        </div>
                      </div>
  
                      
                     
                      <div class="col-lg-12 mb-2">
                        <div class="rndboxa">
                          <h4>E- Commerce Platform Development</h4>
                    <p>In order to assist you in creating a dynamic and responsive online store, we provide strong eCommerce platform development services. Our programmers can assist you in building a successful online store with simple navigation, fluid filtering, simple checkout, and a variety of payment gateways. so that clients would never be forced to leave your store empty-handed.
                    </p>
                        </div>
                      </div>

                      <div class="col-lg-12 mb-2">
                        <div class="rndboxa">
                          <h4>Maintenance And Support
                          </h4>
                          <p>At Digital Arabia, we provide thorough maintenance services for all of your digital experiences. You can get regular troubleshooting, speed optimisation, etc. from our skilled engineers.
                          </p>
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
        
                                
                               
        
                                <h3 class="text-capitalize text-white text-center mt-2 mb-2"> Industry Coverage</h3>
                                <div class="row">
                                  <div class="col-lg-4 col-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/cw1.webp')}}" alt="Healthcare"> <br> <h4 class="text-dark">Healthcare</h4></div></div>
                                  <div class="col-lg-4 col-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/cw2.webp')}}" alt="Retail"> <br> <h4>Retail & Wholesale</h4></div></div>
                                  <div class="col-lg-4 col-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/cw3.webp')}}" alt="Education"> <br> <h4>Education</h4></div></div>
                                  <div class="col-lg-4 col-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/cw4.webp')}}" alt="Finance"> <br> <h4>Finance</h4></div></div>
                                  <div class="col-lg-4 col-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/cw5.webp')}}" alt="Logistics"> <br> <h4>Logistics & Transport</h4></div></div>
                                  <div class="col-lg-4 col-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/cw6.webp')}}" alt="Automotive"> <br> <h4>Automotive</h4></div></div>
                                  <div class="col-lg-4 col-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/cw7.webp')}}" alt="Manufacturing"> <br> <h4>Manufacturing</h4></div></div>
                                  <div class="col-lg-4 col-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/cw8.webp')}}" alt="Travel"> <br> <h4>Travel & Hospitality</h4></div></div>
                                  <div class="col-lg-4 col-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/cw9.webp')}}" alt="Real"> <br> <h4>Real Estate</h4></div></div>
                                  <div class="col-lg-4 d-none d-lg-block p-2"></div>
                                  <div class="col-lg-4 col-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/cw10.webp')}}" alt="Government"> <br> <h4>Government</h4></div></div>
                                  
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
                            <h2 class="text-center mb-3">Our Web Development Process</h2>
                        
                        
                        </div>
                        
                        <div class="col-lg-6 mb-5">
                            
                            <div class="boxyle"><ul><li class="blim">Analyse</li></ul></div>
                            <div class="boxyle"><ul><li class="blim ">Research</li></ul></div>
                            <div class="boxyle"><ul><li class="blim ">Prototype</li></ul></div>
                            <div class="boxyle"><ul><li class="blim "> Web devolpment</li></ul></div>
                            <div class="boxyle"><ul><li class="blim "> Quality assurace and testing</li></ul></div>
                            <div class="boxyle"><ul><li class="blim ">Deployment</li></ul></div>
                        </div>
                        <div class="col-lg-6 mb-5 ">
                          <img src="{{asset('img/custom1.webp')}}" class="img-fluid" alt="Development">
                        </div>
                    </div>
                </div>
            </div>
        {{-- end new --}}
            <div class="container-fluid bgwa">
              <div class="container">
                <div class="row mt-2 mb-2">
                    
                   

                    
                    
                        </div>
                      </div>
                    </div>
                      <div class="container">
                        <div class="content">
                            <div class="row gx-5">
                                <div class="col-lg-12">
                                    <div class="main-info">
                                        
                                        <div class="dibgr text-center mb-4 mt-4">
                                        <h3 class="text-capitalize mb-10">Have a Project in Mind? </h3>

                                          <p class="mb-20">
                                            Ready to turn your vision into a reality? Whether you have a specific project in mind or are looking for expert guidance, Digital Arabia is here to help. Our Custom Web Development services are tailored to meet your unique needs and aspirations. From conceptualization to execution, our team of skilled professionals is committed to bringing your ideas to life in the digital realm.        
                                            @include('layouts.contatus')
                                          </p>
                                    </div>

                            <h3 class="text-capitalize text-center mt-4 mb-20">Frequently Asked Question </h3>
                            <div class="accordion mb-4" id="accordionExample">
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                        What kind of websites can benefit from Custom Web Development?

                                    </button>
                                  </h2>
                                  <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        Custom Web Development is suitable for a wide range of websites, including business websites, e-commerce platforms, portfolio websites, blogs, and more. If you have specific requirements that can't be met by off-the-shelf solutions, Custom Web Development is the ideal choice.
                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                        Can I have input in the design and features during the development process?
                                    </button>
                                  </h2>
                                  <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        Yes, We believe in transparent communication and collaboration. Throughout the development process, you'll have the opportunity to provide input, review design concepts, and offer feedback. Your involvement ensures that the final product aligns with your vision.

                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                        What makes Custom Web Development different from using templates?
                                    </button>
                                  </h2>
                                  <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        Custom Web Development involves creating a website from scratch, tailored to your specific needs. Templates offer pre-designed layouts that might not fully align with your brand or functionalities. Custom development allows for unique designs, features, and user experiences.

                                    </div>
                                  </div>
                                </div>

                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingfour">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefour" aria-expanded="false" aria-controls="collapsefour">
                                        Can you migrate my existing website to a custom-built one?
                                    </button>
                                  </h2>
                                  <div id="collapsefour" class="accordion-collapse collapse" aria-labelledby="headingfour" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        Yes, we can migrate content and data from your existing website to the new custom-built one. Our team will ensure a smooth transition, preserving your valuable information while enhancing the design and functionality.

                                    </div>
                                  </div>
                                </div>

                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingfive">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefive" aria-expanded="false" aria-controls="collapsefive">
                                        How do you ensure my website is secure?


                                    </button>
                                  </h2>
                                  <div id="collapsefive" class="accordion-collapse collapse" aria-labelledby="headingfive" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        Security is a top priority at Digital Arabia. We implement the latest security measures, use secure coding practices, and regularly update software to safeguard your website from vulnerabilities and cyber threats.

                                    </div>
                                  </div>
                                </div>


                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingsix">
                                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsesix" aria-expanded="false" aria-controls="collapsesix">
                                        What if I need additional features in the future?
                                      </button>
                                    </h2>
                                    <div id="collapsesix" class="accordion-collapse collapse" aria-labelledby="headingsix" data-bs-parent="#accordionExample">
                                      <div class="accordion-body">
                                        Our custom development approach allows for scalability and flexibility. If you need to add new features or functionalities in the future, we can modify your website to accommodate these changes seamlessly.
                                    </div>
                                    </div>
                                  </div>

                                  <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingsvn">
                                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsesvn" aria-expanded="false" aria-controls="collapsesvn">
                                        Will my website be optimized for search engines (SEO)?
                                      </button>
                                    </h2>
                                    <div id="collapsesvn" class="accordion-collapse collapse" aria-labelledby="headingsvn" data-bs-parent="#accordionExample">
                                      <div class="accordion-body">
                                        Yes, we ensure that your custom website is built with SEO best practices in mind. From clean code to site structure and metadata optimization, we lay the foundation for better search engine visibility.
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
                                <img src="{{asset('img/mob1.png')}}" alt="Action" class="mob">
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

