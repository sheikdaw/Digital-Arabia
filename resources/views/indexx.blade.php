@extends('layouts.apps')
@section('metadetails')
 <title>index</title>
<meta name="description" content="index" /> 
<meta name="keywords" content="index" />

<!-- Facebook Meta Tags -->
<meta property="og:url" content="<?php echo url()->current(); ?>">
<meta property="og:type" content="website">
<meta property="og:title" content="index">
<meta property="og:description" content="index">


<!-- Twitter Meta Tags -->
<!--<meta name="twitter:card" content="summary_large_image">-->
<!--<meta property="twitter:domain" content="digitalarabia.ae">-->
<!--<meta property="twitter:url" content="<?php echo url()->current(); ?>">-->



<!--<script type="application/ld+json"> -->
<!--    {-->
<!--    "@context": "https://schema.org",-->
<!--    "@type": "LocalBusiness",-->
<!--    "name": "Digital Arabia",-->
<!--    "image": "https://www.digitalarabia.ae/img/danewlogos.svg",-->
<!--    "@id": "https://www.digitalarabia.ae/",-->
<!--    "url": "https://www.digitalarabia.ae/",-->
<!--    "telephone": "+971 585819677",-->
<!--    "priceRange": "$$$",-->
<!--    "address": {-->
<!--    "@type": "PostalAddress",-->
<!--    "streetAddress": "Aspin Commercial Tower - 704 Sheikh Zayed Rd - Trade Centre - Trade Centre 1 - Dubai",-->
<!--    "addressLocality": "Dubai",-->
<!--    "postalCode": "",-->
<!--    "addressCountry": "AE"-->
<!--    },-->
<!--    "aggregateRating": {-->
<!--    "@type": "AggregateRating",-->
<!--    "ratingValue": "5.0",-->
<!--    "ratingCount": "41"-->
<!--    },-->
<!--    "geo": {-->
<!--    "@type": "GeoCoordinates",-->
<!--    "latitude": 25.2089939,-->
<!--    "longitude": 55.2534691-->
<!--    },-->
<!--    "openingHoursSpecification": {-->
<!--    "@type": "OpeningHoursSpecification",-->
<!--    "dayOfWeek": [-->
<!--    "Monday",-->
<!--    "Tuesday",-->
<!--    "Wednesday",-->
<!--    "Thursday",-->
<!--    "Friday"-->
<!--    ],-->
<!--    "opens": "09:00",-->
<!--    "closes": "18:00"-->
<!--    },-->
<!--    "sameAs": [-->
<!--    "https://www.facebook.com/digitalarabiaofficial/",-->
<!--    "https://twitter.com/da_dubai?lang=en",-->
<!--    "https://www.instagram.com/digitalarabia_official/",-->
<!--    "http://linkedin.com/company/digital-arabia-fz-llc",-->
<!--    "https://www.youtube.com/channel/UCyTzdbE_3yY4MygLKKsHGPA"-->
<!--    ]-->
<!--    }-->
<!--    </script>-->
<!--    <script type="application/ld+json">{-->
<!--        "@context": "https://schema.org/",-->
<!--        "@type": "CreativeWorkSeries",-->
<!--        "name": "Digital Arabia",-->
<!--        "aggregateRating": {-->
<!--            "@type": "AggregateRating",-->
<!--            "ratingValue": "5",-->
<!--            "bestRating": "5",-->
<!--            "ratingCount": "41"-->
<!--        }-->
<!--    }-->
<!--</script>-->
<!--<script type="application/ld+json">-->
<!--    {-->
<!--      "@context": "https://schema.org",-->
<!--      "@type": "FAQPage",-->
<!--      "mainEntity": [{-->
<!--        "@type": "Question",-->
<!--        "name": "How much does a digital marketing agency cost in Dubai?",-->
<!--        "acceptedAnswer": {-->
<!--          "@type": "Answer",-->
<!--          "text": "The cost of a digital marketing agency in Dubai varies based on services required and target audience. Prices typically range from AED 5,000 to AED 20,000 per month, depending on scope and competition."-->
<!--        }-->
<!--      },{-->
<!--        "@type": "Question",-->
<!--        "name": "Is it worth hiring a digital marketing agency?",-->
<!--        "acceptedAnswer": {-->
<!--          "@type": "Answer",-->
<!--          "text": "Yes, Of course! Digital marketing agencies play a major role in increasing your business profit and brand visibility online using multi-channel strategies. Choose Smartly! Digital Arabia is the No.1 recognized Digital Marketing Agency in Dubai for more sales and traffic."-->
<!--        }-->
<!--      },{-->
<!--        "@type": "Question",-->
<!--        "name": "Who is the best digital marketing company in dubai?",-->
<!--        "acceptedAnswer": {-->
<!--          "@type": "Answer",-->
<!--          "text": "Digital Arabia is the Google top-rated digital marketing agency in Dubai, with expertise, and a proven track record in delivering permanent quality results for clients across the world from different industries."-->
<!--        }-->
<!--      },{-->
<!--        "@type": "Question",-->
<!--        "name": "How can Digital Arabia help my business succeed online?",-->
<!--        "acceptedAnswer": {-->
<!--          "@type": "Answer",-->
<!--          "text": "At Digital Arabia, we specialize in crafting tailored digital marketing strategies that align with your business goals. We analyze your industry, competition, and target audience to create data-driven campaigns that maximize your online presence and drive meaningful results."-->
<!--        }-->
<!--      }]-->
<!--    }-->
<!--    </script>-->
    
@endsection
@section('content')


    <!-- ====== start header ====== -->
    <header class=" section-padding gfh border-1 style-1 ">
        <div class="container-fluid px-lg-5 px-2">
            <div class="content">
                <div class="row">
                    
                    <div class="col-lg-6 order-lg-1 pt-0 order-2 m-auto p-lg-0 p-2">
                        <div class="info">
                            <div class="section-head text-lg-start text-center">
      
                                <h1 class="mb-lg-4 mb-0 text-lg-start text-center">
                                    Digital Marketing Agency in Dubai
      
                                </h1>
                                
                                <div class="text mb-4 d-lg-inline-block d-none">
                                    Digital Arabia is a reliable digital marketing agency in Dubai for 360-degree digital marketing solutions. We make businesses noticeable by establishing a powerful online brand presence, taking your reach to the untapped market. We help 400+ big and small businesses in various industries around the Middle East Region to grow online.
    
                                </div>
                                 <div class="row  d-lg-flex d-none">
                                    <div class="col-lg-3"><img src="{{asset('img/os2.webp')}}" height="60px" alt=""></div>
                                    <div class="col-lg-4"><img src="{{asset('img/os1.webp')}}" height="60px" alt=""></div>
                                    <div class="col-lg-4"><img src="{{asset('img/os3.webp')}}" height="60px" alt=""></div>
                                </div> 
                                <!--<div class="row d-lg-flex d-none">-->
                                <!--    <div class="col-lg-3"><a href="https://www.digitalarabia.ae/lead-generation-company-in-dubai"><img src="{{asset('img/ban1.png')}}" alt=""></a></div>-->
                                <!--    <div class="col-lg-3"><a href="https://www.digitalarabia.ae/seo-company-dubai"><img src="{{asset('img/ban2.png')}}" alt=""></a></div>-->
                                <!--    <div class="col-lg-3"><a href="https://www.digitalarabia.ae/email-marketing-agency"><img src="{{asset('img/ban3.png')}}" alt=""></a></div>-->
                                <!--    <div class="col-lg-3"><a href="https://www.digitalarabia.ae/pay-per-click-advertising"><img src="{{asset('img/ban4.png')}}" alt=""></a></div>-->
                                <!--    <div class="col-lg-3"><a href="https://www.digitalarabia.ae/facebook-marketing-agency-in-dubai"><img src="{{asset('img/ban5.png')}}" alt=""></a></div>-->
                                <!--    <div class="col-lg-3"><a href="https://www.digitalarabia.ae/instagram-marketing"><img src="{{asset('img/ban6.png')}}" alt=""></a></div>-->
                                <!--    <div class="col-lg-3"><a href="https://www.digitalarabia.ae/youtube-marketing"><img src="{{asset('img/ban7.png')}}" alt=""></a></div>-->
                                <!--    <div class="col-lg-3"><a href="https://www.digitalarabia.ae/social-media-marketing-in-dubai"><img src="{{asset('img/ban8.png')}}" alt=""></a></div>-->
                                <!--</div>-->
                                <a href="" data-bs-toggle="modal" data-bs-target=".ctaModal" class="btn  mkcta mt-lg-5 mt-4">Get Your Free Site Audit</a>
                            </div>
      
                           
       
                        </div>
                    </div>
                    <div class="col-lg-6 order-1 p-2">
                        
                           {{-- <img src="{{asset('img/web-design.png')}}" class="img-fluid" alt="Website Design"></div> --}}
                          
                           <iframe src="https://lottie.host/embed/a30943a4-e465-42f5-abba-a4246cb326af/7woP9Ezcdk.json" class="loito"></iframe>
                    
                    </div>
            </div>
        </div>
      
    </header>
    <!-- ====== end header ====== -->


    <!--Contents-->
    <main>

        <!-- ====== start clients ====== -->


