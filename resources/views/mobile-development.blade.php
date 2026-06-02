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
        "name": "Best Website Design Company in Dubai",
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
    "name": "How much does it cost to develop a mobile app in Dubai?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "The price of developing a mobile app in Dubai varies depending on its features and complexity. Generally, prices can range from AED 30,000 to AED 300,000 or more. For a precise estimate, consider your specific requirements and consult with development agencies."
    }
  },{
    "@type": "Question",
    "name": "How long does it take to develop a mobile app in Dubai?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "There is no fixed time frame for app development because it eventually depends on the features and requirements. However, it can take 3-6 months in general."
    }
  },{
    "@type": "Question",
    "name": "Do you develop apps for both iOS and Android platforms?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Yes, we develop apps for iOS as well as Android platforms. We also provide cross-platform app solutions if you require them."
    }
  },{
    "@type": "Question",
    "name": "What technologies do you use for mobile app development?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "It’s always a combination of multiple technologies instead of relying on single ones. But mostly, we use technologies like Swift, Kotlin, and Node.js to build apps."
    }
  },{
    "@type": "Question",
    "name": "Do you assist with submitting the app to the App Store and Google Play?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Yes, we can publish your app to the App Store and Google Play without any hassle. Our team takes care of it once you confirm the publishing date."
    }
  },{
    "@type": "Question",
    "name": "Can I make changes to the app after development is complete?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Yes, we are always ready to bring changes to your app whenever required during the app development cycle."
    }
  },{
    "@type": "Question",
    "name": "Can you help with app design and user experience (UI/UX)?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Yes! We have an experienced team of UI/UX designers to help with intuitive app designs."
    }
  },{
    "@type": "Question",
    "name": "Do you provide app maintenance and updates after the launch?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Yes, we do provide app maintenance and app update services for smooth flow of your business."
    }
  }]
}
</script>
@endverbatim
@endsection
@section('content')
  <!-- ====== start header ====== -->
<header class=" section-padding py-0 gfh border-1 style-1 ">
  <div class="container-fluid px-lg-5 px-2">
      <div class="content">
          <div class="row">
              
              <div class="col-lg-7 order-lg-1 order-2 pt-0 m-auto p-lg-0 p-3">
                  <div class="info">
                      <div class="section-head text-lg-start text-center">

                          <h1 class="mb-4 text-lg-start text-center">
                            Best Mobile App Development Company in Dubai UAE
                          </h1>
                          
                          <div class="text mb-4 d-lg-inline-block d-none">
                            Digital Arabia is a leading mobile application development company in Dubai that comes up with unique mobile app solutions for your business. We offer user-friendly, secure, scalable and custom app development services for iOS, Android, Flutter, and cross-platform applications. By integrating your creative ideas, we create bespoke apps based on advanced technologies that suit your business perfectly. Contact us today for reasonably priced and competitive mobile application services in Dubai.
                          </div>
                          
                          <a href="" data-bs-toggle="modal" data-bs-target=".ctaModal" class="btn  mkcta mt-3">Contact Us</a>
                      </div>

                     

                  </div>
              </div>
              <div class="col-lg-5 text-center order-1 p-lg-2 p-0">
                  
                     <!--<img src="{{asset('img/title2.gif')}}" class="img-fluid" alt="Website Design"></div> -->
                     
                     <iframe src="https://lottie.host/embed/9f85f70b-f951-4227-9159-c1f5f44d2404/thtrz60s0b.json" class="loito"></iframe>
              
              </div>
      </div>
  </div>

</header>

