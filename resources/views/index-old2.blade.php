@extends('layouts.apps')
@section('content')


    <!-- ====== start header ====== -->
    <header class="section-padding bgs style-1">
        <div class="container">
            <div class="content">
                <div class="row">
                    
                    <div class="col-lg-7 p-0">
                        <div class="info">
                            <div class="section-head">

                                <h1>
                                    Skyrocket Your Success with Digital Arabia's Dynamic Digital Marketing Solutions!

                                </h1>
                                {{-- <div class="text">
                                    We transform businesses of most major sectors with powerful and adaptable digital solutions that satisfy the needs of today.
                                </div> --}}
                            </div>

                            <div class="container">
                                <div class="row justify-content-center">
                                    <div class="col-lg-4 col-6 p-1 text-center">
                                        <div class="banbox">
                                            <h2 class="num1" data-val="567855455">000</h2>
                                            <div class="countext">Organic Traffic Generated</div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-6 p-1 text-center">
                                        <div class="banbox">
                                            <h2 class="num2" data-id="4569834">000</h2>
                                            <div class="countext">Qualified Leads Generated</div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 p-1 text-center">
                                        <div class="banbox">
                                            <div class="d-flex flex-row align-items-center justify-content-center"><span><h2 class="px-0">AED</h2></span> 
                                            <h2 class="num3 px-1" data-val="22500000">000</h2></div>
                                            <div class="countext">Revenue <br>Generated</div>
                                        </div>
                                    </div>
                                    {{-- <div class="col-lg-12">

                                        <div class="info">

                                                <div class="row">
                                                <div class="col">
                                                <div class="form-group">
                                                    <select name="ser" required class="form-control" id="isa">

                                                        <option value="Web Development">Web Development</option>
                                                        <option value="Search Engine Optimization">Search Engine Optimization</option>
                                                        <option value="Digital Marketing">Digital Marketing</option>
                                                        <option value="Search Engine Marketing">Search Engine Marketing</option>
                                                        <option value="Industries">Industries</option>
                                                    </select>

                                                </div>
                                                  </div>
                                                  <div class="col">
                                                    <div class="form-group">
                                                    <button type="submit" id="signup_btn" class="btn rounded-pill butn-blue6 hover-blue2 sm-butn fw-bold">
                                                        <span>
                                                            Analyze Now
                                                            <i class="bi bi-arrow-right ms-1"></i>
                                                        </span>
                                                    </button>
                                                    </div>
                                                </div>


                                                    </div>
                                                    <div class="row">
                                                        <div class="col mt-3">

                                                        </div>
                                                        </div>


                                            <form class="form" method="post" id="opfom">
                                                <div class="row mb-2">
                                                    <div class="col">
                                                        <div class="form-group">
                                                            <input type="text" name="" placeholder="Name" class="form-control" id="">

                                                        </div>
                                                     </div>

                                                  <div class="col">
                                                    <div class="form-group">
                                                        <input type="text" name="" placeholder="Phone" class="form-control" id="">

                                                    </div>
                                                   </div>
                                                </div>

                                                <div class="row mb-2">
                                                    <div class="col">
                                                        <div class="form-group">
                                                            <input type="email" name="" placeholder="Email" class="form-control" id="">

                                                        </div>
                                                     </div>

                                                  <div class="col">
                                                    <div class="form-group">
                                                        <input type="text" name=""  placeholder="Company Name" class="form-control" id="">

                                                    </div>
                                                   </div>
                                                </div>
                                                <div class="row">

                                                    <div class="col">
                                                        <div class="form-group">
                                                        <input type="text" name="" class="form-control" value="seo" id="gtval">
                                                        </div>
                                                    </div>

                                                    <div class="col">
                                                            <div class="form-group">
                                                            <button type="submit" class="btn rounded-pill butn-blue6 hover-blue2 sm-butn fw-bold">
                                                                <span>
                                                                    Send
                                                                    <i class="bi bi-arrow-right ms-1"></i>
                                                                </span>
                                                            </button>
                                                            </div>
                                                        </div>
                                                </div>
                                            </form>
                                        </div>




                                    </div> --}}
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="col-lg-5 p-2">
                        <div style="width:500px;max-width:100%;"><div style="height:0;padding-bottom:66.6%;position:relative;">
                            <iframe width="100%" height="" style="position:absolute;top:0;left:0;width:100%;height:100%;" frameborder="0" src="https://imgflip.com/embed/7zjahg"></iframe></div>
                            
                    </div>
                    </div>
                </div>
            </div>
        </div>

    </header>
    <!-- ====== end header ====== -->


    <!--Contents-->
    <main>

        <!-- ====== start clients ====== -->
