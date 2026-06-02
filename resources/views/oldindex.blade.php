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
        "name": "How much does a digital marketing agency cost in Dubai?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "The cost of a digital marketing agency in Dubai varies based on services required and target audience. Prices typically range from AED 5,000 to AED 20,000 per month, depending on scope and competition."
        }
      },{
        "@type": "Question",
        "name": "Is it worth hiring a digital marketing agency?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "Yes, Of course! Digital marketing agencies play a major role in increasing your business profit and brand visibility online using multi-channel strategies. Choose Smartly! Digital Arabia is the No.1 recognized Digital Marketing Agency in Dubai for more sales and traffic."
        }
      },{
        "@type": "Question",
        "name": "Who is the best digital marketing company in dubai?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "Digital Arabia is the Google top-rated digital marketing agency in Dubai, with expertise, and a proven track record in delivering permanent quality results for clients across the world from different industries."
        }
      },{
        "@type": "Question",
        "name": "How can Digital Arabia help my business succeed online?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "At Digital Arabia, we specialize in crafting tailored digital marketing strategies that align with your business goals. We analyze your industry, competition, and target audience to create data-driven campaigns that maximize your online presence and drive meaningful results."
        }
      }]
    }
    </script>

@endsection
@section('content')


    <!-- ====== start header ====== -->
    <header class=" bgs style-1 ">
        <div class="container">
            <div class="content">
                <div class="row">
                    
                     <div class="col-lg-7 overflow-hidden m-auto pt-5 pb-5 p-lg-0 p-3">
                        <div class="info">
                            <div class="section-head">
                                <h1 class="bnbt d-none text-uppercase d-lg-block">Reliable Digital Marketing Solutions with Guaranteed Results</h1>
                                <h1 class="twforbig d-block d-lg-none">Reliable Digital Marketing Solutions with <span>Guaranteed</span> Results</h1>
                            </div>
                        </div>
                        <div class="swiper d-none mt-2 d-lg-block banerSwiper">
                            <div class="swiper-wrapper">
                              <div class="swiper-slide">
                                <div class="info">
                                    <div class="section-head">
        
                                       
                                         <p class="kjmh">
                                            Let the Whole World Know About Your Small Business
        
                                        </p>
                                    </div>
                                </div>
                                
                              </div>
                              <div class="swiper-slide">
                                <div class="info">
                                    <div class="section-head">
        
                                       
                                         <p class="kjmh">
                                            Promote Your Business Online in Just One Click
        
                                        </p>
                                    </div>
                                </div>
                              </div>
                              <div class="swiper-slide">
                                <div class="info">
                                    <div class="section-head">
        
                                       
                                        
                                         <p class="kjmh">
                                            We Are the Brilliants in Digital Marketing
        
                                        </p>
                                    </div>
                                </div>
                              </div>
                              <div class="swiper-slide">
                                <div class="info">
                                    <div class="section-head">
        
                                       
                                        
                                         <p class="kjmh">
                                            Driving Profits to Your Door
        
                                        </p>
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
                                     <div class="col-lg-6 d-none d-lg-block px-3"><a href="" data-bs-toggle="modal" data-bs-target=".ctaModal" class="btn mkcta">Get Your Free Site Audit</a></div> 
                                     <div class="col-lg-6 d-block d-lg-none text-center mt-4 px-3"><a href="" data-bs-toggle="modal" data-bs-target=".ctaModal" class="btn btnylo">Get Your Free Site Audit</a></div> 
                                </div>
                                
                            </div>

                           

                        </div>
                    </div>
                    <div class="col-lg-5 d-lg-block d-none p-2">
                        <div class="bhbnmd"><div style="">
                           <img src="{{asset('img/giif7.gif')}}"  alt="banner"></div>
                            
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
<section class="cfgh">
    <div class="cfghbx">
        <h2>Professional Digital Marketing Services in Dubai</h2>
        <p>Digital Arabia has been the Google certified Digital marketing agency in Dubai, UAE since 2016. <br>We specialise in web design, SEO, SMM, and PPC.</p>
        <a href="{{url('contacts')}}">GET YOUR FREE CONSULTATION</a>
    </div>
    