<div class="px-lg-5 px-2 mt-5 mb-40 style-5">
  <div class="row">
      <div class="col-lg-6 mb-3 text-center">
          <img src="{{asset('img/med.webp')}}" alt="mobile app development dubai">
      </div>
      <div class="col-lg-6">
          <h2 class="mb-20">Mobile App Development Company in Dubai To Grow Your Business
          </h2>
          <p class="">As a premium mobile app development company in UAE, Digital Arabia effortlessly satisfies your business application requirements by delivering exceptional mobile app development services. For the last nine years, we have delivered over four hundred digital applications across various industries with an emphasis on custom mobile software creation. We provide a myriad of services some of which include e-commerce, financial technology (fintech), and entertainment among others.
              <br><br>
              In addition, our qualified team can turn that idea into a highly effective software application on iOS Android, or even hybrid platforms. Thus, are you prepared to leave a digital trace? If yes, start your app today with Digital Arabia!
              </p>
          <div class="col-lg-12 d-none d-lg-block px-3"><a href="" data-bs-toggle="modal" data-bs-target=".ctaModal" class="btn mkcta">Start Your Mobile App Today</a></div> 
      </div>
  </div>
      
  </div>
  <!-- ====== end clients ====== -->
  <section class="numbers  style-8 pt-40">
      
      <div class="numbers-btm px-lg-5 px-2 pb-5">
          <div class="container-fluid">
              <div class="numbers-content">
                  <div class="row justify-content-center">
                      <div class="col-lg-2 text-center col-sm-6 ">
                          <div class="number-card style-8 mt-4 mt-lg-0 wow fadeInUp" >
                              
                              <div class="inf">
                                  <img src="{{asset('img/me1.webp')}}" loading="lazy" height="60px" class="m-3" alt=" mobile app development dubai">
                                  <p class="sspltowww text-dark"> <span class="counter">500</span>+ </p>
                                  <p> App developed </p>
                              </div>
                          </div>
                      </div>
  
                      <div class="col-lg-2 text-center col-sm-6 ">
                          <div class="number-card style-8 mt-4 mt-lg-0 wow fadeInUp" >
                              
                              <div class="inf">
                                  <img src="{{asset('img/me2.webp')}}" loading="lazy" height="60px" class="m-3" alt=" mobile app development dubai">
                                  <p class="sspltowww text-dark"> <span class="counter">400</span>+ </p>
                                  <p> Business Served </p>
                              </div>
                          </div>
                      </div>
  
                      <div class="col-lg-2 text-center col-sm-6 ">
                          <div class="number-card style-8 mt-4 mt-lg-0 wow fadeInUp" data-wow-delay="0.4s" >
                              
                              <div class="inf">
                                  <img src="{{asset('img/me3.webp')}}"loading="lazy"  height="60px" class="m-3" alt=" mobile app development dubai">
                                  <p class="sspltowww text-dark"> <span class="counter">9</span> + </p>
                                  <p> Years of History </p>
                              </div>
                          </div>
                      </div>
                      <div class="col-lg-2 text-center col-sm-6 ">
                          <div class="number-card style-8 mt-4 mt-lg-0 wow fadeInUp" data-wow-delay="0.6s" >
                              
                              <div class="inf">
                                  <img src="{{asset('img/me4.webp')}}" loading="lazy" height="60px" class="m-3" alt=" mobile app development dubai">
                                  <p class="sspltowww text-dark"> <span class="counter">1</span> Year </p>
                                  <p> Free Post-Launch Support </p>
                              </div>
                          </div>
                      </div>
                      <div class="col-lg-2 text-center col-sm-6 ">
                          <div class="number-card style-8 mt-4 mt-lg-0 wow fadeInUp" data-wow-delay="0.6s" >
                              
                              <div class="inf">
                                  <img src="{{asset('img/me5.webp')}}" loading="lazy" height="60px" class="m-3" alt=" mobile app development dubai">
                                  <p class="sspltowww text-dark"> <span class="counter">80</span> + </p>
                                  <p> Industries Covered </p>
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
              <h2 class="text-center mb-4">Why Our Mobile App Development Stand Out in Dubai</h2>
              <p>At Digital Arabia, our mobile app development services stand out in Dubai due to our deep expertise in crafting custom solutions tailored to meet the unique needs of each client. We focus on delivering high-performing, user-friendly mobile apps across Android, iOS, and hybrid platforms. What sets us apart:
              </p>
              <div class="col-lg-6">
                  <iframe src="https://lottie.host/embed/d4dfcb3f-6af1-46a3-82eb-53befad4c0b0/A3tjEjGudz.json" class="loito"></iframe>
              </div>
              <div class="col-lg-6">
                  <div class="accordion mb-4" id="accordionExample">
                      <div class="accordion-item">
                      <p class="accordion-header" id="headingOnex">
                          <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOnex" aria-expanded="true" aria-controls="collapseOnex">
                            Custom Mobile app Design
                          </button>
                      </p>
                      <div id="collapseOnex" class="accordion-collapse collapse show" aria-labelledby="headingOnex" data-bs-parent="#accordionExample">
                          <div class="accordion-body">
                            The team Digital Arabia, a mobile app development company in UAE, starts by understanding your business goals and audience. We craft a clear roadmap to make sure your app meets market needs and define practical steps for success.

                          </div>
                      </div>
                      </div>
                      <div class="accordion-item">
                      <p class="accordion-header" id="headingTwox">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwox" aria-expanded="false" aria-controls="collapseTwox">
                            Cutting-Edge Technology 
                          </button>
                      </p>
                      <div id="collapseTwox" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                          <div class="accordion-body">
                            We use the latest tools and advanced technologies to build scalable, secure, and innovative mobile apps that can evolve with your business.
                          </div>
                      </div>
                      </div>
                      <div class="accordion-item">
                      <p class="accordion-header" id="headingThreex">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThreex" aria-expanded="false" aria-controls="collapseThreex">
                            User Experience Design

                          </button>
                      </p>
                      <div id="collapseThreex" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                          <div class="accordion-body">
                            We make your app easy and fast-loading for everyone. Our designers craft seamless, engaging experiences that let users navigate easily and get the best out of your app. We strive to make every interaction smooth and satisfying.
                          </div>
                      </div>
                      </div>
  
                      <div class="accordion-item">
                          <p class="accordion-header" id="headingforx">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseforx" aria-expanded="false" aria-controls="collapseforx">
                                End-to-End Development
                              </button>
                          </p>
                          <div id="collapseforx" class="accordion-collapse collapse" aria-labelledby="headingforx" data-bs-parent="#accordionExample">
                              <div class="accordion-body">
                                From concept to launch, we handle every stage of app development, including design, testing, and post-launch support.

                              </div>
                          </div>
                      </div>
  
                      <div class="accordion-item">
                          <p class="accordion-header" id="headingfoxr">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefoxr" aria-expanded="false" aria-controls="collapsefoxr">
                                Proven Expertise 
                              </button>
                          </p>
                          <div id="collapsefoxr" class="accordion-collapse collapse" aria-labelledby="headingfoxr" data-bs-parent="#accordionExample">
                              <div class="accordion-body">
                                With a portfolio of successful projects and a team of experienced developers, we are trusted by leading brands in Dubai for delivering impactful mobile solutions.

                              </div>
                          </div>
                      </div>
  
                      
  
                      
                  </div>
              </div>
              
              
              
              
          </div>
          
      </div>
  </section>
  
 <section class="clients pt-5 style-5">
  <div class="section-head text-center mb-2 style-5">
  <h2>Trusted By Dubai’s Leading Brands</h2>
  </div>
  <div class="content mb-4">
      <div class="clients-slider5">
          <div class="swiper-container">
              <div class="swiper-wrapper">
                  <div class="swiper-slide">
                      <a href="#" class="img">
                          <img src="{{asset('img/logos/7.webp')}}" loading="lazy" alt="mobile app development dubai">
                      </a>
                  </div>
                  <div class="swiper-slide">
                      <a href="#" class="img">
                          <img src="{{asset('img/logos/8.webp')}}" loading="lazy" alt="mobile app development dubai">
                      </a>
                  </div>
                  <div class="swiper-slide">
                      <a href="#" class="img">
                          <img src="{{asset('img/logos/9.webp')}}" loading="lazy" alt="mobile app development dubai">
                      </a>
                  </div>
                  
                  <div class="swiper-slide">
                      <a href="#" class="img">
                          <img src="{{asset('img/logos/10.webp')}}" loading="lazy" alt="mobile app development dubai">
                      </a>
                  </div>
                  <div class="swiper-slide">
                      <a href="#" class="img">
                          <img src="{{asset('img/logos/blossomlogo.webp')}}" loading="lazy" alt="mobile app development dubai">
                      </a>
                  </div>
                  <div class="swiper-slide">
                      <a href="#" class="img">
                          <img src="{{asset('img/logos/company.webp')}}" loading="lazy" alt="mobile app development dubai">
                      </a>
                  </div>
                  <div class="swiper-slide">
                      <a href="#" class="img">
                          <img src="{{asset('img/logos/11.webp')}}" loading="lazy" alt="mobile app development dubai">
                      </a>
                  </div>
                  <div class="swiper-slide">
                      <a href="#" class="img">
                          <img src="{{asset('img/logos/12.webp')}}" loading="lazy" alt="mobile app development dubai">
                      </a>
                  </div>
                  <div class="swiper-slide">
                      <a href="#" class="img">
                          <img src="{{asset('img/logos/6.webp')}}" loading="lazy" alt="mobile app development dubai">
                      </a>
                  </div>
                  <div class="swiper-slide">
                      <a href="#" class="img">
                          <img src="{{asset('img/logos/5.webp')}}" loading="lazy" alt="mobile app development dubai">
                      </a>
                  </div>
                  <div class="swiper-slide">
                      <a href="#" class="img">
                          <img src="{{asset('img/logos/4.webp')}}" loading="lazy" alt="mobile app development dubai">
                      </a>
                  </div>
                  <div class="swiper-slide">
                      <a href="#" class="img">
                          <img src="{{asset('img/logos/3.webp')}}" loading="lazy" alt="mobile app development dubai">
                      </a>
                  </div>
                  <div class="swiper-slide">
                      <a href="#" class="img">
                          <img src="{{asset('img/logos/2.webp')}}" loading="lazy" alt="mobile app development dubai">
                      </a>
                  </div>
                  <div class="swiper-slide">
                      <a href="#" class="img">
                          <img src="{{asset('img/logos/1.webp')}}" loading="lazy" alt="mobile app development dubai">
                      </a>
                  </div>
              </div>
          </div>
      </div>

      
  </div>
 
  