@include('layouts.clints')
<!-- ====== end clients ====== -->

<section class="isn">
    <div class="container">
        <div class="row">
            <div class="section-head text-center mb-2 mt-4 style-5">
                <h2 class="mb-20"> Our Specific Sector</h2>
                
            </div>
            <div class="col-lg-3 p-1 col-6 mb-1">
                
                    <div class="isbx">
                        <a href="{{url('automotive')}}">
                            <img src="{{asset('img/i1.webp')}}" class="img-fluid mb-4" alt="">
                            <h6>Automotive</h6>
                        </a>
                    </div>
                
            </div>
            <div class="col-lg-3 col-6 p-1 mb-1">
                <div class="isbx">
                    <a href="{{url('b2b-marketing')}}">
                        <img src="{{asset('img/i2.webp')}}" class="mb-4" alt="">
                        <h6>B2B Marketing</h6>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-6 p-1 mb-1">
                <div class="isbx">
                    <a href="{{url('education')}}">
                        <img src="{{asset('img/i3.webp')}}" class="mb-4" alt="">
                        <h6>Education</h6>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-6 p-1 mb-1">
                <div class="isbx">
                    <a href="{{url('ecommerce')}}">
                        <img src="{{asset('img/i4.webp')}}" class="mb-4" alt="">
                        <h6>E-Commerce</h6>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-6 p-1 mb-1">
                <div class="isbx">
                    <a href="{{url('manufacturing')}}">
                        <img src="{{asset('img/i5.webp')}}" class="mb-4" alt="">
                        <h6>Manufacturing</h6>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-6 p-1 mb-1">
                <div class="isbx">
                    <a href="{{url('retail-brands')}}">
                        <img src="{{asset('img/i6.webp')}}" class="mb-4" alt="">
                        <h6>Retail Brands</h6>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-6 p-1 mb-1">
                <div class="isbx">
                    <a href="{{url('healthcare')}}">
                        <img src="{{asset('img/i7.webp')}}" class="mb-4" alt="">
                        <h6>Healthcare</h6>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-6 p-1 mb-1">
                <div class="isbx">
                    <a href="{{url('realestate')}}">
                        <img src="{{asset('img/i8.webp')}}" class="mb-4" alt="">
                        <h6>Realestate</h6>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

 <!-- ====== start about ====== -->
 <section class="about style-1">
    <div class="container-fluid">
        <div class="content py-2">

            <div class="about-info py-0">
                <div class="row justify-content-between">
                    <div class="col-lg-12">
                        <h2 class="text-center mb-3">Why Digital Marketing Services are Essential: How Can They Transform Your Business's Success?</h2>
                        <p>It is impossible to underestimate the importance of digital marketing services in today's hyperconnected world, particularly when they are entrusted to Digital Arabia's experience. Our services act as the connecting factor between companies and their target markets, advancing brands in the digital era. With a proven track record and a dedicated team of experts, Digital Arabia understands that a strong online presence is no longer just a benefit; it's now a need for success. </p>

                        <p>The transformative power of digital marketing lies in its ability to level the playing field for businesses of all sizes.  By successfully pursuing niche markets and providing individualized client experiences, small and medium-sized businesses may compete with industry giants. Through social media platforms, digital marketing also encourages direct communication between brands and customers, building trust and a sense of community. Companies may successfully negotiate the complexity of the online environment, keep up with market trends, and position themselves for long-term growth and success in the digital age by partnering with a dependable digital marketing partner. </p>
                    </div>
                </div>
                
                
            </div>
            

        </div>
    </div>
</section>
<!-- ====== end about ====== -->

