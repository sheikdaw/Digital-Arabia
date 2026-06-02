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
      "sameAs": [
        "https://www.linkedin.com/company/digitalarabia/"
      ]
    },

    {
      "@type": "Service",
      "@id": "https://www.digitalarabia.ae/social-media-marketing-in-dubai#service",
      "name": "Social Media Marketing Services in Dubai",
      "serviceType": "Social Media Marketing",
      "url": "https://www.digitalarabia.ae/social-media-marketing-in-dubai",
      "provider": {
        "@id": "https://www.digitalarabia.ae/#organization"
      },
      "areaServed": {
        "@type": "Place",
        "name": "Dubai, UAE"
      },
      "description": "Digital Arabia offers elite social media marketing services in Dubai for enhancing brand recognition and increasing revenues. Our tailored campaigns promote your business on relevant platforms, drive targeted traffic, and deliver measurable results."
    },

    {
      "@type": "WebPage",
      "@id": "https://www.digitalarabia.ae/social-media-marketing-in-dubai#webpage",
      "name": "Social Media Marketing Agency in Dubai",
      "url": "https://www.digitalarabia.ae/social-media-marketing-in-dubai",
      "description": "Digital Arabia offers social media marketing services in Dubai to enhance brand recognition and increase revenue.",
      "inLanguage": "en",
      "isPartOf": {
        "@type": "WebSite",
        "name": "Digital Arabia",
        "url": "https://www.digitalarabia.ae"
      },
      "about": {
        "@id": "https://www.digitalarabia.ae/social-media-marketing-in-dubai#service"
      },
      "breadcrumb": {
        "@id": "https://www.digitalarabia.ae/social-media-marketing-in-dubai#breadcrumb"
      }
    },

    {
      "@type": "BreadcrumbList",
      "@id": "https://www.digitalarabia.ae/social-media-marketing-in-dubai#breadcrumb",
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
          "name": "Social Media Marketing",
          "item": "https://www.digitalarabia.ae/social-media-marketing-in-dubai"
        }
      ]
    },

    {
      "@type": "FAQPage",
      "@id": "https://www.digitalarabia.ae/social-media-marketing-in-dubai#faq",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "How long does it take to see results from social media marketing?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Outcomes related to social media marketing strategies are dependent to a great extent on the set objectives and particular platforms employed. In general, one to two months are the periods within which one can start improving engagement and traffic through consistent social media marketing campaigns in Dubai."
          }
        },
        {
          "@type": "Question",
          "name": "How can social media marketing help my Dubai-based business?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Social media marketing in Dubai increases the awareness of the brand, keeps customers engaged, and helps in generating leads. With a properly planned strategy from a social media marketing agency in Dubai, businesses can strengthen their position in the competitive Dubai market and reach their target audience more effectively."
          }
        },
        {
          "@type": "Question",
          "name": "Which social platforms should I focus on for my business?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "This varies according to the sector and target market. Most of the time and often mandatory are social platforms such as Facebook, Instagram, and LinkedIn, especially when implementing social media marketing services in Dubai. Other platforms such as TikTok or Snapchat may be necessary for reaching a younger target group through specialized social media services in Dubai."
          }
        },
        {
          "@type": "Question",
          "name": "How can social media marketing increase my sales or leads?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "When aimed at the correct audience with captivating content, social media marketing in Dubai helps create and convert leads while increasing sales. A well-planned campaign supported by professional social media management Dubai strategies ensures better engagement and improved lead generation."
          }
        },
        {
          "@type": "Question",
          "name": "How much does social media marketing cost in Dubai?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Where appropriate, expenditure will vary based on your objectives, channels, and the depth of campaigns undertaken. Most social media marketing agency Dubai providers offer flexible pricing depending on the required social media marketing services in Dubai and the scale of the campaign."
          }
        },
        {
          "@type": "Question",
          "name": "How do you measure success in social media marketing?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "We measure success on several levels including engagement, traffic, conversions, and ROI. Professional social media management Dubai teams analyze these metrics regularly to evaluate the performance of social media marketing Dubai campaigns and improve future strategies."
          }
        },
        {
          "@type": "Question",
          "name": "What is the difference between organic and paid social media marketing?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Organic marketing focuses on no-cost techniques such as content writing and engagement strategies used in social media marketing in Dubai, whereas paid marketing refers to advertising campaigns designed to promote products to a bigger market within a short timeframe through targeted social media services Dubai campaigns."
          }
        }
      ]
    }

  ]
}
</script>