</section>

  <section class="prosa">
      <div class="container-fluid p-3">
          <div class="row m-0 p-0">
              <div class="section-head text-center mb-1 mb-lg-2">
                  
                  <h2 class="wow text-center fadeInUp">
                    Our Premium Mobile App Development Services in Dubai
                  </h2>
                  <p class="text-center">At Digital Arabia, we are a top mobile app development company in Dubai, committed to crafting innovative, high-performance mobile applications. Our team ensures each app is tailored to your business needs, delivering exceptional user experiences and driving growth with cutting-edge technology. </p>
              </div>
              <div class="col-lg-4 p-1">
                  <div class="bko bkko pt-5 h-100 text-center">
                      
                      <img src="{{asset('img/mos2.webp')}}" loading="lazy" class="mb-3" height="100px" alt="mobile app development dubai">
                      <h3 class="text-center px-2 spltowww">iOS App Development</h3>
                      <p>We cater to flawless iOS app development and uplift your brand to the next level with seamless app functionality. We can bring in more leads for your business  and take it to new heights!

                      </p>
                     
                  </div>
              </div>
              <div class="col-lg-4 p-1">
                  <div class="bko bkko pt-5 h-100 text-center">
                      <img src="{{asset('img/mos3.webp')}}" loading="lazy" class="mb-3" height="100px" alt="mobile app development company in dubai">
                      <h3 class="text-center spltowww">Android App Development</h3>
                      <p>Our team understands the current market trends of Android development . We know how to utilize them for your app development needs and create scalable Android apps using Kotlin.
  
                      </p>
                      
                  </div>
              </div>
              <div class="col-lg-4 p-1">
                  <div class="bko bkko pt-5 h-100 text-center">
                      <img src="{{asset('img/mos4.webp')}}" loading="lazy" class="mb-3" height="100px" alt="mobile app development company in dubai">
                      <h3 class="text-center spltowww ">Hybrid Mobile App Development</h3>
                      <p>Nowadays, most businesses are going for hybrid app development as it helps to produce cross-platform bugless free apps to work both on iOS and Android. No more need to spend extra for separate development because Digital Arabia has your back.

  
                      </p>
                      
                  </div>
              </div>
              <div class="col-lg-4 p-1">
                  <div class="bko bkko pt-5 h-100 text-center">
                      <img src="{{asset('img/icon/14.webp')}}" loading="lazy" class="mb-3" height="100px" alt="mobile app development company in dubai">
                      <h3 class=" text-center spltowww ">Web Apps</h3>
                      <p>We create robust web apps that let you leverage every unique feature with a fast loading time. Our team develops dynamic and responsive web apps that match desktop-level experiences on mobile devices.
                      </p>
                      
                  </div>
              </div>
              <div class="col-lg-4 p-1">
                  <div class="bko bkko pt-5 h-100 text-center">
                      <img src="{{asset('img/mos5.webp')}}" class="mb-3"  loading="lazy" height="100px" alt="mobile app development company in dubai">
                      <h3 class=" text-center spltowww ">Flutter App Development</h3>
                      <p class="pb-3">By using Flutter, we create highly intuitive cross-platform apps. We guarantee fast performance and engaging UI to boost customer engagement. At the same time, we ensure high-level customer engagement with modern elements and colors to catch the attention of users.
                      </p>
                      
                  </div>
              </div>
              
              <div class="col-lg-4 p-1">
                  <div class="bko bkko pt-5 h-100 text-center">
                      
                      <img src="{{asset('img/mos6.webp')}}" loading="lazy" class="mb-3" height="100px" alt="mobile app development company in dubai">
                      <h3 class=" text-center spltowww ">UI/UX Design for Android
                      </h3>
                      <p>We effortlessly create unique UI/UX designs. Our expert designers have years of experience in building user-friendly interfaces for Android applications. The UI/UX design service in Dubai offered by us ensures the use of the latest design standards and improves  overall user experience.

  
                      </p>
                      
                  </div>
              </div>
              <div class="col-lg-4 p-1">
                    <div class="bko bkko pt-5 h-100 text-center">
                      <img src="{{asset('img/mos7.webp')}}" loading="lazy" class="mb-3" height="100px" alt="mobile app development company in dubai">
                      <h3 class="text-center spltowww ">React Native Application Development</h3>
                      <p>We drive your business growth exponentially with our React Native application development. We can build flawless apps for iOS, Android, and all other platforms. Our app development team builds feature-rich applications without compromising speed and modern functions.

                      </p>
                      
                    </div>
              </div>
              
             
              
             
              
              <div class="col-lg-4 p-1">
                  <div class="bko bkko pt-5 h-100 text-center">
                      <img src="{{asset('img/mos8.webp')}}" loading="lazy" class="mb-3" height="100px" alt="mobile app development company in dubai">
                      <h3 class="text-center spltowww">Custom Android App Development</h3>
                      <p>Custom Android app development is the demand of every modern business! We specialize in this industry and know every how-to for building the kind of app that your   business needs including the unique features and robust functionality.
                      </p>
                      
                  </div>
              </div>
              
              
              
  
              
              
          </div>
      </div>
  </section>

  <section class="prosa">
    <div class="container-fluid p-3">
        <div class="row m-0 p-0">
            <div class="section-head text-center mb-3 mb-lg-2">
                
                <h2 class="wow text-center fadeInUp">
                  What Kind of Business Mobile App Development Do We Offer?

                </h2>
                
            </div>
            {{-- new --}}

            <div class="col-lg-3 mb-4 p-1">
              <div class="single-img mb-2">
                <img src="{{asset('img/mes2.webp')}}" loading="lazy" class="image"  alt="mobile app development company in dubai">
                <div class="img-overlay">
                  <div class="text">
                    <p class="text-center">Build up a strong online presence through our powerful ecommerce app. We escalate your traditional business online with ecommerce app development in Dubai.
                    </p>
                  </div>
                </div>
              </div>
              <h3 class="text-center px-2 spltowwwne">E-commerce Business</h3>

            </div>

            <div class="col-lg-3 mb-4 p-1">
              <div class="single-img mb-2">
                <img src="{{asset('img/mes3.webp')}}" loading="lazy" class="image"  alt="mobile app development company in dubai">
                <div class="img-overlay">
                  <div class="text">
                      <p class="text-center">Our mobile app development company in Dubai help you streamline the operations of your healthcare facilities and hospitality businesses in Dubai. Consequently, we assist you to connect easily with potential clients.
                      </p>
                  </div>
                </div>
              </div>
              <h3 class="text-center px-2 spltowwwne">Healthcare & Hospitality</h3>

            </div>

            <div class="col-lg-3 mb-4 p-1">
              <div class="single-img mb-2">
                <img src="{{asset('img/mes4.webp')}}" loading="lazy" class="image"  alt="mobile app development company in dubai">
                <div class="img-overlay">
                  <div class="text">
                     <p class="text-center">Keep the fun alive in the lives of your customers! We make engaging entertainment and social media app development possible.

                    </p>
                  </div>
                </div>
              </div>
              <h3 class="text-center px-2 spltowwwne ">Entertainment and Social Media Apps</h3>

            </div>

            <div class="col-lg-3 mb-4 p-1">
              <div class="single-img mb-2">
                <img src="{{asset('img/mes5.webp')}}" loading="lazy" class="image"  alt="mobile app development company in dubai">
                <div class="img-overlay">
                  <div class="text">
                    <p class="text-center">We help you in the secure and scalable development of Fintech apps to meet financial institutions' demands.
                    </p>
                  </div>
                </div>
              </div>
              <h3 class=" text-center px-2 spltowwwne ">Financial Services (FinTech) </h3>
              
            </div>

            <div class="col-lg-3 mb-4 p-1">
              <div class="single-img mb-2">
                <img src="{{asset('img/mes6.webp')}}" loading="lazy" class="image"  alt="mobile app development company in dubai">
                <div class="img-overlay">
                  <div class="text">
                    <p class="text-center">Take care of the property listings with our real estate app development. We emphasize making your client's dealings go easy.
                    </p>
                  </div>
                </div>
              </div>
              <h3 class=" text-center px-2 spltowwwne ">Real Estate</h3>

            </div>

            <div class="col-lg-3 mb-4 p-1">
              <div class="single-img mb-2">
                <img src="{{asset('img/mess7.webp')}}" loading="lazy" class="image"  alt="mobile app development company in dubai">
                <div class="img-overlay">
                  <div class="text">
                    
                    <p class="text-center">We know what the fitness freaks want today so we align our app development process to meet their modern needs.
                    </p>
                  </div>
                </div>
              </div>
              <h3 class=" text-center px-2 spltowwwne ">Fitness and Wellness</h3>

            </div>

            <div class="col-lg-3 mb-4 p-1">
              <div class="single-img mb-2">
                <img src="{{asset('img/mes8.webp')}}" loading="lazy" class="image"  alt="mobile app development company in dubai">
                <div class="img-overlay">
                  <div class="text">
                    <p class="text-center">Simplify your restaurant business operation and cater to the demand of your customers online.
                    </p>
                  </div>
                </div>
              </div>
              <h3 class="text-center px-2 spltowwwne ">Food Delivery and Restaurants</h3>

            </div>

            <div class="col-lg-3 mb-4 p-1">
              <div class="single-img mb-2">
                <img src="{{asset('img/mes9.webp')}}" loading="lazy" class="image"  alt="mobile app development company in dubai">
                <div class="img-overlay">
                  <div class="text">
                    <p class="text-center">Let your customers get on-demand groceries with real-time inventory access. We simplify pay through our mobile app development.
                    </p>
                  </div>
                </div>
              </div>
              <h3 class="text-center px-2 spltowwwne">Grocery Delivery Apps</h3>

            </div>

            <div class="col-lg-3 mb-4 p-1">
              <div class="single-img mb-2">
                <img src="{{asset('img/mes10.webp')}}" loading="lazy" class="image"  alt="mobile app development company in dubai">
                <div class="img-overlay">
                  <div class="text">
                    
                    <p class="text-center">Handle booking, schedules, and more about events with an event management app and ticketing in Dubai.
                    </p>
                  </div>
                </div>
              </div>
              <h3 class="text-center px-2 spltowwwne">Event Management and Ticketing </h3>

            </div>

            <div class="col-lg-3 mb-4 p-1">
              <div class="single-img mb-2">
                <img src="{{asset('img/mes11.webp')}}" loading="lazy" class="image"  alt="mobile app development company in dubai">
                <div class="img-overlay">
                  <div class="text">
                   
                    <p class="text-center">We empower your beauty and salon business with an app that enables convenient client management.
                    </p>
                  </div>
                </div>
              </div>
              <h3 class="text-center px-2 spltowwwne">Beauty and Salon App Development 
              </h3>
            </div>

            <div class="col-lg-3 mb-4 p-1">
              <div class="single-img mb-2">
                <img src="{{asset('img/mes12.webp')}}" loading="lazy" class="image"  alt="mobile app development company in dubai">
                <div class="img-overlay">
                  <div class="text">
                    
                    <p class="text-center">Create an interactive educational experience for online learners with a modern dynamic e-learning app.
                    </p>
                  </div>
                </div>
              </div>
              <h3 class="text-center px-2 spltowwwne">E-Learning App Development
              </h3>
            </div>

            <div class="col-lg-3 mb-4 p-1">
              <div class="single-img mb-2">
                <img src="{{asset('img/mes13.webp')}}" loading="lazy" class="image"  alt="mobile app development company in dubai">
                <div class="img-overlay">
                  <div class="text">
                    
                    <p class="text-center">Encourage individuals to develop healthy lifestyles to stay fit. We can develop the health app the way you need.
                    </p>
                  </div>
                </div>
              </div>
              <h3 class="text-center px-2 spltowwwne">Health and Fitness App Development 
              </h3>
            </div>

            <div class="col-lg-3 mb-4 p-1">
              <div class="single-img mb-2">
                <img src="{{asset('img/mes14.webp')}}" loading="lazy" class="image"  alt="mobile app development company in dubai">
                <div class="img-overlay">
                  <div class="text">
                    
                    <p class="text-center">Bid adieu to traditional stationery purchasing. We create hassle-free stationery delivery solutions.
                    </p>
                  </div>
                </div>
              </div>
              <h3 class="text-center px-2 spltowwwne">Stationery Delivery App Development
              </h3>
            </div>

            <div class="col-lg-3 mb-4 p-1">
              <div class="single-img mb-2">
                <img src="{{asset('img/mes15.webp')}}" loading="lazy" class="image"  alt="mobile app development company in dubai">
                <div class="img-overlay">
                  <div class="text">
                    
                    <p class="text-center">Creators can take advantage of our real-time live streaming app development in Dubai to grow their audience base.
                    </p>
                  </div>
                </div>
              </div>
              <h3 class="text-center px-2 spltowwwne">Live Streaming App Development
              </h3>
            </div>

            <div class="col-lg-3 mb-4 p-1">
              <div class="single-img mb-2">
                <img src="{{asset('img/mes16.webp')}}" loading="lazy" class="image"  alt="mobile app development company in dubai">
                <div class="img-overlay">
                  <div class="text">
                    
                    <p class="text-center">Transform the way students learn! We build an interactive learning environment to inculcate student engagement and bring leads to your app.</p>
                  </div>
                </div>
              </div>
              <h3 class="text-center px-2 spltowwwne">Educational App Development 
              </h3>
            </div>

            <div class="col-lg-3 mb-4 p-1">
              <div class="single-img mb-2">
                <img src="{{asset('img/mes17.webp')}}" loading="lazy" class="image"  alt="mobile app development company in dubai">
                <div class="img-overlay">
                  <div class="text">
                    
                    <p class="text-center">Boost your automobile sales and services with an online app. It can handle selling and keep tracking records of your business.</p>
                  </div>
                </div>
              </div>
              <h3 class="text-center px-2 spltowwwne">Automotive Mobile App Development 
              </h3>
            </div>

            <div class="col-lg-3 mb-4 p-1">
              <div class="single-img mb-2">
                <img src="{{asset('img/mes18.webp')}}" loading="lazy" class="image"  alt="mobile app development company in dubai">
                <div class="img-overlay">
                  <div class="text">
                    
                    <p class="text-center">Grow your courier service online with us! Now, speed up delivery operations, shipment tracking, and more with app development.
                    </p>
                  </div>
                </div>
              </div>
              <h3 class="text-center px-2 spltowwwne">Courier Services App Development
              </h3>
            </div>

            <div class="col-lg-3 mb-4 p-1">
              <div class="single-img mb-2">
                <img src="{{asset('img/mes19.webp')}}" loading="lazy" class="image"  alt="mobile app development company in dubai">
                <div class="img-overlay">
                  <div class="text">
                    
                    <p class="text-center">For a seamless travel booking experience, Digital Arabia offers. Tour and travel app development.</p>
                  </div>
                </div>
              </div>
              <h3 class="text-center px-2 spltowwwne">Tours and Travel App Development </h3>
            </div>

            <div class="col-lg-3 mb-4 p-1">
              <div class="single-img mb-2">
                <img src="{{asset('img/mes20.webp')}}" loading="lazy" class="image"  alt="mobile app development company in dubai">
                <div class="img-overlay">
                  <div class="text">
                    
                    <p class="text-center">Making immigration easier than ever! Our custom immigration service app streamlines the immigration process.
                    </p>
                  </div>
                </div>
              </div>
              <h3 class="text-center px-2 spltowwwne">Immigration Services App Development </h3>
            </div>

            <div class="col-lg-3 mb-4 p-1">
              <div class="single-img mb-2">
                <img src="{{asset('img/mes21.webp')}}" loading="lazy" class="image"  alt="mobile app development company in dubai">
                <div class="img-overlay">
                  <div class="text">
                    
                    <p class="text-center">Make your on-demand services more accessible to prospects with a user-friendly online app, boosting convenience and engagement.</p>
                    
                  </div>
                </div>
              </div>
              <h3 class="text-center px-2 spltowwwne">On-Demand Services</h3>
            </div>
           

            {{-- end new --}}
            

            
            
            
            

            
            
        </div>
    </div>
