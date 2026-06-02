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
    "name": "How long does it take to see results from email marketing?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Typically, you’ll see initial engagement within the first few days. And, you will notice conversions building over time. It takes ideally 2-3 months to see the expected  results. But, with e-mail marketing transparency is a must and hence you should look for such companies who provide you with transparent services."
    }
  },{
    "@type": "Question",
    "name": "What types of businesses benefit from email marketing in Dubai?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Email Marketing in Dubai will benefit every business that is running in the city. It works for various industries. Email marketing will help your real estate, e-commerce and other businesses by increasing the sales and by attracting more customers. It will benefit you but all you have to show is patience and always try to invest in the right email marketing company to get the best results."
    }
  },{
    "@type": "Question",
    "name": "Can I track the performance of my email campaigns?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Yes, our service provides detailed reports on metrics like open rates, click-through rates, and conversions. Such parameters are very crucial to improve the company's sales. It is very important to track the performance as an investment, because you must be aware of the work. And, you should always verify from the marketing company about the expected results, when they will deliver it."
    }
  },{
    "@type": "Question",
    "name": "What’s the average ROI for email marketing?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Email marketing through Digital Arabia can deliver an ROI of up to 4400%. ROI is a very important criteria to judge the success of any marketing campaign. ROI or return on Investment should be at least more than 70% because that's the power an email marketing campaign holds. Many companies such as Digital Arabia are giving very high ROI and at very low rates."
    }
  },{
    "@type": "Question",
    "name": "Can you help with content for my email campaigns?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Digital Arabia provides content creation services that align with your business needs. They have designed their format in such a way so that it will push your sales multiple times."
    }
  },{
    "@type": "Question",
    "name": "How do you ensure my emails don’t end up in the spam folder?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "We follow best practices for email deliverability. We have list hygiene and avoiding spam triggers. The idea is to land in the main mail and not in the spam. And, for this we implement a lot of modern strategies and tools to reach your products to larger audiences. We have a team of experts who are masters of email marketing. They know exactly what they have to do to avoid falling into spam."
    }
  },{
    "@type": "Question",
    "name": "What’s the email open rate?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "The open rate varies but a good campaign in Dubai can expect 20-30% on average. Open rate will ensure that you are investing in the right company or not. Hence, you must choose companies who are good at open rate and keep everything as clean as it is. Many companies are available in the market which provide decent open rates and hence you should choose them to avoid any hustle."
    }
  },{
    "@type": "Question",
    "name": "Do you offer email automation?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Yes, Digital Arabia will set up automated email workflows to make sure you get timely and relevant communication. Email automation is a smart way to be able to deliver the work on time. We at Digital Arabia are using advanced technology to make sure that we deliver up-to-date services and on time."
    }
  }]
}
</script>
@endverbatim
@endsection
@section('content')
<!--Contents-->
<header class=" section-padding py-0 gfh border-1 style-1 ">
  <div class="container-fluid px-lg-5 px-2">
      <div class="content">
          <div class="row">
              
              <div class="col-lg-7 order-lg-1 order-2 m-auto p-lg-0 p-3">
                  <div class="info">
                      <div class="section-head text-lg-start text-center">

                          <h1 class="mb-4 text-lg-start text-center">
                            Best Email Marketing Agency in Dubai
                          </h1>
                          
                          <div class="text mb-4 d-lg-inline-block d-none">
                            Get Affordable and high-converting email campaigns for your business needs. Drive growth with personalized strategies from a top email marketing agency in Dubai, UAE. Join us to excel in the market and maximize your profit through digital marketing multiple times.
                          </div>
                          
                          <a href="" data-bs-toggle="modal" data-bs-target=".ctaModal" class="btn  mkcta mt-3">Contact Us</a>
                      </div>

                     

                  </div>
              </div>
              <div class="col-lg-5 order-1 p-2">
                  
                     {{-- <img src="{{asset('img/web-design.png')}}" class="img-fluid" alt="Website Design"></div> --}}
                     
                     <iframe src="https://lottie.host/embed/68a2f81a-a7c7-4a95-93fd-b9cf79805979/DG8DqAdSmr.json" class="loito"></iframe>
              
              </div>
      </div>
  </div>

</header>

<main>

  <div class="section-head px-lg-5 px-2 mt-5 mb-40 style-5">
    <div class="row">
        <div class="col-lg-6 text-center">
            <img src="{{asset('img/emkk1.webp')}}" class="mb-3" alt="email marketing agency">
        </div>
        <div class="col-lg-6">
            <h2 class="mb-20"> Increase Your Business ROI With Our Email Marketing Services in Dubai  </h2>
            <p class="">We are an ROI-Driven Dubai based email Marketing agency. And, we are specialized in making impactful email campaigns to grow your business. The main preference at Digital Arabia is to offer targeted email marketing campaigns to boost engagement or increase sales. The experts here understand the market and Dubai’s diverse business landscape. We use this knowledge to help clients reach their audience with customized content. In short, you will get stronger customer connections and long-term success with us.

                 </p>
            <div class="col-lg-12 d-none d-lg-block"><a href="" data-bs-toggle="modal" data-bs-target=".ctaModal" class="btn mkcta">Get Your Free Consultation</a></div> 
        </div>
    </div>
        
    </div>
    
</main>

