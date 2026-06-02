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
  "@graph": [

    {
      "@type": "Organization",
      "@id": "https://www.digitalarabia.ae/#organization",
      "name": "Digital Arabia",
      "url": "https://www.digitalarabia.ae",
      "logo": "https://www.digitalarabia.ae/img/danewlogos.svg",
      "foundingDate": "2016",
      "slogan": "Turning Prospects into Profits",
      "numberOfEmployees": {
        "@type": "QuantitativeValue",
        "minValue": 10
      },
      "award": [
        "Award-Winning Web Design Company in Dubai",
        "Certified Google Partner",
        "Certified Facebook Partner"
      ],
      "sameAs": [
        "https://www.facebook.com/digitalarabia",
        "https://www.linkedin.com/company/digitalarabia"
      ],
      "contactPoint": [
        {
          "@type": "ContactPoint",
          "telephone": "+971585819677",
          "contactType": "customer service",
          "availableLanguage": ["English", "Arabic", "Russian", "French"],
          "areaServed": "AE"
        },
        {
          "@type": "ContactPoint",
          "telephone": "+971509976535",
          "contactType": "sales",
          "areaServed": "AE"
        }
      ],
      "aggregateRating": {
        "@type": "AggregateRating",
        "ratingValue": "5.0",
        "reviewCount": "41",
        "bestRating": "5",
        "worstRating": "1"
      }
    },

    {
      "@type": ["ProfessionalService", "LocalBusiness"],
      "@id": "https://www.digitalarabia.ae/#localbusiness",
      "name": "Digital Arabia",
      "url": "https://www.digitalarabia.ae",
      "image": "https://www.digitalarabia.ae/img/web-design.jpg",
      "description": "Award-winning web design and development company in Dubai offering SEO-friendly, fast-loading websites.",
      "telephone": ["+971585819677", "+971509976535"],
      "email": "info@digitalarabia.ae",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "702 - Aspin Commercial Tower, Sheikh Zayed Road",
        "addressLocality": "Dubai",
        "addressCountry": "AE"
      },
      "geo": {
        "@type": "GeoCoordinates",
        "latitude": "25.2048",
        "longitude": "55.2708"
      },
      "areaServed": [
        { "@type": "City", "name": "Dubai" },
        { "@type": "Country", "name": "UAE" }
      ],
      "priceRange": "AED 5000 - AED 50000+",
      "openingHoursSpecification": {
        "@type": "OpeningHoursSpecification",
        "dayOfWeek": ["Monday","Tuesday","Wednesday","Thursday","Friday","Saturday","Sunday"],
        "opens": "00:00",
        "closes": "23:59"
      }
    },

    {
      "@type": "Service",
      "@id": "https://www.digitalarabia.ae/website-design-company-in-dubai#service",
      "name": "Web Design and Development Services in Dubai",
      "serviceType": "Web Design and Development",
      "url": "https://www.digitalarabia.ae/website-design-company-in-dubai",
      "provider": {
        "@id": "https://www.digitalarabia.ae/#organization"
      },
      "areaServed": {
        "@type": "City",
        "name": "Dubai"
      },
      "description": "Professional web design services including WordPress, Shopify, custom development, and e-commerce solutions.",
      "hasOfferCatalog": {
        "@type": "OfferCatalog",
        "name": "Web Design Services",
        "itemListElement": [
          {
            "@type": "Offer",
            "itemOffered": { "@type": "Service", "name": "Website Redesign" }
          },
          {
            "@type": "Offer",
            "itemOffered": { "@type": "Service", "name": "WordPress Development" }
          },
          {
            "@type": "Offer",
            "itemOffered": { "@type": "Service", "name": "E-commerce Development" }
          },
          {
            "@type": "Offer",
            "itemOffered": { "@type": "Service", "name": "Shopify Web Design" }
          },
          {
            "@type": "Offer",
            "itemOffered": { "@type": "Service", "name": "Custom Web Development" }
          }
        ]
      }
    },

    {
      "@type": "WebPage",
      "@id": "https://www.digitalarabia.ae/website-design-company-in-dubai#webpage",
      "name": "Best Web Design Company in Dubai | Digital Arabia",
      "url": "https://www.digitalarabia.ae/website-design-company-in-dubai",
      "description": "Top web design company in Dubai offering SEO-friendly, mobile-responsive websites.",
      "inLanguage": "en",
      "isPartOf": {
        "@type": "WebSite",
        "name": "Digital Arabia",
        "url": "https://www.digitalarabia.ae"
      },
      "about": {
        "@id": "https://www.digitalarabia.ae/website-design-company-in-dubai#service"
      },
      "breadcrumb": {
        "@id": "https://www.digitalarabia.ae/website-design-company-in-dubai#breadcrumb"
      }
    },

    {
      "@type": "BreadcrumbList",
      "@id": "https://www.digitalarabia.ae/website-design-company-in-dubai#breadcrumb",
      "itemListElement": [
        {
          "@type": "ListItem",
          "position": 1,
          "name": "Home",
          "item": "https://www.digitalarabia.ae"
        },
        {
          "@type": "ListItem",
          "position": 2,
          "name": "What We Do",
          "item": "https://www.digitalarabia.ae/#what-we-do"
        },
        {
          "@type": "ListItem",
          "position": 3,
          "name": "Web Design Company in Dubai",
          "item": "https://www.digitalarabia.ae/website-design-company-in-dubai"
        }
      ]
    },

    {
      "@type": "FAQPage",
      "@id": "https://www.digitalarabia.ae/website-design-company-in-dubai#faq",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "How long does it take to build a website?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Typically 4–6 weeks for standard websites and 8–12 weeks for complex projects."
          }
        },
        {
          "@type": "Question",
          "name": "How much does a website cost in Dubai?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Website costs range from AED 5,000 to AED 50,000+ depending on features and complexity."
          }
        },
        {
          "@type": "Question",
          "name": "Do you provide SEO services?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes, on-page SEO is included with optional advanced SEO services."
          }
        }
      ]
    },

    {
      "@type": "HowTo",
      "@id": "https://www.digitalarabia.ae/website-design-company-in-dubai#howto",
      "name": "How Digital Arabia Builds Websites",
      "step": [
        { "@type": "HowToStep", "position": 1, "name": "Consultation" },
        { "@type": "HowToStep", "position": 2, "name": "Planning" },
        { "@type": "HowToStep", "position": 3, "name": "Design" },
        { "@type": "HowToStep", "position": 4, "name": "Development" },
        { "@type": "HowToStep", "position": 5, "name": "Testing" },
        { "@type": "HowToStep", "position": 6, "name": "Launch" }
      ]
    },

    {
      "@type": "ItemList",
      "@id": "https://www.digitalarabia.ae/website-design-company-in-dubai#projects",
      "name": "Web Design Projects",
      "itemListElement": [
        {
          "@type": "ListItem",
          "position": 1,
          "item": {
            "@type": "CreativeWork",
            "name": "Infinite Creations",
            "url": "https://infinitecreations.ae/"
          }
        },
        {
          "@type": "ListItem",
          "position": 2,
          "item": {
            "@type": "CreativeWork",
            "name": "Hussain Lootah & Associates",
            "url": "https://hlootahlaw.com/"
          }
        }
      ]
    }

  ]
}
@endverbatim
</script>
 

