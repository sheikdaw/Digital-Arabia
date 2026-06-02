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
      "description": "A digital marketing agency in Dubai providing SEO, PPC, social media marketing, and web development services.",
      "sameAs": [
        "https://www.linkedin.com/company/digitalarabia/"
      ]
    },

    {
      "@type": "Service",
      "@id": "https://www.digitalarabia.ae/seo-company-dubai#service",
      "name": "SEO Services in Dubai",
      "serviceType": "Search Engine Optimization",
      "url": "https://www.digitalarabia.ae/seo-company-dubai",
      "provider": {
        "@id": "https://www.digitalarabia.ae/#organization"
      },
      "areaServed": {
        "@type": "Place",
        "name": "Dubai, UAE"
      },
      "description": "Digital Arabia is a results-driven SEO company in Dubai offering best SEO solutions to businesses across the Middle East. We use Google's best practices to increase website traffic, sales, and business growth affordably."
    },

    {
      "@type": "WebPage",
      "@id": "https://www.digitalarabia.ae/seo-company-dubai#webpage",
      "name": "SEO Company in Dubai | Top SEO Agency in Dubai",
      "url": "https://www.digitalarabia.ae/seo-company-dubai",
      "description": "Digital Arabia is a result-oriented SEO company in Dubai offering proven strategies to increase rankings and traffic. Partner with our leading SEO agency to achieve 1st position on Google.",
      "inLanguage": "en",
      "isPartOf": {
        "@type": "WebSite",
        "name": "Digital Arabia",
        "url": "https://www.digitalarabia.ae"
      },
      "about": {
        "@id": "https://www.digitalarabia.ae/seo-company-dubai#service"
      },
      "breadcrumb": {
        "@id": "https://www.digitalarabia.ae/seo-company-dubai#breadcrumb"
      }
    },

    {
      "@type": "BreadcrumbList",
      "@id": "https://www.digitalarabia.ae/seo-company-dubai#breadcrumb",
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
          "name": "SEO Company in Dubai",
          "item": "https://www.digitalarabia.ae/seo-company-dubai"
        }
      ]
    },

    {
      "@type": "FAQPage",
      "@id": "https://www.digitalarabia.ae/seo-company-dubai#faq",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "How long will it take to see results from SEO?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "SEO improvements can take anywhere from 3 to 6 months to become evident. Timelines will differ because of factors such as competition, quality of the website, and strategic implementation."
          }
        },
        {
          "@type": "Question",
          "name": "What SEO strategies do you use to improve rankings?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Our approach includes both on-page and off-page optimization strategies such as researching keywords and optimizing content for them, link building, working on technical aspects of SEO, and local SEO as well. All of these help in enhancing the position of your website in the search engine result pages."
          }
        },
        {
          "@type": "Question",
          "name": "Can you guarantee first-page rankings?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "While no agency can guarantee first-page rankings, we practice enhancing your website using effective SEO strategies. Our focus is on achieving steady growth that provides long-term dividends and conversion traffic."
          }
        },
        {
          "@type": "Question",
          "name": "How much does SEO cost in Dubai?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "SEO services in Dubai typically range from AED 2,000 to AED 15,000 per month depending on project scope, competitiveness, and required services. We offer tailored SEO packages for different business strategies and budgets."
          }
        },
        {
          "@type": "Question",
          "name": "Is SEO a one-time service, or does it require ongoing work?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "SEO is not a one-off activity; it requires continual updating, monitoring, and adjustments to maintain or achieve high rankings. Ongoing optimization, link building, and algorithm adaptation are essential for long-term goals."
          }
        },
        {
          "@type": "Question",
          "name": "Why does my website or business need SEO?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "SEO increases your website's search engine rank, resulting in more traffic, business brand growth, and potential clients. It is crucial for competing online and building an effective web presence."
          }
        },
        {
          "@type": "Question",
          "name": "What results can I expect from your SEO services?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Our SEO services deliver higher search rankings, more visitors, better engagement, and increased conversions. Our approaches are designed to achieve observable outcomes that help grow your organization and web representation."
          }
        },
        {
          "@type": "Question",
          "name": "How many keywords do you target for my website?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "We typically target 5-20 primary and secondary keywords depending on your market. The focus is on relevant, traffic-driven search phrases to bring qualified leads to your website."
          }
        },
        {
          "@type": "Question",
          "name": "Do you provide SEO services with website designing?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes, we offer SEO-friendly web designing services. While designing a website, we implement SEO methods to ensure the website is search engine friendly from the beginning, improving load speed, mobile accessibility, and user interface design."
          }
        },
        {
          "@type": "Question",
          "name": "I've been doing SEO for my website but I'm not seeing results. Can you help?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Absolutely! We will assess your existing SEO activities and devise a strategy to achieve better results. Our efforts focus on resolving technical problems, content optimization, and acquiring quality backlinks."
          }
        },
        {
          "@type": "Question",
          "name": "How do you determine the best keywords for my business?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "We conduct in-depth keyword research driven by search volume, competition, and relevance to your business. We also analyze user behaviors and market dynamics to select keywords that bring the right visitors aligned with your business objectives."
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
 <header class=" section-padding bdgrsa bgsobg border-1 style-1 ">
  <div class="container">
      <div class="content">
          <div class="row">
              
              <div class="col-lg-12 text-center m-auto p-lg-0 p-3">
                  <div class="info">
                      <div class="section-head mt-4 mb-4">

                          
                          <h1 class="text-center abnbt">Top SEO Company in Dubai to Help You<br> <span>Achieve 1st Position </span> on Google</h1>
                          
                         
                          
                          
                          
                          
                          <div class="text  d-none d-lg-block mt-2">
                            Partner with our leading SEO company in Dubai to get higher ranking results, website traffic, and better quality leads on Google. We build trust with our customers not by words but by results. Whether your enterprise is big or small, Digital Arabia specializes in providing top-notch SEO services Dubai tailored to your business goals.

                          </div>
                          <a href="" data-bs-toggle="modal" data-bs-target=".ctaModal" class="btn mkcta d-none d-lg-inline-block mt-4">Contact Us</a>
                          
                          <a href="" data-bs-toggle="modal" data-bs-target=".ctaModal" class="btn btnylo d-inline-block d-lg-none mt-4">Contact Us</a>
                          
                          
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

              <div class="swiper-slide">
                <div class="info">
                    <div class="section-head">

                        <p class="spltowww text-start mb-0">Hussain Lootah & Associates</p>
                         <p class="">
                          H&LA has over 27 years of experience as a professional lawyer in Dubai winning over 25,000+ cases. Experts in handling divorce, real estate, labor, and criminal cases effectively. We have gradually increased their website's organic performance across UAE locations in Google search results within months.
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
                          Elite is a familiar Aesthetic Clinic in Dubai providing advanced laser tattoo removal, laser hair removal, fat freezing, lymphatic drainage, and more services over 17 years in Dubai, UAE. We have helped increase their search engine visibility, sales, and sustainable growth in overall performance.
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
                          Blossom is the express laundry service in Dubai with over 6+ branches and 20+ years of experience in the Dubai laundry industry. They offer laundry, dry cleaning, wedding dress cleaning, wet cleaning, shoe and bag cleaning services at the doorstep with free pickup and delivery. Our SEO agency Dubai team increased their keyword position, organic traffic, and sales growth.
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
<section class="mt-5 d-lg-block d-none mb-5">
  <div class="container-fluid px-lg-5 px-1">
    <div class="row">
      <div class="tabs-container">
        <div class="tabs">
          <div class="row">
            <div class="col-lg-4 px-0">
              <div class="tab-links">
                <button class="tab-link active" data-tab="tab-1"><i class="fas fa-check-circle"></i> Increase Website Ranking on Google</button>
                <button class="tab-link" data-tab="tab-2"><i class="fas fa-check-circle"></i> Increase Website Organic Traffic</button>
                <button class="tab-link" data-tab="tab-3"><i class="fas fa-check-circle"></i> Generate Business Leads and Revenue for Long Term</button>
                <button class="tab-link" data-tab="tab-4"><i class="fas fa-check-circle"></i> Better Local Search Rankings</button>
                <button class="tab-link" data-tab="tab-5"><i class="fas fa-check-circle"></i> Increase Brand Visibility and Authority</button>
              </div>
            </div>
            <div class="col-lg-8">
              <div class="tab-content active" id="tab-1">
                <h3 class="mb-4">Increase Website Ranking on Google
                </h3>
                <p>Achieving a higher rank on Google for your website does not come easy. We assist your site in moving up the ranks in the search chain, as far as its ensuring strategies like optimizing on-page content, enhancing the site speed, building authority links, and, which is the main one, SEO for your website, are concerned—which means that your business will have a better reach and an influx of organic traffic.</p>
                
              </div>
        
              <div class="tab-content" id="tab-2">
                <h3 class="mb-4">Increase Website Organic Traffic</h3>
                <p>Organic traffic is one of the many elements of long-term online growth success. On the other hand, using targeted words, good content, and appropriate SEO methods, we will be able to focus traffic generation on the right people consistently. Doing so presents exposing the business and being able to get people engaging in its activities, more so in spending, thus enhancing sales and overall business expansion.
                </p>
              </div>
        
              <div class="tab-content" id="tab-3">
                <h3 class="mb-4">Generate Business Leads and Revenue for Long Term
                </h3>
                <p>We aim at creating qualified business opportunities as a result of the excellent implementation of the search engine optimization methods. Provided that the proper attention is paid to the inflow of the intended traffic towards the business by properly designed landing pages, eye-catching call-to-action buttons, interesting content, and interactive and interesting activities with the consumers, there is absolutely no doubt as to the capability of the business to reach out to clients and prospects, thus leading to more sales and ultimately more revenue for the business.</p>
                
              </div>
        
              <div class="tab-content" id="tab-4">
                <h3 class="mb-4">Better Local Search Rankings</h3>
                <p>In instances where the geographical market of the businesses is targeted, it becomes necessary to adopt local SEO. By optimizing for geographic keywords, Google Business optimization, and relevant local link building, we broaden businesses’ local search visibility, thus bringing in more walk-in and ring-in customers and other more customers.</p>
                
              </div>
              <div class="tab-content" id="tab-5">
                <h3 class="mb-4">Increase Brand Visibility and Authority
                </h3>
                <p>How well a company is able to market itself, especially through content, depends upon the visibility and authority of the brand. Even though SEO, engagement, social media, content, and links are all focused on your brand’s web presence as promised, there is more at play. This helps to gain trust in the area’s businesses, thus positioning the business as a leader, increasing retention of clients.
                </p>
                
              </div>
            </div>
          </div>
          
    
          
        </div>
      </div>
    </div>
  </div>
</section>
<main class="services-details-page style-5">

    <!-- ====== start careers-features ====== -->
    <section class="ser-details section-padding overflow-hidden">
      <div class="container-fluid bgwa">
          <div class="container">
            <div class="row mt-2 mb-2">
            <div class="col-lg-12 mt-4">
              <h2 class="text-capitalize text-center mb-20">Result-Oriented SEO Company in Dubai, UAE
              </h2>
              <div class="row">
                <div class="col-lg-6">
                  <p>
                    There are many SEO companies in Dubai, but Digital Arabia stands out as a results-driven and best SEO agency in Dubai offering the best SEO solutions to over 300 businesses across the Middle Eastern region. With years of experience and a passion for digital performance, we have been instrumental in helping all types of businesses improve their marketing efforts online, drive organic traffic, and grow tremendously.
                    <br>
                    <br>
                    Aligned with our vision of driving consistent growth, we have embedded ourselves deeply in the local SEO dynamics as a genuine SEO partner for businesses in the UAE, the Middle East, and beyond.
                    <br>
                    <br>
                    We use Google's best SEO practices and strategies tirelessly to increase your website's traffic, sales, and business growth. We grow your online presence affordably through SEO, fixed to your budget, without compromising quality or quantity of service. We deliver the results you expect from us! Join us today.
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
                                <img src="{{asset('img/ro4.webp')}}" height="50px" alt="SEO services in Dubai">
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
          <h2 class="text-capitalize text-center mb-20">Our SEO Workflow For Successful Results</h2>
          <div class="col-lg-6 p-4 py-0">
            <div class="row ">
              <div class="col-lg-2 align-items-start justify-content-center d-flex mt-4">
                <div class="boxco spltowww">1</div>
            </div>
            <div class="col-lg-10 mt-4">
              <p class="text-center spltowww text-lg-start">Website Audit & Fixing</p>
                <p>We audit your site thoroughly in order to find and resolve technical issues present on the site.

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
              <p class="text-center spltowww text-lg-start">Keyword research and mapping</p>
                <p>We examine and define audience-centric business-focused impact-generating keywords.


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
              <p class="text-center spltowww text-lg-start">Competitor Analysis & Identify Potential Gaps</p>
                <p>We analyze other players in the market, in order to identify areas that can potentially benefit your business.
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
              <p class="text-center spltowww text-lg-start">Content Strategy and Implementation</p>
                <p>We develop content strategy and content itself in such a way that it delivers the relevant message to the right audience.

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
              <p class="text-center spltowww text-lg-start">On-Page Optimization</p>
                <p>Keywords are embedded on relevant pages of your website to increase the relevance and ranking chances of the website.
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
              <p class="text-center spltowww text-lg-start">Link Building</p>
                <p>Our link-building campaigns build authority, improve rankings, and attract a greater volume of visitors to your site from search engines.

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
                <h3 class="text-capitalize text-center mb-20">Why Choose Digital Arabia as Your Best SEO Company in Dubai?
                </h3>
              
                
                <div class="row d-flex justify-content-center">
                  <div class="col-lg-12 my-0 px-4">
                    <p>
                      Across the UAE, we offer affordable SEO packages with industry-leading paid tools such as SEMrush and Ahrefs to optimize your website's content and structure, ensuring you follow proper white hat SEO techniques.
                    <br><br>
                    Our team of SEO experts works around the clock, building well-structured, SEO-friendly formats to enhance user experience and search engine visibility. This approach helps display your website as a priority on Google when customers search for your services.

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
                                <p class="text-center mb-0 spltowww text-lg-start">Expertise of Our SEO Agency Dubai Team</p>
                                  <p>Our specialized SEO team implements strategies tailored to the requirements of your target business to achieve optimal growth.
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
                                  <p>We practice individualized SEO aimed at great results, meaning no automated tools are used for any work.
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
                                  <p>We adopt practical approaches designed to secure top rankings in search engines, increasing your visibility.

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
                                <p class="text-center mb-0 spltowww text-lg-start">Advanced Paid SEO Tools</p>
                                  <p>Our SEO company Dubai experts utilize paid SEO tools for the effective performance of your company website.
                                  </p>
                              </div>
                              </div>
                            </div>
                  
                            <div class="col-lg-6 p-4 py-0">
                              <div class="row ">
                                <div class="col-lg-2 align-items-start justify-content-center d-flex mt-4">
                                  <div class="boxcoi"><img src="{{asset('img/soe5.webp')}}" class="img-fluid" alt="SEO services in Dubai"></div>
                              </div>
                              <div class="col-lg-10 mt-4">
                                <p class="text-center mb-0 spltowww text-lg-start">White Hat SEO</p>
                                  <p>We strictly adhere to ethical SEO standards that prevent penalties by search engines.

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
                                <p class="text-center mb-0 spltowww text-lg-start">Long-Term Revenue Growth</p>
                                  <p>Our SEO services ensure long-lasting revenue growth for your business.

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
                   <h2 class="mb-20 text-white"> Types of SEO Services We Offer in Dubai </h2>
                   
               </div>
           </div>
       </div>
       <div class="content">
           <div class="row">
               <div class="col-lg-3">
                   <a href="{{url('franchise-seo')}}" class="features-card mb-30 style-5">
                       <div class="icon">
                           <img src="{{asset('img/servicesimg/franchise.jpg')}}" alt="SEO services in Dubai">
                       </div>
                       <div class="info">
                           <p class="text-center card-title">
                               Franchise SEO
                           </p>
                           <p class="text">
                            We help multi-unit franchise operations manage and improve their online presence across all locations, boosting local search and customer acquisition.

                           </p>
                           <span class="mklj">Learn more</span>
                       </div>
                   </a>
               </div>
               <div class="col-lg-3">
                   <a href="{{url('local-seo-in-dubai')}}" class="features-card mb-30 style-5">
                       <div class="icon">
                           <img src="{{asset('img/servicesimg/localseo.jpg')}}" alt="SEO services in Dubai">
                       </div>
                       <div class="info">
                           <p class="text-center card-title">
                               Local SEO
                           </p>
                           <p class="text">
                            Enhance your business profile to attract premium local customers and improve geographic search visibility.

                           </p>
                           <span class="mklj">Learn more</span>
                       </div>
                   </a>
               </div>
               
               <div class="col-lg-3">
                   <a href="{{url('link-building')}}" class="features-card mb-30 style-5">
                       <div class="icon">
                           <img src="{{asset('img/servicesimg/linkbuild.jpg')}}" alt="SEO services in Dubai">
                       </div>
                       <div class="info">
                           <p class="text-center card-title">
                               Link Building
                           </p>
                           <p class="text">
                            We focus on acquiring high-quality links from authoritative sites to boost domain authority and improve rankings.

                           </p>
                           <span class="mklj">Learn more</span>
                       </div>
                   </a>
               </div>
               <div class="col-lg-3">
                   <a href="{{url('ecommerce-seo')}}" class="features-card mb-30 style-5">
                       <div class="icon">
                           <img src="{{asset('img/servicesimg/eseo.jpg')}}" alt="SEO company in dubai">
                       </div>
                       <div class="info">
                           <p class="text-center card-title">
                               Ecommerce SEO
                           </p>
                           <p class="text">
                            Optimize product and category pages to increase traffic and sales for your ecommerce website.

                           </p>
                           <span class="mklj">Learn more</span>
                       </div>
                   </a>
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
                Other Type of Services We Offer

              </h2>
              <p class="text-center">Our customized digital marketing services in Dubai can help your brand to promote online across the world.</p>
             
          </div>
          <div class="col-lg-4 p-1">
              <div class="bko pt-5 h-100 text-center">
                  
                  <img src="{{asset('img/icon/9.webp')}}" loading="lazy" class="mb-3" height="100px" alt="SEO company in dubai">
                  <h3 class="text-center px-2 spltowww"><a href="{{url('website-design-company-in-dubai')}}">Website Design and Development</a></h3>
                  <p>Our services for designing and developing a website seek to develop websites that are eye-catching, compatible with all screen sizes, and easy to use. We make sure that every website we design contains your brand, has a smooth flow of information, and is capable of being found on the internet. On top of that, our team provides you with a remarkable website that is functional enough to meet the needs of your clients and, at the same time, boost sales for your company.

                  </p>
                  <a href="{{url('website-design-company-in-dubai')}}" class="btn mb-2 mkcta">Learn More</a>
              </div>
          </div>
          <div class="col-lg-4 p-1">
              <div class="bko pt-5 h-100 text-center">
                  <img src="{{asset('img/icon/12.webp')}}" loading="lazy" class="mb-3" height="100px" alt="SEO company in dubai">
                  <h3 class="text-center spltowww"><a href="{{ url('seo-company-dubai')}}">Search Engine Optimization</a></h3>
                  <p>We are providing  our SEO services with long-term results and cater to both Arabic and English-speaking audiences, providing bespoke SEO solutions tailored to each business. Serving the entire GCC region, our comprehensive SEO audits identify and resolve website issues. We can do local SEO to optimize your site for local search and build a loyal customer base.

                  </p>
                  <a href="{{url('seo-company-dubai')}}" class="btn mt-0 mb-2 mkcta">Learn More</a>
              </div>
          </div>
          <div class="col-lg-4 p-1">
              <div class="bko pt-5 h-100 text-center">
                  <img src="{{asset('img/icon/13.webp')}}" loading="lazy" class="mb-3"  alt="SEO company in dubai">
                  <h3 class="text-center spltowww "><a href="{{ url('pay-per-click-advertising')}}">Pay Per Click Ads</a></h3>
                  <p>Digital Arabia specializes in running an effective PPC campaign with the help of geo-targeting, demographics, and keyword bidding. Being an award-winning PPC agency in Dubai, we drive clicks with high conversion potential. Guaranteeing increased revenue through strategic digital transformation, we give measurable results to elevate your brand's growth and profitability.

                  </p>
                  <a href="{{url('pay-per-click-advertising')}}" class="btn  mt-0 mb-2 mkcta">Learn More</a>
              </div>
          </div>
          <div class="col-lg-4 p-1">
              <div class="bko pt-5 h-100 text-center">
                  <img src="{{asset('img/icon/14.webp')}}" loading="lazy" class="mb-3"  alt="SEO company in dubai">
                  <h3 class=" text-center spltowww "><a href="{{ url('social-media-marketing-in-dubai')}}">Social Media Marketing</a></h3>
                  <p>We develop powerful social media methods that increase brand visibility, captivate users, and foster loyalty. The specialist team will deal with content production, creative ideation, and monitoring of campaigns on Facebook, Instagram, and LinkedIn, among others. Each campaign will aim to meet the expectation of a specific audience to produce the intended outcomes for the client’s brand.

                  </p>
                  <a href="{{url('social-media-marketing-in-dubai')}}" class="btn mb-2 mkcta">Learn More</a>
              </div>
          </div>
          <div class="col-lg-4 p-1">
              <div class="bko pt-5 h-100 text-center">
                  <img src="{{asset('img/icon/15.webp')}}" class="mb-3"  loading="lazy" alt="SEO company in dubai">
                  <h3 class=" text-center spltowww "><a href="{{ url('search-engine-marketing-dubai')}}">Search Engine Marketing</a></h3>
                  <p class="pb-3">Our SEM approach is an integration of both SEO and PPC services for optimal results on the web. While we work on placing paid ads to attract customers almost immediately, we also incorporate organic search optimization for your brand establishment to take place even later in the process when the customers are ready to buy.

                  </p>
                  <a href="{{url('search-engine-marketing-dubai')}}" class="btn mb-2 mkcta">Learn More</a>
              </div>
          </div>
          
          <div class="col-lg-4 p-1">
              <div class="bko pt-5 h-100 text-center">
                  
                  <img src="{{asset('img/icon/16.webp')}}" loading="lazy" class="mb-3"  alt="SEO company in dubai">
                  <h3 class=" text-center spltowww "><a href="{{ url('ecommerce-website-development-dubai')}}">Ecommerce Website Development
                  </a></h3>
                  <p>Launching your e-commerce business is effortless with Digital Arabia. We create secure, scalable, and user-friendly e-commerce websites designed to enhance customer experience. Our intuitive design keeps visitors engaged, exploring products, and completing purchases with ease, ensuring a seamless shopping experience that drives higher conversions and boosts your online sales.

                  </p>
                  <a href="{{url('ecommerce-website-development-dubai')}}" class="btn  mt-0 mb-2 mkcta">Learn More</a>
              </div>
          </div>
          <div class="col-lg-4 p-1">
              <div class="bko pt-5 h-100 text-center">
                  <img src="{{asset('img/icon/17.webp')}}" loading="lazy" class="mb-3"  alt="SEO company in dubai">
                  <h3 class="text-center spltowww "><a href="{{ url('email-marketing-agency')}}">Email Marketing</a></h3>
                  <p>In addition to taking care of the social media profiles, we have email marketing solutions that will help master leads, facilitate customers’ participation, and create permanence in relations. We design and send out the emails to the customers who engage in zonal activities in which your brand is promoted whilst ensuring the content and language are consistent with the brand message. The emails include information about offerings, promotions, and the company to improve chances of purchase and encourage loyalty.

                  </p>
                  <a href="{{url('email-marketing-agency')}}" class="btn mb-2 mkcta">Learn More</a>
              </div>
          </div>
          
         
          
         
          
          <div class="col-lg-4 p-1">
              <div class="bko pt-5 h-100 text-center">
                  <img src="{{asset('img/icon/18.webp')}}" loading="lazy" class="mb-3"  alt="SEO company in dubai">
                  <h3 class="text-center spltowww"><a href="{{ url('lead-generation-company-in-dubai')}}">Lead Generation</a></h3>
                  <p>Acquiring high-quality leads is no longer a challenge with Digital Arabia, a leading digital marketing agency in Dubai. We use targeted strategies tailored to your business needs, ensuring a steady stream of relevant and qualified leads. Our data-driven approach boosts your chances of conversions, helping your business grow effectively.

                  </p>
                  <a href="{{url('lead-generation-company-in-dubai')}}" class="btn mb-2 mt-0 mkcta">Learn More</a>
              </div>
          </div>
          
          <div class="col-lg-4 p-1">
              <div class="bko pt-5 h-100 text-center">
                  <img src="{{asset('img/icon/19.webp')}}" loading="lazy" class="mb-3"  alt="SEO company in dubai">
                  <h3 class="text-center spltowww"><a href="{{ url('mobile-app-development-in-dubai')}}">Mobile App Development</a></h3>
                  <p>We provide comprehensive and sophisticated mobile applications designed from the perspectives of the users on both iOS and Android devices. The team, when developing an application design, ensures that the application is user-friendly and fully customized according to the business’s requirements, enabling interactivity with the customers and supplying an easy way for the customers to reach out to the business while on the move.

                  </p>
                  <a href="{{url('mobile-app-development-in-dubai')}}" class="btn mb-2 mkcta">Learn More</a>
              </div>
          </div>
          

          
          
      </div>
  </div>
</section>
@include('layouts.clints')

<section class="py-4">
  <div class="section-head text-center mb-60 style-5">
    <h2 class="mb-20 ">Industries We Serve</span> </h2>
    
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
            
            <span class="title"> Real Estate </span>
          </label>
          <label for="sblog" class="sblog">
           
            <span class="title">Healthcare </span>
          </label>
          <label for="help" class="help">
            
            <span class="title">Education</span>
          </label>
          <label for="code" class="code">
            
            <span class="title">Manufacturing</span>
          </label>
          <label for="about" class="about">
            
            <span class="title"> Automotive</span>
          </label>
          <label for="abouta" class="abouta">
            
              <span class="title">Ecommerce</span>
          </label>
          <label for="aboutaa" class="aboutaa">
            
              <span class="title">B2B Marketing</span>
          </label>
         
          <div class="slider"></div>
        </div>
        <div class="text-content">
          <div class="home text">
            <img src="{{asset('img/i8.webp')}}" class="hitsw mb-4" alt="SEO company in dubai">
            <div class="title">Real Estate </div>
            <p>We are on a mission to offer customized digital marketing services to empower businesses active in the real estate industry. It connects buyers and sellers through the use of relevant online campaigns for optimized exposure.
              </p>
            
          </div>
          <div class="sblog text">
            <img src="{{asset('img/i7.webp')}}" class="hitsw mb-4" alt="SEO company in dubai">
            <div class="title">Healthcare</div>
            <p>The advancement of healthcare marketing services is focused on improving patient retention, creating trust, and making available health resources via the internet to ensure that health practitioners reach their target audiences.

              </p>
            
          </div>
          <div class="help text">
            <img src="{{asset('img/i4.webp')}}" class="hitsw mb-4" alt="SEO company in dubai">
            <div class="title">Education</div>
            <p>We assist them in bettering their image and presence online, generating interest in their educational programs, and producing campaigns that effectively showcase the values, courses, and campus facilities of the institution to the target audience in a variety of ways.
            </p>
            
          </div>
          <div class="code text">
            <img src="{{asset('img/i5.webp')}}" class="hitsw mb-4" alt="SEO company in dubai">
            <div class="title">Manufacturing</div>
            <p>We help manufacturing firms in penetrating the international marketplace, advertising their products, and developing digital marketing strategies to improve sales and brand visibility.</p>
            
          </div>
          <div class="about text">
            <img src="{{asset('img/i1.webp')}}" class="hitsw mb-4" alt="SEO company in dubai">
            <div class="title">Automotive</div>
            <p> With an emphasis on automotive brands, we assist in reinforcing their online identity and communicating with likely consumers in order to drive sales through creative solutions, advertising, and outreach focused on reaching such a particular audience as car lovers.
            </p>
            
          </div>

          <div class="abouta text">
              <img src="{{asset('img/i3.webp')}}" class="hitsw mb-4" alt="SEO company in dubai">
              <div class="title">Ecommerce</div>
              <p> Our e-commerce marketing services are designed to facilitate the online store’s focus in two key areas: practical optimization of sales processes and widening the geographical outreach of selling activities through effective development of SEO, SMM, and email marketing for improved sales conversions.

              </p>
              
          </div>
          <div class="aboutaa text">
              <img src="{{asset('img/i2.webp')}}" class="hitsw mb-4" alt="SEO company in dubai">
              <div class="title">B2B Marketing</div>
              <p> Focusing on the B2B marketing sub-discipline, we develop strategies that enhance the interaction of a business and another business for sales, lead generation, content marketing, and targeted campaigns that allow for the creation and sustaining of the desired connections.
              </p>
              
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
            Real Estate
          </button>
      </p>
      <div id="collapseOneq" class="accordion-collapse collapse show" aria-labelledby="headingOneq" data-bs-parent="#accordionExample">
          <div class="accordion-body">
            
          <div class="info">
              <p class="text-start">We are on a mission to offer customized digital marketing services to empower businesses active in the real estate industry. It connects buyers and sellers through the use of relevant online campaigns for optimized exposure.
              </p>
            
              
          </div>
          </div>
      </div>
      </div>
      <div class="accordion-item">
      <p class="accordion-header" id="headingTwoq">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwoq" aria-expanded="false" aria-controls="collapseTwoq">
            Healthcare

          </button>
      </p>
      <div id="collapseTwoq" class="accordion-collapse collapse" aria-labelledby="headingTwoq" data-bs-parent="#accordionExample">
          <div class="accordion-body">
            
          <div class="info">
              
              <p class="text-start">The advancement of healthcare marketing services is focused on improving patient retention, creating trust, and making available health resources via the internet to ensure that health practitioners reach their target audiences.
              </p>
            
             
          </div>
          </div>
      </div>
      </div>
      <div class="accordion-item">
      <p class="accordion-header" id="headingThreeq">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThreeq" aria-expanded="false" aria-controls="collapseThreeq">
            Education
          </button>
      </p>
      <div id="collapseThreeq" class="accordion-collapse collapse" aria-labelledby="headingThreeq" data-bs-parent="#accordionExample">
          <div class="accordion-body">
            
          <div class="info">
              <p class="text-start">We assist them in bettering their image and presence online, generating interest in their educational programs, and producing campaigns that effectively showcase the values, courses, and campus facilities of the institution to the target audience in a variety of ways.

                </p>
            
              
          </div>

          </div>
      </div>
      </div>

      <div class="accordion-item">
          <p class="accordion-header" id="headingforq">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseforq" aria-expanded="false" aria-controls="collapseforq">
                Manufacturing
              </button>
          </p>
          <div id="collapseforq" class="accordion-collapse collapse" aria-labelledby="headingforq" data-bs-parent="#accordionExample">
              <div class="accordion-body">
                
              <div class="info">
                  <p class="text-start">We help manufacturing firms in penetrating the international marketplace, advertising their products, and developing digital marketing strategies to improve sales and brand visibility.
                  </p>
            
              </div>
              </div>
          </div>
      </div>

      {{-- n --}}

      <div class="accordion-item">
          <p class="accordion-header" id="headingforeq">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseforeq" aria-expanded="false" aria-controls="collapseforeq">
                Automotive
              </button>
          </p>
          <div id="collapseforeq" class="accordion-collapse collapse" aria-labelledby="headingforeq" data-bs-parent="#accordionExample">
              <div class="accordion-body">
                
              <div class="info">
                  <p class="text-start"> With an emphasis on automotive brands, we assist in reinforcing their online identity and communicating with likely consumers in order to drive sales through creative solutions, advertising, and outreach focused on reaching such a particular audience as car lovers.
                  </p>
            
              </div>
              </div>
          </div>
      </div>


      <div class="accordion-item">
        <p class="accordion-header" id="headingforeqq">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseforeqq" aria-expanded="false" aria-controls="collapseforeqq">
              Ecommerce

            </button>
        </p>
        <div id="collapseforeqq" class="accordion-collapse collapse" aria-labelledby="headingforeqq" data-bs-parent="#accordionExample">
            <div class="accordion-body">
              
            <div class="info">
                <p class="text-start">Our e-commerce marketing services are designed to facilitate the online store’s focus in two key areas: practical optimization of sales processes and widening the geographical outreach of selling activities through effective development of SEO, SMM, and email marketing for improved sales conversions.

                </p>
          
            </div>
            </div>
        </div>
    </div>


    <div class="accordion-item">
      <p class="accordion-header" id="headingforeqw">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseforeqw" aria-expanded="false" aria-controls="collapseforeqw">
            B2B Marketing
          </button>
      </p>
      <div id="collapseforeqw" class="accordion-collapse collapse" aria-labelledby="headingforeqw" data-bs-parent="#accordionExample">
          <div class="accordion-body">
            
          <div class="info">
              <p class="text-start"> Focusing on the B2B marketing sub-discipline, we develop strategies that enhance the interaction of a business and another business for sales, lead generation, content marketing, and targeted campaigns that allow for the creation and sustaining of the desired connections.
              </p>
        
          </div>
          </div>
      </div>
  </div>

     

      
      
    </div>
  </div>

</section>

  </main>
<main  class="services-details-page style-5">
  



     
        
        
  
   
  
    
       
    
    
                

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
                                              <p class="spock text-center">
                                                <a href="//hlootahlaw.com/" target="_blank" rel="nofollow"> HL&amp;A </a>
                                              </p>
                                            </div>
                                            <div class="col-lg-6 text-right">
                                              <b>UAE</b> <img src="{{asset('img/goo.webp')}}" alt="SEO agency in dubai"> 
                                            </div>
                                          </div>
                                            
                                            
                                            
                                            
                                            <table class="table mt-4 table-responsive table-striped">
                                                <tbody> hilab<th>Keywords</th><th>Position</th></tr>
                                                <tr><td>Best Lawyers in Dubai</td><td class="text-center">4</td></tr>
                                                <tr><td>Family Lawyer in Dubai</td><td class="text-center">3</td></tr>
                                                <tr><td>Private Notary Dubai</td><td class="text-center">1</td></tr>
                                                <tr><td>Hussain Lootah</td><td class="text-center">1</td></tr>
                                                <tr><td>Divorce Lawyer</td><td class="text-center">2</td></tr>
                                                <tr><td>Divorce Lawyers in Dubai</td><td class="text-center">3</td></tr>
                                                <tr><td>Real Estate Lawyer</td><td class="text-center">3</td></tr>
                                                <tr><td>Property Lawyers in Dubai</td><td class="text-center">3</td></tr>
                                                <tr><td>Corporate Lawyer in Dubai</td><td class="text-center">3</td></tr>
                                                <tr><td>Employment Lawyers in Dubai</td><td class="text-center">3</td></tr>
                                            </tbody>}]
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="portfolio-card">
                                        <div class="info">
                                          <div class="row">
                                            <div class="col-lg-6">
                                              <p class="spock text-center">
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
                                            </tbody>}]
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="portfolio-card">
                                        <div class="info">
                                          <div class="row">
                                            <div class="col-lg-6">
                                              <p class="spock text-center">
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
                                                <tr><td>Laser Tattoo Removal Dubai</td><td class="text-center">3</td></tr>
                                                <tr><td>Hifu Dubai Price</td><td class="text-center">1</td></tr>
                                                <tr><td>Fat Freezing</td><td class="text-center">3</td></tr>
                                                <tr><td>Cool Sculpting Dubai</td><td class="text-center">3</td></tr>
                                                <tr><td>Freeze Tummy Fat</td><td class="text-center">3</td></tr>
                                            </tbody>}]
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="portfolio-card">
                                        <div class="info">
                                          <div class="row">
                                            <div class="col-lg-6">
                                              <p class="spock text-center">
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
                                                <tr><td>Best Wedding Dress Cleaners in Dubai</td><td class="text-center">3</td></tr>
                                                <tr><td>Blossom Dry Cleaning</td><td class="text-center">1</td></tr>
                                                <tr><td>Express Laundry Near Me</td><td class="text-center">5</td></tr>
                                                <tr><td>Laundry Franchise in Dubai</td><td class="text-center">4</td></tr>
                                            </tbody>}]
                                            </table>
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
       


          <!-- ====== start blog ====== -->
    {{-- <section class="blog bg-dark px-4 py-3 style-1">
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
    </section> --}}
    <!-- ====== end blog ====== -->
          
          <!-- ====== start testimonials ====== -->


    <section class="testis  px-2 py-3 style-1">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="section-head mb-3">
                        <h2 class="wow text-center fadeInUp">
                            TESTIMONIALS
                        </h2>
                        <p class="text-center">What Our clients are saying about us
                        </p>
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
                                     <p class="tessta">Do join com</p>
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
                          How long will it take to see results from SEO?

                        </button>
                    </h4>
                    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          SEO improvements can take anywhere from 3 to 6 months to become evident. Timelines will differ because of factors such as competition, quality of the website, and strategic implementation.

                        </div>
                    </div>
                    </div>
                    <div class="accordion-item">
                    <h4 class="accordion-header" id="headingTwo">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                          What SEO strategies do you use to improve rankings?

                        </button>
                    </h4>
                    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          Our approach includes both on-page and off-page optimization strategies such as researching keywords and optimizing content for them, link building, working on technical aspects of SEO, and local SEO as well. All of these help in enhancing the position of your website in the search engine result pages.
                        </div>
                    </div>
                    </div>
                    <div class="accordion-item">
                    <h4 class="accordion-header" id="headingThree">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                          Can you guarantee first-page rankings?

                        </button>
                    </h4>
                    <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          While no agency can guarantee first-page rankings, we practice enhancing your website using effective SEO strategies. Our focus is on achieving steady growth that is able to provide dividends in the future and that is able to place the site to conversion traffic.

                        </div>
                    </div>
                    </div>

                    <div class="accordion-item">
                    <h4 class="accordion-header" id="headingfor">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefor" aria-expanded="false" aria-controls="collapsefor">
                          How much does SEO cost in Dubai?
                        </button>
                    </h4>
                    <div id="collapsefor" class="accordion-collapse collapse" aria-labelledby="headingfor" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          SEO services in Dubai typically range from AED 2,000 to AED 15,000 per month depending on project scope, competitiveness, and required services. We offer tailored SEO packages for different business strategies and budgets.

                        </div>
                    </div>
                    </div>

                    
                    <div class="accordion-item">
                      <h4 class="accordion-header" id="headingfiv">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefiv" aria-expanded="false" aria-controls="collapsefiv">
                            Is SEO a one-time service, or does it require ongoing work?
                          </button>
                      </h4>
                      <div id="collapsefiv" class="accordion-collapse collapse" aria-labelledby="headingfiv" data-bs-parent="#accordionExample">
                          <div class="accordion-body">
                            SEO is not a one-off activity; rather, it is some activity that needs to be continual through updating, monitoring, and making changes to ensure that high rankings are retained or even achieved. It also requires timely optimization, building links, and attention to changes in algorithms for any extended goal.
                          </div>
                      </div>
                    </div>


                    <div class="accordion-item">
                      <h4 class="accordion-header" id="headingsiv">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsesiv" aria-expanded="false" aria-controls="collapsesiv">
                            Why does my website or business need SEO?
                          </button>
                      </h4>
                      <div id="collapsesiv" class="accordion-collapse collapse" aria-labelledby="headingsiv" data-bs-parent="#accordionExample">
                          <div class="accordion-body">
                            SEO increases your website's search engine rank, therefore resulting in growth of traffic to the website, growth of the business brand, and bringing in more prospective clients. It is very important in engaging in the online competitive arena and building an effective presence online.

                          </div>
                      </div>
                    </div>

                    <div class="accordion-item">
                      <h4 class="accordion-header" id="headingsnv">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsesnv" aria-expanded="false" aria-controls="collapsesnv">
                            What results can I expect from your SEO services?

                          </button>
                      </h4>
                      <div id="collapsesnv" class="accordion-collapse collapse" aria-labelledby="headingsnv" data-bs-parent="#accordionExample">
                          <div class="accordion-body">
                            Our SEO services deliver higher search rankings, more visitors, better engagement, and increased conversions. Our approaches are designed to achieve observable outcomes that help grow your organization and web representation.

                          </div>
                      </div>
                    </div>

                    {{-- n --}}

                    <div class="accordion-item">
                      <h4 class="accordion-header" id="headingsnve">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsesnve" aria-expanded="false" aria-controls="collapsesnve">
                            How many keywords do you target for my website?
                          </button>
                      </h4>
                      <div id="collapsesnve" class="accordion-collapse collapse" aria-labelledby="headingsnve" data-bs-parent="#accordionExample">
                          <div class="accordion-body">
                            We typically target 5-20 primary and secondary keywords depending on your market. The focus is on relevant, traffic-driven search phrases to bring qualified leads to your website.

                          </div>
                      </div>
                    </div>

                    <div class="accordion-item">
                      <h4 class="accordion-header" id="headingsnvw">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsesnvw" aria-expanded="false" aria-controls="collapsesnvw">
                            Do you provide SEO services with website designing?

                          </button>
                      </h4>
                      <div id="collapsesnvw" class="accordion-collapse collapse" aria-labelledby="headingsnvw" data-bs-parent="#accordionExample">
                          <div class="accordion-body">
                            Yes, we offer SEO-friendly web designing services. While designing a website, we implement SEO methods to ensure the website is search engine friendly from the beginning, improving load speed, mobile accessibility, and user interface design.

                          </div>
                      </div>
                    </div>

                    <div class="accordion-item">
                      <h4 class="accordion-header" id="headingsnvq">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsesnvq" aria-expanded="false" aria-controls="collapsesnvq">
                            I've been doing SEO for my website but I'm not seeing results. Can you help?
                          </button>
                      </h4>
                      <div id="collapsesnvq" class="accordion-collapse collapse" aria-labelledby="headingsnvq" data-bs-parent="#accordionExample">
                          <div class="accordion-body">
                            Absolutely! We will assess your existing SEO activities and devise a strategy to achieve better results. Our efforts focus on resolving technical problems, content optimization, and acquiring quality backlinks.

                          </div>
                      </div>
                    </div>

                    <div class="accordion-item">
                      <h4 class="accordion-header" id="headingsnva">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsesnva" aria-expanded="false" aria-controls="collapsesnva">
                            How do you determine the best keywords for my business?
                          </button>
                      </h4>
                      <div id="collapsesnva" class="accordion-collapse collapse" aria-labelledby="headingsnva" data-bs-parent="#accordionExample">
                          <div class="accordion-body">
                            We conduct in-depth keyword research driven by search volume, competition, and relevance to your business. We also analyze user behaviors and market dynamics to select keywords that bring the right visitors aligned with your business objectives.

                          </div>
                      </div>
                    </div>







                </div>
                </div>
            </div>

       

    </main>
    <!--End-Contents-->

@endsection