@endverbatim
@endsection
@section('content')
 <!-- ====== start header ====== -->
  <!-- ====== start header ====== -->
  <header class=" section-padding py-0 gfh border-1 style-1 ">
    <div class="container-fluid px-lg-5 px-2">
        <div class="content">
            <div class="row">
                
                <div class="col-lg-7 order-lg-1 order-2 pt-0 m-auto p-lg-0 p-3">
                    <div class="info">
                        <div class="section-head text-lg-start text-center">
  
                            <h1 class="mb-4 text-lg-start text-center">
                               Social Media Marketing Agency in Dubai
                            </h1>
                            
                            <div class="text mb-4 d-lg-inline-block d-none">
                                Take your business to the next level with our social media marketing agency in Dubai, providing advanced social media marketing services in Dubai. Establish your brand, connect with your prospects, and improve conversion rates with our professional assistance. Our customized strategies help to improve engagement, traffic, and conversions through effective social media marketing Dubai strategies.
                            </div>
                            <div class="row  d-lg-flex d-none">
                                <div class="col-lg-2 d-flex align-items-center"><a href="https://www.digitalarabia.ae/lead-generation-company-in-dubai"><img src="{{asset('img/ban9.webp')}}" class="img-fluid" alt="social media marketing agency in dubai"></a></div>
                                <div class="col-lg-2 d-flex align-items-center"><a href="https://www.digitalarabia.ae/tiktok-marketing"><img src="{{asset('img/ban10.webp')}}" class="img-fluid" alt="social media marketing agency in dubai"></a></div>
                                <div class="col-lg-2 d-flex align-items-center justify-content-center"><a href="https://www.digitalarabia.ae/twitter-marketing"><img src="{{asset('img/ban11.webp')}}" class="img-fluid" alt="social media marketing agency in dubai"></a></div>
                                <div class="col-lg-2"><a href="https://www.digitalarabia.ae/pay-per-click-advertising"><img src="{{asset('img/ban4.png')}}" class="img-fluid" alt="social media marketing agency in dubai"></a></div>
                            </div>
                            <div class="row  d-lg-flex d-none">
                                <div class="col-lg-2"><a href="https://www.digitalarabia.ae/facebook-marketing-agency-in-dubai"><img src="{{asset('img/ban5.png')}}" class="img-fluid" alt="social media marketing agency in dubai"></a></div>
                                <div class="col-lg-2"><a href="https://www.digitalarabia.ae/linkedin-marketing"><img src="{{asset('img/ban6.png')}}" class="img-fluid" alt="social media marketing agency in dubai"></a></div>
                                <div class="col-lg-2"><a href="https://www.digitalarabia.ae/youtube-marketing"><img src="{{asset('img/ban7.png')}}" class="img-fluid" alt="social media marketing agency in dubai"></a></div>
                                <div class="col-lg-2"><a href="https://www.digitalarabia.ae/social-media-marketing-in-dubai"><img src="{{asset('img/ban8.png')}}" class="img-fluid" alt="social media marketing agency in dubai"></a></div>
                            </div> 
                            
                            <a href="" data-bs-toggle="modal" data-bs-target=".ctaModal" class="btn  mkcta mt-3">Contact Us</a>
                        </div>
  
                       
  
                    </div>
                </div>
                <div class="col-lg-5 text-center order-1 p-lg-2 p-0">
                    
                       <!--<img src="{{asset('img/title2.gif')}}" class="img-fluid" alt="Website Design"></div> -->
                       
                       <iframe src="https://lottie.host/embed/f967db4d-51cb-4192-b0fb-878703d3ed31/FbVKKn7e6S.json" class="loito"></iframe>
                
                </div>
        </div>
    </div>
  
  </header>
  <section class="clients pt-5 style-5">
    <div class="section-head text-center mb-2 style-5">
    <h2>Trusted By Dubai’s Leading Brands</h2>
    <P class="text-center">Our social media marketing agency Dubai has worked with multiple businesses across industries, helping them strengthen their online presence with professional social media services in Dubai and data-driven campaigns.
</P>
    </div>
    <div class="content mb-4">
        <div class="clients-slider5">
            <div class="swiper-container">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <a href="#" class="img">
                            <img src="{{asset('img/logos/7.webp')}}" loading="lazy" alt="social media marketing agency in dubai">
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a href="#" class="img">
                            <img src="{{asset('img/logos/8.webp')}}" loading="lazy" alt="social media marketing agency in dubai">
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a href="#" class="img">
                            <img src="{{asset('img/logos/9.webp')}}" loading="lazy" alt="social media marketing agency in dubai">
                        </a>
                    </div>
                    
                    <div class="swiper-slide">
                        <a href="#" class="img">
                            <img src="{{asset('img/logos/10.webp')}}" loading="lazy" alt="social media marketing agency in dubai">
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a href="#" class="img">
                            <img src="{{asset('img/logos/blossomlogo.webp')}}" loading="lazy" alt="social media marketing agency in dubai">
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a href="#" class="img">
                            <img src="{{asset('img/logos/company.webp')}}" loading="lazy" alt="social media marketing agency in dubai">
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a href="#" class="img">
                            <img src="{{asset('img/logos/11.webp')}}" loading="lazy" alt="social media marketing agency in dubai">
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a href="#" class="img">
                            <img src="{{asset('img/logos/12.webp')}}" loading="lazy" alt="social media marketing agency in dubai">
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a href="#" class="img">
                            <img src="{{asset('img/logos/6.webp')}}" loading="lazy" alt="social media marketing agency in dubai">
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a href="#" class="img">
                            <img src="{{asset('img/logos/5.webp')}}" loading="lazy" alt="social media marketing agency in dubai">
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a href="#" class="img">
                            <img src="{{asset('img/logos/4.webp')}}" loading="lazy" alt="social media marketing agency in dubai">
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a href="#" class="img">
                            <img src="{{asset('img/logos/3.webp')}}" loading="lazy" alt="social media marketing agency in dubai">
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a href="#" class="img">
                            <img src="{{asset('img/logos/2.webp')}}" loading="lazy" alt="social media marketing agency in dubai">
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a href="#" class="img">
                            <img src="{{asset('img/logos/1.webp')}}" loading="lazy" alt="social media marketing agency in dubai">
                        </a>
                    </div>
                </div>
            </div>
        </div>
  
        
    </div>
   
    
  </section>
  <div class="px-lg-5 px-2 mt-5 mb-40 style-5">
    <div class="row">
        <div class="col-lg-6 mb-3 text-center">
          <iframe src="https://lottie.host/embed/1ba0bf1b-2ec8-41a8-af0b-1478cd08c046/uzW0cKab4U.json" class="loito"></iframe>
        </div>
        <div class="col-lg-6">
            <h2 class="mb-20">Increase Your Business Growth with Our Social Media Marketing Agency in Dubai
            </h2>
                <p class="">How about engaging the best social media marketing agency in Dubai? Digital Arabia is a trusted social media marketing agency offering elite social media marketing services in Dubai for enhancing brand recognition and increasing revenues.

                    <br><br>
                   We craft tailored social media marketing Dubai campaigns that will help promote your business on the most relevant platforms.

                    <br><br>
                   Regardless of whether you seek to reach out to more customers, improve the traffic on your website, or enhance your presence on the internet, you can always count on our expert team to lend a helping hand with strategic social media management Dubai solutions.

  <br><br>Our unique campaigns are all performance-oriented and are designed to deliver measurable results through professional social media services Dubai businesses trust.

                </p>
            <div class="col-lg-12 d-none d-lg-block px-3"><a href="" data-bs-toggle="modal" data-bs-target=".ctaModal" class="btn mkcta">Get a Free Consultation</a></div> 
        </div>
    </div>
        
    </div>
    <!-- ====== end clients ====== -->
    
    <section class="mb-3 mt-3 mt-lg-5 px-1 px-lg-5">
        <div class="container-fluid">
            <div class="row">
                <h2 class="text-center mb-4">Why Social Media Marketing is Important for Businesses in Dubai?
