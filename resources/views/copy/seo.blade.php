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

<script type="application/ld+json"> 
{
"@context": "https://schema.org",
"@type": "LocalBusiness",
"name": "Digital Arabia",
"image": "https://www.digitalarabia.ae/img/danewlogos.svg",
"@id": "https://www.digitalarabia.ae/",
"url": "https://www.digitalarabia.ae/",
"telephone": "+971 585819677",
"priceRange": "$$$",
"address": {
"@type": "PostalAddress",
"streetAddress": "Aspin Commercial Tower - 704 Sheikh Zayed Rd - Trade Centre - Trade Centre 1 - Dubai",
"addressLocality": "Dubai",
"postalCode": "",
"addressCountry": "AE"
},
"aggregateRating": {
"@type": "AggregateRating",
"ratingValue": "5.0",
"ratingCount": "41"
},
"geo": {
"@type": "GeoCoordinates",
"latitude": 25.2089939,
"longitude": 55.2534691
},
"openingHoursSpecification": {
"@type": "OpeningHoursSpecification",
"dayOfWeek": [
"Monday",
"Tuesday",
"Wednesday",
"Thursday",
"Friday"
],
"opens": "09:00",
"closes": "18:00"
},
"sameAs": [
"https://www.facebook.com/digitalarabiaofficial/",
"https://twitter.com/da_dubai?lang=en",
"https://www.instagram.com/digitalarabia_official/",
"http://linkedin.com/company/digital-arabia-fz-llc",
"https://www.youtube.com/channel/UCyTzdbE_3yY4MygLKKsHGPA"
]
}
</script>

<script type="application/ld+json">{
    "@context": "https://schema.org/",
    "@type": "CreativeWorkSeries",
    "name": "Digital Arabia",
    "aggregateRating": {
        "@type": "AggregateRating",
        "ratingValue": "5",
        "bestRating": "5",
        "ratingCount": "41"
    }
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [{
    "@type": "Question",
    "name": "Can you guarantee a #1 ranking on Google?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Yes, we give the 100% 1st position ranking result guarantee on our SEO services."
    }
  },{
    "@type": "Question",
    "name": "How much does SEO normally cost in Dubai?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "SEO packages in Dubai typically range from AED 1500/month to AED 20000/month. At Digital Arabia, our basic package starts at AED 1299/month (3 months), the premium package at AED 2999/month (6 months), and the enterprise package at AED 4999/month, offering comprehensive SEO services for various needs."
    }
  },{
    "@type": "Question",
    "name": "How long will it take to see my result on SEO?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "It may take a minimum of 3 months to a maximum of 6 months to see the result on SEO for location-based keywords and global keywords takes up to 12 months maximum."
    }
  },{
    "@type": "Question",
    "name": "What kind of reporting do you provide?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "We offer detailed monthly reports that include current keyword ranking positions, monthly traffic growth, conversion tracking, backlinks report, and the overall SEO website performance."
    }
  },{
    "@type": "Question",
    "name": "Do you offer ongoing SEO support and maintenance?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Yes, we provide continuous support to our clients to ensure their ranking results adapt to any search engine algorithm"
    }
  },{
    "@type": "Question",
    "name": "Why is SEO necessary for your business?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "The main motive of using SEO for your business is to reach your location based target audience who are interested in your service or product by searching the keywords and displaying your website for generating traffic and leads purposes."
    }
  },{
    "@type": "Question",
    "name": "Is it worth paying an SEO company?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Of course! Investing your money in an SEO company for your business is the smart decision. Professional SEO services can help to improve quality leads and genuine traffic online for a long time."
    }
  }]
}
</script>

@endsection
@section('content')
 <!-- ====== start header ====== -->
 <header class=" section-padding bdgrsa bgsobg border-1 style-1 ">
  <div class="container">
      <div class="content">
          <div class="row">
              
              <div class="col-lg-12 text-center m-auto p-lg-0 p-3">
                  <div class="info">
                      <div class="section-head mt-4 mb-4">

                          <p class="text-center d-none d-lg-block mb-0 splhon">
                            Your Website Deserve The Best Position on Google
                           

                          </p>
                          <h1 class="text-center abnbt">Top SEO Company in Dubai to Help You<br> <span>Achieve 1st Position</span> on Google</h1>
                          
                         
                          
                          
                          
                          
                          <div class="text  d-none d-lg-block mt-2">
                            At Digital Arabia, we are building trust with our customers not by words, only by results. Whether your enterprise is big or small, we specialize in top-notch SEO strategies to enhance your online visibility, drive traffic, and reach the top ranking on Google.


                          </div>
                          <a href="" data-bs-toggle="modal" data-bs-target=".ctaModal" class="btn mkcta d-none d-lg-inline-block mt-4">Get Started with SEO</a>
                          
                          <a href="" data-bs-toggle="modal" data-bs-target=".ctaModal" class="btn btnylo d-inline-block d-lg-none mt-4">Get Started with SEO</a>
                          
                          
                      </div>

                     

                  </div>
              </div>
              
          </div>
      </div>
  </div>

