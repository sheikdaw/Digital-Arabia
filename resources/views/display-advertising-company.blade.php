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

@endsection
@section('content')

   <!-- ====== start inner-header style-5 ====== -->
   <section class="inner-header disadbaner style-5">
  <div class="container">
      <div class="content">
          
        <h1> Online Display Advertising Services<br> Digital Arabia </h1>
          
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

                            <h3 class="text-capitalize text-center mb-20">  </h3>
                            <p class="mb-40">
                              Display Advertising is the art of  visual storytelling and data-driven precision. When executed skillfully, Display Advertising has the power to not only catch the eye but also leave a lasting impact on the minds of your target audience. Digital Arabia, we're dedicated to amplify your brand's digital presence with our blend of expertise, imagination, and innovation, your path to digital distinction begins here.
                            </p>



                            <h3 class="text-capitalize text-center mb-20">Boost Your Brand Awareness with Our Display Advertising</h3>

                            <p class="mb-20">
                                Our team of skilled designers and digital marketing specialists collaborate closely with our clients to fully understand their business objectives and develop unique campaigns that have the greatest possible impact. We are dedicated to giving our clients the highest possible return on investment and have a proven track record of success in a variety of industries.
                            </p>

                            <p class="mb-20">
                                We are aware that every organisation is different, which is why we take the time to learn about your unique objectives and requirements before developing a display advertising strategy that is effective for you.
                            </p>


                            <h3 class="text-capitalize text-center mb-20">Why Invest in Display Advertising?</h3>
                            <p class="mb-20">
                                Online display advertising is a well-liked type of digital marketing due to its visual appeal and targeting capabilities. Display advertising are sponsored advertisements that users see while browsing the internet. 
                            </p>

                            <div class="row">
                              <div class="col-lg-6 mb-1">
                                  
                                  <div class="bigboex mb-2"><ul><li class="blim"> Attractive to the eye and attention-grabbing</li></ul></div>
                                  <div class="bigboex mb-2"><ul><li class="blim "> Expanded reach</li></ul></div>
                                  <div class="bigboex mb-2"><ul><li class="blim "> Ability to aim effectively</li></ul></div>
                                  <div class="bigboex mb-2"><ul><li class="blim "> Returning to your loyal audience</li></ul></div>
                                  <div class="bigboex mb-2"><ul><li class="blim "> Real-time metrics and tracking</li></ul></div>
                              </div>
                              <div class="col-lg-6 text-center mb-1 ">
                                <img src="{{asset('img/dis2.webp')}}" class="img-fluid" alt="Attractive">
                                  
                              </div>
                              
                          </div>

                            

                        </div>
                    </div>
                </div>
            </div>
        </div>


    {{-- new --}}
    <div class="container-fluid bgwa">
        <div class="container">
          <div class="row mt-2 mb-2">
          <div class="col-lg-12 mt-4">
            <h3 class="text-capitalize text-center mb-20">Our Approach Towards Display Advertising</h3>
            <div class="row d-flex justify-content-center">
              <div class="col-lg-4 my-3 px-4">
                <div class="row xsh">
                  <div class="col-lg-12  text-center">
                    <img src="{{asset('img/sicon/dai1.webp')}}" class="img-fluid" alt="Advertising">
                    <h4 class=" text-center">Campaign Strategy And Structure</h4>
                    <p class="px-lg-2 px-0">We thoroughly analyse your target audience to identify the most effective publications and display networks to reach them.</p>  
                  </div>  
                </div>    
              </div>

              <div class="col-lg-4 my-3 px-4 ">
                <div class="row xsh">
                  <div class="col-lg-12  text-center">
                    <img src="{{asset('img/sicon/dai2.webp')}}" class="img-fluid" alt="Targeting">
                    <h4 class="text-center">Targeting Expertise</h4>
                    <p class="px-lg-2 px-0">Targeting strategies might be determined by geography, demographics, behaviours, or previous performance. We examine your audience to determine how best to reach them.
                    </p>  
                  </div>  
                </div>    
              </div>

              <div class="col-lg-4 my-3 px-4 ">
                <div class="row xsh">
                  <div class="col-lg-12  text-center">
                    <img src="{{asset('img/sicon/dai3.webp')}}" class="img-fluid" alt="Optimization">
                    <h4 class="text-center">Ad Optimization</h4>
                    <p class="px-lg-2 px-0">To increase traffic and produce leads, we concentrate on developing and optimising ads that are captivating. Performance and effectiveness are always in the back of our minds as we experiment with A/B testing.
                    </p>
                  </div>  
                </div>    
              </div>

              <div class="col-lg-4 my-3 px-4 ">
                <div class="row xsh">
                  <div class="col-lg-12  text-center">
                    <img src="{{asset('img/sicon/dai4.webp')}}" class="img-fluid" alt="Strategy">
                    <h4 class="text-center">Landing Page Strategy And Design</h4>
                    <p class="px-lg-2 px-0">A call-to-action, clarity, and beauty should all be combined to create a landing page that is conversion-optimized. We make sure that your brand's design rules are followed and that ads and landing pages stay consistent.
                    </p>
                  </div>  
                </div>    
              </div>

              <div class="col-lg-4 my-3 px-4 ">
                <div class="row xsh">
                  <div class="col-lg-12  text-center">
                    <img src="{{asset('img/sicon/dai5.webp')}}" alt="Evaluation">
                    <h4 class="text-center">On Going Evaluation</h4>
                    <p class="px-lg-2 px-0">Your display advertising campaigns' tracking is set up, and we regularly check on its development. Each campaign is accompanied by thorough reports and an in-depth evaluation.
                    </p>
                  </div>  
                </div>    
              </div>
              
            

            </div>
          </div>
          </div>
        </div>
    </div>

    @include('layouts.centerform')


    <div class="container-fluid py-3 bg-dark">
        <div class="container">
            <div class="row gx-5">
                <div class="col-lg-12">
                    <div class="main-info">

                        
                       

                        <h3 class="text-capitalize text-white text-center mt-2 mb-2"> Our Display Advertising Services</h3>
                        <div class="row">
                          <div class="col-lg-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/da1.webp')}}" class="siconsiz" alt="Creative"> <br> <h4 class="text-dark">Creative Design</h4><p>We collaborate closely with you to understand your brand, objectives, and target audience. This insight guides the development of a strategic Display Advertising blueprint to your journey.</p></div></div>
                          <div class="col-lg-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/da2.webp')}}" class="siconsiz" alt="Audience"> <br> <h4>Audience Segmentation</h4><p>We conduct in-depth audience research and segmentation to ensure that your ads are displayed to those who are most likely to engage and convert.</p></div></div>
                          <div class="col-lg-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/da3.webp')}}" class="siconsiz" alt="Monitoring"> <br> <h4>Real-Time Monitoring</h4><p>We monitor your campaigns in real time, making data-driven adjustments to capitalize on emerging trends and seize new opportunities.</p></div></div>
                          <div class="col-lg-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/da4.webp')}}" class="siconsiz" alt="Dynamic"> <br> <h4>Dynamic Ad Creatives</h4><p>Our dynamic ad creatives adapt to user behavior, delivering tailored messages that resonate with your audience's interests and preferences.</p></div></div>


                          <div class="col-lg-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/da5.webp')}}" class="siconsiz" alt="Display"> <br> <h4>Cross-Channel Display</h4><p>Our cross-channel approach ensures your brand's message reaches users wherever they spend their digital time. </p></div></div>

                          <div class="col-lg-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/da6.webp')}}" class="siconsiz" alt="Responsive"> <br> <h4>Responsive Design</h4><p>Our responsive design approach ensures that your ads look stunning and function seamlessly across desktops, tablets, and smartphones.</p></div></div>

                          <div class="col-lg-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/da7.webp')}}" class="siconsiz" alt="Interactive"> <br> <h4>Interactive Ad Formats</h4><p>Captivate your audience with interactive ad formats that encourage engagement, such as quizzes, polls, and playable ads. These formats foster active participation, driving higher levels of brand interaction.</p></div></div>

                          <div class="col-lg-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/da8.webp')}}" class="siconsiz" alt="Competitor"> <br> <h4>Competitor Analysis</h4><p>We keep a watchful eye on your competitors' strategies and ad placements, allowing us to identify gaps and opportunities for your brand to stand out and shine.</p></div></div>
                         
                          
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- endnew --}}

            
                  

