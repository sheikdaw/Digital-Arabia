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
    "name": "Ecommerce Website Development in Dubai",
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
      "name": "Why is Ecommerce Web Development important for my business?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "E-commerce Web Development is essential because it enables you to tap into the global market, reach a wider audience, and operate a virtual storefront 24/7. A well-developed Ecommerce website enhances your brand's online presence, increases sales opportunities, and provides valuable insights into customer behaviour."
      }
    },{
      "@type": "Question",
      "name": "Can Digital Arabia customize Ecommerce platforms based on my preferences?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes, Digital Arabia specializes in creating custom Ecommerce solutions that align with your brand identity and specific requirements. Whether you prefer WooCommerce, Shopify, Magento, or another platform, they have the expertise to customize and develop the platform that suits your business model."
      }
    },{
      "@type": "Question",
      "name": "How does Ecommerce Web Development contribute to SEO and online visibility?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Ecommerce Web Development plays a role in SEO and online visibility by implementing SEO best practices such as optimizing product descriptions, URLs, meta tags, and images. This helps search engines understand your content better and improves your website's chances of ranking higher in search results."
      }
    },{
      "@type": "Question",
      "name": "Can I update and manage my Ecommerce website after it's launched?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes, Digital Arabia provides content management systems that allow you to easily update and manage your Ecommerce website's content, products, and inventory. They also offer ongoing support and maintenance services to ensure your website remains up-to-date and secure."
      }
    },{
      "@type": "Question",
      "name": "Can I integrate my existing inventory system with the Ecommerce website?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes, Digital Arabia can integrate your existing inventory management system with the Ecommerce website, allowing you to seamlessly manage and update product availability, track stock levels, and avoid overselling."
      }
    },{
      "@type": "Question",
      "name": "Can I offer discounts, coupons, and promotional offers on my Ecommerce website?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "yes, Digital Arabia can implement features that allow you to create and manage discounts, coupons, and promotional offers on your Ecommerce website. This enhances customer engagement and encourages sales."
      }
    }]
  }
  </script>
  
@endverbatim
@endsection
@section('content')

   <!-- ====== start inner-header style-5 ====== -->