</section>
  

{{-- n --}}

<section class="py-4">
  <div class="section-head text-center mb-60 style-5">
    <h2 class="mb-20 ">Why Choose Us?</span> </h2>
    
  </div>


  <div class="col-lg-12 golddis d-none d-lg-block">
    <div class="container">
      
      <div class="content">
        <input type="radio" name="slider" checked id="home">
        <input type="radio" name="slider" id="sblog">
        <input type="radio" name="slider" id="help">
        <input type="radio" name="slider" id="code">
        <input type="radio" name="slider" id="about">
        <input type="radio" name="slider" id="abouta">
        <div class="list">
          <label for="home" class="home">
            
            <span class="title"> Consultation </span>
          </label>
          <label for="sblog" class="sblog">
           
            <span class="title">Strategy </span>
          </label>
          <label for="help" class="help">
            
            <span class="title">Designing</span>
          </label>
          <label for="code" class="code">
            
            <span class="title">Development</span>
          </label>
          <label for="about" class="about">
            
            <span class="title">Deployment</span>
          </label>
         
          <div class="slider"></div>
        </div>
        <div class="text-content">
          <div class="home text">

            <div class="title">Consultation </div>
            <p>We start with a consultation to know your requirements and the long-term vision associated with it.</p>
            <ul>
              <li>Requirement Analysis</li>
              <li>Market Evaluation</li>
              <li>Feasibility Analysis</li>
              <li>Project Scope Assessment</li>
            </ul>
          </div>
          <div class="sblog text">

            <div class="title">Strategy </div>
            <p>Once we understand your ideation and the concept, it leads to formulating a strategy for the entire app development cycle.</p>
            <ul>
              <li>App Blueprint Creation</li>
              <li>Technology Stack Selection</li>
              <li>Timeline Planning</li>
              <li>Budget Estimation</li>
              <li>Client Approval</li>
            </ul>
          </div>
          <div class="help text">

            <div class="title">Designing</div>
            <p>Our app design will always be intuitive and engaging to facilitate traffic to your platform.
            </p>
            <ul>
              <li>Wireframing</li>
              <li>User Interface (UI) Design</li>
              <li>User Experience (UX) Design
              </li>
              <li>Prototyping</li>
              <li>Client Review</li>
              <li>Final Design Approval</li>
            </ul>
          </div>
          <div class="code text">

            <div class="title">Development</div>
            <p>We focus on seamless app development creation to serve what a user expects in a well-functional app.</p>
            <ul>
              <li>Front-End Development
              </li>
              <li>Back-End Development</li>
              <li>Integration</li>
              <li>Coding and Unit Testing</li>
              <li>Version Control
              </li>
            </ul>
          </div>
          <div class="about text">

            <div class="title">Deployment</div>
            <p> Keeping a smooth app development process, we deploy modern technology and properly devised strategies to bring what you are looking for</p>
            <ul>
              <li>Final Testing</li>
              <li>App Store Submission</li>
              <li>Launch</li>
              <li>Monitoring</li>
              <li>Ongoing Support
              </li>
            </ul>
          </div>
          
        </div>
      </div>
    </div>
  </div>


  <div class="col-lg-12 d-block d-lg-none">
    <div class="accordion mb-4" id="accordionExample">
      <div class="accordion-item">
      <p class="accordion-header" id="headingOneq">
          <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOneq" aria-expanded="true" aria-controls="collapseOneq">
            Consultation
          </button>
      </p>
      <div id="collapseOneq" class="accordion-collapse collapse show" aria-labelledby="headingOneq" data-bs-parent="#accordionExample">
          <div class="accordion-body">
            
          <div class="info">
              <p class="text-start">We start with a consultation to know your requirements and the long-term vision associated with it.</p>
            <ul>
              <li>Requirement Analysis</li>
              <li>Market Evaluation</li>
              <li>Feasibility Analysis</li>
              <li>Project Scope Assessment</li>
            </ul>
              
          </div>
          </div>
      </div>
      </div>
      <div class="accordion-item">
      <p class="accordion-header" id="headingTwoq">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwoq" aria-expanded="false" aria-controls="collapseTwoq">
            Strategy

          </button>
      </p>
      <div id="collapseTwoq" class="accordion-collapse collapse" aria-labelledby="headingTwoq" data-bs-parent="#accordionExample">
          <div class="accordion-body">
            
          <div class="info">
              
              <p class="text-start">Once we understand your ideation and the concept, it leads to formulating a strategy for the entire app development cycle.</p>
            <ul>
              <li>App Blueprint Creation</li>
              <li>Technology Stack Selection</li>
              <li>Timeline Planning</li>
              <li>Budget Estimation</li>
              <li>Client Approval</li>
            </ul>
             
          </div>
          </div>
      </div>
      </div>
      <div class="accordion-item">
      <p class="accordion-header" id="headingThreeq">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThreeq" aria-expanded="false" aria-controls="collapseThreeq">
            Designing
          </button>
      </p>
      <div id="collapseThreeq" class="accordion-collapse collapse" aria-labelledby="headingThreeq" data-bs-parent="#accordionExample">
          <div class="accordion-body">
            
          <div class="info">
              <p class="text-start">Our app design will always be intuitive and engaging to facilitate traffic to your platform.
                </p>
            <ul>
              <li>Wireframing</li>
              <li>User Interface (UI) Design</li>
              <li>User Experience (UX) Design
              </li>
              <li>Prototyping</li>
              <li>Client Review</li>
              <li>Final Design Approval</li>
            </ul>
              
          </div>

          </div>
      </div>
      </div>

      <div class="accordion-item">
          <p class="accordion-header" id="headingforq">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseforq" aria-expanded="false" aria-controls="collapseforq">
                Development
              </button>
          </p>
          <div id="collapseforq" class="accordion-collapse collapse" aria-labelledby="headingforq" data-bs-parent="#accordionExample">
              <div class="accordion-body">
                
              <div class="info">
                  <p class="text-start">We focus on seamless app development creation to serve what a user expects in a well-functional app.</p>
            <ul>
              <li>Front-End Development
              </li>
              <li>Back-End Development</li>
              <li>Integration</li>
              <li>Coding and Unit Testing</li>
              <li>Version Control
              </li>
            </ul>
              </div>
              </div>
          </div>
      </div>

      {{-- n --}}

      <div class="accordion-item">
          <p class="accordion-header" id="headingforeq">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseforeq" aria-expanded="false" aria-controls="collapseforeq">
                Deployment
              </button>
          </p>
          <div id="collapseforeq" class="accordion-collapse collapse" aria-labelledby="headingforeq" data-bs-parent="#accordionExample">
              <div class="accordion-body">
                
              <div class="info">
                  <p class="text-start"> Keeping a smooth app development process, we deploy modern technology and properly devised strategies to bring what you are looking for</p>
            <ul>
              <li>Final Testing</li>
              <li>App Store Submission</li>
              <li>Launch</li>
              <li>Monitoring</li>
              <li>Ongoing Support
              </li>
            </ul>
              </div>
              </div>
          </div>
      </div>

     

      
      
    </div>
  </div>