</header>
<!-- ====== end header ====== -->
 <!-- ====== start features ====== -->
 <section class="">
  <div class="container-fluid px-5">
    <div class="row">
      
      <div class="col-lg-7 overflow-hidden p-lg-0 p-3">
        <div class="m-auto">
        <div class="info">
            <div class="section-head">
                <h2 class="mb-4 text-dark mt-4">Our Success Proven Records</h2>
            </div>
        </div>
        <div class="swiper banerSwiperw ">
            <div class="swiper-wrapper">
              <div class="swiper-slide">
                <div class="info">
                    <div class="section-head">

                        <p class="spltowww text-start mb-0">Hussain Lootah & Associates</p>
                         <p class="">
                          H&LA has over 27 years of experience as a professional lawyer in Dubai winning over 25000+ cases. Experts in handling divorce, real estate, labour and criminal cases effectively. We have gradually increased their website's organic performance across UAE locations in Google search results within months.
                        </p>
                        <div class="row">
                          <div class="col-lg-4 text-center">
                            <p class="spltowww text-center">35+</p>
                            <p class=" text-center">Top Position Keywords</p>
                          </div>
                          <div class="col-lg-4">
                            <p class="spltowww text-center">2000+</p>
                            <p class=" text-center">Unique Organic Traffic Per Month</p>
                          </div>
                          <div class="col-lg-4">
                            <p class="spltowww text-center">200+</p>
                            <p class=" text-center">Enquiries Per Month</p>
                          </div>
                        </div>
                    </div>
                </div>
                
              </div>

              <div class="swiper-slide">
                <div class="info">
                    <div class="section-head">

                        <p class="spltowww text-start mb-0">Elite Style PolyClinic</p>
                         <p class="">
                          Elite is a familiar Aesthetic Clinic in Dubai providing advanced laser tattoo removal, laser hair removal, fat freezing, lymphatic drainage and more services over 17 years in Dubai, UAE. We have helped increase their search engine visibility top on Google, sales and sustainable growth in overall performance.
                        </p>
                        <div class="row">
                          <div class="col-lg-4 text-center">
                            <p class="spltowww text-center">30+</p>
                            <p class=" text-center">Top Position Keywords</p>
                          </div>
                          <div class="col-lg-4">
                            <p class="spltowww text-center">2500+</p>
                            <p class=" text-center">Unique Organic Traffic Per Month</p>
                          </div>
                          <div class="col-lg-4">
                            <p class="spltowww text-center">150+</p>
                            <p class=" text-center">Enquiries Per Month</p>
                          </div>
                        </div>
                    </div>
                </div>
                
              </div>

              <div class="swiper-slide">
                <div class="info">
                    <div class="section-head">

                        <p class="spltowww text-start mb-0">Blossom Dry Cleaners</p>
                         <p class="">
                          Blossom is the express laundry service in Dubai with over 6+ branches and 20+ experience in the Dubai laundry industry. They offer laundry, dry cleaning, wedding dress cleaning, wet cleaning, shoe and bag cleaning services at doorstep with Free pickup and delivery. Our SEO team increased their keyword position, organic traffic and sales growth.
                        </p>
                        <div class="row">
                          <div class="col-lg-4 text-center">
                            <p class="spltowww text-center">28+</p>
                            <p class=" text-center">Top Position Keywords</p>
                          </div>
                          <div class="col-lg-4">
                            <p class="spltowww text-center">3000+</p>
                            <p class=" text-center">Unique Organic Traffic Per Month</p>
                          </div>
                          <div class="col-lg-4">
                            <p class="spltowww text-center">400+</p>
                            <p class=" text-center">Enquiries Per Month</p>
                          </div>
                        </div>
                    </div>
                </div>
                
              </div>

              <div class="swiper-slide">
                <div class="info">
                    <div class="section-head">

                        <p class="spltowww text-start mb-0">Infinite Creations</p>
                         <p class="">
                          Infinite Creations LLC is a premium display stand & exhibition stand manufacturer in Dubai, UAE at an affordable price. They specialize in kiosk making, signage, digital printing, and more services. We worked over 4+ months and improved the organic traffic of the website.
                        </p>
                        <div class="row">
                          <div class="col-lg-4 text-center">
                            <p class="spltowww text-center">18+</p>
                            <p class=" text-center">Top Position Keywords</p>
                          </div>
                          <div class="col-lg-4">
                            <p class="spltowww text-center">1000+</p>
                            <p class=" text-center">Unique Organic Traffic Per Month</p>
                          </div>
                          <div class="col-lg-4">
                            <p class="spltowww text-center">70+</p>
                            <p class=" text-center">Enquiries Per Month</p>
                          </div>
                        </div>
                    </div>
                </div>
                
              </div>
              
              
              
            </div>
            
          </div>
        <div class="info">
            <div class="section-head">
                {{-- <div class="text">
                    Digital Arabia has been the Google certified Digital marketing agency in Dubai, UAE since 2016. We specialise in web design, SEO, SMM, and PPC.
                </div> --}}
                <div class="row">
                    <!--<div class="col-lg-6 p-0"><input type="text" id="webfoer" placeholder=" Enter Your Website" class="form-control"> </div>-->
                    <!--<div class="col-lg-6 p-0"><input type="submit"  data-bs-toggle="modal" data-bs-target=".ctaModal" class="btn mkcta sendButton" value="Get Your Free Site Audit" class="form-control"></div>-->
                     <div class="col-lg-6 text-center text-lg-start px-3"><a href="{{url('our-portfolio')}}"  class="btn mkcta">View Our Works</a></div> 
                </div>
                
            </div>

          </div>

        </div>
      </div>

      <div class="col-lg-5">
        <img src="{{asset('img/hbg.webp')}}" class="img-fluid" alt="SEO company in Dubai">
      </div>
    </div>
  </div>
 </section>
<!-- ====== end features ====== -->
<main class="services-details-page style-5">

    <!-- ====== start careers-features ====== -->
    <section class="ser-details section-padding overflow-hidden">
      <div class="container-fluid bgwa">
          <div class="container">
            <div class="row mt-2 mb-2">
            <div class="col-lg-12 mt-4">
              <h2 class="text-capitalize text-center mb-20">Professional SEO Company in Dubai: #1 SEO Experts
              </h2>
              <div class="row">
                <div class="col-lg-6">
                  <p>
                    At Digital Arabia, we started our SEO journey in 2016 to increase substantial website growth and profit for our clients within their budgets. Since then till today, we have been serving tirelessly to become the best SEO company in Dubai, UAE across the Middle East Region.
                        <br><br>
                        We stand out by generating millions of traffic organically in our client projects and leading the way in SEO service since 2016. We rank the websites by optimizing landing page content and structure according to search engine algorithms.
                        <br>
                    <br>
                    Hire our award-winning SEO agency in Dubai to overcome poor search engine rankings and low website traffic.
                    </p>
                    <div class="">
    <a href="about-us" class="btn mkctaa" target="_self">More About Us</a>
    </div>
                </div>
                <div class="col-lg-6">
                  <img src="{{asset('img/seo2.webp')}}" class="img-fluid" alt="SEO company in Dubai">
                </div>
                
              </div>
              
              
             
            </div>
            </div>
          </div>
        </div>


     
  </section>

  <section class="numbers style-8 mb-5 pt-40">
    
    <div class="numbers-btm">
        <div class="container-fluid px-4">
            <div class="numbers-content ">
                <div class="row justify-content-center">
                    <div class="col-lg-3 text-center col-sm-6 ">
                        <div class="number-card style-8 mt-4 mt-lg-0 wow fadeInUp" >
                            
                            <div class="inf">
                                <img src="{{asset('img/ro1.webp')}}" height="50px" alt="SEO agency in dubai">
                                <p class="sspltowww mb-0 text-dark"> <span class="counter text-dark">9</span>+ </p>
                                <p class="thgf"> Years of Experience </p>
                                <p>Continues growth in our SEO field over 9 years on Dubai Market.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 text-center col-sm-6 ">
                        <div class="number-card style-8 mt-4 mt-lg-0 wow fadeInUp" >
                            
                            <div class="inf">
                                <img src="{{asset('img/ro3.webp')}}" height="50px" alt="SEO agency in dubai">
                                <p class="sspltowww mb-0 text-dark"> <span class="counter text-dark">400</span>+ </p>
                                <p class="thgf"> Projects Achieved Top Rankings and Increased ROI</p>
                                <p> We help increase website traffic and organic visibility for over 400 businesses in the Middle East. </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 text-center col-sm-6 ">
                        <div class="number-card style-8 mt-4 mt-lg-0 wow fadeInUp" data-wow-delay="0.4s" >
                            
                            <div class="inf">
                                <img src="{{asset('img/ro2.webp')}}" height="50px" alt="SEO agency in dubai">
                                <p class="sspltowww mb-0 text-dark"> <span class="counter text-dark">290000</span> + </p>
                                <p class="thgf">Organic Leads</p>
                                <p> We are proud to say we generated over 290K+ leads organically </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 text-center col-sm-6 ">
                        <div class="number-card style-8 mt-4 mt-lg-0 wow fadeInUp" data-wow-delay="0.6s" >
                            
                            <div class="inf">
                                <img src="{{asset('img/ro4.webp')}}" height="50px" alt="Top on Google">
                                <p class="sspltowww mb-0 text-dark"> <span class="counter text-dark">1000</span> + </p>
                                <p class="thgf">Keywords Rank Top on Google</p>

                                <p> Successfully we rank 1000+ keywords on the first page of Google</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
