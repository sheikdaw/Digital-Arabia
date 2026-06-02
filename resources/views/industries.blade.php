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
<header class=" section-padding bdgrsa border-1 style-1 ">
    <div class="container">
        <div class="content">
            <div class="row">
                
                <div class="col-lg-7 m-auto p-lg-0 p-3">
                    <div class="info">
                        <div class="section-head">
  
                            <h1>
                              Industries 
  
                            </h1>
                            
                            <div class="text">
                                Boosting businesses, one search at a time.
                            </div>
                            <a href="" data-bs-toggle="modal" data-bs-target=".ctaModal" class="btn mkcta">GET STARTED NOW</a>
                        </div>
  
                       
  
                    </div>
                </div>
                <div class="col-lg-5 p-2">
                    <div style="width:500px;max-width:100%;"><div style="">
                       <img src="{{asset('img/indus.webp')}}" class="img-fluid" alt="industries"></div>
                        
                </div>
                </div>
            </div>
        </div>
    </div>
  
  </header>
<!-- ====== end header ====== -->

<main class="services-details-page style-5">

    <!-- ====== start careers-features ====== -->
    <section class="ser-details section-padding overflow-hidden">
        <div class="container">
            <div class="content">
                <div class="row gx-5">
                    <div class="col-lg-12">
                        <div class="main-info ">

                            <h1 class="text-capitalize text-center mb-50">Digital marketing for Various Industries- Digital Arabia </h1>
                            <p class="mb-40">
                                In fitness, fashion, education, and technology, Digital Arabia develops complete digital marketing plans for all sectors. We know how to confront unique challenges and opportunities, making sure your name stands out online. Lift your web spot and draw the audience you want with our work-focused way. 

                            </p>

                            <h2 class="text-capitalize text-center mb-50"> Our Digital Marketing Services for Diverse Industries </h2>
                            <div class="row">
                                <div class="col-lg-12 mb-3"><h3 class="text-capitalize text-center mb-10"> Healthcare Industry</h3></div>
                                <div class="col-lg-6">
                                    <h4 class="hfoe">Medical SEO</h4>
                                    <p>Boost how well you are seen online and find people searching for healthcare guidance</p>

                                    <h4 class="hfoe">Content Marketing</h4>
                                    <p>Share insightful information to build trust with others</p>

                                    <h4 class="hfoe">Social Media</h4>
                                    <p>Connect with people, give health tips, and grow a busy group for your health brand</p>
                                </div>
                                <div class="col-lg-6"><img src="{{asset('img/sicon/ind1.webp')}}" class="img-fluid" alt="health"></div>
                            </div>

                            <div class="row mt-5">
                                <div class="col-lg-12 mb-3"><h3 class="text-capitalize text-center mb-10"> Fashion And Retail</h3></div>
                                <div class="col-lg-6"><img src="{{asset('img/sicon/ind2.webp')}}" class="img-fluid" alt="Retail"></div>
                                <div class="col-lg-6 mt-lg-0 mt-2">
                                    <h4 class="hfoe">E-commerce SEO</h4>
                                    <p>Get more people to your webshop and sell more by strategic optimization</p>

                                    <h4 class="hfoe">Influencer Marketing</h4>
                                    <p>Team up with Influencers to show your content to more people</p>

                                    <h4 class="hfoe">Social Media Advertising</h4>
                                    <p>Display your latest fashions and possessions to catch the eye of those who love style</p>
                                </div>
                            </div>

                            <div class="row mt-5">
                                <div class="col-lg-12 mb-3"><h3 class="text-capitalize text-center mb-10"> Education Sector</h3></div>
                                <div class="col-lg-6">
                                    <h4 class="hfoe">PPC Advertising</h4>
                                    <p>PPC Advertising: Find people looking for educational programs and courses</p>

                                    <h4 class="hfoe">Email Marketing</h4>
                                    <p>Maintain contact with potential customers and inform students of upcoming courses and events</p>

                                    
                                </div>
                                <div class="col-lg-6"><img src="{{asset('img/sicon/ind3.webp')}}" class="img-fluid" alt="Marketing"></div>
                            </div>

                            <div class="row mt-5">
                                <div class="col-lg-12 mb-3"><h3 class="text-capitalize text-center mb-10"> Technology Industry</h3></div>
                                <div class="col-lg-6"><img src="{{asset('img/sicon/ind4.webp')}}" class="img-fluid" alt="Industry"></div>
                                <div class="col-lg-6 mt-lg-0 mt-2">
                                    <h4 class="hfoe">Search Advertising</h4>
                                    <p>Show your tech solutions to firms that want new tools</p>

                                    <h4 class="hfoe">LinkedIn Marketing</h4>
                                    <p>Connect with industry proffesionals and decision-makers to share your tech advancements</p>
                                </div>
                            </div>


                            <div class="row mt-5">
                                <div class="col-lg-12 mb-3"><h3 class="text-capitalize text-center mb-10"> Real Estate Sector</h3></div>
                                <div class="col-lg-6">
                                    <h4 class="hfoe">Local SEO</h4>
                                    <p>Attract local leads to your property firm by optimizing for location searches</p>

                                    <h4 class="hfoe">Social Media Engagement</h4>
                                    <p>Display property listings and successes to gain trust and draw in buyers</p>
                                </div>
                                <div class="col-lg-6"><img src="{{asset('img/sicon/ind5.webp')}}" class="img-fluid" alt="buyers"></div>
                            </div>

                            <div class="row mt-5">
                                <div class="col-lg-12 mb-3"><h3 class="text-capitalize text-center mb-10"> Food and Beverage Industry</h3></div>
                                <div class="col-lg-6"><img src="{{asset('img/fnb.webp')}}" class="img-fluid" alt="Food"></div>
                                <div class="col-lg-6 mt-lg-0 mt-2">
                                    <h4 class="hfoe">Social Media Management</h4>
                                    <p>Entice taste buds with amazing food photos and interesting posts</p>

                                    <h4 class="hfoe">Email Campaigns</h4>
                                    <p>Keep your customers updated on menu changes, deals, and events</p>
                                </div>
                            </div>

                           
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>