<div class="section-head px-lg-5 px-2 mt-5 mb-40 style-5">
<div class="row">
    <div class="col-lg-6 text-center">
        <img src="{{asset('img/in1ass.webp')}}" class="slposa mb-3" alt="">
    </div>
    <div class="col-lg-6">
        <h2 class="mb-20"> Digital Marketing Agency in Dubai That Helps Connect Your Brand Globally  </h2>
        <p class="">Digital Arabia drives business growth by emphasizing the long-term success of your business and committing to excellence. Using top-notch technology and a customer-centric approach, we cater to your needs and help you gain a competitive edge in your industry. As a digital marketing company in Dubai, we customize digital marketing solutions tailored to your specific market.
            <br><br>
            The team at Digital Arabia has already worked with a wide range of businesses, helping them achieve their unique digital ambitions by adapting to an ever-changing digital landscape. In case you are looking forward to stepping up into a new market, we can make it happen.
             </p>
        <div class="col-lg-12 d-none d-lg-block px-3"><a href="" data-bs-toggle="modal" data-bs-target=".ctaModal" class="btn mkcta">Get Your Free Consultation</a></div> 
    </div>
</div>
    
</div>
<!-- ====== end clients ====== -->
<section class="numbers  style-8 pt-lg-40 pt-0">
    
    <div class="numbers-btm px-lg-5 px-2 pb-5">
        <div class="container-fluid">
            <div class="numbers-content">
                <div class="row justify-content-center">
                    <div class="col-lg-2 text-center col-sm-6 ">
                        <div class="number-card style-8 mt-4 mt-lg-0 wow fadeInUp" >
                            
                            <div class="inf">
                                <img src="{{asset('img/icon/20.webp')}}" loading="lazy" height="60px" class="m-3" alt=" digital marketing company in dubai">
                                <p class="sspltowww text-dark"> <span class="counter">300</span>+ </p>
                                <p> Digital Ad Campaigns </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-2 text-center col-sm-6 ">
                        <div class="number-card style-8 mt-4 mt-lg-0 wow fadeInUp" >
                            
                            <div class="inf">
                                <img src="{{asset('img/icon/21.webp')}}" loading="lazy" height="60px" class="m-3" alt=" digital marketing company in dubai">
                                <p class="sspltowww text-dark"> <span class="counter">500</span>+ </p>
                                <p> Websites Launched </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-2 text-center col-sm-6 ">
                        <div class="number-card style-8 mt-4 mt-lg-0 wow fadeInUp" >
                            
                            <div class="inf">
                                <img src="{{asset('img/re1.webp')}}" loading="lazy" height="60px" class="m-3" alt=" digital marketing company in dubai">
                                <p class="sspltowww text-dark"> <span class="counter">5000</span>+ </p>
                                <p> Websites Analysis </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-2 text-center col-sm-6 ">
                        <div class="number-card style-8 mt-4 mt-lg-0 wow fadeInUp" data-wow-delay="0.4s" >
                            
                            <div class="inf">
                                <img src="{{asset('img/icon/22.webp')}}"loading="lazy"  height="60px" class="m-3" alt=" digital marketing company in dubai">
                                <p class="sspltowww text-dark"> <span class="counter">57855</span> + </p>
                                <p> Leads Generated </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 text-center col-sm-6 ">
                        <div class="number-card style-8 mt-4 mt-lg-0 wow fadeInUp" data-wow-delay="0.6s" >
                            
                            <div class="inf">
                                <img src="{{asset('img/icon/23.webp')}}" loading="lazy" height="60px" class="m-3" alt=" digital marketing company in dubai">
                                <p class="sspltowww text-dark"> <span class="counter">40</span> % </p>
                                <p> Increase in Organic Traffic </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 text-center col-sm-6 ">
                        <div class="number-card style-8 mt-4 mt-lg-0 wow fadeInUp" data-wow-delay="0.6s" >
                            
                            <div class="inf">
                                <img src="{{asset('img/icon/24.webp')}}" loading="lazy" height="60px" class="m-3" alt=" digital marketing company in dubai">
                                <p class="sspltowww text-dark"> <span class="counter">9</span> + </p>
                                <p> Years in Digital Marketing </p>
                            </div>
                        </div>
                    </div>
                    
                </div>
                
            </div>
           
        </div>
    </div>
    
</section>