</section>
<div class="container-fluid bgwa">
  <div class="container">
      <div class="row mt-2 mb-2">
          <h2 class="text-capitalize text-center mb-20">Our SEO Process</h2>
          <div class="col-lg-6 p-4 py-0">
            <div class="row ">
              <div class="col-lg-2 align-items-start justify-content-center d-flex mt-4">
                <div class="boxco spltowww">1</div>
            </div>
            <div class="col-lg-10 mt-4">
              <p class="text-center spltowww text-lg-start">Website Audit</p>
                <p>Our comprehensive website audit report analyzes your website and provides a detailed report on the major areas that need improvement based on SEO checklists. We then start working accordingly to fix them.

                </p>
            </div>
            </div>
          </div>

          <div class="col-lg-6 p-4 py-0">
            <div class="row ">
              <div class="col-lg-2 align-items-start justify-content-center d-flex mt-4">
                <div class="boxco spltowww">2</div>
            </div>
            <div class="col-lg-10 mt-4">
              <p class="text-center spltowww text-lg-start">Keyword Research</p>
                <p>We analyze the keywords that are most relevant to your services and then finalize the keywords that people frequently search for on Google, considering their competition level.

                </p>
            </div>
            </div>
          </div>

          <div class="col-lg-6 p-4 py-0">
            <div class="row ">
              <div class="col-lg-2 align-items-start justify-content-center d-flex mt-4">
                <div class="boxco spltowww">3</div>
            </div>
            <div class="col-lg-10 mt-4">
              <p class="text-center spltowww text-lg-start">Content Optimization</p>
                <p>We start to prepare website content 100% manually to give a great user experience and the best-ranking results on Google.
                </p>
            </div>
            </div>
          </div>

          <div class="col-lg-6 p-4 py-0">
            <div class="row ">
              <div class="col-lg-2 align-items-start justify-content-center d-flex mt-4">
                <div class="boxco spltowww">4</div>
            </div>
            <div class="col-lg-10 mt-4">
              <p class="text-center spltowww text-lg-start">On-Page SEO</p>
                <p>We optimize each landing page according to the keywords and on-page checklists such as meta tag, page speed improvements, URL structure, alt tag, schema, and internal linking.
                </p>
            </div>
            </div>
          </div>

          <div class="col-lg-6 p-4 py-0">
            <div class="row ">
              <div class="col-lg-2 align-items-start justify-content-center d-flex mt-4">
                <div class="boxco spltowww">5</div>
            </div>
            <div class="col-lg-10 mt-4">
              <p class="text-center spltowww text-lg-start">Technical SEO</p>
                <p>We optimize the technical factors like robots.txt, indexing, sitemap, redirection, and canonical URL to give a well-structured SEO website.
                </p>
            </div>
            </div>
          </div>

          <div class="col-lg-6 p-4 py-0">
            <div class="row ">
              <div class="col-lg-2 align-items-start justify-content-center d-flex mt-4">
                <div class="boxco spltowww">6</div>
            </div>
            <div class="col-lg-10 mt-4">
              <p class="text-center spltowww text-lg-start">Off-Page SEO</p>
                <p>Last but not least, we build genuine and quality backlinks from third-party high DA websites to pass the reliable website signals to Google
                </p>
            </div>
            </div>
          </div>
         
          
          
          
      </div>    
  </div>
</div>
  

<section class="cfgh2">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-12"> 
      <div class="cfghbx2 bgysa w-100">
        <div class="row">
          <div class="col-lg-6 m-auto">
            <p class="spltowww">Increase Your Business Return On Investment By Up To 10x With Our SEO Agency in Dubai
            </p>
            <a href="{{url('contacts')}}">GET A FREE QUOTE
            </a>
          </div>
          <div class="col-lg-6">
            <img src="{{asset('img/cta2.webp')}}" class="img-fluid" alt="SEO agency in dubai">
          </div>
        </div>

      </div>
    </div>
    </div>
  </div>