{{-- new --}}
<div class="container-fluid bigboex2 px-lg-2 p-3">
    <div class="container">    
        <div class="row">
            <div class="col-lg-12">
               
                <h3 class="text-center text-black-100 mb-3">What Differentiates Us?</h3>
                <p>Our commitment to quality and new ideas makes us special in a challenging market, ensuring that your brand's digital journey is not just powerful but also transformative.</p>
            </div>
            
            <div class="col-lg-6 mb-5">
                
                <div class="boxyle"><ul><li class="blim"> Expertise</li></ul></div>
                <div class="boxyle"><ul><li class="blim "> Innovation and Adaptability</li></ul></div>
                <div class="boxyle"><ul><li class="blim "> Industry Diversity</li></ul></div>
                <div class="boxyle"><ul><li class="blim "> Client-Centric Approach</li></ul></div>
                <div class="boxyle"><ul><li class="blim "> Personalized Attention</li></ul></div>
                <div class="boxyle"><ul><li class="blim "> End-to-End Solutions</li></ul></div>
                
            </div>
            <div class="col-lg-6 mb-0 mb-lg-5">
                <img src="{{asset('img/inds1.webp')}}" class="img-fluid">
            </div>
        </div>
    </div>
</div>

@include('layouts.centerform')
<div class="container-fluid bgwa">
    <div class="container">
      <div class="row  mb-2">
      <div class="col-lg-12 ">
        <h3 class="text-capitalize text-center mb-20">Why Digital Marketing Is Needed For Your Business?</h3>
        <p class="text-center">Digital promotion has evolved from an extra tactic to a key part of any thriving business</p>
        
        <div class="row d-flex justify-content-center">
          <div class="col-lg-4 my-3 px-4">
            <div class="row xsh">
              <div class="col-lg-12  text-center">
                <img src="{{asset('img/sicon/ind6.webp')}}" class="siconsiz" alt="Global">
                <h4 class=" text-center">Global Reach</h4>
                <p class="px-lg-4 px-0">Digital Marketing breaks down barriers, letting you reach a worldwide audience.. With the internet's reach expanding every day, your business can tap into markets far beyond your local area.</p>  
              </div>  
            </div>    
          </div>

          <div class="col-lg-4 my-3 px-4 ">
            <div class="row xsh">
              <div class="col-lg-12  text-center">
                <img src="{{asset('img/sicon/ind7.webp')}}" class="siconsiz" alt="Audience">
                <h4 class="text-center">Targeted Audience</h4>
                <p class="px-lg-4 px-0">Digital Marketing enables specific audience targeting, ensuring that your message resonates with the right people.
                </p>  
              </div>  
            </div>    
          </div>

          <div class="col-lg-4 my-3 px-4 ">
            <div class="row xsh">
              <div class="col-lg-12  text-center">
                <img src="{{asset('img/sicon/ind8.webp')}}" class="siconsiz" alt="Effective">
                <h4 class="text-center">Cost-Effective</h4>
                <p class="px-lg-4 px-0">Digital Marketing is often cheaper than traditional methods, allowing all businesses to compete without huge budgets.
                </p>
              </div>  
            </div>    
          </div>

          <div class="col-lg-4 my-3 px-4 ">
            <div class="row xsh">
              <div class="col-lg-12  text-center">
                <img src="{{asset('img/sicon/ind9.webp')}}" class="siconsiz" alt="ROI">
                <h4 class="text-center">Higher ROI</h4>
                <p class="px-lg-4 px-0">Targeted marketing campaigns and quantifiable results result in a higher Return on Investment.
                </p>
              </div>  
            </div>    
          </div>

          <div class="col-lg-4 my-3 px-4 ">
            <div class="row xsh">
              <div class="col-lg-12  text-center">
                <img src="{{asset('img/sicon/ind10.webp')}}" class="siconsiz" alt="Building">
                <h4 class="text-center">Brand Building</h4>
                <p class="px-lg-4 px-0">Digital Marketing helps build and strengthen your brand identity, creating a memorable brand image.
                </p>
              </div>  
            </div>    
          </div>

          <div class="col-lg-4 my-3 px-4 ">
            <div class="row xsh">
              <div class="col-lg-12  text-center">
                <img src="{{asset('img/sicon/ind11.webp')}}" class="siconsiz" alt="Personalization">
                <h4 class="text-center">Personalization</h4>
                <p class="px-lg-4 px-0">By tailoring content and offers, you create a more personalized customer experience, leading to higher conversion rates and customer loyalty.
                </p>
              </div>  
            </div>    
          </div>

          


        </div>
      </div>
      </div>
    </div>
  </div>