<section class="inner-header ecmbaner style-5">
  <div class="container">
      <div class="content">
          
        <h1> Ecommerce Website <br> Development in Dubai </h1>
          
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
                            <p class="mb-10">
                              Are you looking for the budget friendly & global standard ecommerce website development in dubai? Look no further than Digital Arabia if you give a stunning and user friendly ecommerce website for your business.
                            </p>
                            <p class="mb-10">
                              Our professional website developers analyse your products or service needs,  then design a mobile friendly ecommerce website including online transactions, shopping carts and secure payment options for customers convenience. Its aim is for users to easily visit your website and purchase their preferred products over the internet.
                            </p>
                            <p class="mb-10">
                              The importance of having a strong and user-friendly E-commerce website has increased as companies try to expand globally and take advantage of the immense potential of online trade. Digital Arabia's experience may help by turning your dreams of starting an online store into reality.
                            </p>

                            
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- new --}}

        <div class="container py-3">
            <div class="content">
                <div class="row gx-5">
                    <div class="col-lg-12">
                        <div class="main-info">
    
                            
                           
    
                            <h3 class="text-capitalize text-center mb-20"> E-commerce Development Services We Offer</h3>
                            <div class="row">
                              <div class="col-lg-4 col-6 p-lg-2 p-0 mb-lg-auto mb-3 "><div class="xsh2 text-center"><img src="{{asset('img/sicon/ec1.webp')}}" class="siconsiz" alt="Custom"> <br> <h4 class="px-2 pb-0 pb-lg-3 hoe2 my-2">Custom E-commerce Solutions</h4></div></div>
                              <div class="col-lg-4 col-6 p-lg-2 p-0 mb-lg-auto mb-3 "><div class="xsh2 text-center"><img src="{{asset('img/sicon/ec2.webp')}}" class="siconsiz" alt="Friendly"> <br> <h4 class="px-2 pb-0 pb-lg-3 hoe2 my-2">Mobile-Friendly E-commerce</h4></div></div>
                              <div class="col-lg-4 col-6 p-lg-2 p-0 mb-lg-auto mb-3 "><div class="xsh2 text-center"><img src="{{asset('img/sicon/ec3.webp')}}" class="siconsiz" alt="Payment"> <br> <h4 class="px-2 pb-0 pb-lg-3 hoe2 my-2">Payment Gateway Integration</h4></div></div>
                              <div class="col-lg-4 col-6 p-lg-2 p-0 mb-lg-auto mb-3 "><div class="xsh2 text-center"><img src="{{asset('img/sicon/ec4.webp')}}" class="siconsiz" alt="SEO"> <br> <h4 class="px-2 pb-0 pb-lg-3 hoe2 my-2">SEO and Online Visibility</h4></div></div>
    
                              <div class="col-lg-4 col-6 p-lg-2 p-0 mb-lg-auto mb-3 "><div class="xsh2 text-center"><img src="{{asset('img/sicon/ec5.webp')}}" class="siconsiz" alt="Migration"> <br> <h4 class="px-2 pb-0 pb-lg-3 hoe2 my-2">Migration & Upgrade</h4></div></div>
                              <div class="col-lg-4 col-6 p-lg-2 p-0 mb-lg-auto mb-3 "><div class="xsh2 text-center"><img src="{{asset('img/sicon/ec6.webp')}}" class="siconsiz" alt="API"> <br> <h4 class="px-2 pb-0 pb-lg-3 hoe2 my-2">API Integration</h4></div></div>
                              
                            </div>
    
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="container-fluid bgwa">
            <div class="container">
              <div class="row mt-2 mb-2">
              <div class="col-lg-12 mt-4">
                <h3 class="text-capitalize text-center mb-20">Our Approach To ECommerce Web Development</h3>
                <div class="row d-flex justify-content-center">
                  <div class="col-lg-6 my-3 px-4">
                    <div class="row xsh">
                      <div class="col-lg-2 m-lg-0 m-auto text-center"><img src="{{asset('img/sicon/ec16.webp')}}" class="hkls" alt="Discovery"></div>  
                      <div class="col-lg-10">
                        <h4 class="text-lg-start text-center">Discovery</h4>
                        <p>Market research, setting business goals, gathering the necessary data, determining the goal of the project, and determining its viability all come first in our development process. </p>  
                      </div>  
                    </div>    
                  </div>
    
                  <div class="col-lg-6 my-3 px-4 ">
                    <div class="row xsh">
                      <div class="col-lg-2 m-lg-0 m-auto text-center"><img src="{{asset('img/sicon/ec14.webp')}}" class="hkls" alt="Design"></div>  
                      <div class="col-lg-10">
                        <h4 class="text-lg-start text-center">Design</h4>
                        <p>Following an in-depth market study and data collection, we provide design to help in the development of an easy-to-use, interactive website.
                        </p>  
                      </div>  
                    </div>    
                  </div>
    
                  <div class="col-lg-6 my-3 px-4 ">
                    <div class="row xsh">
                      <div class="col-lg-2 m-lg-0 m-auto  text-center"><img src="{{asset('img/sicon/ec15.webp')}}" class="hkls" alt="Development"></div>  
                      <div class="col-lg-10">
                        <h4 class="text-lg-start text-center">Development</h4>
                        <p>The pages and contents are all placed in a CMS at this phase, after which the other website's components and web pages are developed.
                        </p>
                      </div>  
                    </div>    
                  </div>
    
                  <div class="col-lg-6 my-3 px-4 ">
                    <div class="row xsh">
                      <div class="col-lg-2 m-lg-0 m-auto text-center"><img src="{{asset('img/sicon/ec17.webp')}}" class="hkls" alt="Testing"></div>  
                      <div class="col-lg-10">
                        <h4 class="text-lg-start text-center">Testing</h4>
                        <p>To test the functionality, defects, and other critical components of the website, we maintain established testing procedures.
                        </p>
                      </div>  
                    </div>    
                  </div>
    
                  <div class="col-lg-6 my-3 px-4 ">
                    <div class="row xsh">
                      <div class="col-lg-2 m-lg-0 m-auto text-center"><img src="{{asset('img/sicon/ec13.webp')}}" class="hkls" alt="Deployment"></div>  
                      <div class="col-lg-10">
                        <h4 class="text-lg-start text-center">Deployment</h4>
                        <p>Following the testing phase, we assist you in launching the finished version of your website on the designated platform.</p>
                      </div>  
                    </div>    
                  </div>
    
                  
    
                </div>
                
    
                
    
                
              </div>
              
              
              
              </div>
            </div>
          </div>
          @include('layouts.centerform')
          <div class="container-fluid ">
            <div class="container">
              <div class="row mt-2 mb-2">
                
              <div class="col-lg-12 mt-4">
                <h3 class="text-capitalize text-center mb-lg-6 mb-3 text-dark">Why Choose Us?</h3>
              </div>
              
              
    
              <div class="col-lg-12">
                <div class="row">
                  
                  <div class="col-lg-12 mb-2">
                    <div class="rndboxa">
                      <h4>Certified ECommerce Experts</h4>
                      <p>We’re certified experts with all major eCommerce platforms.  For the growth of your business, we offer outstanding eCommerce development. Allow us to assist you in expanding your web presence.
                      </p>
                    </div>
                  </div>
    
                  
                  
                  <div class="col-lg-12 mb-2">
                    <div class="rndboxa">
                      <h4>Experienced Team
                      </h4>
                      <p>We know what it takes to create a successful online business since we are a skilled group of eCommerce developers. As a consequence, your business can focus on what it does best selling items.
                      </p>
                    </div>
                  </div>
                 
                  <div class="col-lg-12 mb-2">
                    <div class="rndboxa">
                      <h4>Proven Strategies
                      </h4>
                      <p>By using the agile methodology throughout the development process, we guarantee that your eCommerce websites are simple to use and intuitive. Customers are completely satisfied as a result.
                      </p>
                    </div>
                  </div>
    
                  
                  
                  <div class="col-lg-12 mb-2">
                    <div class="rndboxa">
                      <h4>Client Satisfaction</h4>
                <p>We take pride in offering complete customer satisfaction. We make sure that every encounter you have with us is good and beneficial, from our skilled employees to our cutting-edge technology.

                </p>
                    </div>
                  </div>
                  
    
                  
                  <div class="col-lg-12 mb-2">
                    <div class="rndboxa">
                      <h4>Excellent Quality</h4>
                <p>With our eCommerce development services, your delight is assured. With us, you get more than just excellent eCommerce development services—you get the ones that set your business apart.
                </p>
    
                    </div>
                  </div>
    
                  
                  
    
    
    
                  
    
                </div>
              </div>
              
              </div>
            </div>
          </div>


          <div class="container-fluid bigboex2 px-lg-2 p-3">
            <div class="container">    
                <div class="row">
                    <div class="col-lg-12">
                        <h2 class="text-center mb-3">Why E-commerce Web Development Needed?</h2>
                    </div>
                    
                    <div class="col-lg-6 mb-5">
                        
                        <div class="boxyle"><ul><li class="blim"> 86%of visitors on the website want information about products or services.
                        </li></ul></div>
                        <div class="boxyle"><ul><li class="blim "> 80%of smartphone users access retail content.</li></ul></div>
                        <div class="boxyle"><ul><li class="blim "> 74%of visitors can be converted to customers, by increasing web page speed.</li></ul></div>
                        <div class="boxyle"><ul><li class="blim "> 72%of eCommerce took place on a mobile device by 2022.</li></ul></div>
                        <div class="boxyle"><ul><li class="blim "> 59%of consumers engage with content that’s well designed and attractive.</li></ul></div>
                    </div>
                    <div class="col-lg-6 mb-5">
                      <img src="{{asset('img/ecomsi1.webp')}}" class="img-fluid" alt="highlights">
                    </div>
                    <div class="col-lg-12 text-center">
                        <h4>This highlights the importance of E-commerce Web Development. </h4>
                    </div>
                </div>
            </div>
        </div>


        <div class="container-fluid py-3 bg-dark">
            <div class="container">
                <div class="row gx-5">
                    <div class="col-lg-12">
                        <div class="main-info">
    
                            
                           
    
                            <h3 class="text-capitalize text-white text-center mt-2 mb-2"> E-Commerce Web Solutions</h3>
                            <div class="row">
                              <div class="col-lg-4 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/ec7.webp')}}" class="siconsiz" alt="Application"> <br> <h4 class="text-dark">E-Commerce Application Development</h4><p>We provide companies with a competitive advantage in e-commerce by offering efficient mobile-focused solutions.</p></div></div>
                              <div class="col-lg-4 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/ec8.webp')}}" class="siconsiz" alt="Cart"> <br> <h4>E-Commerce Cart Development</h4><p>We provide feature-rich shopping carts that make it easy to sell your goods and boost your company's revenue.</p></div></div>
                              <div class="col-lg-4 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/ec9.webp')}}" class="siconsiz" alt="Payment"> <br> <h4>Custom E-Commerce Payment Gateway Integration</h4><p>To facilitate simple and secure online transactions, we integrate a number of payment gateways into your online business.</p></div></div>
                              <div class="col-lg-4 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/ec10.webp')}}" class="siconsiz" alt="Module"> <br> <h4>Plugin & Module Development</h4><p>With our premium plugins and modules, we enhance your e-cart's features and functionality.</p></div></div>
                              <div class="col-lg-4 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/ec11.webp')}}" class="siconsiz" alt="Open"> <br> <h4>Custom Open Source Development</h4><p>Utilising tools like Magento, Shopify, WooCommerce, etc., we create gorgeous and captivating customised solutions.</p></div></div>
                              <div class="col-lg-4 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/ec12.webp')}}" class="siconsiz" alt="Responsive"> <br> <h4>Responsive Shopping Website</h4><p>Website for Responsive Shopping, We offer solutions for the building of shopping carts that are affordable and easily accessible on a variety of devices, including tablets, smartphones, desktops, and iPads.</p></div></div>
                              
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
                                      <div class="dibgr text-center">
                                        <h2 class="text-capitalize text-dark mb-20"> Drive Surge of Quality Sales With Ecommerce Web Development Services </h2>
                                        <p class="mb-10 text-center">
                                            Contact our team today to discuss your ecommerce web development requirements and aspirations. 
                                        </p>
                                        @include('layouts.contatus')
                                    </div>
                                      
                                <h3 class="text-capitalize text-center mt-4 mb-20">Frequently Asked Question</h3>
                            <div class="accordion mb-4" id="accordionExample">
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                        Why is Ecommerce Web Development important for my business?
                                    </button>
                                  </h2>
                                  <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        E-commerce Web Development is essential because it enables you to tap into the global market, reach a wider audience, and operate a virtual storefront 24/7. A well-developed Ecommerce website enhances your brand's online presence, increases sales opportunities, and provides valuable insights into customer behaviour.

                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                        Can Digital Arabia customize Ecommerce platforms based on my preferences?

                                    </button>
                                  </h2>
                                  <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        Yes, Digital Arabia specializes in creating custom Ecommerce solutions that align with your brand identity and specific requirements. Whether you prefer WooCommerce, Shopify, Magento, or another platform, they have the expertise to customize and develop the platform that suits your business model.

                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                        How does Ecommerce Web Development contribute to SEO and online visibility?

                                    </button>
                                  </h2>
                                  <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        Ecommerce Web Development plays a role in SEO and online visibility by implementing SEO best practices such as optimizing product descriptions, URLs, meta tags, and images. This helps search engines understand your content better and improves your website's chances of ranking higher in search results.

                                    </div>
                                  </div>
                                </div>

                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                        Can I update and manage my Ecommerce website after it's launched?
                                    </button>
                                  </h2>
                                  <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        Yes, Digital Arabia provides content management systems that allow you to easily update and manage your Ecommerce website's content, products, and inventory. They also offer ongoing support and maintenance services to ensure your website remains up-to-date and secure.

                                    </div>
                                  </div>
                                </div>

                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingfour">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefour" aria-expanded="false" aria-controls="collapsefour">
                                        Can I integrate my existing inventory system with the Ecommerce website?
                                    </button>
                                  </h2>
                                  <div id="collapsefour" class="accordion-collapse collapse" aria-labelledby="headingfour" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        Yes, Digital Arabia can integrate your existing inventory management system with the Ecommerce website, allowing you to seamlessly manage and update product availability, track stock levels, and avoid overselling.

                                    </div>
                                  </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingfive">
                                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefive" aria-expanded="false" aria-controls="collapsefive">
                                        Can I offer discounts, coupons, and promotional offers on my Ecommerce website?

                                      </button>
                                    </h2>
                                    <div id="collapsefive" class="accordion-collapse collapse" aria-labelledby="headingfive" data-bs-parent="#accordionExample">
                                      <div class="accordion-body">
                                        yes, Digital Arabia can implement features that allow you to create and manage discounts, coupons, and promotional offers on your Ecommerce website. This enhances customer engagement and encourages sales.

                                      </div>
                                    </div>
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
                                <img src="{{asset('img/mob1.png')}}" alt="Request" class="mob">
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