</h2>
                <p>In recent times, almost every business relies on social media marketing in Dubai to reach its audience. Dubai has a highly digital and tech-savvy population that actively uses social media platforms daily.
                    <br><br>
                    Channels such as Facebook, Instagram, and LinkedIn enable businesses to connect with consumers quickly. Our social media marketing agency Dubai enhances the popularity of your business and its products and services by building credibility over time.
                    <br><br>
                    Through professional social media management Dubai, we also encourage more interactions and bring highly targeted visitors to your website. Campaigns of this nature help businesses maximize their marketing investments.
                    <br><br>
                    By selecting the right platforms and implementing effective social media services in Dubai, your business can significantly improve online visibility and increase sales.
                    <br><br>
                    A well-planned social media marketing Dubai strategy gives your business a competitive edge. Dominate the competitive Dubai market with our expert social media marketing services in Dubai designed to deliver sustainable growth.
                </p>
            </div>
            
        </div>
    </section>
    
   
  
    <section class="prosa">
        <div class="container">
            <div class="row m-0 p-0">
                
                
               <div class="adslist">
                    <article>
                        <figure>
                            <img alt="social media marketing dubai" src="{{asset('img/smm2.webp')}}"><h3>Increased Brand Awareness</h3>
                        </figure>
                        <div class="dline"></div>
                        <div class="text-container">
                            <p>Utilize our marketing tools to enhance the outreach of your brand through strategic social media marketing in Dubai. Promotion across multiple social platforms expands your audience and increases brand exposure. Our professional social media services in Dubai help businesses create strong brand recognition and long-term visibility.</p>
                        </div>
                    </article>
                    <article>
                        <figure>
                            <img alt="social media marketing dubai" src="{{asset('img/smm3.webp')}}"><h3>Build Customer Trust and Fidelity</h3>
                        </figure>
                        <div class="dline"></div>
                        <div class="text-container">
                            <p>Consistently interacting with users through effective social media management in Dubai strengthens customer relationships. By regularly sharing valuable information and responding to users, businesses can build trust and long-term loyalty. Our social media marketing agency Dubai ensures your audience remains engaged with your brand.</p>
                        </div>
                    </article>
                    <article>
                        <figure>
                            <img alt="social media marketing dubai" src="{{asset('img/smm4.webp')}}"><h3>Enhanced Customer Engagement</h3>
                        </figure>
                        <div class="dline"></div>
                        <div class="text-container">
                            <p>Enhance engagement by sharing engaging and entertaining content through professional social media marketing campaigns in Dubai. Interactive posts, stories, and comments help maintain communication with your audience. Through strategic social media services in Dubai, we help businesses build meaningful relationships with their followers.</p>
                        </div>
                    </article>
                    <article>
                        <figure>
                            <img alt="social media marketing dubai" src="{{asset('img/smm5.webp')}}"><h3>Improved Website Traffic</h3>
                        </figure>
                        <div class="dline"></div>
                        <div class="text-container">
                            <p>Advertise your website effectively using carefully designed social media marketing services in Dubai that drive relevant traffic. Our social media marketing agency in Dubai targets the right audiences, increases clicks, and encourages visitors to explore your website.</p>
                        </div>
                    </article>
                    <article>
                        <figure>
                            <img alt="social media marketing dubai" src="{{asset('img/smm6.webp')}}"><h3>Higher Conversion Rates</h3>
                        </figure>
                        <div class="dline"></div>
                        <div class="text-container">
                            <p>Leverage data-driven social media marketing Dubai strategies to convert social media engagement into sales. Our experienced social media marketing agency Dubai focuses on optimizing campaigns, content, and offers to improve conversions and maximize ROI. </p>
                        </div>
                    </article>
                    <article>
                        <figure>
                            <img alt="social media marketing dubai" src="{{asset('img/smm7.webp')}}"><h3>Cost Effective Marketing</h3>
                        </figure>
                        <div class="dline"></div>
                        <div class="text-container">
                            <p>Our customized social media marketing services in Dubai deliver remarkable results without exceeding your budget. As an experienced social media marketing agency, we implement cost-effective social media services Dubai businesses rely on to achieve the best ROI. </p>
                        </div>
                    </article>
                    <!--<article>-->
                    <!--    <figure>-->
                    <!--        <img alt="social media marketing dubai" src="{{asset('img/smm8.webp')}}"><h3>Results-Oriented Campaigns</h3>-->
                    <!--    </figure>-->
                    <!--    <div class="dline"></div>-->
                    <!--    <div class="text-container">-->
                    <!--        <p>We create campaigns that correspond to the goals of your business. Our techniques guarantee measurable results and development. Having ensured your priorities, we pattern the campaigns in such a way that they are successful and relevant to your organization's needs. </p>-->
                    <!--    </div>-->
                    <!--</article>-->

                </div>
    
                
                
            </div>
        </div>
    </section>
  
    <section class="prosa">
      <div class="container-fluid p-3">
          <div class="row m-0 p-0">
              <div class="section-head text-center mb-3 mb-lg-2">
                  
                  <h2 class="wow text-center fadeInUp">
                    How We Implement Social Media Marketing for Your Business
  
                  </h2>
                  
              </div>
              {{-- new --}}
  
              <ul class="infoGraphic"> 
                <li>
                  <div class="numberWrap">
                    <div class="number fontColor1">1</div>
                    <div class="coverWrap">
                      <div class="numberCover"></div>
                    </div>
                  </div>
                  <div class="content">
                    
                    <p class="h2s">Social Media Setup</p>
                    <p class="text-start">We create and set up professional profiles as part of our social media services, ensuring your brand looks credible and appealing to your target audience.

                    </p>
                  </div>
                </li>
                <li>
                  <div class="numberWrap">
                    <div class="number fontColor2">2</div>
                    <div class="coverWrap">
                      <div class="numberCover"></div>
                    </div>
                  </div>
                  <div class="content">
                    
                    <p class="h2s">Customized Profiles</p>
                    <p class="text-start">We include all essential business details in your profile to enhance user interaction and improve search visibility through strategic social media management in Dubai.</p>
                  </div>
                </li>
                <li>
                  <div class="numberWrap">
                    <div class="number  fontColor3">3</div>
                    <div class="coverWrap">
                      <div class="numberCover"></div>
                    </div>
                  </div>
                  <div class="content">
                    
                    <p class="h2s">Regularly Update Services
                    </p>
                    <p class="text-start">We maintain your profiles by posting engaging content, updates, and offers as part of our ongoing social media services in Dubai.
                    </p>
                  </div>
                </li>
                <li>
                  <div class="numberWrap">
                    <div class="number  fontColor4">4</div>
                    <div class="coverWrap">
                      <div class="numberCover"></div>
                    </div>
                  </div>
                  <div class="content">
                    
                    <p class="h2s">Increasing Likes</p>
                    <p class="text-start">Our team implements advanced social media marketing Dubai techniques to increase likes, reach, and overall engagement on your posts.

                    </p>
                  </div>
                </li>
                <li>
                  <div class="numberWrap">
                    <div class="number  fontColor5">5</div>
                    <div class="coverWrap">
                      <div class="numberCover"></div>
                    </div>
                  </div>
                  <div class="content">
                    
                    <p class="h2s">Create Business Group</p>
                    <p class="text-start">As part of our social media marketing services in Dubai, we create relevant communities and groups to help customers interact and share experiences.</p>
                  </div>
                </li>
                <li>
                    <div class="numberWrap">
                      <div class="number  fontColor1">6</div>
                      <div class="coverWrap">
                        <div class="numberCover"></div>
                      </div>
                    </div>
                    <div class="content">
                      
                      <p class="h2s">Joining Related Groups</p>
                      <p class="text-start">We connect your brand with relevant industry groups to strengthen visibility through targeted social media services Dubai.
                        </p>
                    </div>
                  </li>

                  <li>
                    <div class="numberWrap">
                      <div class="number  fontColor2">7</div>
                      <div class="coverWrap">
                        <div class="numberCover"></div>
                      </div>
                    </div>
                    <div class="content">
                      
                      <p class="h2s">Follows Notification</p>
                      <p class="text-start">Our social media management Dubai team monitors all notifications and interactions to ensure quick responses and better engagement.

                        </p>
                    </div>
                  </li>

                  <li>
                    <div class="numberWrap">
                      <div class="number  fontColor3">8</div>
                      <div class="coverWrap">
                        <div class="numberCover"></div>
                      </div>
                    </div>
                    <div class="content">
                      
                      <p class="h2s">Increase Reviews</p>
                      <p class="text-start">Encouraging positive reviews is a major part of our social media marketing agency Dubai strategy, helping businesses build credibility and attract new customers.
                        </p>
                    </div>
                  </li>
               
              </ul>
  
              {{-- end new --}}
              
  
              
              
              
              
  
              
              
          </div>
      </div>
  </section>
    
  <main class="services-page style-5">



    <!-- ====== start features ====== -->
    <section class="features section-padding pt-10 style-5">
        <div class="container-fluid px-2 px-lg-5">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="section-head text-center mb-60 style-5">
                        <h2 class="mb-20 text-white"> Our Social Media Marketing Services Include </h2>

                    </div>
                </div>
            </div>
            <div class="content">
                <div class="row">
                    <div class="col-lg-4">
                        <a href="{{ url('facebook-marketing-agency-in-dubai')}}" class="features-card mb-30 style-5">
                            <div class="icon">
                                <img src="{{asset('img/servicesimg/facebook.jpg')}}" alt="social media marketing dubai">
                            </div>
                            <div class="info">
                                <h5 class="card-title">
                                    Facebook Marketing
                                </h5>
                                <p class="text">
                                    Our Facebook marketing services allow for effective interaction with the target audience, enhancement of brand awareness, and increase of conversions. As part of our social media marketing services in Dubai, we design creative posts, manage advertising campaigns, and measure their results to optimize the performance. Our social media marketing agency in Dubai ensures your brand reaches the right audience through effective Facebook strategies.

                                </p>
                                <span class="mklj">Read more</span>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-4">
                        <a href="{{ url('linkedin-marketing')}}" class="features-card mb-30 style-5">
                            <div class="icon">
                                <img src="{{asset('img/servicesimg/linkedin.jpg')}}" alt="social media marketing dubai">
                            </div>
                            <div class="info">
                                <h5 class="card-title">
                                    Linked In Marketing
                                </h5>
                                <p class="text">
                                    Increase your corporate visibility with the help of our active and effective marketing strategies, based on the unique features that LinkedIn gives you. As part of our social media marketing in Dubai, we focus on targeted interaction, building social content networks and campaigns, and finally by efficient working lead generation. Our social media management Dubai experts help businesses grow professionally on LinkedIn.

                                </p>
                                <span class="mklj">Read more</span>
                            </div>
                        </a>
                    </div>
                    
                    <div class="col-lg-4">
                        <a href="{{ url('instagram-marketing')}}" class="features-card mb-30 style-5">
                            <div class="icon">
                                <img src="{{asset('img/servicesimg/instagram.jpg')}}" alt="social media marketing dubai">
                            </div>
                            <div class="info">
                                <h5 class="card-title">
                                    Instagram Marketing
                                </h5>
                                <p class="text">
                                    Moving on to our Instagram marketing services, we offer the development of beautiful images and stories for your target audiences, all to attract their eyes. Our major activities include working on engagement, growing the number of followers, and bringing people closer to making purchases. These strategies are an essential part of our social media marketing Dubai campaigns designed to increase engagement and brand awareness.

                                </p>
                                <span class="mklj">Read more</span>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-4">
                        <a href="{{ url('twitter-marketing')}}" class="features-card mb-30 style-5">
                            <div class="icon">
                                <img src="{{asset('img/servicesimg/twitter.jpg')}}" alt="social media marketing dubai">
                            </div>
                            <div class="info">
                                <h5 class="card-title">
                                    Twitter Marketing
                                </h5>
                                <p class="text">
                                    Engage in Twitter Marketing Services that are powered by real-time conversations. With us, you will be able to compose effective tweets, control your brand's image, and engage in conversations that will promote traffic as well as customer loyalty. Our social media services in Dubai help brands use Twitter effectively for communication and engagement.

                                </p>
                                <span class="mklj">Read more</span>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-4">
                        <a href="{{ url('youtube-marketing')}}" class="features-card mb-30 mb-lg-0 style-5">
                            <div class="icon">
                                <img src="{{asset('img/servicesimg/youtube.jpg')}}" alt="social media marketing dubai">
                            </div>
                            <div class="info">
                                <h5 class="card-title">
                                    Youtube Marketing
                                </h5>
                                <p class="text">
                                    Utilize our YouTube advertising services to reach a larger population. From creation of content in the form of videos to optimization, we make sure that your brand gets as much reach and engagement as possible on the largest video-sharing platform. These campaigns are managed by our social media marketing agency Dubai team to ensure maximum visibility.

                                </p>
                                <span class="mklj">Read more</span>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-4">
                        <a href="{{ url('tiktok-marketing')}}" class="features-card mb-30 mb-lg-0 style-5">
                            <div class="icon">
                                <img src="{{asset('img/servicesimg/tiktok.jpg')}}" alt="social media marketing dubai">
                            </div>
                            <div class="info">
                                <h5 class="card-title">
                                    Tiktok Marketing
                                </h5>
                                <p class="text">
                                    Utilizing different marketing techniques will help to capitalize on the strength inherent in the growth of TikTok. We produce dynamic content that is well-suited for the needs of your audience and gets people's attention thus promoting the brand. Our social media marketing services in Dubai help businesses reach younger audiences effectively through TikTok campaigns.
                                </p>
                                <span class="mklj">Read more</span>
                            </div>
                        </a>
                    </div>
                    
                    <div class="col-lg-4">
                        <a href="{{ url('lead-generation-company-in-dubai')}}" class="features-card mb-30 mb-lg-0 style-5">
                            <div class="icon">
                                <img src="{{asset('img/servicesimg/leadgeneration.jpg')}}" alt="social media marketing dubai">
                            </div>
                            <div class="info">
                                <h5 class="card-title">
                                    Lead Generation
                                </h5>
                                <p class="text">
                                    Our methods for lead generation using social media include the use of various social media ad strategies to draw in qualified leads. We aim to assist you in converting these prospects by organizing and delivering targeted materials along with timely calls to action. This is a core part of our social media marketing Dubai strategy designed to generate high-quality leads.

                                </p>
                                <span class="mklj">Read more</span>
                            </div>
                        </a>
                    </div>
                    
                    
                    
                    <div class="col-lg-4">
                        <a href="{{ url('influncer-marketing-agency-dubai')}}" class="features-card style-5">
                            <div class="icon">
                                <img src="{{asset('img/servicesimg/influncer.jpg')}}" alt="social media marketing dubai">
                            </div>
                            <div class="info">
                                <h5 class="card-title">
                                    Influencer Marketing
                                </h5>
                                <p class="text">
                                    Seek the support of credible sources rather than relying on the popularity of the brand alone. This is where the power of Influencer marketing comes in handy as it incorporates the use of influencer campaigns within the appropriate context to enhance engagement and promote the brand. Our social media marketing agency in Dubai connects brands with the right influencers to strengthen their presence.

                                </p>
                                <span class="mklj">Read more</span>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-4">
                        <a href="{{ url('snapchat-marketing')}}" class="features-card mb-30 mb-lg-0 style-5">
                            <div class="icon">
                                <img src="{{asset('img/servicesimg/snap.jpg')}}" alt="social media marketing dubai">
                            </div>
                            <div class="info">
                                <h5 class="card-title">
                                    Snap Chat Marketing
                                </h5>
                                <p class="text">
                                    We make appealing stories and ads exploiting the virality of the platform. With captivating campaigns, we assist you in reaching younger audiences and creating affinity for your brand. Our social media services Dubai team creates engaging Snapchat campaigns to increase brand interaction and awareness.
                                </p>
                                <span class="mklj">Read more</span>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
  
  {{-- n --}}
  
  <section class="py-4">
    <div class="section-head text-center mb-60 style-5">
      <h2 class="mb-20 ">How We Work?</span> </h2>
      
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
          <input type="radio" name="slider" id="aboutaa">
          <div class="list">
            <label for="home" class="home">
              
              <span class="title"> Audit & Research </span>
            </label>
            <label for="sblog" class="sblog">
             
              <span class="title">Strategy Development </span>
            </label>
            <label for="help" class="help">
              
              <span class="title">Content Creation</span>
            </label>
            <label for="code" class="code">
              
              <span class="title">Campaign Execution</span>
            </label>
            <label for="about" class="about">
              
              <span class="title">Engagement & Monitoring</span>
            </label>
            <label for="abouta" class="abouta">
              
                <span class="title">Analytics & Optimization</span>
            </label>
            <label for="aboutaa" class="aboutaa">
              
                <span class="title">Reporting</span>
            </label>
           
            <div class="slider"></div>
          </div>
          <div class="text-content">
            <div class="home text">
              <img src="{{asset('img/mks1.webp')}}" alt="social media management dubai">
              <div class="title">Audit & Research </div>
              <p>We start by analyzing your current social media presence, studying your audience, competitors, and industry trends. This helps us identify strengths, weaknesses, and opportunities.
                </p>
              
            </div>
            <div class="sblog text">
              <img src="{{asset('img/mks2.webp')}}" alt="social media management dubai">
              <div class="title">Strategy Development </div>
              <p>Based on the audit, we create a tailored social media strategy. This includes content planning, platform selection, and defining clear goals like brand awareness, lead generation, or engagement.
                </p>
              
            </div>
            <div class="help text">
              <img src="{{asset('img/mks3.webp')}}" alt="social media management dubai">
              <div class="title">Content Creation</div>
              <p>Our creative team designs high-quality, engaging content that resonates with your target audience. From graphics to videos, we craft posts that align with your brand’s voice and objectives.
              </p>
              
            </div>
            <div class="code text">
              <img src="{{asset('img/mks4.webp')}}" alt="social media management dubai">
              <div class="title">Campaign Execution</div>
              <p>We implement the strategy by scheduling and publishing content across chosen social media platforms. We also run targeted ad campaigns to maximize reach and results.</p>
              
            </div>
            <div class="about text">
              <img src="{{asset('img/mks5.webp')}}" alt="social media management dubai">
              <div class="title">Engagement & Monitoring</div>
              <p> We actively monitor your accounts, respond to interactions, and foster meaningful conversations with your audience to maintain engagement.</p>
              
            </div>

            <div class="abouta text">
                <img src="{{asset('img/mks6.webp')}}" alt="social media management dubai">
                <div class="title">Analytics & Optimization</div>
                <p> Using analytics tools, we track performance metrics like reach, engagement, and conversions. We continuously refine the strategy to improve results and adapt to changing trends.
                </p>
                
            </div>
            <div class="aboutaa text">
                <img src="{{asset('img/mks7.webp')}}" alt="social media management dubai">
                <div class="title">Reporting</div>
                <p> Finally, we provide detailed reports on the campaign’s success, offering insights and suggestions for further growth.</p>
                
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

  <section class="golddis">
    <div class="text-center mb-20 style-5">
      <h2 class="mt-40 ">Case Studies </h2>
      
    </div>
    <div class="container pt-2 pb-2 px-4">
      <div class="row">
        
        <div class="col-lg-12">
          <!-- ====== start portfolio ====== -->
    <section class="py-3 ">
      
          
          <div class=" wow fadeIn slow">
              <div class="portfolioslideraa">
                  <div class="swiper-container">
                      <div class="swiper-wrapper">
                          <div class="swiper-slide">
                              <div class="pt-5 mt-5">
                                <div class="row">
                                  <div class="col-lg-6 d-flex flex-column justify-content-center">
                                    <h3 class="mb-3">Blossom Dry Cleaners</h3>
                                    <p>
                                      Blossom Dry Cleaners is a laundry service in Dubai with over 20 years of experience that aims to increase its brand visibility, followers, and leads through social media. We have successfully increased their business visibility by 56%, gained over 1,000 followers, and boosted leads and referral traffic.
                                    </p>
                                    {{-- <a href="https://www.instagram.com/blossomdrycleaners/" class="btn mkcta" target="_blank" rel="nofollow">Instagram</a> --}}
                                  </div>
                                  <div class="col-lg-6">
                                    <img src="{{asset('img/ph3.webp')}}" alt="social media management dubai">
                                  </div>
                                </div>
                              </div>
                          </div>

                          <div class="swiper-slide">
                            <div class="pt-5 mt-5">
                              <div class="row">
                                <div class="col-lg-6 d-flex flex-column justify-content-center">
                                  <h3 class="mb-3">Dima Laundry</h3>
                                  <p>
                                    With over 21 years of experience, Dima is running professional laundry services across Dubai. Their main aim is to increase brand visibility among their target audience, as well as website traffic, followers, and conversions on Facebook and Instagram. We are running social media marketing campaigns, creating attractive social posts, and implementing paid ads, which have increased their business visibility by 63%, gained over 5,000 followers, and boosted leads and referral traffic.
                                  </p>
                                  {{-- <a href="https://www.instagram.com/dima_laundry_dubai/" class="btn mkcta" target="_blank" rel="nofollow">Instagram</a> --}}
                                </div>
                                <div class="col-lg-6">
                                    <img src="{{asset('img/ph2.webp')}}" alt="social media management dubai">
                                  </div>

                              </div>
                            </div>  
                          </div>

                          <div class="swiper-slide">
                            <div class="pt-5 mt-5">
                              <div class="row">
                                <div class="col-lg-6 d-flex flex-column justify-content-center">
                                  <h3 class="mb-3">Brand Care</h3>
                                  <p>
                                    Brand Care is a newly started laundry company in Dubai. They aim to promote their services to their target audience and convert them into leads. We are increasing their business visibility, website traffic, followers, and leads through our social media marketing services.
                                  </p>
                                  {{-- <a href="https://www.instagram.com/brandcarelaundry/" class="btn mkcta" target="_blank" rel="nofollow">Instagram</a> --}}
                                </div>
                                <div class="col-lg-6">
                                    <img src="{{asset('img/ph1.webp')}}" alt="social media management dubai">
                                </div>
                              </div>
                            </div>  
                          </div>
                          
                          
                      </div>
                  </div>

                  <!-- ====== slider pagination ====== -->
                  
                  <!-- ====== slider navigation ====== -->
                  
              </div>
              
          </div>
     

  </section>
  <!-- ====== end portfolio ====== -->
        </div>
        
      </div>
    </div>
  </section>
  
  <section class="isn">
    <div class="container">
        <div class="row">
            <div class="section-head text-center mb-2  style-5">
                <h2 class="mb-20"> Industries We Serve</h2>
                
            </div>
            <div class="col-lg-3 col-6 p-1 mb-1">
                <div class="isbx">
                    <a href="{{url('realestate')}}">
                        <img src="{{asset('img/i8.webp')}}" loading="lazy" class="hitsw mb-4" alt="social media management dubai">
                        <p class="spock text-center">Realestate</p>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-6 p-1 mb-1">
                <div class="isbx">
                    <a href="{{url('healthcare')}}">
                        <img src="{{asset('img/i7.webp')}}" loading="lazy" class="hitsw mb-4" alt="social media management dubai">
                        <p class="spock text-center">Healthcare</p>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-6 p-1 mb-1">
                <div class="isbx">
                    <a href="{{url('ecommerce')}}">
                        <img src="{{asset('img/i4.webp')}}"  loading="lazy" class="hitsw mb-4" alt="social media management dubai">
                        <p class="spock text-center">E-Commerce</p>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-6 p-1 mb-1">
                <div class="isbx">
                    <a href="{{url('b2b-marketing')}}">
                        <img src="{{asset('img/i2.webp')}}" loading="lazy" class="hitsw mb-4" alt="social media management dubai">
                        <p class="spock text-center">B2B Marketing</p>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 p-1 col-6 mb-1">
                
                    <div class="isbx">
                        <a href="{{url('automotive')}}">
                            <img src="{{asset('img/i1.webp')}}" loading="lazy" class="hitsw mb-4" alt="social media management dubai">
                            <p class="spock text-center">Automotive</p>
                        </a>
                    </div>
                
            </div>
            
            <div class="col-lg-3 col-6 p-1 mb-1">
                <div class="isbx">
                    <a href="{{url('education')}}">
                            <img src="{{asset('img/i3.webp')}}" loading="lazy" class="hitsw mb-2 mt-2" alt="social media management dubai">
                        <p class="spock text-center" class="mt-1">Education</p>
                    </a>
                </div>
            </div>
            
            <div class="col-lg-3 col-6 p-1 mb-1">
                <div class="isbx">
                    <a href="{{url('manufacturing')}}">
                        <img src="{{asset('img/i5.webp')}}" loading="lazy" class="hitsw mb-4" alt="social media management dubai">
                        <p class="spock text-center">Manufacturing</p>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-6 p-1 mb-1">
                <div class="isbx">
                    <a href="{{url('retail-brands')}}">
                        <img src="{{asset('img/i6.webp')}}" loading="lazy" class="hitsw mb-4" alt="social media management dubai">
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
                              How long does it take to see results from social media marketing?
                            </button>
                        </h4>
                        <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                              Outcomes related to social media marketing strategies are dependent to a great extent on the set objectives and particular platforms employed. In general, one to two months are the periods within which one can start improving engagement and traffic through consistent social media marketing campaigns in Dubai.
                            </div>
                        </div>
                        </div>
                        <div class="accordion-item">
                        <h4 class="accordion-header" id="headingTwo">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                              How can social media marketing help my Dubai-based business?
                            </button>
                        </h4>
                        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                              Social media marketing in Dubai increases the awareness of the brand, keeps customers engaged, and helps in generating leads. With a properly planned strategy from a social media marketing agency in Dubai, businesses can strengthen their position in the competitive Dubai market and reach their target audience more effectively.
                            </div>
                        </div>
                        </div>
                        <div class="accordion-item">
                        <h4 class="accordion-header" id="headingThree">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                              Which social platforms should I focus on for my business?
                            </button>
                        </h4>
                        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                              This varies according to the sector and target market. Most of the time and often mandatory are social platforms such as Facebook, Instagram, and LinkedIn, especially when implementing social media marketing services in Dubai. Other platforms such as TikTok or Snapchat may be necessary for reaching a younger target group through specialized social media services in Dubai.

                            </div>
                        </div>
                        </div>
    
                        <div class="accordion-item">
                            <h4 class="accordion-header" id="headingfor">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefor" aria-expanded="false" aria-controls="collapsefor">
                                  How can social media marketing increase my sales or leads?
                                </button>
                            </h4>
                            <div id="collapsefor" class="accordion-collapse collapse" aria-labelledby="headingfor" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                  When aimed at the correct audience with captivating content, social media marketing in Dubai helps create and convert leads while increasing sales. A well-planned campaign supported by professional social media management Dubai strategies ensures better engagement and improved lead generation.
   
                                </div>
                            </div>
                        </div>
    
                        {{-- n --}}
    
                        <div class="accordion-item">
                            <h4 class="accordion-header" id="headingfore">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefore" aria-expanded="false" aria-controls="collapsefore">
                                  How much does social media marketing cost in Dubai?
                                </button>
                            </h4>
                            <div id="collapsefore" class="accordion-collapse collapse" aria-labelledby="headingfore" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                  Where appropriate, expenditure will vary based on your objectives, channels, and the depth of campaigns undertaken. Most social media marketing agency Dubai providers offer flexible pricing depending on the required social media marketing services in Dubai and the scale of the campaign.
                                </div>
                            </div>
                        </div>
    
                        <div class="accordion-item">
                            <h4 class="accordion-header" id="headingforr">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseforr" aria-expanded="false" aria-controls="collapseforr">
                                  How do you measure success in social media marketing?
                                </button>
                            </h4>
                            <div id="collapseforr" class="accordion-collapse collapse" aria-labelledby="headingforr" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                  We measure success on several levels including engagement, traffic, conversions, and ROI. Professional social media management Dubai teams analyze these metrics regularly to evaluate the performance of social media marketing Dubai campaigns and improve future strategies.

                                </div>
                            </div>
                        </div>
    
                        <div class="accordion-item">
                            <h4 class="accordion-header" id="headingfort">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefort" aria-expanded="false" aria-controls="collapsefort">
                                  What is the difference between organic and paid social media marketing?
                                </button>
                            </h4>
                            <div id="collapsefort" class="accordion-collapse collapse" aria-labelledby="headingfort" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                  Organic marketing focuses on no-cost techniques such as content writing and engagement strategies used in social media marketing in Dubai, whereas paid marketing refers to advertising campaigns designed to promote products to a bigger market within a short timeframe through targeted social media services Dubai campaigns.
                                </div>
                            </div>
                        </div>
    
                        
                        
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    
    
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
                                    <img src="{{asset('img/te1.png')}}" loading="lazy"  height="70px" alt="Digital marketing agency">
                                    <div>
                                    <p class="asfvc">Saheer Muhammed </p>
                                    <div class="citp">Marketing Head, j20sports</div>
                                    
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
                                    <img src="{{asset('img/te2.png')}}" loading="lazy"  height="70px" alt="Digital marketing agency">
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
                                    <img src="{{asset('img/ts1.webp')}}" loading="lazy"  height="70px" alt="Digital marketing agency">
                                    <div>
                                    <p class="asfvc">JACQUES HANNA </p>
                                    <div class="citp">Founder, Jacques La Coupe - Dubai</div>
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
                                        <img src="{{asset('img/ts2.webp')}}" height="70px" loading="lazy" alt="Digital marketing agency">
                                    <div>
                                     <p class="asfvc">IBRAHIM BERCHHAWALA</p>
                                    <div class="citp">Director, Infinite Creations - Dubai</div>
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
                                        <img src="{{asset('img/ts3.webp')}}" height="70px" loading="lazy" alt="Digital marketing agency">
                                    <div>
                                     <p class="asfvc">Vilas G V</p>
                                    <div class="citp">Digital Marketing Head, DoJoin - Dubai</div>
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
                                        <img src="{{asset('img/trevi.png')}}" height="70px" loading="lazy" alt="Digital marketing agency">
                                    <div>
                                    <p class="asfvc">JOSEPH LAMERA</p>
                                    <div class="citp">Executive Director, Trevi Group, Dubai</div>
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
                                        <img src="{{asset('img/ste5.png')}}" height="70px" loading="lazy" alt="Digital marketing agency">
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
                    <!--<div class="swiper-button-next"></div>-->
                    <!--<div class="swiper-button-prev"></div>-->
                </div>
            </div>

            
        </div>

    </section>

  <!-- ====== end testimonials ====== -->
    
    
    
    
    
        
    
           
    
    </main>
        <!--End-Contents-->




@endsection