{{-- <section class="cfgh">
    <div class="cfghbx">
        <h2>Professional Digital Marketing Services in Dubai</h2>
        <p>Digital Arabia has been the Google certified Digital marketing agency in Dubai, UAE since 2016. <br>We specialise in web design, SEO, SMM, and PPC.</p>
        <a href="{{url('contacts')}}">GET YOUR FREE CONSULTATION</a>
    </div>
    
</section> --}}
<section class="mb-3 mt-3 mt-lg-5 px-1 px-lg-5">
    <div class="container-fluid">
        <div class="row">
            <h2 class="text-center mb-4">Why Choose Digital Arabia as the Best Digital Marketing Agency in Dubai?</h2>
            <div class="col-lg-6">
                <iframe src="https://lottie.host/embed/731def95-19a8-4b14-b1a3-9ee4888136db/cMFnExt6bA.json" class="loito"></iframe>
            </div>
            <div class="col-lg-6">
                <div class="accordion mb-4" id="accordionExample">
                    <div class="accordion-item">
                    <p class="accordion-header" id="headingOnex">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOnex" aria-expanded="true" aria-controls="collapseOnex">
                            ROI Result-driven approach
                        </button>
                    </p>
                    <div id="collapseOnex" class="accordion-collapse collapse show" aria-labelledby="headingOnex" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            At Digital Arabia, our strategies are designed with one goal in mind: maximizing your return on investment (ROI). Every campaign we create is focused on delivering measurable and profitable outcomes that contribute directly to the growth of your business. We constantly analyze and adjust to ensure you’re getting the most value for your marketing spend.
                        </div>
                    </div>
                    </div>
                    <div class="accordion-item">
                    <p class="accordion-header" id="headingTwox">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwox" aria-expanded="false" aria-controls="collapseTwox">
                            24/7 client support
                        </button>
                    </p>
                    <div id="collapseTwox" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            We understand that your business never stops, and neither do we. Digital Arabia provides round-the-clock client support to address any concerns, answer questions, and ensure your digital marketing efforts are running smoothly. Whether it’s a small update or a major issue, we’re here to assist you 24/7.
                        </div>
                    </div>
                    </div>
                    <div class="accordion-item">
                    <p class="accordion-header" id="headingThreex">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThreex" aria-expanded="false" aria-controls="collapseThreex">
                            Profitable results
                        </button>
                    </p>
                    <div id="collapseThreex" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            Our marketing strategies are designed to not only increase traffic but also generate revenue and ensure the efficient functioning of your business. We are dedicated to helping your business achieve financial growth without spending much on marketing.
                        </div>
                    </div>
                    </div>

                    <div class="accordion-item">
                        <p class="accordion-header" id="headingforx">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseforx" aria-expanded="false" aria-controls="collapseforx">
                                Proven Track Record
                            </button>
                        </p>
                        <div id="collapseforx" class="accordion-collapse collapse" aria-labelledby="headingforx" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                With years of experience in the digital marketing industry, we have a history of running several successful campaigns and delivering satisfaction results across multiple sectors. Our client base extends from traveling to beauty brands and almost serves every major industry.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <p class="accordion-header" id="headingfoxr">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefoxr" aria-expanded="false" aria-controls="collapsefoxr">
                                Focus on Client Growth
                            </button>
                        </p>
                        <div id="collapsefoxr" class="accordion-collapse collapse" aria-labelledby="headingfoxr" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                The primary focus of Digital Arabia is client growth so it works closely with clients to cultivate understanding and foster long-term success with rapid improvement. As a digital marketing agency in Dubai, we ensure that every decision we make is aimed at helping your business expand and thrive.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <p class="accordion-header" id="headingforz">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseforz" aria-expanded="false" aria-controls="collapseforz">
                                Customized Strategies
                            </button>
                        </p>
                        <div id="collapseforz" class="accordion-collapse collapse" aria-labelledby="headingforz" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                Not Every industry is the same! Every business has different challenges and uniqueness. We craft customized digital marketing solutions that align with your brand’s unique needs and objectives. Whether you're targeting a specific market or aiming for broad reach, we customize our approach to meet your goals efficiently and effectively.
                            </div>
                        </div>
                    </div>

                    
                </div>
            </div>
            {{-- <div class="col-lg-12 mb-3">
                
                <div class="row">
                    <div class="col-lg-4 my-3 px-4 ">
                        <div class="row xsh">
                          
                          <div class="col-lg-12">
                            <p class="spltowww text-center text-dark">ROI Result-driven approach</p>
                            <p>At Digital Arabia, our strategies are designed with one goal in mind: maximizing your return on investment (ROI). Every campaign we create is focused on delivering measurable and profitable outcomes that contribute directly to the growth of your business. We constantly analyze and adjust to ensure you’re getting the most value for your marketing spend.

                            </p>
                          </div>  
                        </div>    
                      </div>
                      <div class="col-lg-4 my-3 px-4 ">
                        <div class="row xsh">
                           
                          <div class="col-lg-12">
                            <p class="spltowww text-center text-dark">24/7 client support</p>
                            <p>We understand that your business never stops, and neither do we. Digital Arabia provides round-the-clock client support to address any concerns, answer questions, and ensure your digital marketing efforts are running smoothly. Whether it’s a small update or a major issue, we’re here to assist you 24/7.

                            </p>  
                          </div>  
                        </div>    
                      </div>
                      <div class="col-lg-4 my-3 px-4 ">
                        <div class="row xsh">
                            
                          <div class="col-lg-12">
                            <p class="spltowww text-center text-dark">Profitable results</p>
                            <p>Our marketing strategies are designed to not only increase traffic but also generate revenue and ensure the efficient functioning of your business. We are dedicated to helping your business achieve financial growth without spending much on marketing.
                            </p>
                          </div>  
                        </div>    
                      </div>

                      <div class="col-lg-4 my-3 px-4 ">
                        <div class="row xsh">
                            
                          <div class="col-lg-12">
                            <p class="spltowww text-center text-dark">Proven Track Record</p>
                            <p>With years of experience in the digital marketing industry, we have a history of running several successful campaigns and delivering satisfaction results across multiple sectors. Our client base extends from traveling to beauty brands and almost serves every major industry.
                            </p>
                          </div>  
                        </div>    
                      </div>

                      <div class="col-lg-4 my-3 px-4 ">
                        <div class="row xsh">
                            
                          <div class="col-lg-12">
                            <p class="spltowww text-center text-dark">Focus on Client Growth</p>
                            <p>The primary focus of Digital Arabia is client growth so it works closely with clients to cultivate understanding and foster long-term success with rapid improvement. As a digital marketing agency in Dubai, we ensure that every decision we make is aimed at helping your business expand and thrive.
                            </p>
                          </div>  
                        </div>    
                      </div>

                      <div class="col-lg-4 my-3 px-4 ">
                        <div class="row xsh">
                            
                          <div class="col-lg-12">
                            <p class="spltowww text-center text-dark">Customized Strategies</p>
                            <p>Not Every industry is the same! Every business has different challenges and uniqueness. We craft customized digital marketing solutions that align with your brand’s unique needs and objectives. Whether you're targeting a specific market or aiming for broad reach, we customize our approach to meet your goals efficiently and effectively.
                            </p>
                          </div>  
                        </div>    
                      </div>
                </div>
            </div> --}}
            
            
            
        </div>
        
    </div>
</section>
    {{-- <section class="cfgh2 ">
        <div class="cfghbx2">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-6 m-auto">
                        <p class="nspltowww text-center">Don't lose potential customers to your competitors. <br>Stay ahead of the game with our strategic marketing solutions.
                        </p>
                        
                        <a href="{{url('contacts')}}">GET EXPERT ADVICE NOW
                        </a>
                    </div>
                    <div class="col-lg-6">
                        <img src="{{asset('img/cta.webp')}}" loading="lazy" class="img-fluid" alt="digital marketing services in dubai">
                    </div>
                </div>
            </div>

        </div>
        
    </section> --}}