<section class="mb-3 mt-3 mt-lg-5 px-1 px-lg-5">
  <div class="container-fluid">
      <div class="row">
          <h2 class="mb-20 text-center"> Why Choose Digital Arabia for an Email Marketing Agency in Dubai?  </h2>

            <p class=" text-center">Digital Arabia is an email marketing agency that delivers proven results through affordable email marketing solutions. We adopt strategies to make sure you get high ROI.  Making email marketing a smart investment for businesses looking to grow in Dubai.</p>
      
          <div class="col-lg-6">
              <div class="accordion mb-4" id="accordionExample">
                  <div class="accordion-item">
                  <p class="accordion-header" id="headingOnex">
                      <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOnex" aria-expanded="true" aria-controls="collapseOnex">
                        Increase Customer Engagement
                      </button>
                  </p>
                  <div id="collapseOnex" class="accordion-collapse collapse show" aria-labelledby="headingOnex" data-bs-parent="#accordionExample">
                      <div class="accordion-body">
                        We know it is important to build a stronger connection with the customer. That's why, Our email marketing strategies are designed such that they will improve your relationships with customers. Customer engagement is very important for increasing sales.
                      </div>
                  </div>
                  </div>
                  <div class="accordion-item">
                  <p class="accordion-header" id="headingTwox">
                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwox" aria-expanded="false" aria-controls="collapseTwox">
                        Generate Leads and Sales
                      </button>
                  </p>
                  <div id="collapseTwox" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                      <div class="accordion-body">
                        We assure you that you will get improved sales and leads for your businesses. Leads are very important to push the sales and it will act as a crucial step to boost your business. Email campaigns that we adopt are to convert the leads into your paying customers.
                      </div>
                  </div>
                  </div>
                  <div class="accordion-item">
                  <p class="accordion-header" id="headingThreex">
                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThreex" aria-expanded="false" aria-controls="collapseThreex">
                        Measurable ROI
                      </button>
                  </p>
                  <div id="collapseThreex" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                      <div class="accordion-body">
                        We keep everything transparent and within a few days, you will notice a measurable ROI through our campaigns. ROI will act as a proof for the growth of your business. We will keep things clear for you to measure ROI and check your business’ growth.
                      </div>
                  </div>
                  </div>

                  <div class="accordion-item">
                      <p class="accordion-header" id="headingforx">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseforx" aria-expanded="false" aria-controls="collapseforx">
                            Target Dubai’s Desired Audience
                          </button>
                      </p>
                      <div id="collapseforx" class="accordion-collapse collapse" aria-labelledby="headingforx" data-bs-parent="#accordionExample">
                          <div class="accordion-body">
                            Every audience has different choices and that's why new plans should be set for specific audiences. We create highly relevant email content that speaks directly to Dubai's unique multicultural market. We are focused on increasing the effectiveness of your campaigns.

                          </div>
                      </div>
                  </div>

                  

                  
              </div>
          </div>

          <div class="col-lg-6 text-center">
            <img src="{{asset('img/emk.webp')}}" class="mb-3" alt="email marketing agency">
            
          </div>
          
          
          
          
      </div>
      
  </div>
</section>




<section class="features nmjk section-padding pt-50 style-5">
  <div class="container-fluid px-2 px-lg-5">
      <div class="row justify-content-center">
          <div class="col-lg-8">
              <div class="section-head text-center mb-60 style-5">
                  <h2 class="mb-20 ">Features of Our Email Marketing Service</span> </h2>
                  
              </div>
          </div>
      </div>
      <div class="content">
          <div class="row">
              <div class="col-lg-4">
                  <div class="features-card  mb-30 style-5">
                      <div class="mb-3">
                          <img src="{{asset('img/icon/31.webp')}}" height="100px" alt="email marketing agency">
                      </div>
                      <div class="info">
                          <h3 class="card-title">
                            Email Strategy
                          </h3>
                          <p class="text">
                            We have a team of experienced marketing consultants. This expert team at Digital Arabia creates a comprehensive email marketing plan. This plan is based on your business goals to give maximum effectiveness. Our strategies are very coincidental and it is created to help your business grow and scale to new heights.
                          </p>
                      </div>
                    </div>
              </div>
              <div class="col-lg-4">
                  <div class="features-card  mb-30 style-5">
                      <div class="mb-3">
                          <img src="{{asset('img/icon/32.webp')}}" height="100px" alt="email marketing agency">
                      </div>
                      <div class="info">
                          <h3 class="card-title">
                            Template Design
                          </h3>
                          <p class="text">
                            Digital Arabia knows about visual appeal. And, we create mobile-friendly email templates that match your brand. The designs at Digital Arabia are very new and creative. We will make sure your messages stand out in your subscribers' inboxes. Each template is created to make the email efforts more noticeable and profitable.
                          </p>
                      </div>
                  </div>
              </div>
              <div class="col-lg-4">
                  <div class="features-card  mb-30 style-5">
                      <div class="mb-3">
                          <img src="{{asset('img/icon/33.webp')}}" height="100px" alt="email marketing agency">
                      </div>
                      <div class="info">
                          <h3 class="card-title">
                            Campaign Management
                          </h3>
                          <p class="text">
                            Campaign management is very important to make sure that each and every step is followed successfully. As an email marketing agency, we manage all aspects of your email campaigns. Digital Arabia will schedule audience targeting and we will make sure of a smooth and successful delivery every time.

                          </p>
                      </div>
                  </div>
              </div>
              <div class="col-lg-4">
                  <div class="features-card  mb-30 style-5">
                      <div class="mb-3">
                          <img src="{{asset('img/icon/34.webp')}}" height="100px" alt="email marketing agency">
                      </div>
                      <div class="info">
                          <h3 class="card-title">
                            Performance Tracking

                          </h3>
                          <p class="text">
                            Performance tracking will give you an idea how well our campaigns are working. You will see the results very soon. You can track your campaign’s success with real-time analytics that show open rates. We will keep click-through rates, and conversions transparent. It will give you a clear view of your ROI.
                          </p>
                      </div>
                  </div>
              </div>
              <div class="col-lg-4">
                  <div class="features-card  mb-30 mb-lg-0 style-5">
                      <div class="mb-3">
                          <img src="{{asset('img/icon/35.webp')}}" height="100px" alt="email marketing agency">
                      </div>
                      <div class="info">
                          <h3 class="card-title">
                            Business Strategy Support

                          </h3>
                          <p class="text">
                            We have created an interactive business strategy support to help your business grow. Digital Arabia will guide you about the strategies to support your business. The idea is to make sure you receive maximum benefits on your investment and we will guide you through every step of your business.
                          </p>
                      </div>
                  </div>
              </div>
              
              <div class="col-lg-4">
                  <div class="features-card  mb-30 mb-lg-0 style-5">
                      <div class="mb-3">
                          <img src="{{asset('img/icon/37.webp')}}" height="100px" alt="email marketing agency">
                      </div>
                      <div class="info">
                          <h3 class="card-title">
                            Proof-read content
                          </h3>
                          <p class="text">
                            Proof-read content is a crucial aspect to protect yourself from sounding unprofessional in front of the customers. See, we know that when you are writing a content basic mistakes are common in email marketing. Digital Arabia is dedicated to providing clear and concise email marketing services to give your expected results.
                          </p>
                      </div>
                  </div>
              </div>
              
             
             
          </div>
      </div>
  </div>