<div class="container-fluid bigboex px-5 py-2">
    <div class="row">
        <div class="col-lg-12"><h3 class="mb-3 text-center mb-4">To give you an idea of why Digital Marketing is important, consider the following facts:
        </h3></div>
        <div class="col-lg-6 mb-5"><img src="{{asset('img/si1.webp')}}" class="img-fluid" alt=""></div>
        <div class="col-lg-6 mb-5">
            
            <div class="boxyle"><ul><li class="blim"> 66% of people use the Internet to find local and nearby companies goods and services to visit within 24 hours.</li></ul></div>
            <div class="boxyle"><ul><li class="blim "> 81% of consumers use the internet to research products and services before making a purchase. This means You're missing out on a huge opportunity to reach potential customers.</li></ul></div>
            <div class="boxyle"><ul><li class="blim "> 92% of businesses that use digital marketing say it has helped them increase brand awareness. When you use digital marketing to reach your target audience with relevant content, you can build brand awareness.</li></ul></div>
            <div class="boxyle"><ul><li class="blim "> 72% of businesses that use digital marketing say it has helped them generate leads. Digital marketing can help you generate leads by providing them with valuable content and encouraging them to take action.</li></ul></div>
        </div>
    </div>
</div>





 <!-- ====== start about ====== -->
 <section class="about style-1">
    <div class="container-fluid">
        <div class="content py-2">

            <div class="about-info py-0">
                <div class="row justify-content-between">
                    
                </div>
                
                
            </div>
            

        </div>
    </div>
</section>
<!-- ====== end about ====== -->

<div class="container-fluid bigboex2 p-5">
    <div class="row">
        <div class="col-lg-12">
            <h2 class="text-center mb-3">Why Digital Arabia is The Leading Digital Marketing Agency In UAE?</h2>
            <p class="text-center mb-3">    We have worked with many clients from Various Industries and given consistent Result in our work. We helped Businesses achieve their goal. Digital Arabia consistently delivers  results, transforming businesses and driving remarkable growth across various digital marketing channels.
            </p>

          
        </div>
        
        <div class="col-lg-6 mb-5">
            
            <div class="boxyle"><ul><li class="blim"> Our targeted ad campaigns led to a 60% rise in engagement, resulting in a substantial boost in our client brand visibility.</li></ul></div>
            <div class="boxyle"><ul><li class="blim ">By implementing tailored email campaigns, we assisted our client in doubling their open rates and achieving a 40% rise in click rates.</li></ul></div>
            <div class="boxyle"><ul><li class="blim ">We revamped the website for our client, resulting in a 45% reduction in bounce rates and an impressive 60% increase in average session duration.</li></ul></div>
            <div class="boxyle"><ul><li class="blim "> We have assisted our client in achieving a 50% decrease in cost per acquisition (CPA) and a 20% increase in overall return on investment (ROI).</li></ul></div>
        </div>
        <div class="col-lg-6 mb-5"><img src="{{asset('img/si2.webp')}}" class="img-fluid" alt=""></div>
    </div>
</div>


<section class="stepby">
    <div class="container">
        <div class="row">
          <div class="col-md-12">
            <h2 class="text-center mb-5">Our Step-By-Step Approach Towards Digital Marketing
            </h2>
            <div class="road-map-main">
              <div class="road-map-wrapper">
                <div class="road-map-circle">
                  <span
                    class="road-map-circle-text d-flex align-items-center justify-content-center"
                    >1</span
                  >
                </div>
                <div class="road-map-card">
                  <h4 class="card-head">Understanding Project Requirements</h4>
                  <p class="card-text">
                    Every successful digital marketing campaign begins with a deep understanding of your business, goals, and target audience. We start by listening to your needs, challenges, and aspirations. Our team delves into your industry landscape and analyzes your competition. This foundational step ensures that our strategies are aligned with your unique objectives and market dynamics.
                  </p>
                </div>
              </div>
              <div class="road-map-wrapper">
                <div class="road-map-circle">
                  <span
                    class="road-map-circle-text d-flex align-items-center justify-content-center"
                    >2</span
                  >
                </div>
                <div class="road-map-card">
                  <h4 class="card-head">Planning Tailored Strategy</h4>
                  <p class="card-text">
                    With insights in hand, we craft a bespoke digital marketing strategy that is designed to elevate your brand's online presence. This strategy is a roadmap that outlines the platforms, channels, and tactics we'll use to achieve your goals. From SEO to social media, content creation to paid advertising, every facet is strategically designed to deliver impactful results.
                  </p>
                </div>
              </div>
              <div class="road-map-wrapper">
                <div class="road-map-circle">
                  <span
                    class="road-map-circle-text d-flex align-items-center justify-content-center"
                    >3</span
                  >
                </div>
                <div class="road-map-card">
                  <h4 class="card-head">Starting The Work</h4>
                  <p class="card-text">
                    With a solid strategy in place, we roll up our sleeves and put our plan into action. Our team of experts collaborates to execute the various elements of the strategy, whether it's creating engaging content, optimizing your website, managing social media profiles, or launching targeted ad campaigns. Throughout this phase, we maintain open lines of communication to keep you updated on progress.
                  </p>
                </div>
              </div>
              <div class="road-map-wrapper">
                <div class="road-map-circle">
                  <span
                    class="road-map-circle-text d-flex align-items-center justify-content-center"
                    >4</span
                  >
                </div>
                <div class="road-map-card">
                  <h4 class="card-head">Final Result</h4>
                  <p class="card-text">
                    The culmination of our efforts leads to the final result - a transformed digital presence that resonates with your audience and drives tangible outcomes. This could mean increased website traffic, improved search engine rankings, higher engagement rates, or more conversions. We analyze the data, measure the impact, and present you with a comprehensive report that showcases the growth achieved through our collaborative journey.
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
</section>