<section class="prosa">
    <div class="container-fluid p-3">
        <div class="row m-0 p-0">
            <div class="section-head text-center mb-1 mb-lg-2">
                
                <h2 class="wow text-center fadeInUp">
                    Our Specialized Digital Marketing Services  
                </h2>
                <p class="text-center">Our customized digital marketing services in Dubai can help your brand to promote online across the world.</p>
               
            </div>
            <div class="col-lg-4 p-1">
                <div class="bko pt-5 h-100 text-center">
                    
                    <img src="{{asset('img/icon/9.webp')}}" loading="lazy" class="mb-3" height="100px" alt="Website Design and Development in dubai">
                    <h3 class="text-center px-2 spltowww"><a href="{{url('website-design-company-in-dubai')}}">Website Design and Development</a></h3>
                    <p>We provide customized WordPress and other website design and <a href = "https://www.digitalarabia.ae/website-design-company-in-dubai"web development services in Dubai</a>, ensuring fast load times and optimal performance. Our services include SSL certificates for enhanced security and responsive designs to deliver a seamless user experience across all devices, ensuring both functionality and aesthetics.
                    </p>
                    <a href="{{url('website-design-company-in-dubai')}}" class="btn mb-2 mkcta">Learn More</a>
                </div>
            </div>
            <div class="col-lg-4 p-1">
                <div class="bko pt-5 h-100 text-center">
                    <img src="{{asset('img/icon/12.webp')}}" loading="lazy" class="mb-3" height="100px" alt="Search Engine Optimization in dubai">
                    <h3 class="text-center spltowww"><a href="{{ url('seo-company-dubai')}}">Search Engine Optimization</a></h3>
                    <p>We are providing  our SEO services with long-term results and cater to both Arabic and English-speaking audiences, providing bespoke SEO solutions tailored to each business. Serving the entire GCC region, our comprehensive SEO audits identify and resolve website issues. We can do local SEO to optimize your site for local search and build a loyal customer base.

                    </p>
                    <a href="{{url('seo-company-dubai')}}" class="btn mt-0 mb-2 mkcta">Learn More</a>
                </div>
            </div>
            <div class="col-lg-4 p-1">
                <div class="bko pt-5 h-100 text-center">
                    <img src="{{asset('img/icon/13.webp')}}" loading="lazy" class="mb-3"  alt="Search Engine Optimization in dubai">
                    <h3 class="text-center spltowww "><a href="{{ url('seo-company-dubai')}}">Pay Per Click Ads</a></h3>
                    <p>Digital Arabia specializes in running an effective PPC campaign with the help of geo-targeting, demographics, and keyword bidding. Being an award-winning PPC agency in Dubai, we drive clicks with high conversion potential. Guaranteeing increased revenue through strategic digital transformation, we give measurable results to elevate your brand's growth and profitability.

                    </p>
                    <a href="{{url('seo-company-dubai')}}" class="btn  mt-0 mb-2 mkcta">Learn More</a>
                </div>
            </div>
            <div class="col-lg-4 p-1">
                <div class="bko pt-5 h-100 text-center">
                    <img src="{{asset('img/icon/14.webp')}}" loading="lazy" class="mb-3"  alt="Social Media Marketing in dubai">
                    <h3 class=" text-center spltowww "><a href="{{ url('social-media-marketing-in-dubai')}}">Social Media Marketing</a></h3>
                    <p>Our digital marketing agency crafts compelling and captivating content comprising eye-catching videos and stunning graphics. We stimulate reliable and stable relationships with your audience by utilizing all social media platforms. With us by your side, you can reach millions of potential clients with minimum effort.

                    </p>
                    <a href="{{url('social-media-marketing-in-dubai')}}" class="btn mb-2 mkcta">Learn More</a>
                </div>
            </div>
            <div class="col-lg-4 p-1">
                <div class="bko pt-5 h-100 text-center">
                    <img src="{{asset('img/icon/15.webp')}}" class="mb-3"  loading="lazy" alt="Search Engine Marketing in dubai">
                    <h3 class=" text-center spltowww "><a href="{{ url('search-engine-marketing-dubai')}}">Search Engine Marketing</a></h3>
                    <p class="pb-3">The secret to enhancing your brand visibility with search engine marketing. At Digital Arabia, our experienced team leverages advanced SEM techniques to boost your presence on search engine results pages. We drive targeted traffic, enhance your reach, and increase your online visibility efficiently, delivering maximum impact with minimal effort.
                    </p>
                    <a href="{{url('search-engine-marketing-dubai')}}" class="btn mb-2 mkcta">Learn More</a>
                </div>
            </div>
            
            <div class="col-lg-4 p-1">
                <div class="bko pt-5 h-100 text-center">
                    
                    <img src="{{asset('img/icon/16.webp')}}" loading="lazy" class="mb-3"  alt="Content Marketing in dubai">
                    <h3 class=" text-center spltowww "><a href="{{ url('website-design-company-in-dubai')}}">Ecommerce Website Development
                    </a></h3>
                    <p>Launching your e-commerce business is effortless with Digital Arabia. We create secure, scalable, and user-friendly e-commerce websites designed to enhance customer experience. Our intuitive design keeps visitors engaged, exploring products, and completing purchases with ease, ensuring a seamless shopping experience that drives higher conversions and boosts your online sales.

                    </p>
                    <a href="{{url('website-design-company-in-dubai')}}" class="btn  mt-0 mb-2 mkcta">Learn More</a>
                </div>
            </div>
            <div class="col-lg-4 p-1">
                <div class="bko pt-5 h-100 text-center">
                    <img src="{{asset('img/icon/17.webp')}}" loading="lazy" class="mb-3"  alt="Email Marketing in dubai">
                    <h3 class="text-center spltowww "><a href="{{ url('email-marketing-agency')}}">Email Marketing</a></h3>
                    <p>Our email marketing service offers well-planned, targeted campaigns designed to boost customer engagement and conversions. With a tailored approach, we focus on increasing open rates and click-through rates. From crafting compelling content to optimizing delivery times, we ensure your emails stand out and deliver measurable results for your business.
                    </p>
                    <a href="{{url('email-marketing-agency')}}" class="btn mb-2 mkcta">Learn More</a>
                </div>
            </div>
            
           
            
           
            
            <div class="col-lg-4 p-1">
                <div class="bko pt-5 h-100 text-center">
                    <img src="{{asset('img/icon/18.webp')}}" loading="lazy" class="mb-3"  alt="Lead Generation in dubai">
                    <h3 class="text-center spltowww"><a href="{{ url('lead-generation-company-in-dubai')}}">Lead Generation</a></h3>
                    <p>Acquiring high-quality leads is no longer a challenge with Digital Arabia, a leading digital marketing agency in Dubai. We use targeted strategies tailored to your business needs, ensuring a steady stream of relevant and qualified leads. Our data-driven approach boosts your chances of conversions, helping your business grow effectively.

                    </p>
                    <a href="{{url('lead-generation-company-in-dubai')}}" class="btn mb-2 mt-0 mkcta">Learn More</a>
                </div>
            </div>
            
            <div class="col-lg-4 p-1">
                <div class="bko pt-5 h-100 text-center">
                    <img src="{{asset('img/icon/19.webp')}}" loading="lazy" class="mb-3"  alt="SMS Marketing in dubai">
                    <h3 class="text-center spltowww"><a href="{{ url('sms-marketing-in-dubai')}}">Mobile App Development</a></h3>
                    <p>We transform your ideas into powerful mobile applications. Digital Arabia specialize in designing and developing custom mobile apps that deliver exceptional user experiences across iOS and Android platforms. Our team ensures seamless functionality, robust performance, and user-friendly interfaces, helping your business engage users and achieve your app goals effectively.
                    </p>
                    <a href="{{url('sms-marketing-in-dubai')}}" class="btn mb-2 mkcta">Learn More</a>
                </div>
            </div>
            

            
            
        </div>
    </div>
</section>
@include('layouts.clints')