</section>

<section class="py-4">
  <div class="section-head text-center mb-60 style-5">
    <h2 class="mb-20 ">Our Email Marketing Services Include</span> </h2>
    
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
            
            <span class="title"> Custom Email Strategy</span>
          </label>
          <label for="sblog" class="sblog">
           
            <span class="title">Responsive Email Templates</span>
          </label>
          <label for="help" class="help">
            
            <span class="title">Content Creation</span>
          </label>
          <label for="code" class="code">
            
            <span class="title">Campaign Automation</span>
          </label>
          <label for="about" class="about">
            
            <span class="title">List Management</span>
          </label>
          <label for="abouta" class="abouta">
            
            <span class="title">Analytics & Reporting</span>
          </label>
          <div class="slider"></div>
        </div>
        <div class="text-content">
          <div class="home text">
            <img src="{{asset('img/icon/38.webp')}}" height="200px" alt="email marketing agency">

            <div class="title">Custom Email Strategy</div>
            <p>Custom Email Strategy is a must to attract customers. Very rare companies in Dubai provide custom email services. We develop an email marketing plan for your business needs. We provide services that are customized for every user. Digital Arabia avoids the usage of repeated email to avoid getting into spam.</p>
          </div>
          <div class="sblog text">
            <img src="{{asset('img/icon/39.webp')}}" height="200px" alt="email marketing agency">

            <div class="title">Responsive Email Templates</div>
            <p>We create email templates that can adapt to any device. We make sure that your emails are always displayed beautifully. The templates chosen by Digital Arabia are very creative and it is designed to get the response from the customers. Such responsive email templates will be critical to boost your sales.</p>
          </div>
          <div class="help text">
            <img src="{{asset('img/icon/40.webp')}}" height="200px" alt="email marketing agency">

            <div class="title">Content Creation</div>
            <p>We craft engaging content. The relevant content that we will create will speak directly to your target audience. Everybody currently needs content to get engaged and Digital Arabia knows about it. And, which is why the contents that are uploaded here are very engaging and targeted to bring more engagement.
            </p>
          </div>
          <div class="code text">
            <img src="{{asset('img/icon/41.webp')}}" height="200px" alt="email marketing agency">

            <div class="title">Campaign Automation</div>
            <p>We don't have basic campaigns. Digital Arabia Streamlines your email marketing with automated workflows for timely and consistent communication. Automated content is crucial because it is regularity that will help you get the continuous flow of customers. We are using dedicated servers to push the automation of your business content.</p>
          </div>
          <div class="about text">
            <img src="{{asset('img/icon/42.webp')}}" height="200px" alt="email marketing agency">

            <div class="title">List Management</div>
            <p> We handle your email lists with care. Digital Arabia will maintain clean data and segment audiences for more targeted campaigns. The list is created such that it has the record of everything that is very important to attract customers. We allot the emails based on the property and to make the records of it.
            </p>
          </div>
          <div class="abouta text">
            <img src="{{asset('img/icon/43.webp')}}" height="200px" alt="email marketing agency">

            <div class="title">Analytics & Reporting</div>
            <p> Transparency is key with Digital Arabia. We will give detailed reports on how your email campaigns are performing.  We will make sure that you can analyze the progress by the reports provided by us. The reports will be submitted by us of every action which will be supported by the facts and data.

            </p>
          </div>
        </div>
      </div>
    </div>
  </div>


  <div class="col-lg-12 d-block d-lg-none">
    <div class="accordion mb-4" id="accordionExample">
      <div class="accordion-item">
      <h3 class="accordion-header" id="headingOneq">
          <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOneq" aria-expanded="true" aria-controls="collapseOneq">
            Custom Email Strategy
          </button>
      </h3>
      <div id="collapseOneq" class="accordion-collapse collapse show" aria-labelledby="headingOneq" data-bs-parent="#accordionExample">
          <div class="accordion-body text-center">
            <div class="mb-3">
              <img src="{{asset('img/icon/38.webp')}}" height="100px" alt="email marketing agency">
          </div>
          <div class="info">
              
              <p class="text">
                Custom Email Strategy is a must to attract customers. Very rare companies in Dubai provide custom email services. We develop an email marketing plan for your business needs. We provide services that are customized for every user. Digital Arabia avoids the usage of repeated email to avoid getting into spam.
              </p>
              
          </div>
          </div>
      </div>
      </div>
      <div class="accordion-item">
      <h3 class="accordion-header" id="headingTwoq">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwoq" aria-expanded="false" aria-controls="collapseTwoq">
            Responsive Email Templates

          </button>
      </h3>
      <div id="collapseTwoq" class="accordion-collapse collapse" aria-labelledby="headingTwoq" data-bs-parent="#accordionExample">
          <div class="accordion-body text-center">
            <div class="mb-3">
              <img src="{{asset('img/icon/39.webp')}}" height="100px" alt="email marketing agency">
          </div>
          <div class="info">
              
              <p class="text">
                We create email templates that can adapt to any device. We make sure that your emails are always displayed beautifully. The templates chosen by Digital Arabia are very creative and it is designed to get the response from the customers. Such responsive email templates will be critical to boost your sales.
              </p>
             
          </div>
          </div>
      </div>
      </div>
      <div class="accordion-item">
      <h3 class="accordion-header" id="headingThreeq">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThreeq" aria-expanded="false" aria-controls="collapseThreeq">
            Content Creation
          </button>
      </h3>
      <div id="collapseThreeq" class="accordion-collapse collapse" aria-labelledby="headingThreeq" data-bs-parent="#accordionExample">
          <div class="accordion-body text-center">
            <div class="mb-3">
              <img src="{{asset('img/icon/40.webp')}}" height="100px" alt="email marketing agency">
          </div>
          <div class="info">
              
              <p class="text">
                We craft engaging content. The relevant content that we will create will speak directly to your target audience. Everybody currently needs content to get engaged and Digital Arabia knows about it. And, which is why the contents that are uploaded here are very engaging and targeted to bring more engagement.

              </p>
              
          </div>

          </div>
      </div>
      </div>

      <div class="accordion-item">
          <h3 class="accordion-header" id="headingforq">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseforq" aria-expanded="false" aria-controls="collapseforq">
                Campaign Automation
              </button>
          </h3>
          <div id="collapseforq" class="accordion-collapse collapse" aria-labelledby="headingforq" data-bs-parent="#accordionExample">
              <div class="accordion-body text-center">
                <div class="mb-3">
                  <img src="{{asset('img/icon/41.webp')}}" height="100px" alt="email marketing agency">
              </div>
              <div class="info">
                  
                  <p class="text">
                    We don't have basic campaigns. Digital Arabia Streamlines your email marketing with automated workflows for timely and consistent communication. Automated content is crucial because it is regularity that will help you get the continuous flow of customers. We are using dedicated servers to push the automation of your business content.

                  </p>
              </div>
              </div>
          </div>
      </div>

      {{-- n --}}

      <div class="accordion-item">
          <h3 class="accordion-header" id="headingforeq">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseforeq" aria-expanded="false" aria-controls="collapseforeq">
                List Management
              </button>
          </h3>
          <div id="collapseforeq" class="accordion-collapse collapse" aria-labelledby="headingforeq" data-bs-parent="#accordionExample">
              <div class="accordion-body text-center">
                <div class="mb-3">
                  <img src="{{asset('img/icon/42.webp')}}" height="100px" alt="email marketing agency">
              </div>
              <div class="info">
                 
                  <p class="text">
                    We handle your email lists with care. Digital Arabia will maintain clean data and segment audiences for more targeted campaigns. The list is created such that it has the record of everything that is very important to attract customers. We allot the emails based on the property and to make the records of it.
                  </p>
              </div>
              </div>
          </div>
      </div>

      <div class="accordion-item">
          <h3 class="accordion-header" id="headingforrq">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseforrq" aria-expanded="false" aria-controls="collapseforrq">
                Analytics & Reporting
              </button>
          </h3>
          <div id="collapseforrq" class="accordion-collapse collapse" aria-labelledby="headingforrq" data-bs-parent="#accordionExample">
              <div class="accordion-body text-center">
                <div class="mb-3">
                  <img src="{{asset('img/icon/43.webp')}}" height="100px" alt="email marketing agency">
              </div>
              <div class="info">
                  
                  <p class="text">
                    Transparency is key with Digital Arabia. We will give detailed reports on how your email campaigns are performing.  We will make sure that you can analyze the progress by the reports provided by us. The reports will be submitted by us of every action which will be supported by the facts and data.
                  </p>
              </div>
              </div>
          </div>
      </div>

      
      
    </div>
  </div>