@endsection
@section('content')
<header class=" section-padding gfh border-1 style-1 ">
    <div class="container-fluid px-lg-5 px-2">
        <div class="content">
            <div class="row">
                
                <div class="col-lg-7 order-lg-1 order-2 m-auto p-lg-0 p-3">
                    <div class="info">
                        <div class="section-head text-lg-start text-center">
  
                            <h1 class="mb-4 text-lg-start text-center">
                               Web Design and Development Company in Dubai
  
                            </h1>
                            
                            <div class="text mb-4 d-lg-inline-block d-none">
                             <p>Digital Arabia is a trusted <b>web design company in Dubai</b> offering professional <b>web design Dubai</b> and <b>development</b> services to businesses across the UAE. We specialize in creating unique, mobile-responsive, fast-loading, and visually engaging websites that are also search engine optimized.
</p>
<p>As a leading <b>website design company Dubai</b> and <b>website development company in Dubai</b>, we build websites that help businesses rank higher on search engines and attract more qualified visitors. Our developers use modern technologies such as <b>HTML, CSS, PHP, and Laravel</b> to create high-performance websites.</p>
<p>Additionally, our <b>website design company in Dubai</b> provides 24/7 technical support to ensure your website runs smoothly without interruptions.
</p>
                            </div>
                            <div class="row  d-lg-flex d-none">
                                <div class="col-lg-4 text-center fdfs">
                                    <p class="text-center">95%</p>
                                    <span>Client Satisfaction</span>
                                </div>
                                <div class="col-lg-4 text-center fdfs">
                                    <p class="text-center">300+</p>
                                    <span> Lightning Fast Optimized Websites</span>
                                </div>
                                <div class="col-lg-4 text-center fdfs">
                                    <p class="text-center">40%</p>
                                    <span>Conversion Improvement </span>
                                </div>
                            </div>
                            <a href="" data-bs-toggle="modal" data-bs-target=".ctaModal" class="btn  mkcta mt-3">Contact Us</a>
                        </div>
  
                       
  
                    </div>
                </div>
                <div class="col-lg-5 order-1 p-2">
                    
                       <img src="{{asset('img/web-design.jpg')}}" class="img-fluid" alt="Website Design"></div>
                       {{-- <iframe src="https://lottie.host/embed/515f698b-8a4a-494f-8aa3-662307166d07/Y0y4qpXj6I.json" class="loito"></iframe> --}}
                
                
                </div>
        </div>
    </div>
  
  </header>
  
<main class="services-details-page style-5">
 
    <!-- ====== start careers-features ====== -->
    <section class="ser-details section-padding overflow-hidden bg-white">
        <div class="container-fluid px-2 px-lg-5">
            <div class="content">
                <div class="row gx-5">
                    <div class="col-lg-6 order-lg-1 order-2">
                        <div class="main-info ">
                            <h2 class="text-capitalize mb-3">Build Your Brand Identity with Our Web Design Company in Dubai</h2>
                            
                           
                            <p class="mb-20">
                               As a professional website design company in Dubai, Digital Arabia creates powerful websites tailored to your business goals. Our web design services combine stunning visuals, optimized performance, and user-focused design strategies.<br><br>
                            Our professional team of developers come up with advanced UX designs that are mobile responsive, fast loading, and SEO-friendly. We offer all businesses everything they would need, innovative and professional cool designs, for a very secure and high performing website.
<br><br>
                               As an experienced <b>website development company Dubai</b>, we deliver innovative and professional website designs that improve your brand credibility and online visibility.<br><br>
                               Whether you need a <b>custom website, corporate website or ecommerce website</b>, our <b>website development</b> experts provide tailored solutions that match your exact business needs.
                               <br><br>Our support team works <b>24/7</b> to ensure your website operates smoothly and performs at its best.


                            </p>

                             


                        </div>
                        <a href="" data-bs-toggle="modal" data-bs-target=".ctaModal" class="btn d-inline-block mkcta mt-3">Request a Free Consultation</a>
                    </div>
                    <div class="col-lg-6 d-lg-block d-none">
                        <img src="{{asset('img/sew.webp')}}" loading="lazy" class="" alt="web design company dubai">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="numbers bg-white  style-8 pt-40">
    
        <div class="numbers-btm px-lg-5 px-2 pb-5">
            <div class="container-fluid">
                <div class="numbers-content">
                    <div class="row justify-content-center">
                         <h2 class="text-capitalize mb-3 text-center">Our Achievements as a Website Design Company Dubai</h2>
                        <div class="col-lg-2 text-center col-sm-6 ">
                            <div class="number-card style-8 mt-4 mt-lg-0 wow fadeInUp animated" style="visibility: visible;">
                                
                                <div class="inf">
                                    <img src="{{asset('img/re1.webp')}}" loading="lazy" height="100px" class="m-3" alt=" web design company dubai">
                                    <p class="sspltowww text-dark"> <span class="counter">500</span>+ </p>
                                    <p> Websites Designed Successfully </p>
                                </div>
                            </div>
                        </div>
    
                        <div class="col-lg-2 text-center col-sm-6 ">
                            <div class="number-card style-8 mt-4 mt-lg-0 wow fadeInUp animated" style="visibility: visible;">
                                
                                <div class="inf">
                                    <img src="{{asset('img/re2.webp')}}" loading="lazy" height="100px" class="m-3" alt=" web design company dubai">
                                    <p class="sspltowww text-dark"> <span class="counter">11</span>+ </p>
                                    <p>  Years in Website Design </p>
                                </div>
                            </div>
                        </div>
    
                        <div class="col-lg-2 text-center col-sm-6 ">
                            <div class="number-card style-8 mt-4 mt-lg-0 wow fadeInUp animated" data-wow-delay="0.4s" style="visibility: visible; animation-delay: 0.4s;">
                                
                                <div class="inf">
                                    <img src="{{asset('img/re3.webp')}}" loading="lazy" height="100px" class="m-3" alt=" web design company dubai">
                                    <p class="sspltowww text-dark"> <span class="counter">400</span> + </p>
                                    <p> Clients Globally </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 text-center col-sm-6 ">
                            <div class="number-card style-8 mt-4 mt-lg-0 wow fadeInUp animated" data-wow-delay="0.6s" style="visibility: visible; animation-delay: 0.6s;">
                                
                                <div class="inf">
                                    <img src="{{asset('img/re4.webp')}}" loading="lazy" height="100px" class="m-3" alt=" web design company dubai">
                                    <p class="sspltowww text-dark"> <span class="counter">4</span>  </p>
                                    <p> Weeks Average Project Delivery Time
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 text-center col-sm-6 ">
                            <div class="number-card style-8 mt-4 mt-lg-0 wow fadeInUp animated" data-wow-delay="0.6s" style="visibility: visible; animation-delay: 0.6s;">
                                
                                <div class="inf">
                                    <img src="{{asset('img/re5.webp')}}" loading="lazy" height="100px" class="m-3" alt=" web design company dubai">
                                    <p class="sspltowww text-dark"> <span class="counter">200</span> + </p>
                                    <p> Custom Templates Crafted </p>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                    
                </div>
                
            </div>
        </div>
        
    </section>

   


    <section class="mt-4 kjylo pt-4">
        <div class="section-head text-center mb-4 style-5">
            <h2>What Makes Our Website Design Services Stand Out?</h2>
         </div>
        <div class="container pb-5">
            <div class="row">
                <div class="col-lg-12">
                    <p class="text-center mb-5">As a professional web design company in Dubai, we deliver websites that focus on performance, design, and business growth. Our website design and development services include:</p>
                </div>
                <div class="col-lg-6">
                    <div class="accordion mb-4" id="accordionExample">
                        <div class="accordion-item">
                        <h3 class="accordion-header" id="headingOne">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                               <img src="{{asset('img/e1.webp')}}" height="50px"> User responsive design
                            </button>
                        </h3>
                        <div id="collapseOne" class="accordion-collapse collapse " aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