<section class="isn">
    <div class="container">
        <div class="row">
            <div class="section-head text-center mb-2  style-5">
                <h2 class="mb-20"> Industries We Serve</h2>
                
            </div>
            <div class="col-lg-3 col-6 p-1 mb-1">
                <div class="isbx">
                    <a href="{{url('realestate')}}">
                        <img src="{{asset('img/i8.webp')}}" loading="lazy" class="hitsw mb-4" alt="seo for Realestate in dubai">
                        <p class="spock text-center">Realestate</p>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-6 p-1 mb-1">
                <div class="isbx">
                    <a href="{{url('healthcare')}}">
                        <img src="{{asset('img/i7.webp')}}" loading="lazy" class="hitsw mb-4" alt="seo for Healthcare in dubai">
                        <p class="spock text-center">Healthcare</p>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-6 p-1 mb-1">
                <div class="isbx">
                    <a href="{{url('ecommerce')}}">
                        <img src="{{asset('img/i4.webp')}}"  loading="lazy" class="hitsw mb-4" alt="seo for E-Commerce in dubai">
                        <p class="spock text-center">E-Commerce</p>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-6 p-1 mb-1">
                <div class="isbx">
                    <a href="{{url('b2b-marketing')}}">
                        <img src="{{asset('img/i2.webp')}}" loading="lazy" class="hitsw mb-4" alt="seo for B2B">
                        <p class="spock text-center">B2B Marketing</p>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 p-1 col-6 mb-1">
                
                    <div class="isbx">
                        <a href="{{url('automotive')}}">
                            <img src="{{asset('img/i1.webp')}}" loading="lazy" class="hitsw mb-4" alt="seo for Automotive in dubai">
                            <p class="spock text-center">Automotive</p>
                        </a>
                    </div>
                
            </div>
            
            <div class="col-lg-3 col-6 p-1 mb-1">
                <div class="isbx">
                    <a href="{{url('education')}}">
                            <img src="{{asset('img/i3.webp')}}" loading="lazy" class="hitsw mb-2 mt-2" alt="seo for Education in dubai">
                        <p class="spock text-center" class="mt-1">Education</p>
                    </a>
                </div>
            </div>
            
            <div class="col-lg-3 col-6 p-1 mb-1">
                <div class="isbx">
                    <a href="{{url('manufacturing')}}">
                        <img src="{{asset('img/i5.webp')}}" loading="lazy" class="hitsw mb-4" alt="seo for Manufacturing in dubai">
                        <p class="spock text-center">Manufacturing</p>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-6 p-1 mb-1">
                <div class="isbx">
                    <a href="{{url('retail-brands')}}">
                        <img src="{{asset('img/i6.webp')}}" loading="lazy" class="hitsw mb-4" alt="seo for Retail Brands in dubai">
                        <p class="spock text-center">Retail Brands</p>
                    </a>
                </div>
            </div>
            
           
            <div class="col-lg-12 cfghbxs text-center">
                <a href="contacts">Get Our Service</a>
            </div>
        </div>
    </div>
</section>


<section class="isn">
    <div class="container-fluid">
        <div class="row">
            <div class="section-head text-center mb-2  style-5">
                <h2 class="mb-20"> Case Studies</h2>
                
            </div>
            <div class="col-lg-4  p-1 mb-1">
                <div class="flip-card">
                    <div class="flip-card-inner">
                      <div class="flip-card-front">
                        <img src="{{asset('img/im1.webp')}}" alt="Avatar" >
                                                <div class="flip-card-frontsp">Do Join</div>
                      </div>
                      <div class="flip-card-back">
                        <p class="ghjk"><a href="https://www.dojoin.com/">Do Join</a></p> 
                        <p class="d-none d-lg-block">Do Join wanted to grow its business and get more customers. Due to the lack of increased COVID restrictions, there was a rapid fall in travelers and the business went through a downfall. But when we joined hands, their ROI started rising. Our main focus was on SEO, PPC, and social ads to restore brand visibility and expand to more audiences.</p>
                        <p  class="d-block d-lg-none">Do Join faced a decline due to COVID's impact on travel. With our SEO, PPC, and social ads strategy, we restored visibility and increased their ROI.</p>
                      </div>
                    </div>
                  </div>
            </div>
            <div class="col-lg-4  p-1 mb-1">
                <div class="flip-card">
                    <div class="flip-card-inner">
                      <div class="flip-card-front">
                        <img src="{{asset('img/im2.webp')}}" alt="Avatar" >
                        <div class="flip-card-frontsp">Blossom Dry Cleaners</div>
                      </div>
                      <div class="flip-card-back">
                        <p class="ghjk"><a href="https://blossomdrycleaners.com/">Blossom Dry Cleaners</a></p> 
                        <p class="d-none d-lg-block">Blossom Dry Cleaners needed to lure more clients and increase brand awareness. We created a holistic digital marketing plan that included local search engine optimization (SEO), pay-per-click (PPC) marketing, and appealing social media content. This saw a major rise in website traffic, customer inquiries as well as business growth.</p>
                        <p class="d-block d-lg-none">Blossom Dry Cleaners saw significant growth after we implemented a digital marketing plan, combining local SEO, PPC, and social media content, boosting traffic and inquiries.</p>
                      </div>
                    </div>
                  </div>
            </div>
            <div class="col-lg-4  p-1 mb-1">
                <div class="flip-card">
                    <div class="flip-card-inner">
                      <div class="flip-card-front">
                        <img src="{{asset('img/im3.webp')}}" alt="Avatar" >
                        <div class="flip-card-frontsp">Infinite Creations</div>
                      </div>
                      <div class="flip-card-back">
                        
                        <p class="ghjk"><a href="https://infinitecreations.ae/">Infinite Creations</a></p> 
                        <p class="d-none d-lg-block">Infinite Creations wanted to up their online game and encourage more sales. Therefore our approach was redeveloping their website with modern design elements plus search optimization improvements. The other strategies that we used included targeted email campaigns and running ads on various social media platforms. After some time they had better web traffic and more interaction from users, and it is worth noting that revenue also jumped significantly.</p>
                        <p class="d-block d-lg-none">Infinite Creations increased sales with our website design, SEO improvements and google ads, leading to higher traffic, user engagement, and significant revenue growth.</p>
                      </div>
                    </div>
                  </div>
            </div>
            <div class="col-lg-4  p-1 mb-1">
                <div class="flip-card">
                    <div class="flip-card-inner">
                      <div class="flip-card-front">
                        <img src="{{asset('img/im4.webp')}}" alt="Avatar" >
                        <div class="flip-card-frontsp">Blue Med</div>
                      </div>
                      <div class="flip-card-back">
                        <p class="ghjk"><a href="https://bluemeduae.com/">Blue Med</a></p> 
                        <p class="d-none d-lg-block">Blue Med needed a solid digital marketing strategy to boost patient appointments. Thus we employed a comprehensive strategy involving search engine optimization (SEO), local PPC campaigns alongside content marketing that educates potential clients. As such there was improved online visibility which brought about greater numbers of local patients besides an avalanche of booking slots.</p>
                        <p class="d-block d-lg-none">Blue Med saw increased patient appointments after we implemented SEO, local PPC, and content marketing, boosting online visibility and resulting in more local bookings.</p>
                      </div>
                    </div>
                  </div>
            </div>
            <div class="col-lg-4  p-1 mb-1">
                <div class="flip-card">
                    <div class="flip-card-inner">
                      <div class="flip-card-front">
                        <img src="{{asset('img/im5.webp')}}" alt="Avatar" >
                        <div class="flip-card-frontsp">Laiba Real Estate</div>
                      </div>
                      <div class="flip-card-back">
                        <p class="ghjk"><a href="https://lredubai.com/">Laiba Real Estate</a></p> 
                        <p class="d-none d-lg-block">Laiba Real Estate aimed at broadening its market reach hence attracting new customers; therefore we enhanced its online presence through strategic SEO, high-impact pay-per-click campaigns, and subsequently property listings on Social Media Platforms. This comprehensive approach helped them achieve increased everything: site traffic, and query counts from visitors thereby leading to business expansion.
                        </p>
                        <p class="d-block d-lg-none">Laiba Real Estate expanded its market reach with our SEO, PPC campaigns, and property listings on social media, resulting in increased traffic, inquiries, and business growth.</p>
                      </div>
                    </div>
                  </div>
            </div>
            <div class="col-lg-4  p-1 mb-1">
                <div class="flip-card">
                    <div class="flip-card-inner">
                      <div class="flip-card-front">
                        <img src="{{asset('img/im6.webp')}}" alt="Avatar" >
                        <div class="flip-card-frontsp">Sobha</div>
                      </div>
                      <div class="flip-card-back">
                        <p class="ghjk"><a href="https://sobha-dubaiprojects.com/">Sobha</a></p> 
                        <p class="d-none d-lg-block">Sobha aimed to boost their brand visibility and generate more leads in a competitive real estate market. We employed a mix of strategic SEO, captivating content marketing, and targeted digital ads. This approach resulted in improved search rankings, increased website traffic, and a higher number of qualified leads.</p>
                        <p class="d-block d-lg-none">Sobha increased brand visibility and lead generation through our strategic SEO, content marketing, and targeted digital ads, leading to better search rankings, traffic, and qualified leads.</p>
                      </div>
                    </div>
                  </div>
            </div>
            
            
           
            
        </div>
    </div>