</section>





<section class="our-blog p-0 m-0 bg-silver">
  <div class="container work-process  pb-5 pt-5">
      <div class="title mb-5 text-center">
      <h2>How We Deliver Results</h2>
      </div>
      <!-- ============ step 1 =========== -->
      <div class="row">
          <div class="col-lg-6 mb-5">
              <div class="process-box process-left" data-aos="fade-right" data-aos-duration="1000">
                  <div class="row">
                      <div class="col-md-5">
                          <div class="process-step">
                              <p class=" text-center m-0 p-0">Step</p>
                              <p class="ha3 text-center m-0 p-0">01</p>
                          </div>
                      </div>
                      <div class="col-md-7">
                          <p class="ht3">Discovery & Goal Setting</p>
                          <p>Digital Arabia is the king of giving results. We start our campaign by understanding your business goals. Specific goals are set based on the challenges of your company.
                          </p>
                      </div>
                  </div>
                  
              </div>
          </div>

            <div class="col-lg-6 mb-5">
              <div class="process-box process-right" data-aos="fade-left" data-aos-duration="1000">
                  <div class="row">
                      <div class="col-md-5">
                          <div class="process-step">
                              <p class="m-0 text-center p-0">Step</p>
                              <p class="ha3 text-center m-0 p-0">02</p>
                          </div>
                      </div>
                      <div class="col-md-7">
                          <p class="ht3">Strategy Development
                          </p>
                          <p>A detailed plan is created. In this, we outline the best approach for your email campaigns.</p>
                      </div>
                  </div>
                  
              </div>
            </div>


            <div class="col-lg-6 mb-5">
              <div class="process-box process-right" data-aos="fade-left" data-aos-duration="1000">
                  <div class="row">
                      <div class="col-md-5">
                          <div class="process-step">
                              <p class="m-0 text-center p-0">Step</p>
                              <p class="ha3 text-center m-0 p-0">03</p>
                          </div>
                      </div>
                      <div class="col-md-7">
                          <p class="ht3">Email Design & Content Creation
                          </p>
                          <p>In the third step, custom templates and engaging content are designed to captivate your audience.
                          </p>
                      </div>
                  </div>
                  
              </div>
            </div>

            <div class="col-lg-6 mb-5">
              <div class="process-box process-right" data-aos="fade-left" data-aos-duration="1000">
                  <div class="row">
                      <div class="col-md-5">
                          <div class="process-step">
                              <p class="m-0 text-center p-0">Step</p>
                              <p class="ha3 text-center m-0 p-0">04</p>
                          </div>
                      </div>
                      <div class="col-md-7">
                          <p class="ht3">Campaign Setup & Automation
                          </p>
                          <p>A timely response is key. And our seamless campaign automation for consistent results.
                          </p>
                      </div>
                  </div>
                  
              </div>
            </div>


            <div class="col-lg-6 mb-5">
              <div class="process-box process-right" data-aos="fade-left" data-aos-duration="1000">
                  <div class="row">
                      <div class="col-md-5">
                          <div class="process-step">
                              <p class="m-0 text-center p-0">Step</p>
                              <p class="ha3 text-center m-0 p-0">05</p>
                          </div>
                      </div>
                      <div class="col-md-7">
                          <p class="ht3">Execution & Monitoring</p>
                          <p>Our team monitors each campaign in real time. We make sure everything runs smoothly.
                          </p>
                      </div>
                  </div>
                  
              </div>
            </div>


            

            <div class="col-lg-6 mb-5">
              <div class="process-box process-right" data-aos="fade-left" data-aos-duration="1000">
                  <div class="row">
                      <div class="col-md-5">
                          <div class="process-step">
                              <p class="m-0 text-center p-0">Step</p>
                              <p class="ha3 text-center m-0 p-0">06</p>
                          </div>
                      </div>
                      <div class="col-md-7">
                          <p class="ht3">Ongoing Support & Adjustments
                          </p>
                          <p>We offer continuous support and are dedicated to helping you reach ROI.
                          </p>
                      </div>
                  </div>
                  
              </div>
            </div>

          
      </div>
      
  </div>
