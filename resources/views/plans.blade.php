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
@verbatim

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
        "name": "SEO Packages Dubai",
        "aggregateRating": {
            "@type": "AggregateRating",
            "ratingValue": "5",
            "bestRating": "5",
            "ratingCount": "41"
        }
    }
</script>   

@endverbatim
@endsection
@section('content')
<header class=" section-padding bdgrsa border-1 style-1 ">
    <div class="container">
        <div class="content">
            <div class="row">
                
                <div class="col-lg-7 m-auto p-lg-0 p-3">
                    <div class="info">
                        <div class="section-head">
  
                            <!--<h1>-->
                            <!--    Budget Friendly SEO Packages<br> Dubai, UAE-->
  
                            <!--</h1>-->
                            
                            <!--<h4>-->
                            <!--    We're not just SEO consultants, we're SEO-geniuses.-->
                            <!--</h4>-->
                            <!--<p>Digital Arabia offers affordable SEO packages in Dubai for startups and large enterprises to grow their business revenue and increase organic traffic.</p>-->
                            
                             <h1 class="sspltowww">
                               SEO Packages in Dubai
  
                            </h1>
                            
                            <h2 class="tsspltowww">
                               Trusted By 300+ Clients with 98% SEO Success Rate!
                            </h2>
                            <p>Digital Arabia offers affordable SEO packages in Dubai from startups to large enterprises to grow their business revenue and increase organic traffic.</p>
                            <a href="" data-bs-toggle="modal" data-bs-target=".ctaModal" class="btn mb-3 mkcta">GET STARTED NOW</a>
                            
                            <a href="#seopack" class="btn mb-3 mkcta">View SEO Packages</a>
                        </div>
  
                       
  
                    </div>
                </div>
                <div class="col-lg-5 p-2">
                    <div style="width:500px;max-width:100%;"><div style="">
                       <img src="{{asset('img/planpacs.webp')}}" class="img-fluid" alt="plans"></div>
                        
                </div>
                </div>
            </div>
        </div>
    </div>
  
  </header>
  <section>
    <div class="container-fluid contact style-5">
        <div class="row">
            <div class="col-lg-12 text-center">
                {{-- <span class="title">Get plan</span> --}}
                    <h2 class="mb-4 mt-4">Takes Your Site To The Top of Google's Ranking By Choosing Our SEO Packages</h2>
                    
            </div>
            <div class="col-lg-12 py-2">
                <div class="px-4 text-center">
                    <p class="">Digital Arabia is the leading provider of affordable SEO packages in Dubai, We are committed to ranking your business website's top position on Google with the most relevant keywords to your products or services and delivering quality results to clients. Our latest SEO solutions fully collaborate with the latest Google updates, whether if you’re a small startup or large enterprise we are ready to give quality SEO solutions with affordable SEO packages from keyword research to lead generation.</p>
        
                    <p class=" mt-4">We have the 4 types of different plan packages like Small Business, Corporate, Enterprise and E-commerce so you can choose your best one or preferred plan suitable to your SEO budget and website priority. Our comprehensive plans come with on page, off page, local SEO, SMM, website pre-analysis and setup with 24/7 customer support.
                    </p>
        
                    <p class=" mt-4">Compared with other competitors we provide low price SEO packages Dubai. Join as a customer at Digital Arabia to make more profits on your business in a short period of time!
                    </p>
                    <div class="text-center">
                        <a href="" data-bs-toggle="modal" data-bs-target=".ctaModal" class="btn mkctaa">Boost Your SEO Ranking</a>
                        </div>
                </div>
            </div>
            
        </div>
    </div>