</main>
<main class="services-page style-5">


    <!-- ====== start features ====== -->
 <section class="features section-padding pt-50 style-5">
    <div class="container-fluid px-2 px-lg-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="section-head text-center mb-60 style-5">
                    <h2 class="mb-20 text-white"> Industries<span>  </span> </h2>
                </div>
            </div>
        </div>
        <div class="content">
            <div class="row">
                <div class="col-lg-4">
                    <a href="{{ url('automotive-digital-marketing-agency-dubai') }}" class="features-card mb-30 style-5">
                        <div class="icon">
                            <img src="{{asset('img/servicesimg/indus1.jpg')}}" alt="Automotive">
                        </div>
                        <div class="info">
                            <h5 class="card-title">
                                Automotive
                            </h5>
                            <p class="text">
                                Whether you're a car dealership, an auto parts manufacturer, or an automotive service provider, we have the expertise to enhance your online visibility, increase leads, and boost conversions in the highly competitive automotive industry.
                            </p>
                            <span class="mklj">Read more</span>
                        </div>
                    </a>
                </div>
                <div class="col-lg-4">
                    <a href="{{ url('b2b-digital-marketing-agency-dubai') }}" class="features-card mb-30 style-5">
                        <div class="icon">
                            <img src="{{asset('img/servicesimg/indus2.jpg')}}" alt="B2B">
                        </div>
                        <div class="info">
                            <h5 class="card-title">
                                B2B Marketing
                            </h5>
                            <p class="text">
                                We understand the nuances of B2B marketing in Dubai and can help you reach decision-makers, build brand credibility, and generate high-quality leads through effective digital strategies tailored specifically for your business-to-business needs.
                            </p>
                            <span class="mklj">Read more</span>
                        </div>
                    </a>
                </div>
                <div class="col-lg-4">
                    <a href="{{ url('education-digital-marketing-agency-dubai') }}" class="features-card mb-30 style-5">
                        <div class="icon">
                            <img src="{{asset('img/servicesimg/indus3.jpg')}}" alt="Education">
                        </div>
                        <div class="info">
                            <h5 class="card-title">
                                Education
                            </h5>
                            <p class="text">
                                Educational institutions face unique marketing challenges. Our team can help you attract prospective students, increase enrollment, and improve brand recognition through targeted digital marketing campaigns tailored to the education sector.
                            </p>
                            <span class="mklj">Read more</span>
                        </div>
                    </a>
                </div>
                <div class="col-lg-4">
                    <a href="{{ url('ecommerce-digital-marketing-agency-dubai') }}" class="features-card mb-30 style-5">
                        <div class="icon">
                            <img src="{{asset('img/servicesimg/indus4.jpg')}}" alt="commerce">
                        </div>
                        <div class="info">
                            <h5 class="card-title">
                                E-commerce
                            </h5>
                            <p class="text">
                                With the exponential growth of online retail, we provide comprehensive digital marketing solutions for ecommerce businesses in Dubai. From optimizing your website for higher conversions to running effective paid advertising campaigns, we help you stand out in the competitive ecommerce landscape.
                            </p>
                            <span class="mklj">Read more</span>
                        </div>
                    </a>
                </div>
                <div class="col-lg-4">
                    <a href="{{ url('manufacturing-digital-marketing-agency-dubai') }}" class="features-card mb-30 style-5">
                        <div class="icon">
                            <img src="{{asset('img/servicesimg/indus5.jpg')}}" alt="Manufacturing">
                        </div>
                        <div class="info">
                            <h5 class="card-title">
                                Manufacturing
                            </h5>
                            <p class="text">
                                Our expertise in digital marketing for the manufacturing industry enables us to position your brand as an industry leader, generate qualified leads, and increase sales by implementing strategies tailored to the unique needs and challenges of the manufacturing sector.
                            </p>
                            <span class="mklj">Read more</span>
                        </div>
                    </a>
                </div>

                <div class="col-lg-4">
                    <a href="{{ url('retail-digital-marketing-agency-dubai') }}" class="features-card mb-30 style-5">
                        <div class="icon">
                            <img src="{{asset('img/servicesimg/indus6.jpg')}}" alt="Brands">
                        </div>
                        <div class="info">
                            <h5 class="card-title">
                                Retail Brands
                            </h5>
                            <p class="text">
                                We specialize in helping retail brands thrive in the digital space. Our team leverages data-driven insights and consumer behavior analysis to create targeted marketing campaigns that increase brand visibility, drive foot traffic, and boost online sales.
                            </p>
                            <span class="mklj">Read more</span>
                        </div>
                    </a>
                </div>

                <div class="col-lg-4">
                    <a href="{{ url('healthcare-digital-marketing-agency-dubai') }}" class="features-card mb-30 style-5">
                        <div class="icon">
                            <img src="{{asset('img/servicesimg/indus7.jpg')}}" alt="Healthcare">
                        </div>
                        <div class="info">
                            <h5 class="card-title">
                                Healthcare
                            </h5>
                            <p class="text">
                                The healthcare industry requires a specialized approach to digital marketing. We can help medical practices, hospitals, and healthcare providers reach their target audience, build trust, and increase patient acquisition through effective online strategies.
                            </p>
                            <span class="mklj">Read more</span>
                        </div>
                    </a>
                </div>

                <div class="col-lg-4">
                    <a href="{{ url('real-estate-digital-marketing-agency-dubai') }}" class="features-card mb-30 style-5">
                        <div class="icon">
                            <img src="{{asset('img/servicesimg/indus8.jpg')}}" alt="Realestate">
                        </div>
                        <div class="info">
                            <h5 class="card-title">
                                Real Estate
                            </h5>
                            <p class="text">
                                Our industry-specific digital marketing solutions in Dubai for real estate professionals are designed to attract homebuyers and sellers, generate qualified leads, and increase brand visibility. We leverage advanced targeting techniques and engaging content to position your brand in the competitive real estate market.
                            </p>
                            <span class="mklj">Read more</span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
    <!-- ====== end features ====== -->

  

