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
  <section class="inner-header indadbaner7 style-5">
  <div class="container">
      <div class="content">
          
        <h1>  Digital Marketing for <br>Healthcare Industry - Digital Arabia </h1>
          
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
                              Digital marketing is now key for healthcare providers to connect with their audience, educate patients, and make healthcare better. Work with Digital Arabia for top results.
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
                <h3 class="text-capitalize text-center mb-20">Healthcare Digital Marketing Services We Offer</h3>
                <div class="row d-flex justify-content-center">
                  <div class="col-lg-4 my-3 px-4">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/he1.webp')}}" class="siconsiz" alt="Healthcare">
                        <h4 class=" text-center">Healthcare SEO</h4>
                        <p class="px-2">We use extensive keyword research and on-page/off-page SEO operations. Our SEO professionals will make your service more seen and put it higher in online search results. </p>  
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-4 my-3 px-4 ">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/he2.webp')}}" class="siconsiz" alt="Management">
                        <h4 class="text-center">Healthcare Reputation Management</h4>
                        <p class="px-2">We track and block bad reviews online and help you know how happy your patients are with your care.
                        </p>  
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-4 my-3 px-4 ">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/he3.webp')}}" class="siconsiz" alt="Advertising">
                        <h4 class="text-center">Healthcare Paid Search Advertising</h4>
                        <p class="px-2">Our PPC specialists will research your market, develop, and look after your paid marketing campaigns. This brings new people to your site and gives more back for what you spend.

                        </p>
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-4 my-3 px-4 ">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/he4.webp')}}" class="siconsiz" alt="Development">
                        <h4 class="text-center">Healthcare Website Design And Development</h4>
                        <p class="px-2">We make web pages that look amazing and pull in new patients. Helps in retaining them which builds a strong group that keeps coming back.
                        </p>
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-4 my-3 px-4 ">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/he5.webp')}}" class="siconsiz" alt="Marketing">
                        <h4 class="text-center">Healthcare Social Media Marketing</h4>
                        <p class="px-2">You look after your patients we connect with them for you on big social media sites like Facebook, Twitter, and LinkedIn.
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
                <div class="row mt-2 mb-2">
                    
                    
                    <div class="col-lg-12">
                    

                            <h4 class="text-capitalize text-center mb-10">Our Process: How We Work:
                            </h4>
                            <p class="mb-20">
                              We put your healthcare ads right where the right patients can see them, at the right time. We keep your online presence and brand reputation fresh, catching digital-savvy patients and leading them to you!
                                <br><br>
                                Here's how we will make your healthcare brand shine online:

                            </p>
                            <div class="row">
                               
                                
                                <div class="col-lg-6 mb-5">
                                    
                                    <div class="bigboex mb-3"><ul><li class="blim"> Initial Exploration Call</li></ul></div>
                                    <div class="bigboex mb-3"><ul><li class="blim "> Brand Details & Other Requirements</li></ul></div>
                                    <div class="bigboex mb-3"><ul><li class="blim "> Healthcare Marketing Plan</li></ul></div>
                                    <div class="bigboex mb-3"><ul><li class="blim "> Ongoing Strategic Updates & Optimization</li></ul></div>
                                    <div class="bigboex mb-3"><ul><li class="blim "> Help You Expand Your Brand Reach</li></ul></div>
                                    
                                </div>
                                <div class="col-lg-6 mb-5 ">
                                  <img src="{{asset('img/heltsi1.webp')}}" class="img-fluid" alt="Process">
                                </div>
                            </div>
                           
                            <h4 class="text-capitalize text-center mb-10">Who We Serve?
                            </h4>
                            <p class="mb-20  text-center">
                                We Serve any healthcare business that wants to evolve into a powerful brand
                            </p>

                            <div class="row">
                               
                                <div class="col-lg-6 mb-5">
                                  <img src="{{asset('img/heltsi2.webp')}}" class="img-fluid" alt="Hospitals">
                                </div>
                                <div class="col-lg-6 mb-0">
                                    
                                    <div class="bigboex mb-3"><ul><li class="blim"> Hospitals</li></ul></div>
                                    <div class="bigboex mb-3"><ul><li class="blim "> Individual Practitioners</li></ul></div>
                                    <div class="bigboex mb-3"><ul><li class="blim "> Clinics / Nursing Homes</li></ul></div>
                                    <div class="bigboex mb-3"><ul><li class="blim "> Diagnostic Centres</li></ul></div>
                                    <div class="bigboex mb-3"><ul><li class="blim "> Homecare Services</li></ul></div>
                                    <div class="bigboex mb-3"><ul><li class="blim "> Pharma / Medical Device Firm</li></ul></div>
                                    <div class="bigboex mb-3"><ul><li class="blim "> B2B and B2C businesses</li></ul></div>
                                    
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
                      <div class="col-lg-12 mt-4">
                        <h2 class="text-capitalize text-center mb-20">Why We Are The Right Healthcare Digital Marketing Agency To Choose?</h2>
                        <div class="row d-flex justify-content-center">
                          <div class="col-lg-4 my-3 px-4">
                            <div class="row xsh">
                              <div class="col-lg-12  text-center">
                                <img src="{{asset('img/sicon/he6.webp')}}" class="siconsiz" alt="Marketing">
                                <h4 class=" text-center">Prior Experience In Healthcare Digital Marketing</h4>
                                <p>We make new ideas, plans for best results, social web groups, search plans, and even ads you see in person for health care. Our team knows the market and what people do.</p>
                              </div>  
                            </div>    
                          </div>
          
                          <div class="col-lg-4 my-3 px-4 ">
                            <div class="row xsh">
                              <div class="col-lg-12  text-center">
                                <img src="{{asset('img/sicon/he7.webp')}}" class="siconsiz" alt="Healthcare">
                                <h4 class="text-center">Specialized Content Team For Healthcare</h4>
                                <p>Our writers make expert stuff often to show you're a leader in your field on social media and your own site.</p>  
                              </div>  
                            </div>    
                          </div>
          
                          <div class="col-lg-4 my-3 px-4 ">
                            <div class="row xsh">
                              <div class="col-lg-12  text-center">
                                <img src="{{asset('img/sicon/he8.webp')}}" class="siconsiz" alt="Digital">
                                <h4 class="text-center">The Right Partner's Healthcare Digital Marketing</h4>
                                <p>Want to meet the right health professionals, like doctors, experts, or hospital bosses? We know the best online ways to get in touch with them.</p>
                              </div>  
                            </div>    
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
                                <div class="main-info">
                           

                          
                            <h3 class="text-capitalize text-center mt-4 mb-20">Benefits of Digital Marketing in Healthcare:  </h3>
                            <div class="row d-flex justify-content-center">
                                <div class="col-lg-4 my-3 px-4">
                                  <div class="row xsh">
                                    <div class="col-lg-12  text-center">
                                      <img src="{{asset('img/sicon/he9.webp')}}" class="siconsiz" alt="Engagement">
                                      <h4 class=" text-center">Enhanced Patient Engagement</h4>
                                      <p>Digital marketing lets health workers engage patients on many online platforms. They give them key info, hints, and news about health issues and how to treat them.</p>
                                    </div>  
                                  </div>    
                                </div>
                
                                <div class="col-lg-4 my-3 px-4 ">
                                  <div class="row xsh">
                                    <div class="col-lg-12  text-center">
                                      <img src="{{asset('img/sicon/he10.webp')}}" class="siconsiz" alt="Content">
                                      <h4 class="text-center">Educational Content</h4>
                                      <p>By making easy-to-read blog posts,  videos, and infographics, health workers can educate patients about different health troubles, ways to fix them, and how to stop them.</p>  
                                    </div>  
                                  </div>    
                                </div>
                
                                <div class="col-lg-4 my-3 px-4 ">
                                  <div class="row xsh">
                                    <div class="col-lg-12  text-center">
                                      <img src="{{asset('img/sicon/he11.webp')}}" class="siconsiz" alt="Visibility">
                                      <h4 class="text-center">Increased Visibility</h4>
                                      <p>A strong online presence through digital marketing helps healthcare providers to stand out in a competitive market, making it easier for patients to find and choose them.
                                      </p>
                                    </div>  
                                  </div>    
                                </div>

                                <div class="col-lg-4 my-3 px-4 ">
                                    <div class="row xsh">
                                      <div class="col-lg-12  text-center">
                                        <img src="{{asset('img/sicon/he12.webp')}}" class="siconsiz" alt="Experience">
                                        <h4 class="text-center">Improved Patient Experience</h4>
                                        <p>From setting up visits to checking in aftercare, digital marketing makes talking easy and makes patient care better, building trust and a strong bond.
                                        </p>
                                      </div>  
                                    </div>    
                                  </div>

                                  <div class="col-lg-4 my-3 px-4 ">
                                    <div class="row xsh">
                                      <div class="col-lg-12  text-center">
                                        <img src="{{asset('img/sicon/he13.webp')}}" class="siconsiz" alt="Campaigns">
                                        <h4 class="text-center">Targeted Campaigns</h4>
                                        <p>Digital marketing lets healthcare providers make ads for specific groups, based on their age, health, and likes, making sure the right info gets to the right people.</p>
                                      </div>  
                                    </div>    
                                  </div>
                
                                
                
                                
                
                              </div>
                           
                            <h4 class="text-capitalize mt-5 mb-3 text-center">Our Patient-Centric Approach through Digital Marketing</h4>
                            <ul>
                                <li>Digital marketing enables healthcare providers to deliver a patient-centric approach like never before.</li>
                                <li>With informative content, interactive platforms, and chats that feel like they're just for you, patients feel ready to manage their own health path. </li>
                                <li>Digital marketing bridges geographical barriers, allowing patients to access medical expertise from anywhere in the world.</li>
                                
                            </ul>
                            <div class="dibgr text-center mb-4 mt-4">
                            <h4 class="text-capitalize mb-10">Work With the Best</h4>
                            <p class="mb-20">
                              Boost your health brand's digital presence with Digital Arabia's top skills. Our custom web ad fixes mix new ideas and care, making sure patients get the help they need. Teaming up with Digital Arabia means you get a healthcare marketing that joins new moves with knowing what patients need. Feel the force of good digital marketing with the industry's best – work with us now!
                              @include('layouts.contatus')
                            </p>
                            </div>



                            <h3 class="text-capitalize mb-4 text-center mb-20">Frequently Asked Question   </h3>
                            <div class="accordion mb-4" id="accordionExample">
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                      Can digital marketing help healthcare providers showcase their expertise?

                                    </button>
                                  </h2>
                                  <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      For sure, digital marketing lets healthcare providers share informative content, stories of patient wins, and medical insights, making them a go-to in the field.


                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                      What role does social media play in healthcare marketing?
                                    </button>
                                  </h2>
                                  <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      Social media platforms offer a direct channel to engage patients, share health tips, announce events, and foster a sense of community around healthcare brands.
                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                      How does content marketing benefit healthcare organizations?
                                    </button>
                                  </h2>
                                  <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      Content marketing educates patients about health issues, treatments, and how to avoid getting sick, building trust and making healthcare providers go-to places for information.
                                    </div>
                                  </div>
                                </div>

                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingfor">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefor" aria-expanded="false" aria-controls="collapsefor">
                                      Can digital marketing attract new patients to healthcare practices?

                                    </button>
                                  </h2>
                                  <div id="collapsefor" class="accordion-collapse collapse" aria-labelledby="headingfor" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      Absolutely, well-targeted digital marketing campaigns can reach potential patients actively searching for healthcare services, and driving new patient appointments.

                                    </div>
                                  </div>
                                </div>

                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingfive">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefive" aria-expanded="false" aria-controls="collapsefive">
                                      Can digital marketing help healthcare providers connect with their local community?
                                    </button>
                                  </h2>
                                  <div id="collapsefive" class="accordion-collapse collapse" aria-labelledby="headingfive" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      Yes, through localized online campaigns and community engagement on social media, healthcare providers can establish strong connections with their local audience.
                                    </div>
                                  </div>
                                </div>


                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingfive">
                                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsesix" aria-expanded="false" aria-controls="collapsesix">
                                        Is patient feedback valuable in healthcare digital marketing?
                                      </button>
                                    </h2>
                                    <div id="collapsesix" class="accordion-collapse collapse" aria-labelledby="headingfive" data-bs-parent="#accordionExample">
                                      <div class="accordion-body">
                                        Patient feedback is invaluable. Positive reviews and testimonials build credibility while addressing negative feedback demonstrating a commitment to improving patient experiences.
                                      </div>
                                    </div>
                                  </div>









                            </div>
 <!-- ====== start testimonials ====== -->




<!-- ====== end testimonials ====== -->

                            {{-- <div class="dibgr text-center">
                                <h2 class="text-capitalize text-dark mb-20"> Get Started With Healthcare Marketing Today

                                </h2>
                                <p class="mb-10 text-center">
                                    Choose Digital Arabia as your trusted partner in healthcare marketing in Dubai. Our experience, expertise, and tailored strategies will elevate your online presence, engage your target audience, and drive growth for your healthcare organization. Contact us today to discuss your healthcare marketing needs and embark on a successful digital journey.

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