With our user-responsive design, we make sure that your website is working properly on all devices. As a <b>web design company Dubai</b>, we ensure user experience remains uniform irrespective of the web browser they use: Chrome, Firefox, Safari or Edge while at the same time it becomes mobile-friendly, which is essential for modern <b>website design in Dubai</b>.
                            </div>
                        </div>
                        </div>
                        <div class="accordion-item">
                        <h3 class="accordion-header" id="headingTwo">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                               <img src="{{asset('img/e2.webp')}}" height="50px"> SEO friendly web page designs
                            </button>
                        </h3>
                        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
The skilled designers in our team effectively integrate SEO strategies into web page designs that help improve your website rankings and attract more natural traffic to your business. As a professional website design company in Dubai, we ensure that besides being eye-catching, your website is SEO friendly hence increasing its ranking and getting more clients.
                            </div>
                        </div>
                        </div>
                        <div class="accordion-item">
                        <h3 class="accordion-header" id="headingThree">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                               <img src="{{asset('img/e3.webp')}}" height="50px"> Fast loading websites
                            </button>
                        </h3>
                        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
We develop fast-loading websites that provide an engaging user experience for businesses looking for reliable website development services in Dubai. Through high-performance websites and efficient programming, we ensure that visitors don’t need to wait, keeping them engaged and decreasing bounce rates. Speed is crucial and we always make it a priority in all our projects.
                            </div>
                        </div>
                        </div>
    
                        <div class="accordion-item">
                        <h3 class="accordion-header" id="headingfor">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefor" aria-expanded="false" aria-controls="collapsefor">
                               <img src="{{asset('img/e4.webp')}}" height="50px"> SEO friendly web coding
    
                            </button>
                        </h3>
                        <div id="collapsefor" class="accordion-collapse collapse" aria-labelledby="headingfor" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
Our websites are constructed with on-page SEO and schema markup to guarantee easy discovery of your site by search engines. This enables improved visibility for your website resulting in better search engine ranking as well as increased qualified traffic to your business, making us a trusted web design company in Dubai.
                            </div>
                        </div>
                        </div>
    
                        
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="accordion mb-4" id="accordionExample">
                        <div class="accordion-item">
                            <h3 class="accordion-header" id="headingOnea">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOnea" aria-expanded="true" aria-controls="collapseOnea">
                                   <img src="{{asset('img/e5.webp')}}" height="50px"> Get Fast & SSL certified website
                                </button>
                            </h3>
                            <div id="collapseOnea" class="accordion-collapse collapse " aria-labelledby="headingOnea" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
By delivering websites that have been granted SSL certificates, we provide a fast, secure and trusted environment for your customers. This additional level of protection enhances confidence and engagement on your site since it assures customers their data is safe, which is a key part of our website development services.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header" id="headingTwoa">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwoa" aria-expanded="false" aria-controls="collapseTwoa">
                                   <img src="{{asset('img/e6.webp')}}" height="50px"> Cost-Effectiveness & Fast Delivery
                                </button>
                            </h3>
                            <div id="collapseTwoa" class="accordion-collapse collapse" aria-labelledby="headingTwoa" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
Without sacrificing quality, we provide affordable high-end website design and development services to meet your needs. As a reliable website design company Dubai, we deliver premium solutions at competitive prices thereby getting you the best return on investment. 
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header" id="headingThreea">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThreea" aria-expanded="false" aria-controls="collapseThreea">
                                   <img src="{{asset('img/e7.webp')}}" height="50px"> Robust Security Features
                                </button>
                            </h3>
                            <div id="collapseThreea" class="accordion-collapse collapse" aria-labelledby="headingThreea" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
We secure our websites with SSL certificates and regular security updates against threats or data leaks. Security remains a priority in our sites thus keeping your site secure, safeguarding against loss of information as well as maintaining clients’ trust in our website development company in Dubai.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h3 class="accordion-header" id="headingThreeaf">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThreeaf" aria-expanded="false" aria-controls="collapseThreeaf">
                                  <img src="{{asset('img/e8.webp')}}" height="50px">  Scalable and Future-Proof
                                </button>
                            </h3>
                            <div id="collapseThreeaf" class="accordion-collapse collapse" aria-labelledby="headingThreeaf" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
Our websites are built to grow with your business, providing flexibility for future updates, expansions, or redesigns without hassle. This approach ensures long-term performance for businesses by choosing our web design services.
                                </div>
                            </div>
                        </div>
    
                        
                        
    
                        
                    </div>
                </div>
                
                <div class="col-lg-12 text-center d-none d-lg-block">
                    <a href="https://web.whatsapp.com/send?phone=971509976535&text=Hi" target="blank" class="btn d-inline-block mkcta mt-3">Chat with Us Live</a>
                </div>
                 <div class="col-lg-12 text-center d-block d-lg-none">
                    <a href="whatsapp://send?phone=971509976535&text=Hi" class="btn d-inline-block mkcta mt-3">Chat with Us Live</a>
                </div>
            </div>
        </div>
    </section>
   

 <section class="clients bg-white mb-4 pb-4 pt-5 style-5">
        <div class="section-head text-center mb-2 style-5">
            <h2>Trusted by Leading Brands</h2>
         </div>
        <div class="content mb-4">
            <div class="clients-slider5">
                <div class="swiper-container">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <a href="#" class="img">
                                <img src="{{asset('img/logos/7.webp')}}" loading="lazy" alt="best website design company in dubai">
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a href="#" class="img">
                                <img src="{{asset('img/logos/8.webp')}}" loading="lazy" alt="best website design company in dubai">
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a href="#" class="img">
                                <img src="{{asset('img/logos/9.webp')}}" loading="lazy" alt="best website design company in dubai">
                            </a>
                        </div>
                        
                        <div class="swiper-slide">
                            <a href="#" class="img">
                                <img src="{{asset('img/logos/10.webp')}}" loading="lazy" alt="best website design company in dubai">
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a href="#" class="img">
                                <img src="{{asset('img/logos/blossomlogo.webp')}}" loading="lazy" alt="best website design company in dubai">
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a href="#" class="img">
                                <img src="{{asset('img/logos/company.webp')}}" loading="lazy" alt="best website design company in dubai">
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a href="#" class="img">
                                <img src="{{asset('img/logos/11.webp')}}" loading="lazy" alt="best website design company in dubai">
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a href="#" class="img">
                                <img src="{{asset('img/logos/12.webp')}}" loading="lazy" alt="best website design company in dubai">
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a href="#" class="img">
                                <img src="{{asset('img/logos/6.webp')}}" loading="lazy" alt="best website design company in dubai">
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a href="#" class="img">
                                <img src="{{asset('img/logos/5.webp')}}" loading="lazy" alt="best website design company in dubai">
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a href="#" class="img">
                                <img src="{{asset('img/logos/4.webp')}}" loading="lazy" alt="best website design company in dubai">
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a href="#" class="img">
                                <img src="{{asset('img/logos/3.webp')}}" loading="lazy" alt="best website design company in dubai">
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a href="#" class="img">
                                <img src="{{asset('img/logos/2.webp')}}" loading="lazy" alt="best website design company in dubai">
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a href="#" class="img">
                                <img src="{{asset('img/logos/1.webp')}}" loading="lazy" alt="best website design company in dubai">
                            </a>
                        </div>
                    </div>
                </div>
            </div>
    
            
        </div>
        
        
    </section>


   