</section>
<section class="mb-3 mt-3 mt-lg-5 px-1 px-lg-5">
    <div class="container-fluid">
        <div class="row">
            <h2 class="text-center mb-4">How We are a Reputable Digital Marketing Agency in Dubai?</h2>
            <div class="col-lg-6">
                <img src="{{asset('img/dms.webp')}}" loading="lazy" alt="da" class="img-fluid d-none d-lg-block">
            </div>
            <div class="col-lg-6">
                <p>At Digital Arabia, we pride ourselves on being the premier Digital Marketing Agency in Dubai at fair price, committed to increasing your business revenue and online success. We use the step by step plan and accurate digital marketing strategies to achieve the expected results. We make every effort for your business from website designing to higher profitable customers. Our team of experts have in- depth marketing knowledge for growing your business online & offline. We explore the media where people are active every day and find ways to attract specific customers to your business. 
<br><br>
We offer services tailored to each business owner's needs. For instance, if you want to increase sales instantly for a limited period, we use Google Ads, Social Media Ads, Email marketing, SMS marketing and more. If you want to increase sales permanently over a long period, we use SEO services. Local SEO profile setup and optimization also available.
</p>
            </div>
            
            <div class="col-lg-12">
                <p>
                    If you’re looking to promote your business online with paid ad or organic way digital marketing is only the path to take leads from business. Every business needs to update itself with the times in a world of changing technologies. You can start it through our Digital Marketing Agency in Dubai who does use proper techniques to optimize the website and ranking on search engines and also advertise your product or services on multiple media. Check our official <a href="https://www.digitalarabia.ae/seo-packages-dubai"><b> plans and packages</b></a> and book now for FREE consultation.
                </p>
            </div>
            
        </div>
        
    </div>
</section>
<section class="numbers style-8 pt-40">
    
    <div class="numbers-btm">
        <div class="container">
            <div class="numbers-content">
                <div class="row justify-content-center">
                    <div class="col-lg-3 text-center col-sm-6 ">
                        <div class="number-card style-8 mt-4 mt-lg-0 wow fadeInUp" >
                            
                            <div class="inf">
                                <img src="{{asset('img/h1.webp')}}" loading="lazy" height="50px" class="m-3" alt="Website Analysis">
                                <h3> <span class="counter">2000</span>+ </h3>
                                <p> Website Analysis </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 text-center col-sm-6 ">
                        <div class="number-card style-8 mt-4 mt-lg-0 wow fadeInUp" >
                            
                            <div class="inf">
                                <img src="{{asset('img/h2.webp')}}" loading="lazy" height="50px" class="m-3" alt="Projects Completed">
                                <h3> <span class="counter">400</span>+ </h3>
                                <p> Projects Completed </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 text-center col-sm-6 ">
                        <div class="number-card style-8 mt-4 mt-lg-0 wow fadeInUp" data-wow-delay="0.4s" >
                            
                            <div class="inf">
                                <img src="{{asset('img/h3.webp')}}"loading="lazy"  height="50px" class="m-3" alt="Years of Experience">
                                <h3> <span class="counter">8</span> + </h3>
                                <p> Years of Experience </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 text-center col-sm-6 ">
                        <div class="number-card style-8 mt-4 mt-lg-0 wow fadeInUp" data-wow-delay="0.6s" >
                            
                            <div class="inf">
                                <img src="{{asset('img/h4.webp')}}" loading="lazy" height="50px" class="m-3" alt="Happy Clients">
                                <h3> <span class="counter">200</span> + </h3>
                                <p> Happy Clients </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