</main>
<main class="services-page style-5">
  <div class="container-fluid py-3 bg-dark">
    <div class="container">
        <div class="row gx-5">
            <div class="col-lg-12">
                <div class="main-info">

                    
                   

                    <h3 class="text-capitalize text-white text-center mt-2 mb-2"> Why We Are The Best?</h3>
                    <p class="text-center text-white">Our dedication to quality sets us apart. Digital Marketing is the key to success in a digital world, providing the tools needed to connect with your audience and boost your business.</p>
                    <div class="row">
                      <div class="col-lg-3 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/ind12.webp')}}" class="siconsiz" alt="Strategic"> <br> <h4 class="tofors">Strategic Mastery</h4><p>Our careful planning ensures each campaign is tailored to your business goals and audience.</p></div></div>
                      <div class="col-lg-3 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/ind13.webp')}}" class="siconsiz" alt="Innovation"> <br> <h4 class="tofors">Innovation Pioneers</h4><p>We don't just chase what's hot; we lead the way. Our forward-looking view means you'll always be ahead in the fast-changing tech world.</p></div></div>
                      <div class="col-lg-3 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/ind14.webp')}}" class="siconsiz" alt="Precision"> <br> <h4 class="tofors">Data-Driven Precision</h4><p>We make plans based on hard facts. We use numbers to shape our plans to get great outcomes and strong Return on Investment.</p></div></div>
                      <div class="col-lg-3 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/ind15.webp')}}" class="siconsiz" alt="Uncompromising"> <br> <h4 class="tofors">Uncompromising Quality</h4><p>From thinking to doing, we put our all into quality. Come experience top-tier work with us.</p></div></div>
                      
                      
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
{{-- end new --}}

       <!--Contents-->
       
    <!--End-Contents-->



    <div class="row services-details-page style-5">
        <div class="container">
        <h3 class="text-capitalize text-dark text-center mt-4 mb-20">Frequently Asked Question </h3>
        <div class="accordion mb-4" id="accordionExample">
            <div class="accordion-item">
            <h2 class="accordion-header" id="headingOne">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                    What industries can benefit from digital marketing services?
                </button>
            </h2>
            <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                <div class="accordion-body">
                    Many fields like health, style, learning, tech, houses, food, and others can grow with digital marketing services.
                </div>
            </div>
            </div>
            <div class="accordion-item">
            <h2 class="accordion-header" id="headingTwo">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                    How can digital marketing help my healthcare business?
                </button>
            </h2>
            <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                <div class="accordion-body">
                    Digital marketing helps more people see your health company online, meet people looking for health help, and establish your authority through your deep knowledge with useful information. 
                </div>
            </div>
            </div>
            <div class="accordion-item">
            <h2 class="accordion-header" id="headingThree">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                    Is digital marketing suitable for startups as well?
                </button>
            </h2>
            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                <div class="accordion-body">
                    Yes, for sure. Digital ads are low-cost ways that new companies can use to make their mark, get seen, and draw the crowd they want.
                </div>
            </div>
            </div>

            <div class="accordion-item">
            <h2 class="accordion-header" id="headingfor">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefor" aria-expanded="false" aria-controls="collapsefor">
                    What benefits does digital marketing offer for educational institutions?
                </button>
            </h2>
            <div id="collapsefor" class="accordion-collapse collapse" aria-labelledby="headingfor" data-bs-parent="#accordionExample">
                <div class="accordion-body">
                    Digital ads can help schools find new students with PPC advertising, keep students interested with emails, and make the school look like a top place for learning with educational content.
                </div>
            </div>
            </div>

            <div class="accordion-item">
            <h2 class="accordion-header" id="headingfive">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefive" aria-expanded="false" aria-controls="collapsefive">
                    How can I determine the most fitting digital marketing strategies for my industry?
                </button>
            </h2>
            <div id="collapsefive" class="accordion-collapse collapse" aria-labelledby="headingfive" data-bs-parent="#accordionExample">
                <div class="accordion-body">
                    Talk with our pros. We'll look at your field, goals, and who you want to reach, then suggest plans that match your field's style and your company's target.

                </div>
            </div>
            </div>


            <div class="accordion-item">
                <h2 class="accordion-header" id="headingsix">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsesix" aria-expanded="false" aria-controls="collapsesix">
                        How does Digital Arabia customize strategies for each industry's needs?
                    </button>
                </h2>
                <div id="collapsesix" class="accordion-collapse collapse" aria-labelledby="headingsix" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        We really look into your field, who wants to hear from you, and who else is in the game. This lets us make plans that fit just right for your field, aiming for the best results.
                    </div>
                </div>
                </div>










        </div>

        </div>
    </div>
@endsection