</main>

       <!--Contents-->
   <main class="services-page style-5">

    <!-- ====== start features ====== -->
    <section class="features nmjk section-padding pt-50 style-5">
        <div class="container-fluid px-2 px-lg-5">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="section-head text-center mb-60 style-5">
                        <h2 class="mb-20 ">Our Website Designing & Development Services</span> </h2>
                        
                    </div>
                </div>
            </div>
            <div class="content">
                <div class="row">
                    <div class="col-lg-4">
                        <a href="{{url('website-redesign-company-in-dubai')}}" class="features-card  mb-30 style-5">
                            <div class="mb-3">
                                <img src="{{asset('img/icon/1.webp')}}" height="100px" alt="best website design company in dubai">
                            </div>
                            <div class="info">
                                <h3 class="card-title">
                                    Website Redesign
                                </h3>
                                <p class="text">
                                    Redesign your old website by creating a contemporary, intuitive experience that will resonate with the audience you are trying to reach. As a professional website design company in Dubai, we aim at improving functionality, aesthetics, and user experience of your site so that it becomes not only appealing but also able to keep visitors engaged, ultimately increasing conversions.
                                </p>
                                <span class="mklj">Read more</span>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-4">
                        <a href="#" class="features-card  mb-30 style-5">
                            <div class="mb-3">
                                <img src="{{asset('img/icon/2.webp')}}" height="100px" alt="Redesign">
                            </div>
                            <div class="info">
                                <h3 class="card-title">
                                    Domain Registration & Hosting
                                </h3>
                                <p class="text">
                                    In order to guarantee reliable domain registration and hosting services for our customers, we provide solutions for securing a well-established online platform. Our website development company in Dubai offers fast and scalable hosting plans ensuring virtually no downtime, improving website speed and accessibility.
                                </p>
                                <span class="mklj">Read more</span>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-4">
                        <a href="{{ url('wordpress-development-company-dubai')}}" class="features-card  mb-30 style-5">
                            <div class="mb-3">
                                <img src="{{asset('img/icon/3.webp')}}" height="100px" alt="best website design company in dubai">
                            </div>
                            <div class="info">
                                <h3 class="card-title">
                                    WordPress Development
                                </h3>
                                <p class="text">
                                    Build a robust and customizable website using the WordPress framework. As part of our website development services, we create manager-friendly websites that allow easy updates, plugin integrations, and theme changes while maintaining high-quality performance.
                                </p>
                                <span class="mklj">Read more</span>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-4">
                        <a href="{{ url('ecommerce-website-development-dubai')}}" class="features-card  mb-30 style-5">
                            <div class="mb-3">
                                <img src="{{asset('img/icon/4.webp')}}" height="100px" alt="best website design company in dubai">
                            </div>
                            <div class="info">
                                <h3 class="card-title">
                                    E-commerce Website Development
                                </h3>
                                <p class="text">
                                    Develop an attractive e-commerce website that delivers excellent performance and drives online sales. Our website design Dubai experts create secure and user-friendly online stores with integrated payment gateways, optimized product pages, and smooth checkout processes.
                                </p>
                                <span class="mklj">Read more</span>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-4">
                        <a href="shopify-web-design-company-in-dubai" class="features-card  mb-30 mb-lg-0 style-5">
                            <div class="mb-3">
                                <img src="{{asset('img/icon/5.webp')}}" height="100px" alt="best website design company in dubai">
                            </div>
                            <div class="info">
                                <h3 class="card-title">
                                    Shopify Web Design
                                </h3>
                                <p class="text">
                                    Create a unique Shopify store with engaging designs that improve user experience and increase sales. Our web design Dubai team builds visually appealing and easy-to-navigate Shopify stores that help convert visitors into customers.
                                </p>
                                <span class="mklj">Read more</span>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-4">
                        <a href="{{ url('custom-web-development-company-dubai')}}" class="features-card  mb-30 mb-lg-0 style-5">
                            <div class="mb-3">
                                <img src="{{asset('img/icon/6.webp')}}" height="100px" alt="best website design company in dubai">
                            </div>
                            <div class="info">
                                <h3 class="card-title">
                                    Custom Web Development
                                </h3>
                                <p class="text">
                                    You can have bespoke features on your website that cater to your specific business requirements. Our website development company Dubai provides advanced integrations, tailored interfaces, and complex web applications ensuring complete alignment with your brand goals.
                                </p>
                                <span class="mklj">Read more</span>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-4">
                        <a href="{{ url('web-maintenance-company-dubai')}}" class="features-card  mb-30 mb-lg-0 style-5">
                            <div class="mb-3">
                                <img src="{{asset('img/icon/7.webp')}}" height="100px" alt="best website design company in dubai">
                            </div>
                            <div class="info">
                                <h3 class="card-title">
                                    Website Maintenance
                                </h3>
                                <p class="text">
                                    With our continued maintenance services, your website will always run smoothly and efficiently. As a trusted website design company Dubai, we ensure your site remains operational, secure, and optimized through regular updates, backups, performance optimization, and security checks.
                                </p>
                                <span class="mklj">Read more</span>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-4">
                        <a href="php-web-development-company-in-dubai" class="features-card mb-30  style-5">
                            <div class="mb-3">
                                <img src="{{asset('img/icon/8.webp')}}" height="100px" alt="best website design company in dubai">
                            </div>
                            <div class="info">
                                <h3 class="card-title">
                                    PHP Development
                                </h3>
                                <p class="text">
                                    We create dynamic and powerful websites using PHP with flexible backend functionality. Our website development company in Dubai ensures secure database integration, enhanced performance, and reliable development for complex web applications.
                                </p>
                                <span class="mklj">Read more</span>
                            </div>
                        </a>
                    </div>

                    <div class="col-lg-4">
                        <a href="#" class="features-card mb-30  style-5">
                            <div class="mb-3">
                                <img src="{{asset('img/icon/9.webp')}}" height="100px" alt="best website design company in dubai">
                            </div>
                            <div class="info">
                                <h3 class="card-title">
                                    Website Development
                                </h3>
                                <p class="text">
                                    Our customized website development services help businesses build scalable and high-performance websites tailored to their requirements. We focus on user-friendly design, functionality, and optimized performance across all devices.
                                </p>
                                <span class="mklj">Read more</span>
                            </div>
                        </a>
                    </div>

                    <div class="col-lg-4">
                        <a href="mobile-app-development-in-dubai" class="features-card mb-30  style-5">
                            <div class="mb-3">
                                <img src="{{asset('img/icon/10.webp')}}" height="100px" alt="best website design company in dubai">
                            </div>
                            <div class="info">
                                <h3 class="card-title">
                                    Mobile Application Development
                                </h3>
                                <p class="text">
                                    Our customized app development services allow you to extend your enterprise into mobile platforms and expand your business reach. As part of our web design services, we develop high-performing mobile applications that enhance accessibility across different mobile devices and operating systems.
                                </p>
                                <span class="mklj">Read more</span>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-4">
                        <a href="#" class="features-card mb-30  style-5">
                            <div class="mb-3">
                                <img src="{{asset('img/icon/11.webp')}}" height="100px" alt="best website design company in dubai">
                            </div>
                            <div class="info">
                                <h3 class="card-title">
                                    Content Management System (CMS)
                                </h3>
                                <p class="text">
                                    By means of our intuitive CMS-based designs, we provide effortless management of your website. Our website design company in Dubai builds user-friendly CMS websites that enable easy updates and maintenance even for users without technical knowledge. For long-term sustainability, our CMS solutions are scalable and customizable.
                                </p>
                                <span class="mklj">Read more</span>
                            </div>
                        </a>
                    </div>
                   
                   <div class="col-lg-12 text-center">
                       <a href="contacts" target="blank" class="btn d-inline-block mkcta mt-3"> Start Your Project Now</a>
                   </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ====== end features ====== -->



    