</section>
<section class="isn">
    <div class="container">
        <div class="row">
            <div class="section-head text-center mb-2  style-5">
                <h2 class="mb-20"> Our Specific Sector</h2>
                
            </div>
            <div class="col-lg-3 col-6 p-1 mb-1">
                <div class="isbx">
                    <a href="{{url('realestate')}}">
                        <img src="{{asset('img/i8.webp')}}" loading="lazy" class="hitsw mb-4" alt="Realestate field">
                        <h6>Realestate</h6>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-6 p-1 mb-1">
                <div class="isbx">
                    <a href="{{url('healthcare')}}">
                        <img src="{{asset('img/i7.webp')}}" loading="lazy" class="hitsw mb-4" alt="Healthcare field">
                        <h6>Healthcare</h6>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-6 p-1 mb-1">
                <div class="isbx">
                    <a href="{{url('ecommerce')}}">
                        <img src="{{asset('img/i4.webp')}}"  loading="lazy" class="hitsw mb-4" alt="E-Commerce field">
                        <h6>E-Commerce</h6>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-6 p-1 mb-1">
                <div class="isbx">
                    <a href="{{url('b2b-marketing')}}">
                        <img src="{{asset('img/i2.webp')}}" loading="lazy" class="hitsw mb-4" alt="B2B">
                        <h6>B2B Marketing</h6>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 p-1 col-6 mb-1">
                
                    <div class="isbx">
                        <a href="{{url('automotive')}}">
                            <img src="{{asset('img/i1.webp')}}" loading="lazy" class="hitsw mb-4" alt="Automotive field">
                            <h6>Automotive</h6>
                        </a>
                    </div>
                
            </div>
            
            <div class="col-lg-3 col-6 p-1 mb-1">
                <div class="isbx">
                    <a href="{{url('education')}}">
                            <img src="{{asset('img/i3.webp')}}" loading="lazy" class="hitsw mb-2 mt-2" alt="Education field">
                        <h6 class="mt-1">Education</h6>
                    </a>
                </div>
            </div>
            
            <div class="col-lg-3 col-6 p-1 mb-1">
                <div class="isbx">
                    <a href="{{url('manufacturing')}}">
                        <img src="{{asset('img/i5.webp')}}" loading="lazy" class="hitsw mb-4" alt="Manufacturing field">
                        <h6>Manufacturing</h6>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-6 p-1 mb-1">
                <div class="isbx">
                    <a href="{{url('retail-brands')}}">
                        <img src="{{asset('img/i6.webp')}}" loading="lazy" class="hitsw mb-4" alt="Retail">
                        <h6>Retail Brands</h6>
                    </a>
                </div>
            </div>
            
           
            <div class="col-lg-12 cfghbxs text-center">
                <a href="contacts">Get Our Service</a>
            </div>
        </div>
    </div>
</section>

 <!-- ====== start about ====== -->
 <div class="container-fluid bgwa">
    <div class="container">
      <div class="row mt-2 mb-2">
      <div class="col-lg-12 mt-4">
        <h3 class="text-capitalize text-center mb-20"> Why is Digital Arabia Unique From Other Digital Marketing Agencies?</h3>
        <div class="row d-flex justify-content-center">
          <div class="col-lg-6 my-3 px-4">
            <div class="row xsh">
             
              <div class="col-lg-12">
                <h4 class=" text-center">Designated Years of Experience</h4>
                <p>We are industry experts with over 8 years of strong technical skills in digital marketing, delivering proven results. </p>  
              </div>  
            </div>    
          </div>

          <div class="col-lg-6 my-3 px-4 ">
            <div class="row xsh">
               
              <div class="col-lg-12">
                <h4 class=" text-center">100% Real Results</h4>
                <p>We never give you false or temporary results, we give genuine results thrice the value for the money the client spends.
                </p>  
              </div>  
            </div>    
          </div>

          <div class="col-lg-6 my-3 px-4 ">
            <div class="row xsh">
              
              <div class="col-lg-12">
                <h4 class=" text-center">Dedicated digital marketing experts</h4>
                <p>We have the creative and talented digital marketing team to design your website or promote your business online.
                </p>
              </div>  
            </div>    
          </div>

          <div class="col-lg-6 my-3 px-4 ">
            <div class="row xsh">
                
              <div class="col-lg-12">
                <h4 class=" text-center">Client support</h4>
                <p>Our client support is available 24/7, You can directly speak to our team members who handle your project to clarify the project doubts and know the status of the project.
                </p>
              </div>  
            </div>    
          </div>

          <div class="col-lg-6 my-3 px-4 ">
            <div class="row xsh">
              
              <div class="col-lg-12">
                <h4 class=" text-center">200+ clients</h4>
                <p>We have the experience to drive results on different domains of all sizes and deliver the proven ROI results.</p>
              </div>  
            </div>    
          </div>

          <div class="col-lg-6 my-3 px-4 ">
            <div class="row xsh">
              
              <div class="col-lg-12">
                <h4 class=" text-center">Advanced tools</h4>
                <p>We use the most advanced tools like Semrush and Screaming Frog to monitor and track the performance of the website for digital marketing purposes. 
                </p>
              </div>  
            </div>    
          </div>

          

        </div>
        

        

        
      </div>
      
      
      
      </div>
    </div>
  </div>