</section>

  <section class="ser-details section-padding overflow-hidden">
      <div class="container-fluid pt-0 bgwa">
            <div class="container">
              <div class="row mt-2 mb-2">
              <div class="col-lg-12 mt-4">
                <h3 class="text-capitalize text-center mb-20">Why Choose Digital Arabia?</h3>
              
                
                <div class="row d-flex justify-content-center">
                  <div class="col-lg-12 my-0 px-4">
                    <p>
                      We use industry-leading SEO paid tools such as SEMrush and Ahrefs to optimize your website’s content and structure, to ensure that you follow the proper white hat SEO techniques.
                    <br><br>
                    Our team of SEO experts works day and night for your website and builds in a well-structured SEO-friendly format to give a better user experience and search engine visibility. It helps to display your website as a priority on Google in the search results of customers looking for your service.

                    </p>
                  </div>

                  

                  <div class="container-fluid pt-0 bgwa">
                    <div class="container">
                        <div class="row mt-0 mb-2">
                            
                            <div class="col-lg-6 p-4 py-0">
                              <div class="row ">
                                <div class="col-lg-2 align-items-start justify-content-center d-flex mt-4">
                                  <div class="boxcoi"><img src="{{asset('img/soe1.webp')}}" class="img-fluid" alt="SEO agency in dubai"></div>
                              </div>
                              <div class="col-lg-10 mt-4">
                                <p class="text-center mb-0 spltowww text-lg-start">Excellent SEO Team</p>
                                  <p>Our dedicated team of experts help to keep your website at the 1st of the Google results page.
                  
                                  </p>
                              </div>
                              </div>
                            </div>
                  
                            <div class="col-lg-6 p-4 py-0">
                              <div class="row ">
                                <div class="col-lg-2 align-items-start justify-content-center d-flex mt-4">
                                  <div class="boxcoi"><img src="{{asset('img/soe2.webp')}}" class="img-fluid" alt="SEO agency in dubai"></div>
                              </div>
                              <div class="col-lg-10 mt-4">
                                <p class="text-center mb-0 spltowww text-lg-start">100% Success Results</p>
                                  <p>We give actionable results for our clients which make us a reliable SEO agency in Dubai.

                  
                                  </p>
                              </div>
                              </div>
                            </div>
                  
                            <div class="col-lg-6 p-4 py-0">
                              <div class="row ">
                                <div class="col-lg-2 align-items-start justify-content-center d-flex mt-4">
                                  <div class="boxcoi"><img src="{{asset('img/soe3.webp')}}" class="img-fluid" alt="SEO agency in dubai"></div>
                              </div>
                              <div class="col-lg-10 mt-4">
                                <p class="text-center mb-0 spltowww text-lg-start">Page 1 Ranking Guarantee</p>
                                  <p>We offer a guarantee for your website to have 1st page rank on Google for the long-term.

                                  </p>
                              </div>
                              </div>
                            </div>
                  
                            <div class="col-lg-6 p-4 py-0">
                              <div class="row ">
                                <div class="col-lg-2 align-items-start justify-content-center d-flex mt-4">
                                  <div class="boxcoi"><img src="{{asset('img/soe4.webp')}}" class="img-fluid" alt="SEO agency in dubai"></div>
                              </div>
                              <div class="col-lg-10 mt-4">
                                <p class="text-center mb-0 spltowww text-lg-start">Multiple Services</p>
                                  <p>We are also providing paid marketing, Google ads, SEM, SMM, Lead generation, website designing, mobile app development along with our SEO services.
                                  </p>
                              </div>
                              </div>
                            </div>
                  
                            <div class="col-lg-6 p-4 py-0">
                              <div class="row ">
                                <div class="col-lg-2 align-items-start justify-content-center d-flex mt-4">
                                  <div class="boxcoi"><img src="{{asset('img/soe5.webp')}}" class="img-fluid" alt="white hat SEO"></div>
                              </div>
                              <div class="col-lg-10 mt-4">
                                <p class="text-center mb-0 spltowww text-lg-start">White Hat SEO</p>
                                  <p>We have followed only white hat SEO techniques to our client's websites since the beginning of our career for long-term results.
                                  </p>
                              </div>
                              </div>
                            </div>
                  
                            <div class="col-lg-6 p-4 py-0">
                              <div class="row ">
                                <div class="col-lg-2 align-items-start justify-content-center d-flex mt-4">
                                  <div class="boxcoi"><img src="{{asset('img/soe6.webp')}}" class="img-fluid" alt="SEO agency in dubai"></div>
                              </div>
                              <div class="col-lg-10 mt-4">
                                <p class="text-center mb-0 spltowww text-lg-start">100% Manual Work</p>
                                  <p>Our team of experts does all types of SEO work 100% manually. From updating meta tags to updating website content.
                                  </p>
                              </div>
                              </div>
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
</main>
<main class="services-page style-5">
  <section class="features section-padding pt-50 style-5">
   <div class="container-fluid px-2 px-lg-5">
       <div class="row justify-content-center">
           <div class="col-lg-8">
               <div class="section-head text-center mb-60 style-5">
                   <h2 class="mb-20 text-white">  Other Types of SEO Services We Offer </h2>
                   
               </div>
           </div>
       </div>
       <div class="content">
           <div class="row">
               <div class="col-lg-3">
                   <a href="{{url('franchise-seo')}}" class="features-card mb-30 style-5">
                       <div class="icon">
                           <img src="{{asset('img/servicesimg/franchise.jpg')}}" alt="Franchise Seo in dubai">
                       </div>
                       <div class="info">
                           <p class="text-center card-title">
                               Franchise Seo
                           </p>
                           <p class="text">
                            We focus on improving the online visibility of each individual franchise location in local search results, helping them attract more local customers.

                           </p>
                           <span class="mklj">Learn more</span>
                       </div>
                   </a>
               </div>
               <div class="col-lg-3">
                   <a href="{{url('local-seo-in-dubai')}}" class="features-card mb-30 style-5">
                       <div class="icon">
                           <img src="{{asset('img/servicesimg/localseo.jpg')}}" alt="Local Seo in dubai">
                       </div>
                       <div class="info">
                           <p class="text-center card-title">
                               Local Seo
                           </p>
                           <p class="text">
                            We promote  your local SEO performance to the new heights by using advanced strategies and local SEO techniques.

                           </p>
                           <span class="mklj">Learn more</span>
                       </div>
                   </a>
               </div>
               
               <div class="col-lg-3">
                   <a href="{{url('link-building')}}" class="features-card mb-30 style-5">
                       <div class="icon">
                           <img src="{{asset('img/servicesimg/linkbuild.jpg')}}" alt="Link Building in dubai">
                       </div>
                       <div class="info">
                           <p class="text-center card-title">
                               Link Building
                           </p>
                           <p class="text">
                            We offer backlink services at an affordable price and are committed to building quality link-building to your websites from third-party websites.

                           </p>
                           <span class="mklj">Learn more</span>
                       </div>
                   </a>
               </div>
               <div class="col-lg-3">
                   <a href="{{url('ecommerce-seo')}}" class="features-card mb-30 style-5">
                       <div class="icon">
                           <img src="{{asset('img/servicesimg/eseo.jpg')}}" alt="Ecommerce Seo in dubai">
                       </div>
                       <div class="info">
                           <p class="text-center card-title">
                               Ecommerce Seo
                           </p>
                           <p class="text">
                            We are experts in providing ecommerce SEO services across middle east region ecommerce businesses.

                           </p>
                           <span class="mklj">Learn more</span>
                       </div>
                   </a>
               </div>
 
           </div>
       </div>
   </div>
 
 
 
 
 </section>
  </main>
<main  class="services-details-page style-5">
    
    
  <section class="w-100 bg-white">
  <div class="container bigboex2 px-lg-2 p-3">
    <div class="row">
        <div class="col-lg-12">
            <h2 class="text-center mb-4">Advantages Of Choosing Us?</h2>
            

          
        </div>
        
        <div class="col-lg-5 mb-5">
            
            <div class="boxyle"><ul><li class="blim"> Increase Your Organic Ranking on Google
            </li></ul></div>
            <div class="boxyle"><ul><li class="blim "> Increase Your Website Traffic & Sales for Long Term</li></ul></div>
            <div class="boxyle"><ul><li class="blim "> Build your Brand Online Visibility</li></ul></div>
            <div class="boxyle"><ul><li class="blim "> Increase Your Local SEO Ranking Top 3 Position</li></ul></div>
            <div class="boxyle"><ul><li class="blim "> Redesign your website for a better user experience</li></ul></div>
            <div class="boxyle"><ul><li class="blim "> Increase your Business Reputation</li></ul></div>
        </div>
        <div class="col-lg-7 d-none d-lg-block mb-5 ">
          <img src="{{asset('img/adso.webp')}}" loading="lazy" class="img-fluid" alt="Digital Arabia">
            
        </div>
        <div class="col-lg-6 d-block d-lg-none mb-5">
            <img src="{{asset('img/adso.webp')}}" loading="lazy" class="img-fluid" alt="SEO agency in dubai">
        </div>
    </div>
  </div>
</section>

