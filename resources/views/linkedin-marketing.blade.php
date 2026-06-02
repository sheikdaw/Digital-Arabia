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
   <section class="inner-header linbaner style-5">
    <div class="container">
        <div class="content">
            
            <h1> Linkedin Marketing </h1>
            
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

                            <h3 class="text-capitalize text-center mb-10"> 10X your LinkedIn sales outreach</h3>
                            <p class="mb-20">
                                The power of LinkedIn Marketing agency in dubai at an affordable cost. Our goal is to generate qualified leads for you while boosting your productivity and return on investment.
                            </p>
                            <ul>
                                <li>Prospect list building</li>
                                <li>Tested Copywriting</li>
                                <li>Personalized Outreach</li>
                                <li>LinkedIn content</li>
                            </ul>

                            <h3 class="text-capitalize text-center mb-10">Attract hot leads on LinkedIn </h3>
                            <p class="mb-20">
                                Following the launch of your campaign, you may anticipate receiving dozens or even hundreds of hot leads each month that are generated entirely automatically.
                            </p>
                            <ul>
                                <li>We're more than just a tool for generating leads on LinkedIn. You'll learn all of our tips and strategies for completing deals on LinkedIn.</li>
                                <li>Through weekly reporting, monthly strategy calls, and continual campaign upgrades, we will support you in achieving your goals.</li>
                            </ul>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- new --}}
        <div class="container-fluid bgwa">
            <div class="container">
              <div class="row mt-2 mb-2">
                  <h3 class="text-capitalize text-center mb-10">Our Services Include</h3>
                         
                  <div class="col-lg-12 mt-lg-5 mt-2 mb-lg-5 mb-2">
                      <div class="row">
                          <div class="col-lg-4 p-1">
                              <div class="sdnkk">
                                  <img src="{{asset('img/sicon/lnk1.webp')}}" class="img-fluid" alt="LinkedIn">    
                                  <h4 class="text-capitalize text-white mb-10">LinkedIn Profile Optimization </h4>
                                  <p class="mb-20">
                                    A well-written LinkedIn profile may change everything. We'll establish you as a market authority in a polished manner so you can exhibit yourself to draw in qualified leads who are ready to convert.
                                  </p>
                              </div>
                          </div>
                          <div class="col-lg-4 p-1">
                            <div class="sdnkk">
                                <img src="{{asset('img/sicon/lnk2.webp')}}" class="img-fluid" alt="Sales">    
                                    <h4 class="text-capitalize text-white mb-10">LinkedIn Sales Strategy
                                    </h4>
                                    <p class="mb-20">
                                        Our team of skilled account managers will show you how to follow up on and handle all eligible leads while continuously making adjustments based on current information.
                                    </p>
                            </div>
                        </div>
                        <div class="col-lg-4 p-1">
                            <div class="sdnkk">
                                <img src="{{asset('img/sicon/lnk3.webp')}}" class="img-fluid" alt="Insights">    
                                    <h4 class="text-capitalize text-white mb-10">Linkedin Insights
                                    </h4>
                                    <p class="mb-20">
                                        To demonstrate a thorough understanding of audience behaviour and engagement metrics, we connect LinkedIn profiles with other crucial marketing tools.
                                    </p>
                            </div>
                        </div>
                          <div class="col-lg-4 p-1">
                              <div class="sdnkk">
                                  <img src="{{asset('img/sicon/lnk4.webp')}}" class="img-fluid" alt="Generation">    
                                  <h4 class="text-capitalize text-white mb-10">LinkedIn Lead Generation</h4>
                                  <p class="mb-20">
                                    We'll scale authentic discussions to grow your desired audience. Every day, your profile will automatically send your ideal prospects tailored and personalised messages; we'll even provide you with instructions on how to reply.
                                  </p>
                              </div>
                          </div>
                          <div class="col-lg-4 p-1">
                              <div class="sdnkk">
                                  <img src="{{asset('img/sicon/lnk5.webp')}}" class="img-fluid" alt="LinkedIn">    
                                      <h4 class="text-capitalize text-white mb-10">LinkedIn Content
                                      </h4>
                                      <p class="mb-20">
                                        Our knowledge, your voice, and your story all work together to produce real business results. Every post we create positions you as an influential member of the industry, bringing you more quality sales leads and business prospects.
                                      </p>
                              </div>
                          </div>

                          

                        <div class="col-lg-4 p-1">
                            <div class="sdnkk">
                                <img src="{{asset('img/sicon/lnk6.webp')}}" class="img-fluid" alt="Strategies">    
                                    <h4 class="text-capitalize text-white mb-10">Ad Strategies For LinkedIn
                                    </h4>
                                    <p class="mb-20">
                                        We create goal-driven plans for the networking channel because we recognise the value of a strategic approach and successful implementation. Based on extensive research and analysis, we include the top advertising techniques in business LinkedIn marketing programmes.
                                    </p>
                            </div>
                        </div>

                        <div class="col-lg-4 p-1">
                            <div class="sdnkk">
                                <img src="{{asset('img/sicon/lnk7.webp')}}" class="img-fluid" alt="Promotion">    
                                    <h4 class="text-capitalize text-white mb-10">Content Promotion
                                    </h4>
                                    <p class="mb-20">
                                        The platform LinkedIn places an emphasis on features and sponsor’s content. we strive to provide users with premium featured, promotional, and sponsored material in the form of updates and posts, which has been shown to be a very powerful marketing tool.
                                    </p>
                            </div>
                        </div>

                        <div class="col-lg-4 p-1">
                            <div class="sdnkk">
                                <img src="{{asset('img/sicon/lnk8.webp')}}" class="img-fluid" alt="Educational">    
                                    <h4 class="text-capitalize text-white mb-10">Educational Content
                                    </h4>
                                    <p class="mb-20">
                                        Studies prove that LinkedIn is the only platform highly preferred for educational and knowledge-based content. Thus, making optimum use of it, we present your LinkedIn platform as a medium to educate your audience with long-form and informative content that drives traffic to your website and generates qualified leads.
                                    </p>
                            </div>
                        </div>

                        

                        <div class="col-lg-4 p-1">
                            <div class="sdnkk">
                                <img src="{{asset('img/sicon/lnk9.webp')}}" class="img-fluid" alt="Reports">    
                                    <h4 class="text-capitalize text-white mb-10">Timely Reports
                                    </h4>
                                    <p class="mb-20">
                                        Keeping you updated about the campaign’s insights and progress, we send every crucial bit of information about your LinkedIn marketing, including the improvement in follower base, engagement, actions, search view appearance, etc.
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
                        <h3 class="text-center text-black-100 mb-5">What Is The Need For LinkedIn Marketing Strategies?</h3>
                    </div>
                    
                    <div class="col-lg-6 mb-5">
                        
                        <div class="boxyle"><ul><li class="blim"> LinkedIn is a modern marketing platform that offers plenty of opportunities for company growth.</li></ul></div>
                        <div class="boxyle"><ul><li class="blim "> LinkedIn is the best platform for business and professional networking.</li></ul></div>
                        <div class="boxyle"><ul><li class="blim "> Personal branding and qualified leads are produced via LinkedIn marketing.</li></ul></div>
                        <div class="boxyle"><ul><li class="blim "> Compared to other social media channels, LinkedIn marketing demonstrates higher conversion rates.</li></ul></div>
                        <div class="boxyle"><ul><li class="blim "> Using LinkedIn as a platform, you may establish direct contact with your audience and do market research.</li></ul></div>
                        <div class="boxyle"><ul><li class="blim "> LinkedIn is a fantastic medium for informing and updating your audience about your business.</li></ul></div>
                        <div class="boxyle"><ul><li class="blim "> Building a professional reputation and promoting specialty messaging are also goals of LinkedIn marketing.</li></ul></div>
                        
                    </div>
                    <div class="col-lg-6 mb-5">
                      <img src="{{asset('img/linkd1.webp')}}" class="img-fluid" alt="Marketing">
                    </div>
                </div>
            </div>
        </div>


        <div class="container-fluid pt-5 pb-5 bg-dark">
            <div class="container">
              <div class="row">
                <div class="col-lg-12 text-white">
                    <h3 class="text-capitalize text-white text-center mb-20"> Why Is LinkedIn Marketing Important For Your Business? </h3>
                </div>
                <div class="col-lg-6 text-white">
                  <div class="gtbs"><span><i class="fas fa-check-circle"></i></span> Targeted Professional Audience</div>
                  <div class="gtbs"><span><i class="fas fa-check-circle"></i></span> B2B Networking and Lead Generation</div>
                  <div class="gtbs"><span><i class="fas fa-check-circle"></i></span> Brand Visibility and Authority</div>
                  <div class="gtbs"><span><i class="fas fa-check-circle"></i></span> Recruitment and Talent Acquisition</div>
                 
                 
                </div>
                <div class="col-lg-6">
                  <img src="{{asset('img/linkd2.webp')}}" class="img-fluid" alt="Marketing">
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
                                    <h3 class="text-capitalize mb-10">Digital Arabia: Your LinkedIn Marketing Partner</h3>
                                    <p class="mb-2">
                                        Digital Arabia isn't your typical marketing company; instead, it's a strategic partner dedicated to helping you navigate the complexities of LinkedIn marketing and creating custom plans that support your company's goals. We at Digital Arabia a LinkedIn Marketing agency in dubai are aware that a one-size-fits-all strategy will not work. Our team of specialists creates tailored LinkedIn marketing strategies that connect with your audience and get results since each brand has a distinctive story, audience, and set of goals.
                                    </p>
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
                                    <div class="dibgr text-center">
                                        <h2 class="text-capitalize text-dark mb-20"> Take Your Business To The Next Level With LinkedIn Marketing
                                        </h2>
                                        <p class="mb-10 text-center">
                                            Reach out to Digital Arabia and Schedule a Call To Get Started Today.
                                        </p>
                                        @include('layouts.contatus')
                                    </div>

                            <h3 class="text-capitalize text-center mt-4 mb-20">Frequently Asked Question   </h3>
                            <div class="accordion mb-4" id="accordionExample">
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                        Can you help my business regardless of its size or industry?
                                    </button>
                                  </h2>
                                  <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        Yes, Our expertise spans across industries, from B2B to B2C, and businesses of all sizes. Whether you're a startup, a small business, or an established enterprise, our LinkedIn marketing strategies can be tailored to meet your specific needs and goals.
                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                        What's the role of engagement in LinkedIn marketing?
                                    </button>
                                  </h2>
                                  <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        Engagement is crucial on LinkedIn. It involves actively participating in discussions, responding to comments, and connecting with relevant professionals. Genuine engagement boosts your content's visibility and helps you build meaningful connections with potential clients, partners, and industry peers.

                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                        Can you help my employees improve their LinkedIn profiles?
                                    </button>
                                  </h2>
                                  <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        Absolutely. We recognize the value of employee advocacy. We can provide guidance on optimizing LinkedIn profiles, sharing industry-related content, and leveraging the platform to enhance personal and company branding.
                                    </div>
                                  </div>
                                </div>

                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingfor">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefor" aria-expanded="false" aria-controls="collapsefor">
                                        How can LinkedIn marketing help with recruitment?
                                    </button>
                                  </h2>
                                  <div id="collapsefor" class="accordion-collapse collapse" aria-labelledby="headingfor" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        A strong LinkedIn presence can attract top-tier talent. By showcasing your company's culture, values, and accomplishments, you create an appealing image for potential candidates. Additionally, we can help you create content that highlights your workplace environment and values, making your business more attractive to prospective employees.
                                    </div>
                                  </div>
                                </div>

                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingfive">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefive" aria-expanded="false" aria-controls="collapsefive">
                                        Can you manage both organic content and paid advertising on LinkedIn?
                                    </button>
                                  </h2>
                                  <div id="collapsefive" class="accordion-collapse collapse" aria-labelledby="headingfive" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        Yes, Our services encompass both organic content creation and strategic paid advertising campaigns on LinkedIn. We develop engaging organic content to foster authentic connections and interactions, while our paid advertising expertise ensures that your message reaches a broader audience and potential clients.

                                    </div>
                                  </div>
                                </div>


                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingsix">
                                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsesix" aria-expanded="false" aria-controls="collapsesix">
                                        Can you help with LinkedIn advertising targeting options?
                                      </button>
                                    </h2>
                                    <div id="collapsesix" class="accordion-collapse collapse" aria-labelledby="headingsix" data-bs-parent="#accordionExample">
                                      <div class="accordion-body">
                                        Yes, LinkedIn's advertising platform provides robust targeting options, including industry, job title, company size, location, and more. We can help you refine your target audience and create tailored ad campaigns that reach the professionals most likely to be interested in your products or services.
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