<section class="prosa">
    <div class="container p-0">
        <div class="row m-0 p-0">
            <div class="section-head mb-1 mb-lg-5">
                <h6 class="text-uppercase wow fadeInUp text-center">Our Services</h6>
                <h2 class="wow text-center fadeInUp">
                    What digital marketing services does Digital Arabia offer?
                </h2>
                <p class="wow text-center fadeInUp">We offer a wide range of digital marketing services, including but not limited to:</p>
            </div>
            <div class="col-lg-4 p-1">
                <div class="bko">
                    <img src="{{asset('img/a1.webp')}}" class="img-fluid" alt="">
                    <h5><a href="{{ url('search-engine-optimization')}}">Search Engine Optimization</a></h5>
                    <p>Boost your online presence with our expert Search Engine Optimization (SEO) service. We enhance your website's visibility, drive organic traffic, and improve search engine rankings, maximizing your digital reach and engagement. 
                    </p>
                </div>
            </div>
            <div class="col-lg-4 p-1">
                <div class="bko">
                    <img src="{{asset('img/a2.webp')}}" class="img-fluid" alt="">
                    <h5><a href="{{ url('search-engine-marketing')}}">Social Media Management</a></h5>
                    <p>Elevate your brand's online identity with our strategic social media management. We curate engaging content, interact with your audience, and execute targeted ad campaigns, ensuring your message resonates across platforms.
                    </p>
                </div>
            </div>
            <div class="col-lg-4 p-1">
                <div class="bko">
                    <img src="{{asset('img/a3.webp')}}" class="img-fluid" alt="">
                    <h5><a href="{{ url('pay-per-click-advertising')}}">Pay-Per-Click (PPC) <br> Advertising</a></h5>
                    <p>Drive immediate, targeted traffic to your website through our PPC expertise. We craft compelling ad campaigns, optimize keywords, and manage budgets to maximize your ROI and amplify your online visibility.
                    </p>
                </div>
            </div>
            <div class="col-lg-4 p-1">
                <div class="bko">
                    <img src="{{asset('img/a4.webp')}}" class="img-fluid" alt="">
                    <h5><a href="{{ url('search-advertising-company')}}">Content Creation and Marketing</a></h5>
                    <p>Our creative team produces captivating content that speaks to your audience. From blog posts to videos, we ensure your brand story is told effectively, enhancing engagement and establishing your authority in the industry.
                    </p>
                </div>
            </div>
            <div class="col-lg-4 p-1">
                <div class="bko">
                    <img src="{{asset('img/a5.webp')}}" class="img-fluid" alt="">
                    <h5><a href="{{ url('digital-marketing')}}">Email Marketing</a></h5>
                    <p>Nurture customer relationships and boost conversions through personalized email campaigns. We design, deploy, and analyze email strategies that resonate, keeping your audience informed and engaged. 
                    </p>
                </div>
            </div>
            <div class="col-lg-4 p-1">
                <div class="bko">
                    <img src="{{asset('img/a6.webp')}}" class="img-fluid" alt="">
                    <h5><a href="{{ url('influencer-marketing')}}">Influencer Collaborations</a></h5>
                    <p>Leverage influential voices to expand your brand's reach. We identify, connect, and manage collaborations with relevant influencers, enabling authentic connections that drive awareness and credibility. 
                    </p>
                </div>
            </div>
            <div class="col-lg-4 p-1">
                <div class="bko">
                    <img src="{{asset('img/s1.webp')}}" class="img-fluid" alt="">
                    <h5><a href="{{url('web-development')}}">Website Design and Development</a></h5>
                    <p>Make a lasting online impression with our custom website solutions. We design user-friendly interfaces and develop responsive, functional websites that align with your brand's aesthetics and goals.</p>
                </div>
            </div>
            <div class="col-lg-4 p-1">
                <div class="bko">
                    <img src="{{asset('img/a7.webp')}}" class="img-fluid" alt="">
                    <h5><a href="{{url('lead-generation')}}">Analytics and Performance Tracking</a></h5>
                    <p>Gain insights into your digital strategies with our comprehensive analytics. We track key performance metrics, analyze data, and provide actionable insights, ensuring continuous optimization for better results.
                    </p>
                </div>
            </div>
            <div class="col-lg-4 p-1">
                <div class="bko">
                    <img src="{{asset('img/s5.webp')}}" class="img-fluid" alt="">
                    <h5><a href="{{ url('industries')}}">Industries</a></h5>
                    <p>From healthcare to fashion, education to technology, Digital Arabia tailors comprehensive digital marketing strategies for diverse industries. Our expertise navigates unique challenges and opportunities, ensuring your brand shines in the digital realm.</p>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="oass">
    <div class="container">
        <div class="row">
            <h5>Our Association & Certification</h5>
            <div class="col-lg-4 mb-2 text-center"><img src="{{asset('img/os1.webp')}}" alt=""></div>
            <div class="col-lg-4 mb-2 text-center"><img src="{{asset('img/os2.webp')}}" alt=""></div>
            <div class="col-lg-4 mb-2 text-center"><img src="{{asset('img/os3.webp')}}" alt=""></div>
            
        </div>
    </div>