</main>
<!--End-Contents-->

{{-- new --}}



<section class="mt-4 pt-4 pb-4  mb-4">
    <div class="section-head text-center mb-4 style-5">
        <h2 class="mb-4 mt-4">How We Work?</span> </h2>
        
    </div>
    <ul class="aprocess">
        <li class="aprocess__item">
          <span class="aprocess__number">1</span>
          <span class="aprocess__title">Client Consultation</span>
          <span class="aprocess__subtitle">Understanding your needs and goals for creating a website strategy that is tailored to what your business wants is where we start. This will guarantee you the desired outcome which matches your expectations while at the same time ensuring that there is a strong online presence for your business.</span>
        </li>
      
        <li class="aprocess__item spol">
          <span class="aprocess__number">2</span>
          <span class="aprocess__title">Planning & Wireframing</span>
          <span class="aprocess__subtitle">The blueprint of the site is created with optimal structure and functionality in mind. Wireframes help visualize how it will look; this way we ensure users have an easy time accessing different parts of our platforms in an organized manner hence serving as the basis for well-laid out and easy to use web designs.</span>
        </li>
      
        <li class="aprocess__item">
          <span class="aprocess__number">3</span>
          <span class="aprocess__title">UX and UI Design</span>
          <span class="aprocess__subtitle">The UX and UI design process makes sure that we create wonderfully captivating and usable interfaces for end users. In addition, it provides an engaging experience to the user so he/she stays on your page hence results into higher interaction, satisfaction resulting in increased conversions.</span>
        </li>
      
        
       
      </ul>

      <ul class="aprocess">
        <li class="aprocess__item spol">
            <span class="aprocess__number">4</span>
            <span class="aprocess__title">Architecture</span>
            <span class="aprocess__subtitle">We take care of the back-end part of your website’s programming so that it can be expanded easily with good performance. This enables one to remain strong despite any changes made due to growth or other demands requiring new features.</span>
        </li>

        <li class="aprocess__item">
            <span class="aprocess__number">5</span>
            <span class="aprocess__title">Front-End Development</span>
            <span class="aprocess__subtitle">We animate their websites through interactive inboxes that are responsive across various devices such as mobiles and tablets. Besides this, front-end development prioritizes user involvement thereby lending visual appeal coupled with smooth running on laptops, phablets or even smartphones.</span>
        </li>

        <li class="aprocess__item spol">
            <span class="aprocess__number">6</span>
            <span class="aprocess__title">Back-End Development</span>
            <span class="aprocess__subtitle">In our back-end development logic codes used by our website remain fully functional within themselves leading too automated content generation into databases together with hosting responses while integrating stored data; more so predicts performance without interfering with website aesthetics aspects;;; ascertain best fitting templates for each site among other network operations.</span>
        </li>

       
      </ul>
      <ul class="aprocess">
        <li class="aprocess__item">
            <span class="aprocess__number">7</span>
            <span class="aprocess__title">Integration</span>
            <span class="aprocess__subtitle">Our website seamlessly integrates with third-party services, including payment gateways and APIs, which improves its overall performance and capabilities. This makes your website more dynamic and functionally exciting both for you and your visitors.</span>
        </li>

        <li class="aprocess__item spol">
            <span class="aprocess__number">8</span>
            <span class="aprocess__title">Testing and Quality Assurance</span>
            <span class="aprocess__subtitle">To guarantee that everything runs smoothly on your website, we perform thorough testing in terms of functionality, compatibility as well as security among others. This allows us to provide people with websites that are reliable enough not have any bugs therein thus ensuring everyone gets the best experience possible.</span>
        </li>

        <li class="aprocess__item">
            <span class="aprocess__number">9</span>
            <span class="aprocess__title">Launch (Final Review and Approval, Deployment)</span>
            <span class="aprocess__subtitle">We also do a last round up before launching at which all aspects of the site are checked so as to ensure they are ready for deployment. After getting approval from you, we proceed to publish it making it live and accessible to visitors who want to use it immediately. Finally, Deliver & publishing</span>
        </li>
      </ul>
</section>


<!-- ====== start portfolio ====== -->
    <section class="portfolio px-4 py-3 style-1">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="section-head mb-lg-5 mb-2">
                        <!--<h6 class="color-yellow text-uppercase mb-3 wow fadeInUp">Portfolio</h6>-->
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
                                        <img src="{{asset('img/p23.webp')}}" loading="lazy" alt="web design company dubai">
                                    </div>
                                    <div class="info">
                                        <p class="spock text-start">
                                            <a href="https://infinitecreations.ae/" target="blank"> Infinite Creations </a>
                                        </p>
                                        <small class="d-block text-uppercase">Branding Agency</small>
                                        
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
                                        <img src="{{asset('img/p20.webp')}}" loading="lazy" alt="web design company dubai">
                                    </div>
                                    <div class="info">
                                        <p class="spock text-start">
                                            <a href="https://hlootahlaw.com/" target="blank"> Hussain Lootah & Associates </a>
                                        </p>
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
                                        <img src="{{asset('img/p16.webp')}}" loading="lazy" alt="web design company dubai">
                                    </div>
                                    <div class="info">
                                        <p class="spock text-start">
                                            <a href="https://lredubai.com/" target="blank"> Laiba Real Estate </a>
                                        </p>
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
                                        <img src="{{asset('img/p21.webp')}}" loading="lazy" alt="web design company dubai">
                                    </div>
                                    <div class="info">
                                        <p class="spock text-start">
                                            <a href="https://www.dojoin.com/" target="blank"> DoJoin </a>
                                        </p>
                                        <small class="d-block text-uppercase">Adventures</small>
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
                                        <img src="{{asset('img/p14.webp')}}" loading="lazy" alt="web design company dubai">
                                    </div>
                                    <div class="info">
                                        <p class="spock text-start">
                                            <a href="https://bluemeduae.com/" target="blank"> Blue Med Home Health Care Center </a>
                                        </p>
                                        <small class="d-block text-uppercase">Health Care Center</small>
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
                                        <img src="{{asset('img/p4.webp')}}" loading="lazy" alt="web design company dubai">
                                    </div>
                                    <div class="info">
                                        <p class="spock text-start">
                                            <a href="https://adchem-me.com/" target="blank"> ADCHEM </a>
                                        </p>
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
                                        <img src="{{asset('img/p13.webp')}}" loading="lazy" alt="web design company dubai">
                                    </div>
                                    <div class="info">
                                        <p class="spock text-start">
                                            <a href="https://sobha-dubaiprojects.com/" target="blank"> Sobha Realty </a>
                                        </p>
                                        <small class="d-block text-uppercase">Real Estate</small>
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
                    <div class="col-lg-12 text-center mt-3 px-3"><a href="{{url('our-portfolio')}}" class="btn mkcta">View our portfolio</a></div>

                    <!-- ====== slider navigation ====== -->
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                </div>
                
            </div>
        </div>

    </section>
    <!-- ====== end portfolio ====== -->