</section>


<section class="our-blog p-0 m-0 bg-silver">
  <div class="container work-process  pb-5 pt-5">
      <div class="title text-center">
        <h2>Affordable Email Marketing Service And Packages</h2>
      </div>
      <p class="text-center">Digital Arabia tries to give the best email marketing service and package. At digital Arabia we have basic, standard, and a premium plan.
      </p>
      

      <div class="row">
          <div class="pricing-block col-lg-4 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay="400ms">
            <div class="inner-box">
                <div class="icon-box">
                    <div class="icon-outer"><i class="fas fa-gem"></i></div>
                </div>
                <div class="price-box">
                    <div class="title">Basic Plan</div>
                  <p class="text-center">Ideal for your startups and small businesses</p>
                </div>
                <table class="table table-responsive">
                    <tr><th> Up to 2 email campaigns per month</td></tr>
                    <tr><th> Custom template design</td></tr>
                    <tr><th> Basic performance report</td></tr>
                </table>

                <div class="btn-box">
                    <a href="{{url('contacts')}}"  class="theme-btn">Price: Ask to Us</a>
                </div>
            </div>
          </div>

          <div class="pricing-block col-lg-4 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay="400ms">
            <div class="inner-box">
                <div class="icon-box">
                    <div class="icon-outer"><i class="fas fa-gem"></i></div>
                </div>
                <div class="price-box">
                    <div class="title">Standard Plan</div>
                  <p class="text-center">Best for growing your<br> businesses</p>
                </div>
                <table class="table table-responsive">
                    <tr><th> Up to 5 email campaigns per month</td></tr>
                    <tr><th> Advanced template design</td></tr>
                    <tr><th> Detailed analytics</td></tr>
                </table>

                <div class="btn-box">
                  <a href="{{url('contacts')}}"  class="theme-btn">Price: Ask to Us</a>
                </div>
            </div>
          </div>

          <div class="pricing-block col-lg-4 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay="400ms">
            <div class="inner-box">
                <div class="icon-box">
                    <div class="icon-outer"><i class="fas fa-gem"></i></div>
                </div>
                <div class="price-box">
                    <div class="title">A Premium Plan</div>
                  <p class="text-center">Best For businesses looking for high-impact campaigns</p>
                </div>
                <table class="table table-responsive">
                    <tr><th> Unlimited email campaigns</td></tr>
                    <tr><th> A/B testing and segmentation</td></tr>
                    <tr><th> Comprehensive performance analysis</td></tr>
                </table>

                <div class="btn-box">
                  <a href="{{url('contacts')}}"  class="theme-btn">Price: Ask to Us</a>
                </div>
            </div>
          </div>
      </div>
      
  </div>