</section>
<section class="numbers nhg style-8 pt-4 pb-5">
    <div class="col-lg-12 text-center">
                
                    <h2 class="mb-4 mt-4">Some of Our SEO Success Results!</h2>
                    
            </div>
    <div class="numbers-btm">
        <div class="container-fluid px-4">
            <div class="numbers-content ">
                <div class="row justify-content-center">
                    <div class="col-lg-3 text-center col-sm-6 ">
                        <div class="number-card style-8 mt-4 mt-lg-0 wow fadeInUp animated" style="visibility: visible;">
                            
                            <div class="inf">
                                <img src="{{asset('img/wq1.webp')}}" height="50px" alt="">
                                <p class="sspltowww mb-0 text-dark">AED 6,586,752/ Annum</p>
                                
                                <p>Generated Revenue
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 text-center col-sm-6 ">
                        <div class="number-card style-8 mt-4 mt-lg-0 wow fadeInUp animated" style="visibility: visible;">
                            
                            <div class="inf">
                                <img src="{{asset('img/wq2.webp')}}" height="50px" alt="">
                                <p class="sspltowww mb-0 text-dark"> 3,120,000+/ Annum </p>
                                
                                <p> Traffic Generated </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 text-center col-sm-6 ">
                        <div class="number-card style-8 mt-4 mt-lg-0 wow fadeInUp animated" data-wow-delay="0.4s" style="visibility: visible; animation-delay: 0.4s;">
                            
                            <div class="inf">
                                <img src="{{asset('img/wq3.webp')}}" height="50px" alt="">
                                <p class="sspltowww mb-0 text-dark"> 62,400+/ Annum </p>
                                
                                <p> Leads Generated </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 text-center col-sm-6 ">
                        <div class="number-card style-8 mt-4 mt-lg-0 wow fadeInUp animated" data-wow-delay="0.6s" style="visibility: visible; animation-delay: 0.6s;">
                            
                            <div class="inf">
                                <img src="{{asset('img/wq4.webp')}}" height="50px" alt="">
                                <p class="sspltowww mb-0 text-dark"> 600+/ Annum </p>
                                <p> Ranked Campaigns</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
</section>
  <div id="seopack" class="nhg">
@include('layouts.price')
</div>

<!--<section class="cfgh2">-->
<!--    <div class="container">-->
<!--      <div class="row justify-content-center">-->
<!--        <div class="col-lg-12"> -->
<!--        <div class="cfghbx2 pb-0 bgysa w-100">-->
<!--          <div class="row">-->
<!--            <div class="col-lg-6 m-auto">-->
<!--              <h2>Search engine success is just a click away.-->
<!--              </h2>-->
<!--              <a href="contacts">GET A FREE QUOTE-->
<!--              </a>-->
<!--            </div>-->
<!--            <div class="col-lg-6">-->
<!--              <img src="{{asset('img/planpac2.webp')}}" class="img-fluid" alt="">-->
<!--            </div>-->
<!--          </div>-->
  
<!--        </div>-->
<!--      </div>-->
<!--      </div>-->
<!--    </div>-->
<!--  </section>-->
  <section>
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h3 class="mt-4 mb-5 text-center">Why Choose SEO Packages Dubai from Digital Arabia?</h3>
            </div>
            <div class="col-lg-6 mb-4">
                <div class="row">
                    <div class="col-lg-2">
                        <img src="{{asset('img/pl2.webp')}}" alt="Industry">
                    </div>
                    <div class="col-lg-10">
                        <h4>12+ years of SEO Industry</h4>
                        <p>Digital Arabia offers outstanding SEO results to our clients with over 8+ years of experience. Every year our SEO experts enhance strategies to better serve our clients' needs.
                        </p>
                    </div>
                </div>

            </div>
            <div class="col-lg-6 mb-4">
                <div class="row">
                    <div class="col-lg-2">
                        <img src="{{asset('img/pl1.webp')}}" alt="Clients">
                    </div>
                    <div class="col-lg-10">
                    <h4>400+ Happy Clients</h4>
                    <p>We have a proven track record of generating 5000+ leads, our reputation speaks for itself. A remarkable 88% of our valued clients come from referral.
                    </p>
                </div>
            </div>
            </div>
            <div class="col-lg-6 mb-4">
                <div class="row">
                    <div class="col-lg-2">
                        <img src="{{asset('img/pl3.webp')}}" alt="Team">
                    </div>
                    <div class="col-lg-10">
                    <h4>Expert Team</h4>
                    <p>At Digital Arabia, our SEO experts offer reliable SEO services tailored to your specific needs. We're here to guide you in selecting affordable SEO packages that align with your goals.
                    </p>
                    </div>
                </div>

            </div>
            <div class="col-lg-6 mb-4">
                <div class="row">
                    <div class="col-lg-2">
                        <img src="{{asset('img/pl4.webp')}}" alt="Approach">
                    </div>
                    <div class="col-lg-10">
                        <h4>360 Degree Approach</h4>
                        <p>We utilize a 360-degree approach and latest google updates for increase your SEO ranking and visibility on the SERP page.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
  </section>

<section class="clients pt-5 style-5">
    <div class="section-head text-center mb-2 style-5">
    <h2>We Helped Our Clients Take Their Biggest Step</h2>