<div class="container-fluid bgwa">
    <div class="container-fluid">
      <div class="row mt-2 mb-2">
      <div class="col-lg-12 mt-2">
        <h2 class="text-capitalize text-center ">Technologies we use for website design & website development</h2>
      
        
        <div class="row d-flex justify-content-center">
            <!--<div class="col-lg-12 mt-4">-->
            <!--    <div class="row justify-content-center">-->
            <!--        <div class="col-lg-2 col-6  lbor imgla"><img src="{{asset('img/wa1.webp')}}" alt=""></div>-->
            <!--        <div class="col-lg-2 col-6  lbor imgla"><img src="{{asset('img/wa2.webp')}}" alt=""></div>-->
            <!--        <div class="col-lg-2 col-6  lbor imgla"><img src="{{asset('img/wa3.webp')}}" alt=""></div>-->
            <!--        <div class="col-lg-2 col-6  lbor imgla"><img src="{{asset('img/wa4.webp')}}" alt=""></div>-->
            <!--        <div class="col-lg-2 col-6  lbor imgla"><img src="{{asset('img/wa5.webp')}}" alt=""></div>-->

            <!--        <div class="col-lg-2 col-6  lbor imgla"><img src="{{asset('img/wa6.webp')}}" alt=""></div>-->
            <!--        <div class="col-lg-2 col-6  lbor imgla"><img src="{{asset('img/wa7.webp')}}" alt=""></div>-->
            <!--        {{-- <div class="col-lg-2 col-6  lbor imgla"><img src="{{asset('img/wa8.webp')}}" alt=""></div> --}}-->
            <!--        <div class="col-lg-2 col-6  lbor imgla"><img src="{{asset('img/wa9.webp')}}" alt=""></div>-->
            <!--        <div class="col-lg-2 col-6  lbor imgla"><img src="{{asset('img/wa10.webp')}}" alt=""></div>-->

            <!--        {{-- <div class="col-lg-2 col-6  lbor imgla"><img src="{{asset('img/wa11.webp')}}" alt=""></div> --}}-->
            <!--        <div class="col-lg-2 col-6  lbor imgla"><img src="{{asset('img/wa12.webp')}}" alt=""></div>-->
            <!--        <div class="col-lg-2 col-6  lbor imgla"><img src="{{asset('img/wa13.webp')}}" alt=""></div>-->
            <!--        <div class="col-lg-2 col-6  lbor imgla"><img src="{{asset('img/wa14.webp')}}" alt=""></div>-->
            <!--        <div class="col-lg-2 col-6  lbor imgla"><img src="{{asset('img/wa15.webp')}}" alt=""></div>-->

            <!--        <div class="col-lg-2 col-6  lbor imgla"><img src="{{asset('img/wa16.webp')}}" alt=""></div>-->
            <!--        <div class="col-lg-2 col-6  lbor imgla"><img src="{{asset('img/wa17.webp')}}" alt=""></div>-->
            <!--        <div class="col-lg-2 col-6  lbor imgla"><img src="{{asset('img/wa18.webp')}}" alt=""></div>-->
            <!--        <div class="col-lg-2 col-6  lbor imgla"><img src="{{asset('img/wa19.webp')}}" alt=""></div>-->
            <!--        <div class="col-lg-2 col-6  lbor imgla"><img src="{{asset('img/wa20.webp')}}" alt=""></div>-->
            <!--    </div>  -->
            <!--</div>-->
           <div class="col-lg-6 my-3 px-4">
            <div class="row xsh">
              <div class="col-lg-12 px-2 text-center">
                <p class=" text-center sfgh mb-5">Front-End</p>
                    <div class="row justify-content-center">
                        <div class="col-lg-4 col-6 mb-5 imgla"><img src="{{asset('img/wa1.webp')}}" alt="web design company dubai"></div>
                        <div class="col-lg-4 col-6 mb-5 imgla"><img src="{{asset('img/wa2.webp')}}" alt="web design company dubai"></div>
                        <div class="col-lg-4 col-6 mb-5 imgla"><img src="{{asset('img/wa3.webp')}}" alt="web design company dubai"></div>
                        <div class="col-lg-4 col-6 mb-5 imgla"><img src="{{asset('img/wa4.webp')}}" alt="web design company dubai"></div>
                        <div class="col-lg-4 col-6 mb-5 imgla"><img src="{{asset('img/wa5.webp')}}" alt="web design company dubai"></div>
                    </div>  
              </div>  
            </div>    
          </div>

          <div class="col-lg-6 my-3 px-4 ">
            <div class="row xsh">
              <div class="col-lg-12 px-2 text-center">
                <p class="text-center sfgh mb-5">Back-End</p>
                <div class="row justify-content-center">
                    <div class="col-lg-4 col-6 mb-5 imglaw"><img src="{{asset('img/wa6.webp')}}" alt="web design company dubai"></div>
                    <div class="col-lg-4 col-6 mb-5 imglaw"><img src="{{asset('img/wa7.webp')}}" alt="web design company dubai"></div>
                    <div class="col-lg-4 col-6 mb-5 imglaw"><img src="{{asset('img/wa8.webp')}}" alt="web design company dubai"></div>
                    <div class="col-lg-4 col-6 mb-5 imglaw"><img src="{{asset('img/wa9.webp')}}" alt="web design company dubai"></div>
                    <div class="col-lg-4 col-6 mb-5 imglaw"><img src="{{asset('img/wa10.webp')}}" alt="web design company dubai"></div>
                    <div class="col-lg-4 col-6 mb-5 imglawh"><img src="{{asset('img/wa11.webp')}}" alt="web design company dubai"></div>
                </div> 
              </div>  
            </div>    
          </div>

          <div class="col-lg-4 my-3 px-4 ">
            <div class="row xsh h-auto">
              <div class="col-lg-12 px-2 text-center">
                <p class="text-center sfgh mb-5">CMS</p>
                <div class="row justify-content-center">
                    <div class="col-lg-4 col-6 mb-5 imgla"><img src="{{asset('img/wa12.webp')}}" alt="web design company dubai"></div>
                    <div class="col-lg-4 col-6 mb-5 imgla"><img src="{{asset('img/wa13.webp')}}" alt="web design company dubai"></div>
                    <div class="col-lg-4 col-6 mb-5 imgla"><img src="{{asset('img/wa14.webp')}}" alt="web design company dubai"></div>
                </div> 
              </div>  
            </div>    
          </div>

          <div class="col-lg-4 my-3 px-4 ">
            <div class="row xsh h-auto">
              <div class="col-lg-12 px-2 text-center">
                <p class="text-center sfgh mb-5">E-Commerce</p>
                <div class="row justify-content-center">
                    <div class="col-lg-4 col-6 mb-5 imgla"><img src="{{asset('img/wa15.webp')}}" alt="web design company dubai"></div>
                    <div class="col-lg-4 col-6 mb-5 imgla"><img src="{{asset('img/wa16.webp')}}" alt="web design company dubai"></div>
                    <div class="col-lg-4 col-6 mb-5 imgla"><img src="{{asset('img/wa17.webp')}}" alt="web design company dubai"></div>
                </div> 
              </div>  
            </div>    
          </div>

          <div class="col-lg-4 my-3 px-4 ">
            <div class="row xsh h-auto">
              <div class="col-lg-12 px-2 text-center">
                <p class="text-center sfgh mb-5">Databases</p>
                <div class="row justify-content-center">
                    <div class="col-lg-4 col-6 mb-5 imgla"><img src="{{asset('img/wa18.webp')}}" alt="web design company dubai"></div>
                    <div class="col-lg-4 col-6 mb-5 imgla"><img src="{{asset('img/wa19.webp')}}" alt="web design company dubai"></div>
                    <div class="col-lg-4 col-6 mb-5 imgla"><img src="{{asset('img/wa20.webp')}}" alt="web design company dubai"></div>
                </div> 
              </div>  
            </div>    
          </div> 

         

          


        </div>
      </div>
      </div>
    </div>
  </div>

  <section>
    <div class="container">
        <div class="row">
            <div class="col-lg-12 mb-3">
                <h2 class="text-capitalize text-center ">Benefits of Having a Website for Your Business</h2>
            </div>
            <div class="col-lg-6 order-lg-1 order-2">
                <div class="accordion mb-4" id="accordionExample">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingwon">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsewon" aria-expanded="true" aria-controls="collapsewon">
                                Improve Your Sales and Income
                            </button>
                        </h2>
                        <div id="collapsewon" class="accordion-collapse" aria-labelledby="headingwon" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                A well-designed website can help attract new customers and increase your profits.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingTwoaw">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwoaw" aria-expanded="false" aria-controls="collapseTwoaw">
                                Beat Your Competitors
                            </button>
                        </h2>
                        <div id="collapseTwoaw" class="accordion-collapse collapse" aria-labelledby="headingTwoa" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                A great website will position you ahead of others in your line of work.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingThreeaw">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThreeaw" aria-expanded="false" aria-controls="collapseThreeaw">
                                International Reach
                            </button>
                        </h2>
                        <div id="collapseThreeaw" class="accordion-collapse collapse" aria-labelledby="headingThreea" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                Take your business overseas and grab a share of the world’s markets.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingThreeaww">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThreeaww" aria-expanded="false" aria-controls="collapseThreeaww">
                                Marketing and Promotion
                            </button>
                        </h2>
                        <div id="collapseThreeaww" class="accordion-collapse collapse" aria-labelledby="headingThreea" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                Your website is an effective means through which you can market your company, bringing in more clients.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingThreeae">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThreeae" aria-expanded="false" aria-controls="collapseThreeae">
                                Brand Recognition & Attention
                            </button>
                        </h2>
                        <div id="collapseThreeae" class="accordion-collapse collapse" aria-labelledby="headingThreea" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                Make a striking presentation that lasts for long with a superbly designed website.
                            </div>
                        </div>
                    </div>
        
                    
                    
        
                    
                </div>
            </div>
            <div class="col-lg-6 order-1">
                <div class="d-flex">
                    <iframe src="https://lottie.host/embed/8207c786-6caa-40e2-becf-bdba818fbf50/c1zh5BdNpY.json" class="loito"></iframe>
                </div>
            </div>
        </div>
    </div>
    
  </section>

  
{{-- end new --}}
    <main class="services-details-page bg-white style-5">
        <section class="pt-5">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6">
                        <img src="{{asset('img/wsr.webp')}}" class="img-fluid" alt="web design company dubai">
                    </div>
                    <div class="col-lg-6">
                        <h3 class="text-capitalize text-dark">Our Wide Range of Web Design Services</h3>
        
                        <p>All websites created by Digital Arabia, best website design company Dubai are mobile responsive and optimized for user experience.</p>
                        <div class="row">
                            <div class="col-lg-6">
                                <ul class="list-unstyled fots">
                                    <li><i class="fas fa-check-circle"></i> Business Websites</li>
                                    <li><i class="fas fa-check-circle"></i> Ecommerce Websites</li>
                                    <li><i class="fas fa-check-circle"></i> Blogs</li>
                                    <li><i class="fas fa-check-circle"></i> Portfolio Websites</li>
                                    <li><i class="fas fa-check-circle"></i> Landing Pages</li>
                                </ul>
                            </div>
                            <div class="col-lg-6">
                                <ul class="list-unstyled fots">
                                    <li><i class="fas fa-check-circle"></i> Corporate Websites</li>
                                    <li><i class="fas fa-check-circle"></i> News & Magazine Websites</li>
                                    <li><i class="fas fa-check-circle"></i> Social Media Websites</li>
                                    <li><i class="fas fa-check-circle"></i> Directory Websites</li>
                                    <li><i class="fas fa-check-circle"></i> Personal Websites</li>
                                </ul>
                            </div>
                            
                        </div>
                        <div class="col-lg-12 mt-4 text-start">
                            <a href="contacts" class="btn mkctaa" target="_blank" rel="nofollow">Contact Us</a>
                        </div>
                        
                    </div>
                </div>
            </div>
          </section>
        <!-- ====== start careers-features ====== -->
        <section class="ser-details section-padding overflow-hidden">
            <div class="container">
                <div class="content">
                    <div class="row gx-5">
                        <div class="col-lg-12">
                            <div class="main-info ">

                                

                                <div class="bg-white p-4 text-center mb-3 mt-4"> 
                                    <h2 class="text-capitalize text-center mb-30">A Leading Web Design Company in Dubai</h2>
                                    <p class="mb-20">
                                        Digital Arabia is recognized as a creative and innovative web design company in Dubai. Our expert designers and developers create customized, responsive, and user-friendly websites tailored to your business needs.
                                        As a trusted website development company in Dubai, we focus on building websites that improve brand visibility, enhance user experience, and drive business growth.
                                        With our extensive website design services, businesses can build a powerful digital presence and grow online successfully.
                                        @include('layouts.contatus')
                                    </p>    
                                </div>
                                <div class="row style-5">
                                    <div class="container">
                                    <h3 class="text-capitalize text-center mb-20">Frequently Asked Question   </h3>
                                    <div class="accordion mb-4" id="accordionExample">
                                        <div class="accordion-item">
                                        <h4 class="accordion-header" id="headingOne">
                                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                                How long does it take to build a website?

                                            </button>
                                        </h4>
                                        <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                            <div class="accordion-body">
                                                The time it takes to construct a website is influenced by its intricacy and components. Generally, a regular webpage requires 4-6 weeks from the time of its conception up to the moment when it is completed, but some complicated sites may take even longer than that, about 8-12 weeks depending on special needs.
                                            </div>
                                        </div>
                                        </div>
                                        <div class="accordion-item">
                                        <h4 class="accordion-header" id="headingTwo">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                                What strategies do you use for optimizing website speed and performance?
                                            </button>
                                        </h4>
                                        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                            <div class="accordion-body">
                                                We fasten up website speed by making use of effective coding, image compression, browser caching and minimizing HTTP requests. Moreover we apply Content Delivery Networks (CDNs), allow gzip compression as well as guarantee that our site is mobile friendly so as to improve performance.

                                            </div>
                                        </div>
                                        </div>
                                        <div class="accordion-item">
                                        <h4 class="accordion-header" id="headingThree">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                                How much does a website cost in Dubai?
                                            </button>
                                        </h4>
                                        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                            <div class="accordion-body">
                                                In Dubai, the cost of a website differs based on its level of design sophistication, functionalities and features. A simple website can start at AED 5,000 whereas more sophisticated ones with personalized options can go for anywhere between AED10,000 to AED 50,000 or even more.
                                            </div>
                                        </div>
                                        </div>

                                        <div class="accordion-item">
                                        <h4 class="accordion-header" id="headingfor">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefor" aria-expanded="false" aria-controls="collapsefor">
                                                What is the average cost of a 5 page website?
                                            </button>
                                        </h4>
                                        <div id="collapsefor" class="accordion-collapse collapse" aria-labelledby="headingfor" data-bs-parent="#accordionExample">
                                            <div class="accordion-body">
                                                In Dubai, a simple 5-page website will normally cost from AED 5,000 to AED 10,000. This usually includes basic design, development, and some simple extra functions like contact forms, image galleries and responsive designs.
                                            </div>
                                        </div>
                                        </div>

                                        <div class="accordion-item">
                                            <h4 class="accordion-header" id="headingfive">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefive" aria-expanded="false" aria-controls="collapsefive">
                                                    How much should I pay for a domain name?

                                                </button>
                                            </h4>
                                            <div id="collapsefive" class="accordion-collapse collapse" aria-labelledby="headingfive" data-bs-parent="#accordionExample">
                                                <div class="accordion-body">
                                                    Domain names are typically priced anywhere from AED 30 to AED 200 per year depending on the domain extension (.com, .ae etc.) and registrar of choice. Premium domain names or custom extensions can be significantly more expensive.

                                            </div>
                                            </div>
                                        </div>


                                        <div class="accordion-item">
                                            <h4 class="accordion-header" id="headingfiveq">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefiveq" aria-expanded="false" aria-controls="collapsefiveq">
                                                    Can you help with domain registration and hosting

                                                </button>
                                            </h4>
                                            <div id="collapsefiveq" class="accordion-collapse collapse" aria-labelledby="headingfive" data-bs-parent="#accordionExample">
                                                <div class="accordion-body">
                                                    Yes, we include domain registration and hosting services in our web site packages. Our reliable hosting solutions have 99.9% uptime, fast loading rates, as well as secure servers aimed at ensuring optimal functioning of your website.


                                            </div>
                                            </div>
                                        </div>

                                        <div class="accordion-item">
                                            <h4 class="accordion-header" id="headingfiveqw">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefiveqw" aria-expanded="false" aria-controls="collapsefiveqw">
                                                    What types of websites do you design?
                                                </button>
                                            </h4>
                                            <div id="collapsefiveqw" class="accordion-collapse collapse" aria-labelledby="headingfive" data-bs-parent="#accordionExample">
                                                <div class="accordion-body">
                                                    We make all sorts of websites, such as business sites, e-commerce platforms, portfolios, blogs and personalized web applications. Our designs are made to fit into your industry and particular business requirements.
                                            </div>
                                            </div>
                                        </div>

                                        <div class="accordion-item">
                                            <h4 class="accordion-header" id="headingfiveqwe">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefiveqwe" aria-expanded="false" aria-controls="collapsefiveqwe">
                                                    What is included in your website design services?
                                                </button>
                                            </h4>
                                            <div id="collapsefiveqwe" class="accordion-collapse collapse" aria-labelledby="headingfive" data-bs-parent="#accordionExample">
                                                <div class="accordion-body">
                                                    Divisions of our website design service include client consultation, planning and wireframing, UX/UI designing, front-end and back-end development, integration, testing and quality assurance. Moreover, we also offer post-launch support including maintenance.
                                            </div>
                                            </div>
                                        </div>

                                        <div class="accordion-item">
                                            <h4 class="accordion-header" id="headingfiveqwew">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefiveqwew" aria-expanded="false" aria-controls="collapsefiveqwew">
                                                    Can you help me write content for my website?
                                                </button>
                                            </h4>
                                            <div id="collapsefiveqwew" class="accordion-collapse collapse" aria-labelledby="headingfive" data-bs-parent="#accordionExample">
                                                <div class="accordion-body">
                                                    In order for websites to be resourceful, captivating and SEO compliant; writing content services are provided by us. Our team can create unique content that aligns with your brand's tone while delivering emotions to reach out to the right audience.
                                            </div>
                                            </div>
                                        </div>

                                        <div class="accordion-item">
                                            <h4 class="accordion-header" id="headingfiveqwewq">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefiveqwewq" aria-expanded="false" aria-controls="collapsefiveqwewq">
                                                    Can I make my own website for free?
                                                </button>
                                            </h4>
                                            <div id="collapsefiveqwewq" class="accordion-collapse collapse" aria-labelledby="headingfive" data-bs-parent="#accordionExample">
                                                <div class="accordion-body">
                                                    Used daily websites are such as WordPress or Wix whereby users design their sites without incurring any costs. Nevertheless, they usually come with constraints hence requiring subscription for greater qualities, customization options and elimination of ads.
                                            </div>
                                            </div>
                                        </div>

                                        <div class="accordion-item">
                                            <h4 class="accordion-header" id="headingfiveqwewqq">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefiveqwewqq" aria-expanded="false" aria-controls="collapsefiveqwewqq">
                                                    Do you provide SEO services as part of the website design?
                                                </button>
                                            </h4>
                                            <div id="collapsefiveqwewqq" class="accordion-collapse collapse" aria-labelledby="headingfive" data-bs-parent="#accordionExample">
                                                <div class="accordion-body">
                                                    Yes, basic SEO services such as on-page optimization are included in our web development packages. This includes optimizing meta tags, headings, site structure so that your website can rank higher in search engines. We also offer advanced SEO services on request.
                                            </div>
                                            </div>
                                        </div>

                                        <div class="accordion-item">
                                            <h4 class="accordion-header" id="headingfiveqwewqw">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefiveqwewqw" aria-expanded="false" aria-controls="collapsefiveqwewqw">
                                                    Will you provide training on how to use the website?
                                                </button>
                                            </h4>
                                            <div id="collapsefiveqwewqw" class="accordion-collapse collapse" aria-labelledby="headingfive" data-bs-parent="#accordionExample">
                                                <div class="accordion-body">
                                                    Definitely! Once we launch your website, we hold training sessions to help you learn how to manage and update it. We make sure that you are comfortable with the content management system (CMS) and other important aspects of your own site.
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


        <section class="kjylo pt-4 pb-4">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <h3 class="text-capitalize text-dark text-center ">Based On Our customer's Ratings</h3>
                    </div>
                    <div class="col-lg-4 p-lg-5 p-2">
                        <div class="bg-white p-4 text-center">
                            <img src="{{asset('img/google.webp')}}" height="60px" alt="web design company dubai">
                            <div class="citp mt-3"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i> 5.0/5</div>
                            
                        </div>
                    </div>

                    <div class="col-lg-4 p-lg-5 p-2">
                        <div class="bg-white p-4 text-center">
                            <img src="{{asset('img/dr.webp')}}"  height="60px" alt="web design company dubai">
                            <div class="citp mt-3"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i> 4.9/5</div>
                            
                        </div>
                    </div>

                    <div class="col-lg-4 p-lg-5 p-2">
                        <div class="bg-white p-4 text-center">
                            <img src="{{asset('img/clu.webp')}}"  height="60px" alt="web design company dubai">
                            <div class="citp mt-3"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>  4.9/5</div>
                            
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection