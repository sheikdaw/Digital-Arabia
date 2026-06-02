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
  <section class="inner-header indadbaner3 style-5">
  <div class="container">
      <div class="content">
          
        <h1> Empowering the Education Industry <br>with Digital Arabia </h1>
          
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

                            <h3 class="text-capitalize text-center mb-20">
                            </h3>
                            <p class="mb-20">
                              Digital Arabia, a top Digital Marketing agency, come with us on a trip to light up the meeting point of education and digital marketing – a road to not just win, but also for empowerment and new ideas.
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
                  <h3 class="text-capitalize text-center mb-20">Our Spectrum Of Education Marketing Services</h3>

                  
                  <div class="row d-flex justify-content-center">
                    <div class="col-lg-6 my-3 px-4">
                      <div class="row xsh">
                        <div class="col-lg-12  text-center">
                          <img src="{{asset('img/sicon/ed1.webp')}}" class="siconsiz" alt="Student">
                          <h4 class=" text-center">Student Acquisition</h4>
                          <p class="px-lg-4 px-0">Targeted campaigns that draw in future learners by highlighting your school’s special offerings, classes, and fun clubs.</p>  
                        </div>  
                      </div>    
                    </div>
  
                    <div class="col-lg-6 my-3 px-4 ">
                      <div class="row xsh">
                        <div class="col-lg-12  text-center">
                          <img src="{{asset('img/sicon/ed2.webp')}}" class="siconsiz" alt="Promotion">
                          <h4 class="text-center">E-Learning Promotion</h4>
                          <p class="px-lg-4 px-0">Custom plans to boost online learning sites, web classes, and web learning tools for learners of all ages.
                          </p>  
                        </div>  
                      </div>    
                    </div>
  
                    <div class="col-lg-6 my-3 px-4 ">
                      <div class="row xsh">
                        <div class="col-lg-12  text-center">
                          <img src="{{asset('img/sicon/ed3.webp')}}" class="siconsiz" alt="Engagement">
                          <h4 class="text-center">Parent Engagement</h4>
                          <p class="px-lg-4 px-0">Engaging content and platforms that keep moms and dads in the loop, active, and sure about picking your school for their kids.
                          </p>
                        </div>  
                      </div>    
                    </div>
  
                    <div class="col-lg-6 my-3 px-4 ">
                      <div class="row xsh">
                        <div class="col-lg-12  text-center">
                          <img src="{{asset('img/sicon/ed4.webp')}}" class="siconsiz" alt="Leadership">
                          <h4 class="text-center">Thought Leadership</h4>
                          <p class="px-lg-4 px-0">Elevating your teachers as knowledgeable experts through in-depth articles, online presentations, and virtual discussions that enhance educational conversations
                          </p>
                        </div>  
                      </div>    
                    </div>
  
                    <div class="col-lg-6 my-3 px-4 ">
                      <div class="row xsh">
                        <div class="col-lg-12  text-center">
                          <img src="{{asset('img/sicon/ed5.webp')}}" class="siconsiz" alt="Relations">
                          <h4 class="text-center">Alumni Relations</h4>
                          <p class="px-lg-4 px-0">Making better links with old students through web places, keeping them close to your school and making a network of good stories.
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
                 
                <div class="container">
                  <div class="content">
                      <div class="row gx-5">
                          <div class="col-lg-12">
                              <div class="main-info">
                                <h3 class="text-capitalize text-center mb-20">Our Solutions

                                </h3>
                                <p class="mb-20">
                                  We make smart web ad plans for schools through marketing and communications initiatives that are key to link, teach, and swaying hopefuls. We're a goal-led, advising and strategic marketing partner. Get in touch with us if you're just starting in the land of digital marketing education digital advertisement, or if you're in it but still need high-quality marketing results for your business efforts in the area. 
                                </p>
                                <div class="row">
                   
                                  <div class="col-lg-6 mb-5">
                                      
                                      <div class="bigboex mb-2"><ul><li class="blim"> Branding</li></ul></div>
                                      <div class="bigboex mb-2"><ul><li class="blim "> Social MediaMarketing</li></ul></div>
                                      <div class="bigboex mb-2"><ul><li class="blim "> SEO</li></ul></div>
                                      <div class="bigboex mb-2"><ul><li class="blim "> Content Marketing</li></ul></div>
                                      <div class="bigboex mb-2"><ul><li class="blim "> Video Production</li></ul></div>
                                      <div class="bigboex mb-2"><ul><li class="blim "> SEO</li></ul></div>
                                      <div class="bigboex mb-2"><ul><li class="blim "> Creative Designing</li></ul></div>
                                      <div class="bigboex mb-2"><ul><li class="blim "> Digital Marketing</li></ul></div>
                                      <div class="bigboex mb-2"><ul><li class="blim "> Lead Generation</li></ul></div>
                                      <div class="bigboex mb-2"><ul><li class="blim "> Website Development</li></ul></div>
                                      <div class="bigboex mb-2"><ul><li class="blim "> Digital PR</li></ul></div>
                                      <div class="bigboex mb-2"><ul><li class="blim "> Digital Audit & Consulting</li></ul></div>

                                  </div>
                                  <div class="col-lg-6 text-center mb-5">
                                    <img src="{{asset('img/educsi1.webp')}}" class="img-fluid" alt="Promise">
                                  </div>
                              </div>
                                
                                <h3 class="text-capitalize text-center mb-20">Our Promise</h3>
                                <h4 class="text-capitalize mb-10">Reach new students
                                </h4>
                                <p class="mb-20">
                                  We can aim at future learners through online advertising by where they are and what they like.

                                </p>

                                <h4 class="text-capitalize mb-10">Connect with potential students
                                </h4>
                                <p class="mb-20">
                                  We can chat with those who might not know about your classes through social media channels.
                                </p>

                                <h4 class="text-capitalize mb-10">Build relationships with current students and parents
                                </h4>
                                <p class="mb-20">
                                  Social media platforms allow teachers to communicate with parents, and many educators utilize email updates to keep parents informed about school happenings.
                                </p>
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
                            <h3 class="text-capitalize text-center mb-5">Why Digital Marketing For Education Industry Is Needed?</h3>
                          </div>
                          
                          
                
                          <div class="col-lg-12">
                            <div class="row">
                              
                              <div class="col-lg-12 mb-3">
                                <div class="rndboxa">
                                  <h4>Bridging The Communication Gap</h4>
                                  <p>Digital marketing acts as the link that joins schools, teachers, learners, moms and dads, and key players. It enables fast communication, timely updates, and direct engagement, creating a sense of inclusivity and transparency.
                                  </p>
                                </div>
                              </div>
                
                              
                             
                              <div class="col-lg-12 mb-3">
                                <div class="rndboxa">
                                  <h4>Attracting Prospective Students
                                  </h4>
                                  <p>Digital marketing lets you exhibit your school's offerings, classes, educator intelligence, and school life to draw in future learners. With engaging posts, informative websites, and a social media presence, you can spin a tale that hits home with the people you want to reach.
                                  </p>
                                </div>
                              </div>
                              
                              <div class="col-lg-12 mb-3">
                                <div class="rndboxa">
                                  <h4>Enhancing Online Learning
                                  </h4>
                                  <p>You can use these sites not just to share online classes but also to build a close group of students. Content, online talks, and talks that all join in help students stay in touch and eager to learn.
                                  </p>
                                </div>
                              </div>
                
                              
                             
                              <div class="col-lg-12 mb-3">
                                <div class="rndboxa">
                                  <h4>Fostering Alumni Relations</h4>
                            <p>Digital marketing helps schools keep in touch with achievements, events, and opportunities. This builds a strong alumni group which can help the school grow and do well. 
                            </p>
                                </div>
                              </div>
                              
                              <div class="col-lg-12 mb-3">
                                <div class="rndboxa">
                                  <h4>Adapting To Learning Preferences</h4>
                            <p>Digital marketing let schools offer content in many ways, for all kinds of learners. From videos and interactive quizzes to podcasts and picture info, schools can get students involved in ways they like.</p>
                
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
                                      <div class="dibgr text-center mb-4 mt-4">
                            <h3 class="text-capitalize mb-20">Why Digital Arabia is the First & The Best Choice?  </h3>

                            <p class="mb-20">
                              Digital Arabia is the top name in Digital marketing, set to change how industries work. We mix the latest skills, strategic plans, and deep knowledge of various areas to stand out. Our strong drive for new ideas and our full focus on helping our clients succeed makes us lead the way. We drive growth, get people involved, and make a lasting mark with our new kinds of web ads.
                              @include('layouts.contatus')
                            </p>
                                      </div>


                            <h3 class="text-capitalize mt-1 text-center mb-20">Frequently Asked Question</h3>
                            <div class="accordion mb-4" id="accordionExample">
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                      How can digital marketing benefit educational institutions?
                                    </button>
                                  </h2>
                                  <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      Digital marketing gives schools the means to be seen more, talk with students and parents, share online learning, and keep up in a tech-savvy world.
                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                      Can digital marketing help attract more students?
                                    </button>
                                  </h2>
                                  <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      For sure. With strategic online campaigns, helpful info, and talking on social media, Digital Marketing can bring in new students by highlighting the school's special classes, teacher skills, and campus life.
                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                      How does digital marketing engage parents and guardians?
                                    </button>
                                  </h2>
                                  <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      Digital Marketing keep parents up to date on what's new in the syllabus, events, and how their kids are doing in school. Regular communication often builds trust and creates a strong bond between parents and schools.
                                    </div>
                                  </div>
                                </div>

                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingfor">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefor" aria-expanded="false" aria-controls="collapsefor">
                                      What role does digital marketing play in e-learning promotion?
                                    </button>
                                  </h2>
                                  <div id="collapsefor" class="accordion-collapse collapse" aria-labelledby="headingfor" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      Digital marketing is key in sharing e-learning sites, online classes, and web tools. They help schools reach students of all ages and fit the growing want for learning that adapts to you.
                                    </div>
                                  </div>
                                </div>

                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingfive">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefive" aria-expanded="false" aria-controls="collapsefive">
                                      Is digital marketing suitable for all types of educational institutions?
                                    </button>
                                  </h2>
                                  <div id="collapsefive" class="accordion-collapse collapse" aria-labelledby="headingfive" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      Yes, digital marketing can be tailored to suit different schools, including educational institutions, colleges, universities, and web learning sites. Plans change to meet the needs and aims of each school.

                                    </div>
                                  </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingsix">
                                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsesix" aria-expanded="false" aria-controls="collapsesix">
                                        Can digital marketing help educational institutions adapt to changing learning preferences?
                                      </button>
                                    </h2>
                                    <div id="collapsesix" class="accordion-collapse collapse" aria-labelledby="headingsix" data-bs-parent="#accordionExample">
                                      <div class="accordion-body">
                                        For sure. Online advertisements enable educational institutions to distribute information in various formats, catering to the preferences of modern students.

                                      </div>
                                    </div>
                                  </div>


                            </div>


                            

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