<section class="prosa">
    <div class="container-fluid p-3">
        <div class="row m-0 p-0">
            <div class="section-head text-center mb-1 mb-lg-2">
                
                <h2 class="wow text-center fadeInUp">
                    Our Excel Digital Marketing Services
                </h2>
                
               
            </div>
            <div class="col-lg-4 p-1">
                <div class="bko pt-5 h-100 text-center">
                    
                    <img src="{{asset('img/icon/9.webp')}}" loading="lazy" class="mb-3" height="100px" alt="best digital marketing agency dubai">
                    <h3 class="text-center px-2 spltowww"><a href="{{url('website-design-company-in-dubai')}}">Website Design and Development</a></h3>
                    <p>Our website design and development services focus on creating visually appealing, user-friendly, and responsive websites. We combine innovative design with robust functionality to enhance user experience and drive conversions. Our team ensures your site is optimized for search engines, making it easier for potential customers to find you online.
                    </p>
                    <a href="{{url('website-design-company-in-dubai')}}" class="btn mb-2 mkcta">Learn More</a>
                </div>
            </div>
            <!--<div class="col-lg-4 p-1">-->
            <!--    <div class="bko pt-5 h-100 text-center">-->
            <!--        <img src="{{asset('img/icon/12.webp')}}" loading="lazy" class="mb-3" height="100px" alt="best digital marketing agency dubai">-->
            <!--        <h3 class="text-center spltowww"><a href="{{ url('seo-company-dubai')}}">Search Engine Optimization</a></h3>-->
            <!--        <p>We are providing  our SEO services with long-term results and cater to both Arabic and English-speaking audiences, providing bespoke SEO solutions tailored to each business. Serving the entire GCC region, our comprehensive SEO audits identify and resolve website issues. We can do local SEO to optimize your site for local search and build a loyal customer base.-->

            <!--        </p>-->
            <!--        <a href="{{url('seo-company-dubai')}}" class="btn mt-0 mb-2 mkcta">Learn More</a>-->
            <!--    </div>-->
            <!--</div>-->
            <div class="col-lg-4 p-1">
                <div class="bko pt-5 h-100 text-center">
                    <img src="{{asset('img/icon/13.webp')}}" loading="lazy" class="mb-3"  alt="best digital marketing agency dubai">
                    <h3 class="text-center spltowww "><a href="{{ url('pay-per-click-advertising')}}">Pay Per Click Ads</a></h3>
                    <p>Our Pay Per Click (PPC) advertising services are designed to drive immediate traffic and generate leads for your business. We create targeted ad campaigns across various platforms, ensuring your ads reach the right audience. By continuously analyzing performance and optimizing strategies, we maximize your ROI and help you achieve your advertising goals.


                    </p>
                    <a href="{{url('pay-per-click-advertising')}}" class="btn  mt-0 mb-2 mkcta">Learn More</a>
                </div>
            </div>
            <div class="col-lg-4 p-1">
                <div class="bko pt-5 h-100 text-center">
                    <img src="{{asset('img/icon/14.webp')}}" loading="lazy" class="mb-3"  alt="best digital marketing agency dubai">
                    <h3 class=" text-center spltowww "><a href="{{ url('social-media-marketing-in-dubai')}}">Social Media Marketing</a></h3>
                    <p>Our social media marketing services aim to build brand awareness and engage your audience across popular platforms. We develop tailored strategies that resonate with your target demographic, utilizing compelling content and visuals. By managing your social media presence, we foster community engagement, increase followers, and drive traffic to your website, ultimately boosting conversions.


                    </p>
                    <a href="{{url('social-media-marketing-in-dubai')}}" class="btn mb-2 mkcta">Learn More</a>
                </div>
            </div>
            <div class="col-lg-4 p-1">
                <div class="bko pt-5 h-100 text-center">
                    <img src="{{asset('img/icon/15.webp')}}" class="mb-3"  loading="lazy" alt="best digital marketing agency dubai">
                    <h3 class=" text-center spltowww "><a href="{{ url('search-engine-marketing-dubai')}}">Search Engine Marketing</a></h3>
                    <p class="pb-3">Our search engine marketing (SEM) services focus on increasing your online visibility through targeted ads on search engines. We conduct thorough keyword research and create compelling ad copy that captures attention. Our team continuously monitors and optimizes campaigns to enhance performance, ensuring you attract quality leads and maximize your advertising budget.

                    </p>
                    <a href="{{url('search-engine-marketing-dubai')}}" class="btn mb-2 mkcta">Learn More</a>
                </div>
            </div>
            
            
            <div class="col-lg-4 p-1">
                <div class="bko pt-5 h-100 text-center">
                    <img src="{{asset('img/icon/17.webp')}}" loading="lazy" class="mb-3"  alt="best digital marketing agency dubai">
                    <h3 class="text-center spltowww "><a href="{{ url('email-marketing-agency')}}">Email Marketing</a></h3>
                    <p>Our email marketing services provide a powerful way to connect with your audience and drive engagement. We create personalized email campaigns that resonate with your target market, promoting products or services effectively. With a focus on segmentation and analytics, we ensure high open rates, click-through rates, and conversions, maximizing your return on investment.
                    </p>
                    <a href="{{url('email-marketing-agency')}}" class="btn mb-2 mkcta">Learn More</a>
                </div>
            </div>
            
           
            
           
            
            
            
            <div class="col-lg-4 p-1">
                <div class="bko pt-5 h-100 text-center">
                    <img src="{{asset('img/icon/19.webp')}}" loading="lazy" class="mb-3"  alt="best digital marketing agency dubai">
                    <h3 class="text-center spltowww"><a href="{{ url('mobile-app-development-in-dubai')}}">Mobile App Development</a></h3>
                    <p>Our mobile app development services are tailored to create user-friendly and engaging applications for both Android and iOS platforms. We focus on intuitive design and seamless functionality to enhance user experience. By leveraging the latest technologies, our team delivers custom solutions that align with your business goals and engage your target audience effectively.
                    </p>
                    <a href="{{url('mobile-app-development-in-dubai')}}" class="btn mb-2 mkcta">Learn More</a>
                </div>
            </div>
            

            
            
        </div>
    </div>
</section>

<section class="kimjh p-lg-auto p-1">
  <div class="col-lg-12 mt-4 mb-4">
      <h3 class="mb-3 text-center text-dark">Is Your Website Ranking on the 3rd, 4th, or 5th Page of Google?
      </h3>
      <p class="text-dark text-center">If it’s been over 3 months and you're still not seeing a #1 ranking on Google, it’s time to find out why!
      <br>
      We’ll identify the exact issues and provide you with the right SEO solutions to boost your rankings.
      </p>
 
      <div class="info">
          <div class="container px-lg-5 px-1"> 
              <div class="row px-5 justify-content-center">
                  <div class="col-lg-6">
                      <div class="text-center">
                          <a href="contacts" class="btn btn-warning">Request a FREE Site Audit </a>
                      </div>
                  </div>
              </div>
          </div> 
      </div>




  </div>
</section>