</section>
  
   
<section class="mt-5 mb-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h2 class="text-center">Let’s work together!</h2>
                <p>
                    Are you ready to grow your brand? Together, let's work to develop a digital success story. We'll create strategies that have an impact over time using your vision and Digital Arabia's expertise. Collaboration with us is a path towards unmatched growth, from enhancing your web visibility to generating conversions. Contact us right away to start this thrilling digital experience!

                </p>

               
                

            </div>
        </div>
    </div>

    <div class="container-fluid px-5">
        <h3 class="text-capitalize mt-4 text-center mb-20">Frequently Asked Question</h3>
        <div class="row">
            <div class="col-lg-6 d-flex align-items-center"><img src="{{asset('img/si3.webp')}}" class="img-fluid" alt=""></div>
            <div class="col-lg-6">
                <div class="accordion mb-4" id="accordionExample">
                    <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                            How can Digital Arabia help my business succeed online?
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            At Digital Arabia, we specialize in crafting tailored digital marketing strategies that align with your business goals. We analyze your industry, competition, and target audience to create data-driven campaigns that maximize your online presence and drive meaningful results.
                        </div>
                    </div>
                    </div>
                    <div class="accordion-item">
                    <h2 class="accordion-header" id="headingTwo">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                            How do you measure the success of digital marketing campaigns?
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            We employ various key performance indicators (KPIs) to measure the success of our campaigns. These may include website traffic, click-through rates, conversion rates, social media engagement, and more. Our transparent reporting ensures you're informed about the progress and impact of each campaign.
                        </div>
                    </div>
                    </div>
                    <div class="accordion-item">
                    <h2 class="accordion-header" id="headingThree">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                            How can I justify investing in digital marketing to my stakeholders?
                        </button>
                    </h2>
                    <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            Digital marketing offers a measurable return on investment (ROI). With analytics and tracking tools, you can see exactly how your campaigns are performing and the impact on your business's bottom line. Additionally, digital marketing allows you to reach a larger and more targeted audience compared to traditional marketing methods.
                        </div>
                    </div>
                    </div>

                    <div class="accordion-item">
                    <h2 class="accordion-header" id="headingfor">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefor" aria-expanded="false" aria-controls="collapsefor">
                            Can you work within my budget constraints?

                        </button>
                    </h2>
                    <div id="collapsefor" class="accordion-collapse collapse" aria-labelledby="headingfor" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            Yes, we understand that budgets can vary. Our team is skilled at creating effective strategies that align with different budget levels. We'll work with you to find the best approach that maximizes your investment and delivers the desired results.
                        </div>
                    </div>
                    </div>

                    <div class="accordion-item">
                    <h2 class="accordion-header" id="headingfive">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefive" aria-expanded="false" aria-controls="collapsefive">
                            What if my business operates on a local scale? Can you still help?
                        </button>
                    </h2>
                    <div id="collapsefive" class="accordion-collapse collapse" aria-labelledby="headingfive" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            Yes, we can tailor our strategies to focus on local markets. Local SEO, geo targeted advertising, and location-based social media campaigns are just a few ways we can help your business connect with your local audience effectively.

                        </div>
                    </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>






    <!-- ====== start portfolio ====== -->
    <section class="portfolio section-padding style-1">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="section-head mb-60">
                        <h6 class="color-yellow text-uppercase wow fadeInUp">Portfolio</h6>
                        <h2 class="wow fadeInUp">
                            Latest Projects From Our Team
                        </h2>
                    </div>
                </div>
            </div>
            <div class="content wow fadeIn slow">
                <div class="portfolio-slider">
                    <div class="swiper-container">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="portfolio-card">
                                    <div class="img">
                                        <img src="{{asset('img/p18.webp')}}" alt="">
                                    </div>
                                    <div class="info">
                                        <h5>
                                            <a href="#"> JACQUES LA COUPE </a>
                                        </h5>
                                        <small class="d-block text-uppercase">Hair and Beauty Salon</small>
                                        <div class="text">
                                            Lorem, ipsum dolor sit amet consectetur adipisicing elit. Eligendi, fugiat.
                                        </div>
                                        <div class="tags">
                                            <a href="#">Laravel</a>
                                            <a href="#">HTML5</a>
                                            <a href="#">CSS3</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="portfolio-card">
                                    <div class="img">
                                        <img src="{{asset('img/p16.webp')}}" alt="">
                                    </div>
                                    <div class="info">
                                        <h5>
                                            <a href="#"> Laiba Real Estate </a>
                                        </h5>
                                        <small class="d-block text-uppercase">Real Estate</small>
                                        <div class="text">
                                            Lorem, ipsum dolor sit amet consectetur adipisicing elit. Eligendi, fugiat.
                                        </div>
                                        <div class="tags">
                                            <a href="#">Laravel</a>
                                            <a href="#">HTML5</a>
                                            <a href="#">CSS3</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="portfolio-card">
                                    <div class="img">
                                        <img src="{{asset('img/p15.webp')}}" alt="">
                                    </div>
                                    <div class="info">
                                        <h5>
                                            <a href="#"> Vegas Properties </a>
                                        </h5>
                                        <small class="d-block text-uppercase">Property Seller</small>
                                        <div class="text">
                                            Lorem, ipsum dolor sit amet consectetur adipisicing elit. Eligendi, fugiat.
                                        </div>
                                        <div class="tags">
                                            <a href="#">Laravel</a>
                                            <a href="#">HTML5</a>
                                            <a href="#">CSS3</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="portfolio-card">
                                    <div class="img">
                                        <img src="{{asset('img/p13.webp')}}" alt="">
                                    </div>
                                    <div class="info">
                                        <h5>
                                            <a href="#"> Sobha </a>
                                        </h5>
                                        <small class="d-block text-uppercase">Realestate</small>
                                        <div class="text">
                                            Lorem, ipsum dolor sit amet consectetur adipisicing elit. Eligendi, fugiat.
                                        </div>
                                        <div class="tags">
                                            <a href="#">Wordpress</a>
                                            <a href="#">HTML5</a>
                                            <a href="#">CSS3</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ====== slider pagination ====== -->
                    <div class="swiper-pagination"></div>

                    <!-- ====== slider navigation ====== -->
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                </div>
            </div>
        </div>

    </section>
    <!-- ====== end portfolio ====== -->


    <!-- ====== start testimonials ====== -->


    <section class="testis section-padding style-1">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="section-head mb-60">
                        <h2 class="wow text-center fadeInUp">
                            TESTIMONIALS
                        </h2>
                        <p class="text-center">Learn Why Digital Arabia is the ardent digital marketing service for 100+ businesses.</p>
                    </div>
                </div>
            </div>
            <div class="content wow fadeIn slow">
                <div class="testis-slider">
                    <div class="swiper-container">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="testis-card">

                                    <div class="info">

                                        <div class="text  ">
                                            We must have researched at least 10 companies before choosing Idea Web Development. We are extremely satisfied with the results and services we had received from Digital Arabia ,executives (no matter at what time you call him, he will always pick up the phone for sure). Very professional company, fast service and great advice! Your people really are the best and have done a great job for us.
                                        </div>
                                        

                                    </div>
                                    <h5>JACQUES HANNA </h5>
                                    <div class="citp">Jacques La Coupe, Dubai</div>
                                    <div class="rate_stars">
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="testis-card">

                                    <div class="info">

                                        <div class="text textse">
                                            Digital Arabia is hands down the BEST website development company I've come across in Dubai. Their team, especially Midhun, are the epitome of professional, proficient, and punctual. I've needed to develop 3 very different websites within the past few months. Not only have they done an outstanding job, but Midhun is always available to talk and make updates/changes as necessary and good part about them is they wont charge extra frequent changes. You do not need to look any further if you are looking to develop a website or have media or Digital marketing needs. You will not find a better team than Digital Arabia team.
                                        </div>
                                        <input type="checkbox" class="text-btn" />
                                    </div>
                                    <h5>JOSEPH LAMERA </h5>
                                    <div class="citp">Trevi Group, Dubai</div>
                                    <div class="rate_stars">
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="testis-card">

                                    <div class="info">

                                        <div class="text">
                                            When it comes to creating professional, attractive, and effective websites, selection of a better team of professionals is the most critical decision. We choose Digital Arabia as their attention to details is fabulous, in a matter of days, we had a tremendous proposal, above and beyond our expectations. The quality of their code and their flexibility were two stand-out qualities of their team.
                                        </div>

                                    </div>
                                    <h5>AAMIR MOHAMMED </h5>
                                    <div class="citp">Managing Director, Adchem, Dubai.</div>
                                    <div class="rate_stars">
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="testis-card">

                                    <div class="info">

                                        <div class="text">
                                            We've had a terrific experience with the team at Digital Arabia! After having a terrible experience with our two prior SEO & digital provider agencies, we were absolutely blown away by Shahid and the team at Digital Arabia. They listen to our goals and have provided thoughtful recommendations and ideas that produced immediate and tangible results for our business. We highly recommend them.
                                        </div>

                                    </div>
                                    <h5>IBRAHIM BERCHHAWALA</h5>
                                    <div class="citp">Infinite Creations, Dubai</div>
                                    <div class="rate_stars">
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>

                    <!-- ====== slider pagination ====== -->
                    <div class="swiper-pagination"></div>

                    <!-- ====== slider navigation ====== -->
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                </div>
            </div>
        </div>

    </section>

    <!-- ====== end testimonials ====== -->



    <!-- ====== start blog ====== -->
    <section class="blog section-padding style-1">
        <div class="container">
            <div class="row">
                <div class="col ">
                    <div class="section-head mb-60">
                        <h6 class="blakc text-uppercase wow fadeInUp">our press</h6>
                        <h2 class="wow fadeInUp blakch2">
                            Latest <span class="fw-normal">Blog</span>
                        </h2>
                    </div>
                </div>
            </div>
            <div class="content">
                <div class="blog_slider">
                    <div class="swiper-container">
                        <div class="swiper-wrapper">
                            @foreach ($datalat as $datalat)
                            <div class="swiper-slide">
                                <div class="blog_box">

                                    <div class="img">
                                        <img src="{{asset('images/blog')}}/{{$datalat->imgfold}}" alt="">
                                    </div>
                                    <div class="info">
                                        <h6><a href="{{url('blog')}}/{{$datalat->slug}}">{{$datalat->blog_title}}</a></h6>

                                        <div class="text">
                                            {!! \Illuminate\Support\Str::limit(strip_tags($datalat->blog_content), 50, $end='...') !!}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <!-- ====== slider navigation ====== -->
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-button-next"></div>
                </div>
            </div>
        </div>
    </section>
    <!-- ====== end blog ====== -->

        <!-- ====== start Plan ====== -->
       
    <!-- ====== End Plan ====== -->


</main>
    <!--End-Contents-->



@endsection