</section>

      
<section>
  <div class="container">
    <div class="row d-flex justify-content-center">
      <div class="title text-center mb-5 mt-5">
        <h2>Industries We Serve Our Email Marketing Service</h2>
      </div>
      {{-- new --}}

      <div class="blog-slider">
        <div class="blog-slider__wrp swiper-wrapper">
          <div class="blog-slider__item swiper-slide">
            <div class="blog-slider__img">
              
              <img src="{{asset('img/emk1.webp')}}" alt="email marketing in dubai">
            </div>
            <div class="blog-slider__content">
              
            <p class="px-lg-4 text-lg-justify px-0"></p>  
              <div class="blog-slider__title">Real Estate</div>
              <div class="blog-slider__text">We target home buyers and investors through tailored real estate email campaigns, helping real estate businesses connect with potential clients and boost their sales. Reach your ideal audience effectively with our personalized marketing strategies.
              </div>
            </div>
          </div>
          <div class="blog-slider__item swiper-slide">
            <div class="blog-slider__img">
              <img src="{{asset('img/emk2.webp')}}" alt="email marketing in dubai">
            </div>
            <div class="blog-slider__content">
              <div class="blog-slider__title">Education</div>
              <div class="blog-slider__text">In the education sector, we create personalized email campaigns designed to engage both students and parents. Our targeted emails provide important updates, valuable resources, and opportunities, helping educational institutions strengthen connections, boost enrollment, and improve student retention.</div>
            </div>
          </div>
          
          <div class="blog-slider__item swiper-slide">
            <div class="blog-slider__img">
              <img src="{{asset('img/emk3.webp')}}" alt="email marketing in dubai">
            </div>
            <div class="blog-slider__content">
              
              <div class="blog-slider__title">Healthcare</div>
              <div class="blog-slider__text">We create custom healthcare email campaigns to keep potential patients informed with important updates, health tips, and appointment reminders. Our personalized approach helps healthcare providers build stronger relationships, improve patient engagement, and promote overall wellness through effective communication.</div>
              
            </div>
          </div>

          <div class="blog-slider__item swiper-slide">
            <div class="blog-slider__img">
              <img src="{{asset('img/emk4.webp')}}" alt="email marketing in dubai">
            </div>
            <div class="blog-slider__content">
              <div class="blog-slider__title">Finance</div>
              <div class="blog-slider__text">Finance is all about trust. Our informative email campaigns are designed to build that trust by providing valuable insights, updates, and financial tips. We help drive action and strengthen relationships between financial institutions and their clients.
              </div>
            </div>
          </div>

          <div class="blog-slider__item swiper-slide">
            <div class="blog-slider__img">
              <img src="{{asset('img/emk5.webp')}}" alt="email marketing in dubai">
            </div>
            <div class="blog-slider__content">
              <div class="blog-slider__title">Manufacturing</div>
              <div class="blog-slider__text">We will keep your B2B clients updated with timely and relevant content. Our email campaigns deliver timely, relevant content that highlights product updates, industry insights, and process improvements, helping manufacturers build stronger relationships and enhance communication with their business clients.
              </div>
            </div>
          </div>

          <div class="blog-slider__item swiper-slide">
            <div class="blog-slider__img">
              <img src="{{asset('img/emk6.webp')}}" alt="email marketing in dubai">
            </div>
            <div class="blog-slider__content">
              <div class="blog-slider__title">Automation</div>
              <div class="blog-slider__text">Our automated system streamlines communication across various industries, delivering timely and personalized messages. By automating email campaigns, we enhance efficiency, reduce manual effort, and ensure consistent, targeted outreach, helping businesses stay connected with clients and drive meaningful engagement.
              </div>
            </div>
          </div>

          <div class="blog-slider__item swiper-slide">
            <div class="blog-slider__img">
              <img src="{{asset('img/emk7.webp')}}" alt="email marketing in dubai">
            </div>
            <div class="blog-slider__content">
              <div class="blog-slider__title">E-commerce</div>
              <div class="blog-slider__text">In e-commerce, engaging email campaigns are key to boosting online sales. We create tech-driven, personalized emails that capture attention, promote products, and drive conversions, helping businesses connect with customers and increase revenue through effective digital marketing strategies.
              </div>
            </div>
          </div>

          <div class="blog-slider__item swiper-slide">
            <div class="blog-slider__img">
              <img src="{{asset('img/emk8.webp')}}" alt="email marketing in dubai">
            </div>
            <div class="blog-slider__content">
              <div class="blog-slider__title">B2B Marketing</div>
              <div class="blog-slider__text">Our B2B marketing campaigns target key decision-makers with personalized emails that address their specific business challenges. By delivering tailored solutions and insights, we help businesses build strong connections, foster trust, and drive meaningful conversations that lead to successful outcomes.
              </div>
            </div>
          </div>

          <div class="blog-slider__item swiper-slide">
            <div class="blog-slider__img">
              <img src="{{asset('img/emk9.webp')}}" alt="email marketing in dubai">
            </div>
            <div class="blog-slider__content">
              <div class="blog-slider__title">Retail Brands</div>
              <div class="blog-slider__text">We specialize in promoting your latest products and offers to capture customer attention. Our targeted campaigns highlight new arrivals and special deals, driving engagement and increasing sales. Let us help your retail brand stand out and attract more shoppers effectively.
              </div>
            </div>
          </div>
          
        </div>
        <div class="blog-slider__pagination"></div>
      </div>

      {{-- end new --}}
      {{-- <div class="col-lg-4 my-3 px-4">
        <div class="row xsh">
          <div class="col-lg-12  text-center">
            <img src="{{asset('img/emk1.webp')}}" alt="Quickness">
            <h4 class=" text-center">Real Estate</h4>
            <p class="px-lg-4 text-lg-justify px-0">Real Estate businesses need home-buying clients. And, we Target home buyers and investors with personalized real estate email campaigns.</p>  
          </div>  
        </div>    
      </div>

      <div class="col-lg-4 my-3 px-4 ">
        <div class="row xsh">
          <div class="col-lg-12  text-center">
            <img src="{{asset('img/emk2.webp')}}" alt="desired">
            <h4 class="text-center">Education</h4>
            <p class="px-lg-4 text-lg-justify px-0">In the education sector, we engage students and parents with tailored emails.
            </p>  
          </div>  
        </div>    
      </div>

      <div class="col-lg-4 my-3 px-4 ">
        <div class="row xsh">
          <div class="col-lg-12  text-center">
            <img src="{{asset('img/emk3.webp')}}" alt="measure">
            <h4 class="text-center">Healthcare</h4>
            <p class="px-lg-4 text-lg-justify px-0">Here, we will update your potential patients through custom healthcare email campaigns.
            </p>
          </div>  
        </div>    
      </div>

      <div class="col-lg-4 my-3 px-4 ">
        <div class="row xsh">
          <div class="col-lg-12  text-center">
            <img src="{{asset('img/emk4.webp')}}" alt="investment">
            <h4 class="text-center">Finance</h4>
            <p class="px-lg-4 text-lg-justify px-0">Finance is all about trust. And, we will build trust and drive action with informative email campaigns.
            </p>
          </div>  
        </div>    
      </div>

      <div class="col-lg-4 my-3 px-4 ">
        <div class="row xsh">
          <div class="col-lg-12  text-center">
            <img src="{{asset('img/emk5.webp')}}" alt="investment">
            <h4 class="text-center">Manufacturing</h4>
            <p class="px-lg-4 text-lg-justify px-0">We will keep your B2B clients updated with timely and relevant content.
            </p>
          </div>  
        </div>    
      </div>

      <div class="col-lg-4 my-3 px-4 ">
        <div class="row xsh">
          <div class="col-lg-12  text-center">
            <img src="{{asset('img/emk6.webp')}}" alt="investment">
            <h4 class="text-center">Automation</h4>
            <p class="px-lg-4 text-lg-justify px-0">We automated our system to streamline communication with clients in various industries.
            </p>
          </div>  
        </div>    
      </div>

      <div class="col-lg-4 my-3 px-4 ">
        <div class="row xsh">
          <div class="col-lg-12  text-center">
            <img src="{{asset('img/emk7.webp')}}" alt="investment">
            <h4 class="text-center">E-commerce</h4>
            <p class="px-lg-4 text-lg-justify px-0">E-commerce needs tech email campaigns. And, we boost online sales with engaging email campaigns.
            </p>
          </div>  
        </div>    
      </div>

      <div class="col-lg-4 my-3 px-4 ">
        <div class="row xsh">
          <div class="col-lg-12  text-center">
            <img src="{{asset('img/emk8.webp')}}" alt="investment">
            <h4 class="text-center">B2B Marketing</h4>
            <p class="px-lg-4 text-lg-justify px-0">Our campaign will reach decision-makers with personalized emails to solve their business challenges.
            </p>
          </div>  
        </div>    
      </div>

      <div class="col-lg-4 my-3 px-4 ">
        <div class="row xsh">
          <div class="col-lg-12  text-center">
            <img src="{{asset('img/emk9.webp')}}" alt="investment">
            <h4 class="text-center">Retail Brands</h4>
            <p class="px-lg-4 text-lg-justify px-0">Digital Arabia will promote your latest products and offers.
            </p>
          </div>  
        </div>    
      </div> --}}

    

      


    </div>
  </div>