</section>

<section class="mt-5 mb-lg-5 mb-0">
    <div class="container-fluid">
        <div class="col-lg-12">
            <h2 class="text-center mb-40">Our Step-by-Step Approach</h2>
        </div>
        <div class="row mb-lg-40 mb-0">
            <div class="col-lg-4 mb-lg-auto mb-5">
                <div class="mnob">
                    <div class="klj">
                        <h3>Initial Consultation</h3>
                    <p class="text-center mt-2">We begin by understanding your business goals, target audience, and industry. Together, we set measurable KPIs to ensure your digital marketing strategy aligns with achieving tangible results and growth.</p>
                    </div>
                    <div class="numbh">1</div>
                    
                </div>
            </div>
            <div class="col-lg-4 mb-lg-auto mb-5">
                <div class="mnob">
                    <div class="klj">
                        <h3>Market Research</h3>
                    <p class="text-center mt-2">We analyze your industry, study competitors, and evaluate market trends. This research helps identify opportunities, audience behaviors, and competitive gaps, allowing us to craft a strategy tailored to your specific business needs.</p>
                    </div>
                    <div class="numbh">2</div>
                    
                </div>
            </div>
            <div class="col-lg-4 mb-lg-auto mb-5">
                <div class="mnob">
                    <div class="klj">
                        <h3>Strategy Development</h3>
                    <p class="text-center mt-2">Based on research, we create a customized digital marketing plan. This includes SEO, content marketing, social media, email campaigns, and paid ads, focused on channels where your target audience is most active.</p>
                    </div>
                    <div class="numbh">3</div>
                    
                </div>
            </div>
        </div>
        <div class="row d-none d-lg-block">
            <div class="col-lg-12">
                <div class="svblk"></div>
            </div>
        </div>
        <div class="row mt-lg-40 mt-0">
            <div class="col-lg-4 mb-lg-auto mb-5">
                <div class="mnob">
                    <div class="klj">
                        <h3>Website Optimization</h3>
                    <p class="text-center mt-2">We optimize your website for search engines and user experience. This includes improving on-page SEO, enhancing site speed, and ensuring mobile-friendliness to boost search rankings and drive better conversions.</p>
                    </div>
                    <div class="numbh2">4</div>
                    
                </div>
            </div>
            <div class="col-lg-4 mb-lg-auto mb-5">
                <div class="mnob">
                    <div class="klj">
                        <h3>Content Creation</h3>
                    <p class="text-center mt-2">We develop high-quality content—blogs, videos, infographics—that engages your audience and boosts search visibility. Our content strategy is driven by SEO and designed to position your brand as an industry leader.</p>
                    </div>
                    <div class="numbh2">5</div>
                    
                </div>
            </div>
            <div class="col-lg-4 mb-lg-auto mb-5">
                <div class="mnob">
                    <div class="klj">
                        <h3>Delivering Results</h3>
                    <p class="text-center mt-2">Finally we deliver the measurable results you expect from us. Through continuous optimization, data-driven strategies, and focused execution, we ensure your business experiences growth in traffic, engagement, and conversions, maximizing your return on investment.
                    </p>
                    </div>
                    <div class="numbh2">6</div>
                    
                </div>
            </div>
        </div>
    </div>
</section>


<section>
    <div class="container-fluid bigboex2 px-lg-5 p-4">
        <div class="row">
            <div class="col-lg-12">
                <h2 class="mb-3 text-center">Drive Results & Increase Conversions with Digital Arabia Digital Marketing Solutions</h2>
            </div>
            
            <div class="col-lg-6 order-lg-1 order-2 pt-lg-5 pt-0 mb-2">
                
                <p>
                    Digital Arabia is empowering all small and medium-sized businesses to grow exponentially by engaging your brand with the targeted audience. It aims to build leads, increase the conversion rate, and keep a constant flow of traffic on your site with tailored marketing solutions.
                    <br><br>
                    Our experience and marketing adepts will analyze your marketing needs and develop a comprehensive strategy using data-driven insights. With the help of our creative and innovative approach, we facilitate your brand growth. Partner with us to upsurge your business revenue and reach new heights.

                </p>
                <a href="contacts" class="btn mkctaa" target="_blank" rel="nofollow">Contact Us</a>
            </div>
            <div class="col-lg-6 mb-2 order-1 ">
                <iframe src="https://lottie.host/embed/7832dd18-6f0c-4ad3-9759-19271b9dc84e/XfK6yKFj2y.json" class="loito"></iframe>
            </div>
            
        </div>
    </div>
</section>