<div class="container">
<div class="content">
    <div class="row gx-5">
        <div class="col-lg-12">
            <div class="main-info">

              <div class="dibgr text-center">
                <h2 class="text-capitalize text-dark mb-20"> Take Your Business To The Next Level With Display Advertising Services
                </h2>
                <p class="mb-10 text-center">
                    Reach out to Digital Arabia and Schedule a Call To Get Started Today.
                </p>
                @include('layouts.contatus')
            </div>

                            <h3 class="text-capitalize mt-4 text-center mb-20">Frequently Asked Question</h3>
                            <div class="accordion mb-4" id="accordionExample">
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                        What types of ads are used in Display Advertising?
                                    </button>
                                  </h2>
                                  <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        Display Advertising encompasses various ad formats, including static banners, animated banners, videos, interactive ads, rich media ads, expandable ads, and native ads. Each format serves a specific purpose and can be tailored to match your brand's goals.

                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                        What is retargeting in Display Advertising?
                                    </button>
                                  </h2>
                                  <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        Retargeting, also known as remarketing, is a strategy in which ads are shown to users who have previously visited your website or engaged with your brand but did not convert. It aims to bring back these users and encourage them to complete desired actions, such as making a purchase.
                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                        How do you ensure that my ads are displayed on relevant websites?

                                    </button>
                                  </h2>
                                  <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        We use contextual targeting and audience segmentation to ensure your ads are displayed on websites that align with your brand's values and resonate with your target audience. This approach enhances the relevance of your ads and increases the chances of engagement.

                                    </div>
                                  </div>
                                </div>

                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingfor">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefor" aria-expanded="false" aria-controls="collapsefor">
                                        What role does creativity play in Display Advertising?

                                    </button>
                                  </h2>
                                  <div id="collapsefor" class="accordion-collapse collapse" aria-labelledby="headingfor" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        Creativity is crucial in capturing and retaining audience attention. Our team of designers and copywriters craft visually appealing ads with compelling messages that resonate with your audience, making your brand memorable amidst the digital noise.


                                    </div>
                                  </div>
                                </div>

                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingfive">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefive" aria-expanded="false" aria-controls="collapsefive">
                                        How do you handle ad placement and ad networks?

                                    </button>
                                  </h2>
                                  <div id="collapsefive" class="accordion-collapse collapse" aria-labelledby="headingfive" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        We utilize a mix of ad networks, including Google Display Network and other reputable platforms, to ensure optimal ad placement. Our team selects networks based on your target audience and campaign goals to maximize visibility.

                                    </div>
                                  </div>
                                </div>


                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingsix">
                                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsesix" aria-expanded="false" aria-controls="collapsesix">
                                        What if my target audience uses ad blockers?

                                      </button>
                                    </h2>
                                    <div id="collapsesix" class="accordion-collapse collapse" aria-labelledby="headingsix" data-bs-parent="#accordionExample">
                                      <div class="accordion-body">
                                        Ad blockers can affect the visibility of Display Ads. However, we implement strategies to optimize your ads for users who don't use ad blockers. Additionally, certain platforms and formats are less likely to be impacted by ad blockers.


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
    <!-- ====== end careers-features ====== -->




</main>
<!--End-Contents-->

@endsection