</div>
    <div class="content mb-4">
        <div class="clients-slider5">
            <div class="swiper-container">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <a href="#" class="img">
                            <img src="{{asset('img/logos/7.png')}}" alt="c1">
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a href="#" class="img">
                            <img src="{{asset('img/logos/8.png')}}" alt="c2">
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a href="#" class="img">
                            <img src="{{asset('img/logos/9.png')}}" alt="c3">
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a href="#" class="img">
                            <img src="{{asset('img/logos/10.png')}}" alt="c4">
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a href="#" class="img">
                            <img src="{{asset('img/logos/11.png')}}" alt="c5">
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a href="#" class="img">
                            <img src="{{asset('img/logos/12.png')}}" alt="c6">
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a href="#" class="img">
                            <img src="{{asset('img/logos/6.png')}}" alt="c7">
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a href="#" class="img">
                            <img src="{{asset('img/logos/5.png')}}" alt="c8">
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a href="#" class="img">
                            <img src="{{asset('img/logos/4.png')}}" alt="c9">
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a href="#" class="img">
                            <img src="{{asset('img/logos/3.png')}}" alt="c10">
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a href="#" class="img">
                            <img src="{{asset('img/logos/2.png')}}" alt="c11">
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a href="#" class="img">
                            <img src="{{asset('img/logos/1.png')}}" alt="c12">
                        </a>
                    </div>
                </div>
            </div>
        </div>

        
    </div>

    
</section>

  <section >
    <div class="row services-details-page style-5">
        <div class="container">
        <h3 class="text-capitalize text-dark text-center mt-5 mb-4">Frequently Asked Question   </h3>
        <div class="accordion mb-4" id="accordionExample">
            <div class="accordion-item">
            <h2 class="accordion-header" id="headingOne">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                    How SEO Packages Work?

                </button>
            </h2>
            <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                <div class="accordion-body">
                    SEO packages come with 3 options such as small (local keywords), medium (high number of local keywords) and large (local and global keywords). These packages typically include activities such as keyword research, on-page optimization, content creation, link building, and performance tracking.

                </div>
            </div>
            </div>
            <div class="accordion-item">
            <h2 class="accordion-header" id="headingTwo">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                    How long does it take to see results from SEO packages?
                </button>
            </h2>
            <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                <div class="accordion-body">
                    The timeline for seeing results from SEO packages can vary depending on factors such as the competitiveness of your industry, the current state of your website, and the strategies implemented. Generally, it can take 3 to 6 months to start seeing noticeable improvements in your website's ranking and organic traffic.

                </div>
            </div>
            </div>
            <div class="accordion-item">
            <h2 class="accordion-header" id="headingThree">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                    What kind of reporting and tracking can I expect with SEO packages?
                </button>
            </h2>
            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                <div class="accordion-body">
                    A reputable agency should provide regular reporting on the progress of your campaign, including key performance indicators such as keyword rankings, organic traffic, GMB performance, website analytics, and the status of ongoing tasks. This data will help you track the effectiveness of the SEO strategies implemented and make informed decisions about future optimizations.
                </div>
            </div>
            </div>

            <div class="accordion-item">
            <h2 class="accordion-header" id="headingfor">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefor" aria-expanded="false" aria-controls="collapsefor">
                    Can I upgrade or downgrade my SEO package as needed?

                </button>
            </h2>
            <div id="collapsefor" class="accordion-collapse collapse" aria-labelledby="headingfor" data-bs-parent="#accordionExample">
                <div class="accordion-body">
                    Flexibility is essential when it comes to SEO packages, as your business's needs may change over time. Many agencies offer the option to upgrade or downgrade your package depending on your evolving requirements and budget constraints.

                </div>
            </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="headingfive">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefive" aria-expanded="false" aria-controls="collapsefive">
                        How much do SEO packages cost in Dubai?
                    </button>
                </h2>
                <div id="collapsefive" class="accordion-collapse collapse" aria-labelledby="headingfive" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        The SEO package may vary depending on your project competition and priority. Our SEO package starts from 1299 AED.


                </div>
                </div>
            </div>
            
            
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingsive">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsesive" aria-expanded="false" aria-controls="collapsefive">
                        What is included in your SEO packages?
                    </button>
                </h2>
                <div id="collapsesive" class="accordion-collapse collapse" aria-labelledby="headingsive" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        Our SEO packages cover everything from keyword research and on-page optimization to technical SEO and link building. We also provide monthly performance reports to keep you informed of your progress.


                </div>
                </div>
            </div>
            
            
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingdive">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsedive" aria-expanded="false" aria-controls="collapsefive">
                        How do I choose the right SEO package for my business?
                    </button>
                </h2>
                <div id="collapsedive" class="accordion-collapse collapse" aria-labelledby="headingdive" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        Consider your business goals and current online presence to determine the level of SEO support you need. Our experts can guide you through the options to find a package that aligns with your goals and budget.



                </div>
                </div>
            </div>


            








        </div>
        </div>
    </div>
  </section>
@endsection