<section class="aqi p-4">
    <div class="container-fluid px-lg-5 px-2">
        <div class="row">
            <div class="col-lg-6 mb-lg-auto mb-4">
                <h2 class="mb-4">How Digital Marketing Can Help You Meet Your Goal!</h2>
                <p class="text-start">Online marketing enables you to reach a broader audience, drive targeted traffic, and boost engagement with precision. It helps businesses build brand awareness, increase conversions, and track measurable results. With the right strategies, online marketing ensures you achieve your business goals efficiently and effectively.

                </p>
                <a href="contacts" class="btn mt-4 mkctaa" target="_blank" rel="nofollow">Contact Us</a>
            </div>
            <div class="col-lg-6 px-3">
                <div class="row">
                    <div class="col-lg-4 col-6 text-center mb-4"><img src="{{asset('img/icon/25.webp')}}" height="75px" loading="lazy" alt="Increasing Website Traffic"><p class="text-center">Increasing Website Traffic</p></div>
                    <div class="col-lg-4 col-6 text-center mb-4"><img src="{{asset('img/icon/26.webp')}}" height="75px" loading="lazy" alt="Building Conversion"><p class="text-center">Building Conversion</p></div>
                    <div class="col-lg-4 col-6 text-center mb-4"><img src="{{asset('img/icon/27.webp')}}" height="75px" loading="lazy" alt="Brand Awareness"><p class="text-center">Brand Awareness</p></div>
                    <div class="col-lg-4 col-6 text-center mb-4"><img src="{{asset('img/icon/28.webp')}}" height="75px" loading="lazy" alt="Positive Brand Association"><p class="text-center">Positive Brand Association</p></div>
                    <div class="col-lg-4 col-6 text-center mb-4"><img src="{{asset('img/icon/29.webp')}}" height="75px" loading="lazy" alt="Interaction with Key Audience"><p class="text-center">Interaction with Key Audience</p></div>
                    <div class="col-lg-4 col-6 text-center mb-4"><img src="{{asset('img/icon/30.webp')}}" height="75px" loading="lazy" alt="Improve Communication"><p class="text-center">Improve Communication</p></div>
                </div>
            </div>
        </div>
    </div>
    
</section>

 <!-- ====== start about ====== -->
 
<!-- ====== end about ====== -->







 











{{-- <section class="aqi">
    <div class="container pt-4 pb-4">
        <div class="row">
            <div class="col-lg-6 d-flex flex-column justify-content-center">
                <h2>Dubai’s Leading Digital Marketing Company</h2>
                <p>You can earn immediate and continuous profit for your business by hiring our Digital Marketing Agency. We specialize in identifying the most effective strategies to boost sales for your website.
                </p>
                <a href="" data-bs-toggle="modal" data-bs-target=".ctaModal" class="btn mkcta">GROW YOUR BUSINESS WITH US</a>
                
            </div>
            <div class="col-lg-6"><img src="{{asset('img/ldm.webp')}}" loading="lazy" class="img-fluid" alt="GROW"></div>
        </div>
    </div>
</section> --}}

  
   