</section>

{{-- end n --}}

<section>
  <div class="container">
    <div class="row d-flex justify-content-center">
      <div class="title text-center mb-lg-5 mb-0 mt-5">
        <h2>Industries We Serve</h2>
      </div>
      {{-- new --}}

      <div class="blog-slider">
        <div class="blog-slider__wrp swiper-wrapper">
          <div class="blog-slider__item swiper-slide">
            <div class="blog-slider__img">
              
              <img src="{{asset('img/emk1.webp')}}" alt="mobile app development company in uae">
            </div>
            <div class="blog-slider__content">
              
            <p class="px-lg-4 text-lg-justify px-0"></p>  
              <div class="blog-slider__title"><h3>Real Estate</h3></div>
              <div class="blog-slider__text">We provide innovative mobile app solutions to streamline property listings, enhance client interactions, and simplify transactions for real estate businesses.
              </div>
            </div>
          </div>
          <div class="blog-slider__item swiper-slide">
            <div class="blog-slider__img">
              <img src="{{asset('img/emk3.webp')}}" alt="mobile app development company in uae">
            </div>
            <div class="blog-slider__content">
              <div class="blog-slider__title"><h3>Healthcare</h3></div>
              <div class="blog-slider__text">Our healthcare mobile apps improve patient engagement, facilitate appointment scheduling, and ensure secure access to medical information for seamless care.</div>
            </div>
          </div>
          
          <div class="blog-slider__item swiper-slide">
            <div class="blog-slider__img">
              <img src="{{asset('img/emk2.webp')}}" alt="mobile app development company in uae">
            </div>
            <div class="blog-slider__content">
              
              <div class="blog-slider__title"><h3>Education</h3></div>
              <div class="blog-slider__text">We develop interactive educational mobile apps that enhance learning experiences, provide access to resources, and foster communication between students and educators.</div>
              
            </div>
          </div>

          <div class="blog-slider__item swiper-slide">
            <div class="blog-slider__img">
              <img src="{{asset('img/mos28.webp')}}" alt="mobile app development company in uae">
            </div>
            <div class="blog-slider__content">
              <div class="blog-slider__title"><h3>E-commerce</h3></div>
              <div class="blog-slider__text">Our e-commerce mobile apps offer user-friendly shopping experiences, personalized recommendations, and secure payment options to boost online sales and customer loyalty.

              </div>
            </div>
          </div>

          <div class="blog-slider__item swiper-slide">
            <div class="blog-slider__img">
              <img src="{{asset('img/emk5.webp')}}" alt="mobile app development company in uae">
            </div>
            <div class="blog-slider__content">
              <div class="blog-slider__title"><h3>Automotive</h3></div>
              <div class="blog-slider__text">We deliver mobile app solutions for automotive businesses, enhancing customer service through maintenance reminders, appointment scheduling, and streamlined communication with dealerships.
              </div>
            </div>
          </div>

          <div class="blog-slider__item swiper-slide">
            <div class="blog-slider__img">
              <img src="{{asset('img/mos29.webp')}}" alt="mobile app development company in uae">
            </div>
            <div class="blog-slider__content">
              <div class="blog-slider__title"><h3>Manufacturing</h3></div>
              <div class="blog-slider__text">Our manufacturing mobile apps improve operational efficiency, facilitate real-time inventory tracking, and enable seamless communication across production teams for optimized workflows.
              </div>
            </div>
          </div>

          <div class="blog-slider__item swiper-slide">
            <div class="blog-slider__img">
              <img src="{{asset('img/mos30.webp')}}" alt="mobile app development company in uae">
            </div>
            <div class="blog-slider__content">
              <div class="blog-slider__title"><h3>Beauty and Fitness</h3></div>
              <div class="blog-slider__text">We create engaging mobile apps for beauty and fitness industries, offering booking systems, workout tracking, and personalized wellness plans to enhance user experiences.
              </div>
            </div>
          </div>

          <div class="blog-slider__item swiper-slide">
            <div class="blog-slider__img">
              <img src="{{asset('img/mos31.webp')}}" alt="mobile app development company in uae">
            </div>
            <div class="blog-slider__content">
              <div class="blog-slider__title"><h3>Food Delivery and Restaurants</h3></div>
              <div class="blog-slider__text">Our mobile app solutions for food delivery and restaurants streamline ordering, enhance customer engagement, and provide real-time tracking for a seamless dining experience.

              </div>
            </div>
          </div>

          
          
        </div>
        <div class="blog-slider__pagination"></div>
      </div>

      {{-- end new --}}
      
    </div>
  </div>