<!-- ====== end about ====== -->
<section class="cfgh2 ">
    <div class="cfghbx2">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-6 m-auto">
                    <h4>Don't lose potential customers to your competitors. <br>Stay ahead of the game with our strategic marketing solutions.
                    </h4>
                    
                    <a href="{{url('contacts')}}">GET EXPERT ADVICE NOW
                    </a>
                </div>
                <div class="col-lg-6">
                    <img src="{{asset('img/cta.webp')}}" loading="lazy" class="img-fluid" alt="ADVICE">
                </div>
            </div>
        </div>

    </div>
    
</section>
<div class="container-fluid bigboex px-2 px-lg-5 py-2">
    <div class="row">
        <div class="col-lg-12"><h3 class="mb-3 text-center mb-4">Read the Real-Time Factors for Why Digital Marketing Is Important for Your Business
        </h3></div>
        <div class="col-lg-6 mb-5">
            <img src="{{asset('img/sie1.webp')}}" loading="lazy" class="img-fluid" alt="Real-Time Factors">
            
        </div>
        <div class="col-lg-6 mb-5">
            
            <div class="boxyle"><ul><li class="blim"> 66% of people use the Internet to find the best local or nearby shops to visit within 24 hours.</li></ul></div>
            <div class="boxyle"><ul><li class="blim ">81% of buyers use the internet to research products and services before making a purchase. This means you're missing a great chance to connect with potential customers.</li></ul></div>
            <div class="boxyle"><ul><li class="blim "> 92% of businesses that use digital marketing say it has helped them increase brand awareness.</li></ul></div>
            <div class="boxyle"><ul><li class="blim "> 72% of businesses that use digital marketing say it has helped them generate leads.</li></ul></div>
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

<div class="container-fluid bigboex2 px-lg-2 p-3">
    <div class="row">
        <div class="col-lg-12">
            <h2 class="text-center mb-3">Why Digital Arabia is The Leading Digital Marketing Agency In UAE?</h2>
            <p class="text-center mb-3">    We have worked with many clients from Various Industries and given consistent Result in our work. We helped Businesses achieve their goal. Digital Arabia consistently delivers  results, transforming businesses and driving remarkable growth across various digital marketing channels.
            </p>

          
        </div>
        
        <div class="col-lg-5 mb-5">
            
            <div class="boxyle"><ul><li class="blim"> Our targeted ad campaigns led to a 60% rise in engagement, resulting in a substantial boost in our client brand visibility.</li></ul></div>
            <div class="boxyle"><ul><li class="blim ">By implementing tailored email campaigns, we assisted our client in doubling their open rates and achieving a 40% rise in click rates.</li></ul></div>
            <div class="boxyle"><ul><li class="blim ">We revamped the website for our client, resulting in a 45% reduction in bounce rates and an impressive 60% increase in average session duration.</li></ul></div>
            <div class="boxyle"><ul><li class="blim "> We have assisted our client in achieving a 50% decrease in cost per acquisition (CPA) and a 20% increase in overall return on investment (ROI).</li></ul></div>
        </div>
        <div class="col-lg-7 d-none d-lg-block mb-5 hos3">
            
        </div>
        <div class="col-lg-6 d-block d-lg-none mb-5">
            <img src="{{asset('img/sida2.webp')}}" loading="lazy" class="img-fluid" alt="Digital Arabia">
        </div>
    </div>
</div>


<section class="aqi p-4">
    <div class="container-fluid px-lg-5 px-2">
        <div class="row">
            <div class="col-lg-6">
                <h2>How Digital Marketing Exactly Works to Achieve Your Business Goals?</h2>
                <p>Digital marketing uses the internet to connect with potential customers. It involves strategies like social media, search engines, and email to reach people interested in your products or services. By attracting and engaging with these customers online, digital marketing helps achieve your business goals, like increasing sales or brand awareness.
                </p>
            </div>
            <div class="col-lg-6 px-3">
                <div class="row">
                    <div class="col-lg-4 col-6 text-center mb-4"><img src="{{asset('img/ic1.webp')}}" loading="lazy" alt="Increasing Website Traffic"><h6>Increasing Website Traffic</h6></div>
                    <div class="col-lg-4 col-6 text-center mb-4"><img src="{{asset('img/ic2.webp')}}" loading="lazy" alt="Building Conversion"><h6>Building Conversion</h6></div>
                    <div class="col-lg-4 col-6 text-center mb-4"><img src="{{asset('img/ic3.webp')}}" loading="lazy" alt="Brand Awareness"><h6>Brand Awareness</h6></div>
                    <div class="col-lg-4 col-6 text-center mb-4"><img src="{{asset('img/ic4.webp')}}" loading="lazy" alt="Positive Brand Association"><h6>Positive Brand Association</h6></div>
                    <div class="col-lg-4 col-6 text-center mb-4"><img src="{{asset('img/ic5.webp')}}" loading="lazy" alt="Interaction with Key Audience"><h6>Interaction with Key Audience</h6></div>
                    <div class="col-lg-4 col-6 text-center mb-4"><img src="{{asset('img/ic6.webp')}}" loading="lazy" alt="Improve Communication"><h6>Improve Communication</h6></div>
                </div>
            </div>
        </div>
    </div>
    
</section>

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
                  <h4 class="card-head text-center text-lg-start">Understanding Project Requirements</h4>
                  <p class="card-text">
                    Every successful digital marketing campaign begins with a deep understanding of your business, goals, and target audience. First we do a complete analysis of your project then start by understanding exactly what you need. We learn about your goals, who you're trying to reach, and what your competition looks like. This helps us create a plan that's just right for you and your business.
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
                  <h4 class="card-head text-center text-lg-start">Perfect Plan and Execution</h4>
                  <p class="card-text">
                    Our professional team comes with unique plan ideas and we analyse the best keywords that match for your business and implement them with quality content. This effective strategy of your digital marketing efforts is designed to achieve maximum impact and drive results for your business.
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
                  <h4 class="card-head text-center text-lg-start">Starting The Work</h4>
                  <p class="card-text">
                    Once the project plan is created then we start to work on competitor analysis, keyword research, content implementation, promote your brand on social media, run paid campaigns and once the setup is done then start to track the project's results on a daily basis.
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
                  <h4 class="card-head text-center text-lg-start">Final Result</h4>
                  <p class="card-text">
                    The best of our group efforts results in delivering positive output for your project. This may point out the high website traffic and increased profitability for your business.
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
            <div class="section-head mb-1 mb-lg-2">
                <h6 class="text-uppercase wow fadeInUp text-center">Our Services</h6>
                <h2 class="wow text-center fadeInUp">
                    What Digital Marketing Services Does Digital Arabia offer?
                </h2>
               
            </div>
            <div class="col-lg-4 p-1">
                <div class="bko text-center">
                    <h5 class="d-block text-center text-lg-start d-lg-none"><a href="{{url('website-design-company-in-dubai')}}">Website Design and Development</a></h5>
                    <img src="{{asset('img/s1.webp')}}" loading="lazy" class="img-fluid" alt="Website">
                    <h5 class="d-none text-start d-lg-block"><a href="{{url('website-design-company-in-dubai')}}">Website Design and Development</a></h5>
                    <p>We are creating stunning web designing services that fit with google algorithms at an affordable price for your business to reach out to more customers online, drive traffic, and generate leads.
                    </p>
                </div>
            </div>
            <div class="col-lg-4 p-1">
                <div class="bko text-center">
                    <h5 class="d-block text-center text-lg-start d-lg-none"><a href="{{ url('seo-company-dubai')}}">Search Engine Optimization</a></h5>
                    <img src="{{asset('img/a1.webp')}}" loading="lazy" class="img-fluid" alt="Search Engine">
                    <h5 class="d-none text-start d-lg-block"><a href="{{ url('seo-company-dubai')}}">Search Engine Optimization</a></h5>
                    <p>Our best SEO services aim to rank #1 on Google and assure you to get more organic traffic on the SERP results page. It enables it to make it easier for users to find your business online. Look now!
                    </p>
                </div>
            </div>
            <div class="col-lg-4 p-1">
                <div class="bko text-center">
                    <h5 class="d-block text-center text-lg-start d-lg-none"><a href="{{ url('social-media-marketing-in-dubai')}}">Social Media Marketing</a></h5>
                    <img src="{{asset('img/a2.webp')}}" loading="lazy" class="img-fluid" alt="Social Media">
                    <h5 class="d-none text-start d-lg-block"><a href="{{ url('social-media-marketing-in-dubai')}}">Social Media Marketing</a></h5>
                    <p>We build the users and increase the brand traffic and sales on social media platforms like Facebook, Instagram, and Twitter. It includes developing attractive content and going for running advertising and marketing campaigns to reach a more target customer. 
                    </p>
                </div>
            </div>
            <div class="col-lg-4 p-1">
                <div class="bko text-center">
                    <h5 class="d-block text-center text-lg-start d-lg-none"><a href="{{ url('industries')}}">Industries</a></h5>
                    <img src="{{asset('img/s5.webp')}}" loading="lazy" class="img-fluid" alt="Industries">
                    <h5 class="d-none text-start d-lg-block"><a href="{{ url('industries')}}">Industries</a></h5>
                    <p class="pt-0 pb-0">Digital Arabia offers digital marketing services for various different industries like from healthcare to fashion, education to technology.  Our expertise navigates unique challenges and opportunities, ensuring your brand shines in the digital realm.<br><br></p>
                </div>
            </div>
            <div class="col-lg-4 p-1">
                <div class="bko text-center">
                    <h5 class="d-block text-center text-lg-start d-lg-none"><a href="{{ url('website-design-company-in-dubai')}}">Content Creation and Marketing</a></h5>
                    <img src="{{asset('img/a4.webp')}}" loading="lazy" class="img-fluid" alt="Content">
                    <h5 class="d-none text-start d-lg-block"><a href="{{ url('website-design-company-in-dubai')}}">Content Creation and Marketing</a></h5>
                    <p>We offer quality content creation services to reach specific target audiences and increase brand awareness through articles, infographics, and videos. Drive more sales for your brand through us!
                    </p>
                </div>
            </div>
            <div class="col-lg-4 p-1">
                <div class="bko text-center">
                    <h5 class="d-block text-center text-lg-start d-lg-none"><a href="{{ url('email-marketing-agency')}}">Email Marketing</a></h5>
                    <img src="{{asset('img/a5.webp')}}" loading="lazy" class="img-fluid" alt="Email">
                    <h5 class="d-none text-start d-lg-block"><a href="{{ url('email-marketing-agency')}}">Email Marketing</a></h5>
                    <p>We specialise in email campaigns. Sending commercial messages and promotions directly to your subscribers’ inboxes. It can help to make your customers aware of the latest offers of the product, news, and updates directly to your audience's inbox.
                    </p>
                </div>
            </div>
            <div class="col-lg-4 p-1">
                <div class="bko text-center pb-lg-5 pb-0">
                    <h5 class="d-block text-center text-lg-start d-lg-none"><a href="{{ url('influncer-marketing-agency-dubai')}}">Influencer Collaborations</a></h5>
                    <img src="{{asset('img/a6.webp')}}" loading="lazy" class="img-fluid" alt="Influencer">
                    <h5 class="d-none text-start d-lg-block"><a href="{{ url('influncer-marketing-agency-dubai')}}">Influencer Collaborations</a></h5>
                    <p>We Spread your brand's message to a huge target audience by Influential voices. We identify and connect with relevant influencers, creating real connections that drive brand awareness.
                    </p>
                </div>
            </div>
           
            <div class="col-lg-4 p-1">
                <div class="bko text-center">
                    <h5 class="d-block text-center text-lg-start d-lg-none"><a href="{{ url('pay-per-click-advertising')}}">Pay-Per-Click (PPC) Advertising</a></h5>
                    <img src="{{asset('img/a3.webp')}}" loading="lazy" class="img-fluid" alt="PPC">
                    <h5 class="d-none text-start d-lg-block"><a href="{{ url('pay-per-click-advertising')}}">Pay-Per-Click (PPC) Advertising</a></h5>
                    <p class="pb-3">We are the certified Google partner to run instant traffic to your website through our PPC expertise. We target people who are already interested in your product or services with a specific location. We double your return on investment (ROI) by running the ad campaigns within your budget.
                    </p>
                </div>
            </div>
            <div class="col-lg-4 p-1">
                <div class="bko text-center">
                    <h5 class="d-block text-center text-lg-start d-lg-none"><a href="{{url('lead-generation-company-in-dubai')}}">Analytics and Performance Tracking</a></h5>
                    <img src="{{asset('img/a7.webp')}}" loading="lazy" class="img-fluid" alt="Analytics">
                    <h5 class="d-none text-start d-lg-block"><a href="{{url('lead-generation-company-in-dubai')}}">Analytics and Performance Tracking</a></h5>
                    <p class="pb-3">Gain insights into your digital strategies with our comprehensive analytics. We track key performance metrics, analyse data, and provide actionable insights, ensuring continuous optimization for better results.<br><br>
                    </p>
                </div>
            </div>
            
        </div>
    </div>
</section>

<section class="aqi">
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
</section>

<section class="oass">
    <div class="container">
        <div class="row">
            <h5>Our Association & Certification</h5>
            <div class="col-lg-4 mb-2 text-center"><img src="{{asset('img/os1.webp')}}" loading="lazy" alt="Association"></div>
            <div class="col-lg-4 mb-2 text-center"><img src="{{asset('img/os2.webp')}}" loading="lazy" alt="Certification"></div>
            <div class="col-lg-4 mb-2 text-center"><img src="{{asset('img/os3.webp')}}" loading="lazy" alt="google"></div>
            
        </div>
    </div>
</section>
  
   
<section class="mt-2 mb-2 ">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h2 class="text-center">Let’s work together!</h2>
                <p>
                    Are you ready to expand your business online with profitable outcomes? Let’s work together to earn more profit in your business. We use different strategies to beat your competitors and achieve your digital goals quickly. Our digital marketing company in Dubai completely saves your time and efforts in this competitive world. Without any delay start your online marketing services with us!
                    

                </p>
                @include('layouts.contatus')
                

            </div>
        </div>
    </div>

    <div class="container-fluid px-lg-5 px-1">
        <h3 class="text-capitalize mt-4 text-center mb-20">Frequently Asked Question</h3>
        <div class="row">
            <div class="col-lg-6 d-flex align-items-center"><img src="{{asset('img/si3.webp')}}" loading="lazy" class="img-fluid" alt="agency"></div>
            <div class="col-lg-6">
                <div class="accordion mb-4" id="accordionExample">
                    <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                            How much does it cost to hire a Digital Marketing agency in Dubai
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            The Cost of Hiring a Digital Marketing agency in Dubai varies based on services required and target audience. Prices typically range from AED 5,000 to AED 20,000 per month, depending on scope and competition. Check out digital arabia <a href="{{url('seo-packages-dubai')}}"> plans and packages</a>.
                        </div>
                    </div>
                    </div>
                    <div class="accordion-item">
                    <h2 class="accordion-header" id="headingTwo">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                            Is it worth hiring a digital marketing agency?
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            Yes, Of course! Digital marketing agencies play a major role in increasing your business profit and brand visibility online using multi-channel strategies. Choose Smartly! Digital Arabia is the No.1 recognized Digital Marketing Agency in Dubai for more sales and traffic.
                        </div>
                    </div>
                    </div>
                    <div class="accordion-item">
                    <h2 class="accordion-header" id="headingThree">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                            Who is the best digital marketing company in dubai?
                        </button>
                    </h2>
                    <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            Digital Arabia is the Google top-rated digital marketing agency in Dubai, with expertise, and a proven track record in delivering permanent quality results for clients across the world from different industries.
                        </div>
                    </div>
                    </div>

                    <div class="accordion-item">
                    <h2 class="accordion-header" id="headingfor">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefor" aria-expanded="false" aria-controls="collapsefor">
                            How can Digital Arabia help my business succeed online?

                        </button>
                    </h2>
                    <div id="collapsefor" class="accordion-collapse collapse" aria-labelledby="headingfor" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            At Digital Arabia, we specialise in crafting tailored digital marketing strategies that align with your business goals. We analyse your industry, competition, and target audience to create data-driven campaigns that maximise your online presence and drive meaningful results.

                        </div>
                    </div>
                    </div>

                    
                </div>
            </div>
        </div>
    </div>
</section>






    <!-- ====== start portfolio ====== -->
    <section class="portfolio px-4 py-3 style-1">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="section-head mb-lg-5 mb-2">
                        <h6 class="color-yellow text-uppercase mb-3 wow fadeInUp">Portfolio</h6>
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
                                        <img src="{{asset('img/p23.webp')}}" loading="lazy" alt="Infinite Creations">
                                    </div>
                                    <div class="info">
                                        <h5>
                                            <a href="https://infinitecreations.ae/" target="blank"> Infinite Creations </a>
                                        </h5>
                                        <small class="d-block text-uppercase">Interior</small>
                                        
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
                                        <img src="{{asset('img/p20.webp')}}" loading="lazy" alt="HL&A">
                                    </div>
                                    <div class="info">
                                        <h5>
                                            <a href="https://hlootahlaw.com/" target="blank"> HL&A </a>
                                        </h5>
                                        <small class="d-block text-uppercase">Law Firm</small>
                                        
                                        <div class="tags">
                                            <a href="#">Wordpress</a>
                                            <a href="#">HTML5</a>
                                            <a href="#">CSS3</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            
                            <div class="swiper-slide">
                                <div class="portfolio-card">
                                    <div class="img">
                                        <img src="{{asset('img/p16.webp')}}" loading="lazy" alt="Laiba">
                                    </div>
                                    <div class="info">
                                        <h5>
                                            <a href="https://lredubai.com/" target="blank"> Laiba Real Estate </a>
                                        </h5>
                                        <small class="d-block text-uppercase">Real Estate</small>
                                        {{-- <div class="text">
                                            Lorem, ipsum dolor sit amet consectetur adipisicing elit. Eligendi, fugiat.
                                        </div> --}}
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
                                        <img src="{{asset('img/p21.webp')}}" loading="lazy" alt="JACQUES">
                                    </div>
                                    <div class="info">
                                        <h5>
                                            <a href="https://www.dojoin.com/" target="blank"> DoJoin </a>
                                        </h5>
                                        <small class="d-block text-uppercase">Hair and Beauty Salon</small>
                                        {{-- <div class="text">
                                            Lorem, ipsum dolor sit amet consectetur adipisicing elit. Eligendi, fugiat.
                                        </div> --}}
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
                                        <img src="{{asset('img/p14.webp')}}" loading="lazy" alt="Vegas">
                                    </div>
                                    <div class="info">
                                        <h5>
                                            <a href="https://bluemeduae.com/" target="blank"> Blue Med </a>
                                        </h5>
                                        <small class="d-block text-uppercase">Property Seller</small>
                                        {{-- <div class="text">
                                            Lorem, ipsum dolor sit amet consectetur adipisicing elit. Eligendi, fugiat.
                                        </div> --}}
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
                                        <img src="{{asset('img/p4.webp')}}" loading="lazy" alt="Vegas">
                                    </div>
                                    <div class="info">
                                        <h5>
                                            <a href="https://adchem-me.com/" target="blank"> ADCHEM </a>
                                        </h5>
                                        <small class="d-block text-uppercase">Property Seller</small>
                                        {{-- <div class="text">
                                            Lorem, ipsum dolor sit amet consectetur adipisicing elit. Eligendi, fugiat.
                                        </div> --}}
                                        <div class="tags">
                                            <a href="#">Wordpress</a>
                                            <a href="#">HTML5</a>
                                            <a href="#">CSS3</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="portfolio-card">
                                    <div class="img">
                                        <img src="{{asset('img/p13.webp')}}" loading="lazy" alt="Sobha">
                                    </div>
                                    <div class="info">
                                        <h5>
                                            <a href="https://sobha-dubaiprojects.com/" target="blank"> Sobha </a>
                                        </h5>
                                        <small class="d-block text-uppercase">Realestate</small>
                                        {{-- <div class="text">
                                            Lorem, ipsum dolor sit amet consectetur adipisicing elit. Eligendi, fugiat.
                                        </div> --}}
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

                                        <div class="text textse ">
                                            We must have researched at least 10 companies before choosing Idea Web Development. We are extremely satisfied with the results and services we had received from Digital Arabia ,executives (no matter at what time you call him, he will always pick up the phone for sure). Very professional company, fast service and great advice! Your people really are the best and have done a great job for us.
                                        </div>
                                        <input type="checkbox" class="text-btn" />

                                    </div>
                                    <div class="d-flex p-3">
                                    <img src="{{asset('img/ts1.webp')}}"loading="lazy"  height="70px" alt="Jacques">
                                    <div>
                                    <h5 >JACQUES HANNA </h5>
                                    <div class="citp">Jacques La Coupe - Dubai</div>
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
                                     <h5>IBRAHIM BERCHHAWALA</h5>
                                    <div class="citp">Infinite Creations - Dubai</div>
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
                                     <h5>Vilas G V</h5>
                                    <div class="citp">DoJoin - Dubai</div>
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

                                        <div class="text textse">
                                            When it comes to creating professional, attractive, and effective websites, selection of a better team of professionals is the most critical decision. We choose Digital Arabia as their attention to details is fabulous, in a matter of days, we had a tremendous proposal, above and beyond our expectations. The quality of their code and their flexibility were two stand-out qualities of their team.
                                        </div>
                                        <input type="checkbox" class="text-btn" />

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
                                    <div class="info">
                                        <h6><a href="{{url($datalat->slug)}}">{{$datalat->blog_title}}</a></h6>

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

       

</main>
    <!--End-Contents-->



@endsection