<section class="mt-2 mb-2 ">
    {{-- <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h2 class="text-center">Let’s work together!</h2>
                <p>
                    Are you ready to expand your business online with profitable outcomes? Let’s work together to earn more profit in your business. We use different strategies to beat your competitors and achieve your digital goals quickly. Our digital marketing company in Dubai completely saves your time and efforts in this competitive world. Without any delay start your online marketing services with us!
                    

                </p>
                @include('layouts.contatus')
                

            </div>
        </div>
    </div> --}}

    <div class="container-fluid px-lg-5 px-1">
        <h3 class="text-capitalize mt-4 text-center mb-20">Frequently Asked Question</h3>
        <div class="row">
            <div class="col-lg-6 d-flex align-items-center"><img src="{{asset('img/faq.webp')}}" loading="lazy" class="img-fluid" alt="digital marketing services in dubai"></div>
            <div class="col-lg-6">
                <div class="accordion mb-4" id="accordionExample">
                    <div class="accordion-item">
                    <h4 class="accordion-header" id="headingOne">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                            How much does a digital marketing agency cost in Dubai?
                        </button>
                    </h4>
                    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            The pricing structure of a Digital Marketing agency in Dubai varies based on services required and target audience. Prices typically range from AED 5,000 to AED 20,000 per month, depending on scope and competition.
                        </div>
                    </div>
                    </div>
                    <div class="accordion-item">
                    <h4 class="accordion-header" id="headingTwo">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                            How do you measure the success of digital marketing campaigns?
                        </button>
                    </h4>
                    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            There are certain key performance indicators that help to measure the success of digital marketing campaigns such as website traffic, conversion rates, cost per conversion, bounce rates, and more.

                        </div>
                    </div>
                    </div>
                    <div class="accordion-item">
                    <h4 class="accordion-header" id="headingThree">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                            How quickly can I expect to see an increase in traffic with your services?
                        </button>
                    </h4>
                    <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            The increase in traffic depends mainly on the SEO efforts of a digital marketing company in Dubai. Anyhow it can take between 3 to 6 months to get the required results. With paid ads on Google and social media, you can skyrocket the website traffic. 
                        </div>
                    </div>
                    </div>

                    <div class="accordion-item">
                        <h4 class="accordion-header" id="headingfor">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefor" aria-expanded="false" aria-controls="collapsefor">
                                How can Digital Arabia help my business grow?
                            </button>
                        </h4>
                        <div id="collapsefor" class="accordion-collapse collapse" aria-labelledby="headingfor" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                Digital Arabia is a prominent digital marketing company that caters to your marketing needs across the UAE and Middle East regions. 
                            </div>
                        </div>
                    </div>

                    {{-- n --}}

                    <div class="accordion-item">
                        <h4 class="accordion-header" id="headingfore">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefore" aria-expanded="false" aria-controls="collapsefore">
                                What digital marketing services does Digital Arabia offer?
                            </button>
                        </h4>
                        <div id="collapsefore" class="accordion-collapse collapse" aria-labelledby="headingfore" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                Digital Arabia unlocks your business earning potential by establishing your strong online presence. It provides website development, SEO, social media marketing, PPC, and many other services.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h4 class="accordion-header" id="headingforr">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseforr" aria-expanded="false" aria-controls="collapseforr">
                                What strategies do you use to generate traffic for a new or low-traffic website?
                            </button>
                        </h4>
                        <div id="collapseforr" class="accordion-collapse collapse" aria-labelledby="headingforr" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                Traffic generation on a low-traffic website demands a strategic approach like optimizing the website, running a targeted PPC campaign, creating a content marketing plan, and a lot more. 
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h4 class="accordion-header" id="headingfort">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefort" aria-expanded="false" aria-controls="collapsefort">
                                Can you help improve traffic even if my website’s content is currently not optimized?
                            </button>
                        </h4>
                        <div id="collapsefort" class="accordion-collapse collapse" aria-labelledby="headingfort" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                Yes! It’s possible to improve the website traffic even if your website content is not optimized. First, Digital Arabia creates an audit of your website to figure out where the most work is required to be done.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h4 class="accordion-header" id="headingfory">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefory" aria-expanded="false" aria-controls="collapsefory">
                                What are the first steps to take if my website currently has zero traffic?
                            </button>
                        </h4>
                        <div id="collapsefory" class="accordion-collapse collapse" aria-labelledby="headingfory" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                If your website has zero traffic, Digital Arabia will conduct an audit and find out the existing technical SEO issues. In addition, it builds high-quality content to appeal to your targeted audience.

                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</section>






   

 {{-- <!-- ====== start Plan ====== -->
 <section class="pricing-section">
    <div class="container-fluid">
        <div class="sec-title ylo text-center">
            <span class="title ylo">Get plan</span>
            <h2 class="yloh2">Choose a Plan</h2>
        </div>

        <div class="outer-box">
            <div class="row">
                <!-- Pricing Block -->


                <!-- Pricing Block -->
                <div class="pricing-block col-lg-4 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay="400ms">
                    <div class="inner-box">
                        <div class="icon-box">
                            <div class="icon-outer"><i class="fas fa-gem"></i></div>
                        </div>
                        <div class="price-box">
                            <div class="title">Basic</div>
                            <h4 class="price">AED 199/month</h4>
                        </div>
                        

                        
                    </div>
                </div>

                <!-- Pricing Block -->
                <div class="pricing-block col-lg-4 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay="800ms">
                    <div class="inner-box">
                        <div class="icon-box">
                            <div class="icon-outer"><i class="fas fa-rocket"></i></div>
                        </div>
                        <div class="price-box">
                            <div class="title">Premium</div>
                            <h4 class="price">AED 399 / Month</h4>
                        </div>
                        
                        
                    </div>
                </div>

                 <!-- Pricing Block -->
                 <div class="pricing-block col-lg-4 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay="800ms">
                    <div class="inner-box">
                        <div class="icon-box">
                            <div class="icon-outer"><i class="fas fa-landmark"></i></div>
                        </div>
                        <div class="price-box">
                            <div class="title">Enterprise</div>
                            <h4 class="price">AED 599 / Month</h4>
                        </div>
                        
                        
                    </div>
                </div>

                <div class="col-lg-12 text-center">
                    <a href="seo-packages-dubai" class="btn btn-yel">View Plans</a>
                </div>
            </div>
        </div>
    </div>
</section>
    <!-- ====== End Plan ====== --> --}}

    <!-- ====== start testimonials ====== -->


    <section class="testis  px-2 py-3 style-1">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="section-head mb-3">
                        <h2 class="wow text-center fadeInUp">
                            TESTIMONIALS
                        </h2>
                        <p class="text-center">See why Digital Arabia is the preferred choice for 400+ successful brands</p>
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

                                        <div class="text textse ">
                                            Digital Arabia.ae is one of the top digital marketing agencies in the UAE they have quality services. The team is also very cooperative and explains the progress very patiently and gives valuable consultation whenever it’s required.
                                        </div>
                                        <input type="checkbox" class="text-btn" />

                                    </div>
                                    <div class="d-flex p-3">
                                    <img src="{{asset('img/te1.png')}}"loading="lazy"  height="70px" alt="Jacques">
                                    <div>
                                    <p class="asfvc">Saheer Muhammed </p>
                                    <div class="citp">j20sports</div>
                                    
                                    <div class="citp"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>

                                    {{-- <div class="citp">Jacques La Coupe - Dubai</div> --}}
                                    </div>
                                    
                                    </div>
                                    
                                </div>
                                
                            </div>

                            <div class="swiper-slide">
                                <div class="testis-card">

                                    <div class="info">

                                        <div class="text textse ">
                                            Digitalarabia.ae  leads thorough analyses of their previous and ongoing campaigns to find the optimal strategy for the client. The vendor gives high importance to the client's ROI in comparison to its marketing budget, as well. Most of all, the client describes that they have a keen attention to detail of Digital Marketing Services.
                                        </div>
                                        <input type="checkbox" class="text-btn" />

                                    </div>
                                    <div class="d-flex p-3">
                                    <img src="{{asset('img/te2.png')}}"loading="lazy"  height="70px" alt="Jacques">
                                    <div>
                                    <p class="asfvc">Vinod OV </p>
                                    <div class="citp">IT Manager, Al Dobowi</div>
                                    <div class="citp"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>

                                    {{-- <div class="citp">Jacques La Coupe - Dubai</div> --}}
                                    </div>
                                    
                                    </div>
                                    
                                </div>
                                
                            </div>

                            
                            
                            <div class="swiper-slide">
                                <div class="testis-card">

                                    <div class="info">

                                        <div class="text textse ">
                                            We must have researched at least 10 companies before choosing Idea Web Development. We are extremely satisfied with the results and services we had received from Digital Arabia ,executives (no matter at what time you call him, he will always pick up the phone for sure). Very professional company, fast service and great advice! Your people really are the best and have done a great job for us.
                                        </div>
                                        <input type="checkbox" class="text-btn" />

                                    </div>
                                    <div class="d-flex p-3">
                                    <img src="{{asset('img/ts1.webp')}}"loading="lazy"  height="70px" alt="Jacques">
                                    <div>
                                    <p class="asfvc">JACQUES HANNA </p>
                                    <div class="citp">Jacques La Coupe - Dubai</div>
                                    <div class="citp"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                                    </div>
                                    
                                    </div>
                                    
                                </div>
                                
                            </div>

                            <div class="swiper-slide">
                                <div class="testis-card">

                                    <div class="info">

                                        <div class="text textse">
                                            We've had a terrific experience with the team at Digital Arabia! After having a terrible experience with our two prior SEO & digital provider agencies, we were absolutely blown away by Shahid and the team at Digital Arabia. They listen to our goals and have provided thoughtful recommendations and ideas that produced immediate and tangible results for our business. We highly recommend them.
                                        </div>
                                        <input type="checkbox" class="text-btn" />

                                    </div>
                                    <div class="d-flex p-3">
                                        <img src="{{asset('img/ts2.webp')}}" height="70px" loading="lazy" alt="Infinite">
                                    <div>
                                     <p class="asfvc">IBRAHIM BERCHHAWALA</p>
                                    <div class="citp">Infinite Creations - Dubai</div>
                                    <div class="citp"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>

                                    </div>
                                    
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="testis-card">

                                    <div class="info">

                                        <div class="text">
                                            Digital Arabia has been a trusted partner with DoJoin providing all Digital solutions for our tourism Brand in UAE, handling our complete Digital marketing with dedication.
                                        </div>

                                    </div>
                                    <div class="d-flex p-3">
                                        <img src="{{asset('img/ts3.webp')}}" height="70px" loading="lazy" alt="DoJoin">
                                    <div>
                                     <p class="asfvc">Vilas G V</p>
                                    <div class="citp">DoJoin - Dubai</div>
                                    <div class="citp"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>

                                    </div>
                                    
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
                                    <div class="d-flex p-3">
                                        <img src="{{asset('img/trevi.png')}}" height="70px" loading="lazy" alt="Infinite">
                                    <div>
                                    <p class="asfvc">JOSEPH LAMERA</p>
                                    <div class="citp">Trevi Group, Dubai</div>
                                    <div class="citp"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                                    </div></div>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="testis-card">

                                    <div class="info">

                                        <div class="text textse">
                                            When it comes to creating professional, attractive, and effective websites, selection of a better team of professionals is the most critical decision. We choose Digital Arabia as their attention to details is fabulous, in a matter of days, we had a tremendous proposal, above and beyond our expectations. The quality of their code and their flexibility were two stand-out qualities of their team.
                                        </div>
                                        <input type="checkbox" class="text-btn" />

                                    </div>
                                    <div class="d-flex p-3">
                                        <img src="{{asset('img/ste5.png')}}" height="70px" loading="lazy" alt="Adchem">
                                    <div>
                                    <p class="asfvc">AAMIR MOHAMMED </p>
                                    <div class="citp">Managing Director, Adchem, Dubai.</div>
                                    <div class="citp"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>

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
    <section class="blog  px-4 py-3 style-1">
        <div class="container">
            <div class="row">
                <div class="col ">
                    <div class="section-head text-lg-start text-center mb-lg-5 mb-2">
                        <h6 class="blakc text-uppercase mb-lg-4 mb-0 wow fadeInUp">our press</h6>
                        <h2 class="wow fadeInUp blakch2">
                            Latest <span class="fw-normal">Blog</span>
                        </h2>
                    </div>
                </div>
            </div>
            
        </div>
    </section>
    <!-- ====== end blog ====== -->

       

</main>
    <!--End-Contents-->



@endsection