</section>

<section class="bigboex2 mt-5 mb-5">
  <div class="container">
    <div class="row">
        <div class="title text-center mb-4">
          <h2>Our Email Marketing Technology Stack</h2>
        </div>
        <div class="col-lg-6 mb-5">
          <div class="boxyle"><ul><li class="blim"> Email Service Providers (ESPs)</li></ul></div>
          <div class="boxyle"><ul><li class="blim "> Customer Relationship Management (CRM)</li></ul></div>
          <div class="boxyle"><ul><li class="blim "> Marketing Automation</li></ul></div>
          <div class="boxyle"><ul><li class="blim "> Email Design Tools</li></ul></div>
          <div class="boxyle"><ul><li class="blim "> Analytics & Reporting</li></ul></div>
          <div class="boxyle"><ul><li class="blim "> A/B Testing</li></ul></div>
        </div>
        <div class="col-lg-6 text-center">
          <img src="{{asset('img/emkk.webp')}}" alt="email marketing in dubai">
        </div>
    </div>
  </div>
</section>



<section class="mt-2 mb-2 ">
  <div class="container">
      <h3 class="text-capitalize mt-4 text-center mb-20">Frequently Asked Question</h3>
      <div class="row">
          <div class="col-lg-12">
              <div class="accordion mb-4" id="accordionExample">
                  <div class="accordion-item">
                  <h4 class="accordion-header" id="headingOne">
                      <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                        How long does it take to see results from email marketing?
                      </button>
                  </h4>
                  <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                      <div class="accordion-body">
                        Typically, you’ll see initial engagement within the first few days. And, you will notice conversions building over time. It takes ideally 2-3 months to see the expected  results. But, with e-mail marketing transparency is a must and hence you should look for such companies who provide you with transparent services.
                      </div>
                  </div>
                  </div>
                  <div class="accordion-item">
                  <h4 class="accordion-header" id="headingTwo">
                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                        What types of businesses benefit from email marketing in Dubai?
                      </button>
                  </h4>
                  <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                      <div class="accordion-body">
                        Email Marketing in Dubai will benefit every business that is running in the city. It works for various industries. Email marketing will help your real estate, e-commerce and other businesses by increasing the sales and by attracting more customers. It will benefit you but all you have to show is patience and always try to invest in the right email marketing company to get the best results.

                      </div>
                  </div>
                  </div>
                  <div class="accordion-item">
                  <h4 class="accordion-header" id="headingThree">
                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                        Can I track the performance of my email campaigns?
                      </button>
                  </h4>
                  <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                      <div class="accordion-body">
                        Yes, our service provides detailed reports on metrics like open rates, click-through rates, and conversions. Such parameters are very crucial to improve the company's sales. It is very important to track the performance as an investment, because you must be aware of the work. And, you should always verify from the marketing company about the expected results, when they will deliver it.

                      </div>
                  </div>
                  </div>

                  <div class="accordion-item">
                      <h4 class="accordion-header" id="headingfor">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefor" aria-expanded="false" aria-controls="collapsefor">
                            What’s the average ROI for email marketing?
                          </button>
                      </h4>
                      <div id="collapsefor" class="accordion-collapse collapse" aria-labelledby="headingfor" data-bs-parent="#accordionExample">
                          <div class="accordion-body">
                            Email marketing through Digital Arabia can deliver an ROI of up to 4400%. ROI is a very important criteria to judge the success of any marketing campaign. ROI or return on Investment should be at least more than 70% because that's the power an email marketing campaign holds. Many companies such as Digital Arabia are giving very high ROI and at very low rates.
                          </div>
                      </div>
                  </div>

                  {{-- n --}}

                  <div class="accordion-item">
                      <h4 class="accordion-header" id="headingfore">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefore" aria-expanded="false" aria-controls="collapsefore">
                            Can you help with content for my email campaigns?
                          </button>
                      </h4>
                      <div id="collapsefore" class="accordion-collapse collapse" aria-labelledby="headingfore" data-bs-parent="#accordionExample">
                          <div class="accordion-body">
                            Digital Arabia provides content creation services that align with your business needs. They have designed their format in such a way so that it will push your sales multiple times.
                          </div>
                      </div>
                  </div>

                  <div class="accordion-item">
                      <h4 class="accordion-header" id="headingforr">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseforr" aria-expanded="false" aria-controls="collapseforr">
                            How do you ensure my emails don’t end up in the spam folder?
                          </button>
                      </h4>
                      <div id="collapseforr" class="accordion-collapse collapse" aria-labelledby="headingforr" data-bs-parent="#accordionExample">
                          <div class="accordion-body">
                            We follow best practices for email deliverability. We have list hygiene and avoiding spam triggers. The idea is to land in the main mail and not in the spam. And, for this we implement a lot of modern strategies and tools to reach your products to larger audiences. We have a team of experts who are masters of email marketing. They know exactly what they have to do to avoid falling into spam.
                          </div>
                      </div>
                  </div>

                  <div class="accordion-item">
                      <h4 class="accordion-header" id="headingfort">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefort" aria-expanded="false" aria-controls="collapsefort">
                            What’s the email open rate?

                          </button>
                      </h4>
                      <div id="collapsefort" class="accordion-collapse collapse" aria-labelledby="headingfort" data-bs-parent="#accordionExample">
                          <div class="accordion-body">
                            The open rate varies but a good campaign in Dubai can expect 20-30% on average. Open rate will ensure that you are investing in the right company or not. Hence, you must choose companies who are good at open rate and keep everything as clean as it is. Many companies are available in the market which provide decent open rates and hence you should choose them to avoid any hustle.
                          </div>
                      </div>
                  </div>

                  <div class="accordion-item">
                      <h4 class="accordion-header" id="headingfory">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefory" aria-expanded="false" aria-controls="collapsefory">
                            Do you offer email automation?

                          </button>
                      </h4>
                      <div id="collapsefory" class="accordion-collapse collapse" aria-labelledby="headingfory" data-bs-parent="#accordionExample">
                          <div class="accordion-body">
                            Yes, Digital Arabia will set up automated email workflows to make sure you get timely and relevant communication. Email automation is a smart way to be able to deliver the work on time. We at Digital Arabia are using advanced technology to make sure that we deliver up-to-date services and on time.

                          </div>
                      </div>
                  </div>
                  
              </div>
          </div>
      </div>
  </div>
</section>




@endsection