<section class="pt-5">
  <div class="container">
    <div class="row">
      <div class="col-lg-12 mb-4 text-center"><h3 class=" text-dark">Our Working Progress</h3>  </div>
      <div class="col-lg-3 mb-3 text-center">
        <img src="{{asset('img/deo1.webp')}}" alt="SEO agency in dubai">
        <p class="thgf text-center">Set Goals & Find Solutions</p>
        <p class="text-center">Step 1</p>
      </div>
      <div class="col-lg-3 mb-3 text-center">
        <img src="{{asset('img/deo2.webp')}}" alt="SEO agency in dubai">
        <p class="thgf text-center">Start Work & Improve Ranking</p>
        <p class="text-center">Step 2</p>
      </div>
      <div class="col-lg-3 mb-3 text-center">
        <img src="{{asset('img/deo3.webp')}}" alt="SEO agency in dubai">
        <p class="thgf text-center">Generate Website Traffic & Leads</p>
        <p class="text-center">Step 3</p>
      </div>
      <div class="col-lg-3 mb-3 text-center">
        <img src="{{asset('img/deo4.webp')}}" alt="SEO agency in dubai">
        <p class="thgf text-center">Monthly Reporting</p>
        <p class="text-center">Step 4</p>
      </div>
    </div>
  </div>
</section>
     
        
        
  
   
  
    
       
    
    
                