</section>
  

  
<section class="mt-5">
  <div class="container-fluid bgwa">
    <div class="container-fluid">
      <div class="row mt-2 mb-2">
      <div class="col-lg-12 mt-2">
        <h2 class="text-capitalize text-center ">Technologies we Use for Our Mobile App Development</h2>
      
        
        <div class="row d-flex justify-content-center">
            
           <div class="col-lg-3 my-3 px-4">
            <div class="row xsh h-auto">
              <div class="col-lg-12 px-2 text-center">
                <p class=" text-center sfgh mb-5">Front-End</p>
                    <div class="row justify-content-center">
                        <div class="col-lg-3 col-6 mb-5 imgla"><img src="{{asset('img/emk10.webp')}}" alt="mobile app development company in uae"></div>
                        <div class="col-lg-3 col-6 mb-5 imgla"><img src="{{asset('img/emk11.webp')}}" alt="mobile app development company in uae"></div>
                        <div class="col-lg-3 col-6 mb-5 imgla"><img src="{{asset('img/emk12.webp')}}" alt="mobile app development company in uae"></div>
                        <div class="col-lg-3 col-6 mb-5 imgla"><img src="{{asset('img/emk13.webp')}}" alt="mobile app development company in uae"></div>
                    </div>  
              </div>  
            </div>    
          </div>

          <div class="col-lg-3 my-3 px-4 ">
            <div class="row xsh h-auto">
              <div class="col-lg-12 px-2 text-center">
                <p class="text-center sfgh mb-5">Back-End</p>
                <div class="row pt-4 justify-content-center">
                    <div class="col-lg-4 col-6 mb-5 imglaw"><img src="{{asset('img/emk33.webp')}}" alt="mobile app development company in uae"></div>
                    <div class="col-lg-4 col-6 mb-5 imglaw"><img src="{{asset('img/emk14.webp')}}" alt="mobile app development company in uae"></div>
                    <div class="col-lg-4 col-6 mb-5 imglaw"><img src="{{asset('img/emk34.webp')}}" alt="mobile app development company in uae"></div>
                    
                </div> 
              </div>  
            </div>    
          </div>

          <div class="col-lg-3 my-3 px-4 ">
            <div class="row xsh h-auto">
              <div class="col-lg-12 px-2 text-center">
                <p class="text-center sfgh mb-5">Cross-Platform Technologies</p>
                <div class="row justify-content-center">
                    <div class="col-lg-4 col-6 mb-5 imgla"><img src="{{asset('img/emk15.webp')}}" alt="mobile app development company in uae"></div>
                    <div class="col-lg-4 col-6 mb-5 imgla"><img src="{{asset('img/emk16.webp')}}" alt="mobile app development company in uae"></div>
                    <div class="col-lg-4 col-6 mb-5 imgla"><img src="{{asset('img/emk17.webp')}}" alt="mobile app development company in uae"></div>
                </div> 
              </div>  
            </div>    
          </div>

          <div class="col-lg-3 my-3 px-4 ">
            <div class="row xsh h-auto">
              <div class="col-lg-12 px-2 text-center">
                <p class="text-center sfgh mb-5">Database Technologies</p>
                <div class="row justify-content-center">
                    <div class="col-lg-4 col-6 mb-5 imgla"><img src="{{asset('img/emk18.webp')}}" alt="mobile app development company in uae"></div>
                    <div class="col-lg-4 col-6 mb-5 imgla"><img src="{{asset('img/emk19.webp')}}" alt="mobile app development company in uae"></div>
                    <div class="col-lg-4 col-6 mb-5 imgla"><img src="{{asset('img/emk20.webp')}}" alt="mobile app development company in uae"></div>
                </div> 
              </div>  
            </div>    
          </div>

          <div class="col-lg-3 my-3 px-4 ">
            <div class="row xsh h-auto">
              <div class="col-lg-12 px-2 text-center">
                <p class="text-center sfgh mb-5">APIs and Integration</p>
                <div class="row justify-content-center">
                    <div class="col-lg-4 col-6 mb-5 imgla"><img src="{{asset('img/emk21.webp')}}" alt="mobile app development dubai"></div>
                    <div class="col-lg-4 col-6 mb-5 imgla"><img src="{{asset('img/emk22.webp')}}" alt="mobile app development dubai"></div>
                    <div class="col-lg-4 col-6 mb-5 imgla"><img src="{{asset('img/emk23.webp')}}" alt="mobile app development dubai"></div>
                </div> 
              </div>  
            </div>    
          </div> 

          <div class="col-lg-3 my-3 px-4 ">
            <div class="row xsh h-auto">
              <div class="col-lg-12 px-2 text-center">
                <p class="text-center sfgh mb-5">Development Tools</p>
                <div class="row justify-content-center">
                    <div class="col-lg-4 col-6 mb-5 imgla"><img src="{{asset('img/emk24.webp')}}" alt="mobile app development dubai"></div>
                    <div class="col-lg-4 col-6 mb-5 imgla"><img src="{{asset('img/emk25.webp')}}" alt="mobile app development dubai"></div>
                    <div class="col-lg-4 col-6 mb-5 imgla"><img src="{{asset('img/emk26.webp')}}" alt="mobile app development dubai"></div>
                </div> 
              </div>  
            </div>    
          </div> 

          <div class="col-lg-3 my-3 px-4 ">
            <div class="row xsh h-auto">
              <div class="col-lg-12 px-2 text-center">
                <p class="text-center sfgh mb-5">Testing and Deployment</p>
                <div class="row justify-content-center">
                    <div class="col-lg-4 col-6 mb-5 imgla"><img src="{{asset('img/emk27.webp')}}" alt="mobile app development dubai"></div>
                    <div class="col-lg-4 col-6 mb-5 imgla"><img src="{{asset('img/emk28.webp')}}" alt="mobile app development dubai"></div>
                    <div class="col-lg-4 col-6 mb-5 imgla"><img src="{{asset('img/emk29.webp')}}" alt="mobile app development dubai"></div>
                </div> 
              </div>  
            </div>    
          </div> 
          <div class="col-lg-3 my-3 px-4 ">
            <div class="row xsh h-auto">
              <div class="col-lg-12 px-2 text-center">
                <p class="text-center sfgh mb-5">Design Tools</p>
                <div class="row justify-content-center">
                    <div class="col-lg-4 col-6 mb-5 imgla"><img src="{{asset('img/emk30.webp')}}" alt="mobile app development dubai"></div>
                    <div class="col-lg-4 col-6 mb-5 imgla"><img src="{{asset('img/emk31.webp')}}" alt="mobile app development dubai"></div>
                    <div class="col-lg-4 col-6 mb-5 imgla"><img src="{{asset('img/emk32.webp')}}" alt="mobile app development dubai"></div>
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
  
 
  
 
  
  
 
  
   <!-- ====== start about ====== -->
   
  <!-- ====== end about ====== -->
  
  
  <section class="mt-2 mb-2 ">
     
  
      <div class="container px-lg-5 px-1">
          <h3 class="text-capitalize mt-4 text-center mb-20">Frequently Asked Question</h3>
          <div class="row">
              <div class="col-lg-12">
                  <div class="accordion mb-4" id="accordionExample">
                      <div class="accordion-item">
                      <h4 class="accordion-header" id="headingOne">
                          <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                            How much does it cost to develop a mobile app in Dubai?

                          </button>
                      </h4>
                      <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                          <div class="accordion-body">
                            The price of developing a mobile app in Dubai varies depending on its features and complexity. Generally, prices can range from AED 30,000 to AED 300,000 or more. For a precise estimate, consider your specific requirements and consult with development agencies.
                          </div>
                      </div>
                      </div>
                      <div class="accordion-item">
                      <h4 class="accordion-header" id="headingTwo">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                            How long does it take to develop a mobile app in Dubai?

                          </button>
                      </h4>
                      <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                          <div class="accordion-body">
                            There is no fixed time frame for app development because it eventually depends on the features and requirements. However, it can take 3-6 months in general.

                          </div>
                      </div>
                      </div>
                      <div class="accordion-item">
                      <h4 class="accordion-header" id="headingThree">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                            Do you develop apps for both iOS and Android platforms?
                          </button>
                      </h4>
                      <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                          <div class="accordion-body">
                            Yes, we develop apps for iOS as well as Android platforms. We also provide cross-platform app solutions if you require them.
                          </div>
                      </div>
                      </div>
  
                      <div class="accordion-item">
                          <h4 class="accordion-header" id="headingfor">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefor" aria-expanded="false" aria-controls="collapsefor">
                                What technologies do you use for mobile app development?
                              </button>
                          </h4>
                          <div id="collapsefor" class="accordion-collapse collapse" aria-labelledby="headingfor" data-bs-parent="#accordionExample">
                              <div class="accordion-body">
                                It’s always a combination of multiple technologies instead of relying on single ones. But mostly, we use technologies like Swift, Kotlin, and Node.js to build apps.
 
                              </div>
                          </div>
                      </div>
  
                      {{-- n --}}
  
                      <div class="accordion-item">
                          <h4 class="accordion-header" id="headingfore">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefore" aria-expanded="false" aria-controls="collapsefore">
                                Do you assist with submitting the app to the App Store and Google Play?

                              </button>
                          </h4>
                          <div id="collapsefore" class="accordion-collapse collapse" aria-labelledby="headingfore" data-bs-parent="#accordionExample">
                              <div class="accordion-body">
                                Yes, we can publish your app to the App Store and Google Play without any hassle. Our team takes care of it once you confirm the publishing date.

                              </div>
                          </div>
                      </div>
  
                      <div class="accordion-item">
                          <h4 class="accordion-header" id="headingforr">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseforr" aria-expanded="false" aria-controls="collapseforr">
                                Can I make changes to the app after development is complete?
                              </button>
                          </h4>
                          <div id="collapseforr" class="accordion-collapse collapse" aria-labelledby="headingforr" data-bs-parent="#accordionExample">
                              <div class="accordion-body">
                                Yes, we are always ready to bring changes to your app whenever required during the app development cycle.

                              </div>
                          </div>
                      </div>
  
                      <div class="accordion-item">
                          <h4 class="accordion-header" id="headingfort">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefort" aria-expanded="false" aria-controls="collapsefort">
                                Can you help with app design and user experience (UI/UX)?

                              </button>
                          </h4>
                          <div id="collapsefort" class="accordion-collapse collapse" aria-labelledby="headingfort" data-bs-parent="#accordionExample">
                              <div class="accordion-body">
                                Yes! We have an experienced team of UI/UX designers to help with intuitive app designs.

                              </div>
                          </div>
                      </div>
  
                      <div class="accordion-item">
                          <h4 class="accordion-header" id="headingfory">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefory" aria-expanded="false" aria-controls="collapsefory">
                                Do you provide app maintenance and updates after the launch?
                              </button>
                          </h4>
                          <div id="collapsefory" class="accordion-collapse collapse" aria-labelledby="headingfory" data-bs-parent="#accordionExample">
                              <div class="accordion-body">
                                Yes, we do provide app maintenance and app update services for smooth flow of your business.

  
                              </div>
                          </div>
                      </div>
                      
                  </div>
              </div>
          </div>
      </div>
  </section>
  
  
  
  
  
  
  
  
  
      
  
         
  
  </main>
      <!--End-Contents-->

   
@endsection