</main>

 <main class="services-page style-5">
    <section class="ser-details section-padding overflow-hidden">
        
      
          
        <div class="container-fluid pt-0 bgwa">
            <div class="container-fluid py-4 px-3">
              <div class="row mt-2 mb-2">
                <div class="col-lg-6">
                  <h3 class="text-capitalize mt-4 mb-10">Industries We Serve</h3>
                  <p class="mb-20">
                    Digital Arabia serves valuable SEO services to various industries and helps to increase their business visibility, organic growth, and sales. Our SEO experts understand the unique challenges of different industries and plan accordingly to improve your website performance and drive results in industries like real estate, healthcare, education, automotive, e-commerce, and manufacturing businesses. Whether you’re in a competitive market or a niche field, we have the experience to help your business succeed online.

                  </p>
                </div>
                <div class="col-lg-6">
                  <div class="row">
                    <div class="fghj">  
                      <div class="xshw">
                        <a href="{{url('realestate')}}">
                          <div class="d-flex align-items-center">
                            <img src="{{asset('img/eo1.webp')}}" alt="seo for Realestate in dubai"> 
                            <p>&nbsp; Realestate</p>
                          </div>
                        </a>
                      </div>

                      <div class="xshw">
                        <a href="{{url('healthcare')}}">
                        <div class="d-flex align-items-center">
                          <img src="{{asset('img/eo2.webp')}}" alt="seo for Healthcare in dubai">
                          <p>&nbsp; Healthcare</p>
                        </div>
                        </a>
                      </div>

                      <div class="xshw">
                        <a href="{{url('ecommerce')}}">
                        <div class="d-flex align-items-center">
                          <img src="{{asset('img/eo3.webp')}}" alt="seo for E-Commerce in dubai">
                          <p>&nbsp; E-Commerce</p>
                        </div>
                        </a>
                      </div>

                      <div class="xshw">
                        <a href="{{url('b2b-marketing')}}">
                        <div class="d-flex align-items-center">
                          <img src="{{asset('img/eo4.webp')}}" alt="seo for B2B Marketing in dubai">
                          <p>&nbsp; B2B Marketing</p>
                        </div>
                        </a>
                      </div>

                      <div class="xshw">
                        <a href="{{url('automotive')}}">
                        <div class="d-flex align-items-center">
                          <img src="{{asset('img/eo5.webp')}}" alt="seo for Automotive in dubai">
                          <p>&nbsp; Automotive</p>
                        </div>
                        </a>
                      </div>

                      <div class="xshw">
                        <a href="{{url('education')}}">
                        <div class="d-flex align-items-center">
                          <img src="{{asset('img/eo6.webp')}}" alt="seo for Education in dubai">
                          <p>&nbsp; Education</p>
                        </div>
                        </a>
                      </div>

                      <div class="xshw">
                        <a href="{{url('manufacturing')}}">
                        <div class="d-flex align-items-center">
                          <img src="{{asset('img/eo7.webp')}}" alt="seo for Manufacturing in dubai">
                          <p>&nbsp; Manufacturing</p>
                        </div>
                        </a>
                      </div>
                    
                    
                      <div class="xshw">
                        <a href="{{url('retail-brands')}}">
                        <div class="d-flex align-items-center">
                          <img src="{{asset('img/eo8.webp')}}" alt="seo for Retail Brands in dubai">
                          <p>&nbsp; Retail Brands</p>
                        </div>
                        </a>
                      </div>
                    </div>

                  </div>


                </div>


                
              </div>
            </div>
          </div>
          </main>
          
          
          
          
          
          <main class="services-page kimjh style-5">
          

        <div class="container">
            <div class="content">
                <div class="row  gx-5">
                    <div class="col-lg-12">
                        <div class="main-info ">

                           

                            

                            

                        <h3 class="text-capitalize text-center mt-4 mb-10">Premium SEO Company in Dubai, UAE </h3>
                        <p class="mb-20">
                          Is your website deep drowning in search results? Our professional SEO agency in Dubai is ready to take over your projects even if it's a fresh website or already old domain and changed on many SEO hands. We find out the exact issues for ranking obstacles and give the right SEO solutions for increasing ranking position, website traffic, leads, and customers who are interested in your brand and easily identify your business.
                          
                                                    
                        </p>
                        

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
       <!--Contents-->
       <main class="services-page style-5">

        <!-- ====== start portfolio ====== -->
    <section class="portfolio px-4 py-3 style-1">
        <div class="container-fluid">
            <div class="row">
               
            
                <div class="col4">
                    <div class="section-head text-center mb-60">
                           
                            <h2 class="wow fadeInUp">
                                Our Client Testimonials
                            </h2>
                        </div>
                </div>
                <div class="col-lg-12">
                    <div class="content wow fadeIn slow">
                    <div class="portfolio-slider">
                        <div class="swiper-container">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="portfolio-card">
                                       
                                        <div class="info">
                                          <div class="row">
                                            <div class="col-lg-6">
                                              <p class="spock">
                                                <a href="//hlootahlaw.com/" target="_blank" rel="nofollow"> Hussain Lootah & Associates </a>
                                              </p>
                                            </div>
                                            <div class="col-lg-6 text-right">
                                              <b>UAE</b> <img src="{{asset('img/goo.webp')}}" alt="SEO agency in dubai"> 
                                            </div>
                                          </div>
                                            
                                            
                                            
                                            
                                            <table class="table mt-4 table-responsive table-striped">
                                                <tbody><tr><th>Keywords</th><th>Position</th></tr>
                                                <tr><td>Best Lawyers in Dubai</td><td class="text-center">4</td></tr>
                                                <tr><td>Family Lawyer in Dubai</td><td class="text-center">3</td></tr>
                                                <tr><td>Private Notary Dubai</td><td class="text-center">1</td></tr>
                                                <tr><td>Hussain Lootah</td><td class="text-center">1</td></tr>
                                                <tr><td>Divorce Lawyer </td><td class="text-center">2</td></tr>
                                                <tr><td>Divorce Lawyers in Dubai</td><td class="text-center">3</td></tr>
                                                <tr><td>Real Estate Lawyer</td><td class="text-center">3</td></tr>
                                                <tr><td>Property Lawyers in Dubai</td><td class="text-center">3</td></tr>
                                                <tr><td>Corporate Lawyer in Dubai</td><td class="text-center">3</td></tr>
                                                <tr><td>Employment Lawyers in Dubai</td><td class="text-center">3</td></tr>
                                            </tbody></table>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="portfolio-card">
                                        <div class="info">
                                          <div class="row">
                                            <div class="col-lg-6">
                                              <p class="spock">
                                                <a href="//www.infinitecreations.ae/" target="_blank" rel="nofollow"> Infinite Creations </a>
                                              </p>
                                            </div>
                                            <div class="col-lg-6 text-right">
                                              <b>UAE</b> <img src="{{asset('img/goo.webp')}}" alt="SEO agency in dubai"> 
                                            </div>
                                          </div>
                                           
                                            
                                            
                                            <table class="table mt-4 table-responsive table-striped">
                                                <tbody><tr><th>Keywords</th><th>Position</th></tr>
                                                <tr><td>Gondola Retail Display</td><td class="text-center">1</td></tr>
                                                <tr><td>Gondola Retail Display Dubai</td><td class="text-center">1</td></tr>
                                                <tr><td>Gondolas in Dubai</td><td class="text-center">3</td></tr>
                                                <tr><td>Cosmetic Display Stand in Dubai</td><td class="text-center">3</td></tr>
                                                <tr><td>UV Printing Near Me</td><td class="text-center">3</td></tr>
                                                <tr><td>Mall Kiosk Manufacturers in UAE</td><td class="text-center">3</td></tr>
                                                <tr><td>Kiosk Manufacturers in Dubai</td><td class="text-center">4</td></tr>
                                                <tr><td>Display Stand Manufacturers in UAE</td><td class="text-center">3</td></tr>
                                                <tr><td>Display Stand Manufacturers in Dubai</td><td class="text-center">3</td></tr>
                                            </tbody></table>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="portfolio-card">
                                        <div class="info">
                                          <div class="row">
                                            <div class="col-lg-6">
                                              <p class="spock">
                                                <a href="//elitestylepolyclinic.com/" target="_blank" rel="nofollow"> Elite Style Polyclinic </a>
                                            </p>
                                            </div>
                                            <div class="col-lg-6 text-right">
                                              <b>UAE</b> <img src="{{asset('img/goo.webp')}}" alt="SEO agency in dubai"> 
                                            </div>
                                          </div>
                                            
                                            
                                            
                                            
                                            <table class="table mt-4 table-responsive table-striped">
                                                <tbody><tr><th>Keywords</th><th>Position</th></tr>
                                                <tr><td>Elite Style PolyClinic</td><td class="text-center">1</td></tr>
                                                <tr><td>Fat Freezing Dubai</td><td class="text-center">3</td></tr>
                                                <tr><td>Tattoo Removal Dubai</td><td class="text-center">3</td></tr>
                                                <tr><td>Coolsculpting Dubai</td><td class="text-center">3</td></tr>
                                                <tr><td>Laser Tattoo Removal Dubai </td><td class="text-center">3</td></tr>
                                                <tr><td>Hifu Dubai Price</td><td class="text-center">1</td></tr>
                                                <tr><td>Fat Freezing</td><td class="text-center">3</td></tr>
                                                <tr><td>Cool Sculpting Dubai</td><td class="text-center">3</td></tr>
                                                <tr><td>Freeze Tummy Fat</td><td class="text-center">3</td></tr>
                                            </tbody></table>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="portfolio-card">
                                        <div class="info">
                                          <div class="row">
                                            <div class="col-lg-6">
                                              <p class="spock text-start">
                                                <a href="//blossomdrycleaners.com/" target="_blank" rel="nofollow"> Blossom Dry Cleaners </a>
                                              </p>
                                            </div>
                                            <div class="col-lg-6 text-right">
                                              <b>UAE</b> <img src="{{asset('img/goo.webp')}}" alt="SEO agency in dubai"> 
                                            </div>
                                          </div>
                                            
                                            
                                            
                                           
                                            <table class="table mt-4 table-responsive table-striped">
                                                <tbody><tr><th>Keywords</th><th>Position</th></tr>
                                                <tr><td>Blossom Laundry</td><td class="text-center">1</td></tr>
                                                <tr><td>Laundry Blossom</td><td class="text-center">1</td></tr>
                                                <tr><td>Blossom Laundry Dubai Marina</td><td class="text-center">1</td></tr>
                                                <tr><td>Laundry JBR Walk</td><td class="text-center">2</td></tr>
                                                <tr><td>Best Wedding Dress Cleaners in Dubai </td><td class="text-center">3</td></tr>
                                                <tr><td>Blossom Dry Cleaning</td><td class="text-center">1</td></tr>
                                                <tr><td>Express Laundry Near Me</td><td class="text-center">5</td></tr>
                                                <tr><td>Laundry Franchise in Dubai</td><td class="text-center">4</td></tr>
                                            </tbody></table>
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
                <div class="col-lg-12 text-center ">
                    <a href="{{url('our-portfolio')}}" class="btn mkcta">View Portfolio</a>
                </div>
            </div>
        </div>

    </section>
    <!-- ====== end portfolio ====== -->
        {{-- new --}}
       


        
          
          <!-- ====== start testimonials ====== -->


    <section class="testis  px-2 py-3 style-1">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="section-head mb-3">
                        <h2 class="wow text-center fadeInUp">
                            TESTIMONIALS
                        </h2>
                        <p class="text-center">Learn why over 400 businesses choose Digital Arabia as their go-to SEO partner for their websites.</p>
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
                                            We are thoroughly impressed with the SEO and lead generation services provided by Digital Arabia. The affordable package was a game-changer for our business, delivering remarkable results in a short time. A top choice for effective online growth!

                                        </div>
                                        <input type="checkbox" class="text-btn" />

                                    </div>
                                    <div class="d-flex p-3">
                                    
                                    <div>
                                    <p class="tessta">Hussain Lootah and Associates </p>
                                    <div class="citp"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                                    </div>
                                    
                                    </div>
                                    
                                </div>
                                
                            </div>

                            <div class="swiper-slide">
                                <div class="testis-card">

                                    <div class="info">

                                        <div class="text textse">
                                            Digital Arabia has been a trusted partner with DoJoin providing all Digital solutions including handling our digital assets for SEO and SEM

                                        </div>
                                        <input type="checkbox" class="text-btn" />

                                    </div>
                                    <div class="d-flex p-3">
                                        
                                    <div>
                                     <p class="tessta">DoJoin</p>
                                    <div class="citp"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                                    </div>
                                    
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="testis-card">

                                    <div class="info">

                                        <div class="text textse">
                                            Digital Arabia is very professional, quality, and Responsive. I will highly recommend you for Digital marketing services and activities. They did a fantastic job in both website development and SEO. They do support very instantly. We are so happy with their work. Thanks for your quality work.

                                        </div>
                                        <input type="checkbox" class="text-btn" />
                                    </div>
                                    <div class="d-flex p-3">
                                        
                                    <div>
                                     <p class="tessta">Monica M</p>
                                    <div class="citp"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                                    </div>
                                    
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="testis-card">

                                    <div class="info">

                                        <div class="text textse">
                                            You can choose Digital Arabia for SEO services without hesitation. They are the best when it comes to on-page and off-page support.

                                        </div>
                                        <input type="checkbox" class="text-btn" />
                                        
                                    </div>
                                    <div class="d-flex p-3">
                                        
                                    <div>
                                    <p class="tessta">Shruti Shafi </p>
                                    <div class="citp"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                                    </div>
                                    
                                    </div>
                                    
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="testis-card">

                                    <div class="info">

                                        <div class="text textse">
                                            Truly the best SEO company in Dubai helped to rank my website on the first page of Google within 3 months! I was really satisfied with their SEO services.

                                        </div>
                                        <input type="checkbox" class="text-btn" />

                                    </div>
                                    <div class="d-flex p-3">
                                        
                                    <div>
                                    <p class="tessta">Aisha Farah </p>
                                    <div class="citp"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                                    </div>
                                    
                                    </div>
                                    
                                </div>
                            </div>
                            
                            <div class="swiper-slide">
                                <div class="testis-card">

                                    <div class="info">

                                        <div class="text textse">
                                            Undoubtedly, I believe they stand as one of the most exceptional SEO Companies in Dubai, particularly renowned for their unparalleled expertise in eCommerce web design and SEO services. leading to an astonishing 100% growth within a First month period. We are beyond pleased with their remarkable workmanship and expertise.

                                        </div>
                                        <input type="checkbox" class="text-btn" />

                                    </div>
                                    <div class="d-flex p-3">
                                        
                                    <div>
                                    <p class="tessta">Mohammed Furqan (Furqan sid) </p>
                                    <div class="citp"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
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

    <!-- ====== end testimonials ====== -->
       
          {{-- end new --}}
            <div class="row services-details-page style-5">
                <div class="container">
                    <div class="main-info ">

                    
                   


                <h3 class="text-capitalize text-center mt-4 text-dark mb-20">Frequently Asked Question   </h3>
                <div class="accordion mb-4" id="accordionExample">
                    <div class="accordion-item">
                    <h4 class="accordion-header" id="headingOne">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                          Can you guarantee a #1 ranking on Google?

                        </button>
                    </h4>
                    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          Yes, we give the 100% 1st position ranking result guarantee on our SEO services. 
                        </div>
                    </div>
                    </div>
                    <div class="accordion-item">
                    <h4 class="accordion-header" id="headingTwo">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                          How much does SEO normally cost in Dubai?
                        </button>
                    </h4>
                    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <a href="{{url('seo-packages-dubai')}}">SEO packages in Dubai</a> typically range from AED 1500/month to AED 20000/month. At Digital Arabia, our basic package starts at AED 1299/month (3 months), the premium package at AED 2999/month (6 months), and the enterprise package at AED 4999/month, offering comprehensive SEO services for various needs.
                        </div>
                    </div>
                    </div>
                    <div class="accordion-item">
                    <h4 class="accordion-header" id="headingThree">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                          How long will it take to see my result on SEO?
                        </button>
                    </h4>
                    <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          It may take a minimum of 3 months to a maximum of 6 months to see the result on SEO for location-based keywords and global keywords takes up to 12 months maximum.

                        </div>
                    </div>
                    </div>

                    <div class="accordion-item">
                    <h4 class="accordion-header" id="headingfor">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefor" aria-expanded="false" aria-controls="collapsefor">
                          What kind of reporting do you provide?
                        </button>
                    </h4>
                    <div id="collapsefor" class="accordion-collapse collapse" aria-labelledby="headingfor" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          We offer detailed monthly reports that include current keyword ranking positions, monthly traffic growth, conversion tracking, backlinks report, and the overall SEO website performance.


                        </div>
                    </div>
                    </div>

                    
                    <div class="accordion-item">
                      <h4 class="accordion-header" id="headingfiv">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefiv" aria-expanded="false" aria-controls="collapsefiv">
                            Do you offer ongoing SEO support and maintenance?
                          </button>
                      </h4>
                      <div id="collapsefiv" class="accordion-collapse collapse" aria-labelledby="headingfiv" data-bs-parent="#accordionExample">
                          <div class="accordion-body">
                            Yes, we provide continuous support to our clients to ensure their ranking results adapt to any search engine algorithm.
  
  
                          </div>
                      </div>
                    </div>


                    <div class="accordion-item">
                      <h4 class="accordion-header" id="headingsiv">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsesiv" aria-expanded="false" aria-controls="collapsesiv">
                            Why is SEO necessary for your business?
                          </button>
                      </h4>
                      <div id="collapsesiv" class="accordion-collapse collapse" aria-labelledby="headingsiv" data-bs-parent="#accordionExample">
                          <div class="accordion-body">
                            The main motive of using SEO for your business is to reach your location based target audience who are interested in your service or product by searching the keywords and displaying your website for generating traffic and leads purposes.
                          </div>
                      </div>
                    </div>

                    <div class="accordion-item">
                      <h4 class="accordion-header" id="headingsnv">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsesnv" aria-expanded="false" aria-controls="collapsesnv">
                            Is it worth paying an SEO company?
                          </button>
                      </h4>
                      <div id="collapsesnv" class="accordion-collapse collapse" aria-labelledby="headingsnv" data-bs-parent="#accordionExample">
                          <div class="accordion-body">
                            Of course! Investing your money in an SEO company for your business is the smart decision. Professional SEO services can help to improve quality leads and genuine traffic online for a long time.
                          </div>
                      </div>
                    </div>







                </div>
                </div>
            </div>

         <!-- ====== start blog ====== -->
    <section class="blog bg-dark px-4 py-3 style-1">
        <div class="container">
            <div class="row">
                <div class="col ">
                    <div class="section-head mb-60">
                        
                        <h2 class="wow fadeInUp mt-4 text-white">
                           Our Latest Seo <span class="fw-normal text-white">Blog</span>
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
                                        <img src="{{asset('public/images/blog')}}/{{$datalat->imgfold}}" loading="lazy" alt="blog">
                                    </div>
                                    <div class="info2">
                                        <p class="text-center"><a class="text-white" href="{{url($datalat->slug)}}">{{$datalat->blog_title}}</a></p>

                                        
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

    </main>
    <!--End-Contents-->

@endsection

