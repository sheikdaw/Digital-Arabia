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
  <section class="inner-header seradbaner style-5">
  <div class="container">
      <div class="content">
          
        <h1> Search Advertising: Your Path to<br> Digital Triumph with Digital Arabia  </h1>
          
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

                            
                            <p class="mb-40">
                              Picture being able to get your name noticed as people search for things or align with your offerings. This is what Search Advertising is all about. At Digital Arabia, we do more than just offer a service; we open doors to a world where your name can soar without end.
                           </p>
\                         </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- new --}}
            <div class="container-fluid py-3 bg-dark">
              <div class="container">
                  <div class="row gx-5">
                      <div class="col-lg-12">
                          <div class="main-info">
      
                              
                             
      
                              <h3 class="text-capitalize text-white text-center mt-2 mb-2"> Why Choose Search Advertising?</h3>
                              <div class="row">
                                <div class="col-lg-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/sa1.webp')}}" class="siconsiz" alt="Precision"> <br> <h4 class="text-dark">Precision Targeting</h4><p>Search Advertising is not like conventional advertising that spread out too far. It lets you pick exact words, Confirming that those searching for your offerings will be exposed to your ads.
                                </p></div></div>
                                <div class="col-lg-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/sa2.webp')}}" class="siconsiz" alt="Immediate"> <br> <h4>Immediate Visibility</h4><p>Using Search Ads, your brand can attain top rankings just as people look for answers. This quick timing boosts the likelihood of them getting involved and making a purchase.</p></div></div>
                                <div class="col-lg-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/sa3.webp')}}" class="siconsiz" alt="Cost Control"> <br> <h4>Cost Control</h4><p>Search Advertising lets you change your budget, letting you set top prices for words and manage your cash. You pay only when your ad is clicked, so your money is used well.
                                </p></div></div>
                                <div class="col-lg-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/sa4.webp')}}" class="siconsiz" alt="Measurable"> <br> <h4>Measurable Results</h4><p>Online, info is king. Search Ads give full details on how your ads perform, letting you track clicks, conversions, and return on investment (ROI).</p></div></div>
                               
                                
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
                <h3 class="text-capitalize text-center mb-20">Our Approach To Search Advertising</h3>
                <div class="row d-flex justify-content-center">
                  <div class="col-lg-4 my-3 px-4">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/se1.webp')}}" class="siconsiz" alt="Strategic">
                        <h4 class=" text-center">Strategic Insights</h4>
                        <p class="px-2">We start by learning about your brand, field, and who you want to reach. Knowing your aims and the market, we make a Search Ads plan that fits with your people and your target.</p>  
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-4 my-3 px-4 ">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/se2.webp')}}" class="siconsiz" alt="Keyword">
                        <h4 class="text-center">Keyword Mastery</h4>
                        <p class="px-2">Our professionals do careful keyword research to find strong words that fit with what people want. This makes sure your ads are shown to those who will probably click and buy.
                        </p>  
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-4 my-3 px-4 ">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/se3.webp')}}" class="siconsiz" alt="Compelling">
                        <h4 class="text-center">Compelling Ad Copy</h4>
                        <p class="px-2">Making strong ad copy is a skill. Our team makes ad copy that grabs eyes and gives clear, strong messages that push people to act.
                        </p>
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-4 my-3 px-4 ">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/se4.webp')}}" class="siconsiz" alt="Optimization">
                        <h4 class="text-center">Data-Driven Optimization</h4>
                        <p class="px-2">The work isn't done when the ads are out. We keep a close watch on how the ads do and make smart changes using numbers to get the best out of them and to use chances well.

                        </p>
                      </div>  
                    </div>    
                  </div>

                  <div class="col-lg-4 my-3 px-4 ">
                    <div class="row xsh">
                      <div class="col-lg-12  text-center">
                        <img src="{{asset('img/sicon/se5.webp')}}" class="siconsiz" alt="Transparency">
                        <h4 class="text-center">Transparency And Collaboration</h4>
                        <p class="px-2">We communicate openly and clearly with you. We give you a complete overview of how your ad is doing, ensuring that your brand's message captures the audience's attention.

                        </p>
                      </div>  
                    </div>    
                  </div>
                  
                  

                </div>
              </div>
              </div>
            </div>
        </div>

        <div class="container-fluid py-3 bg-dark">
          <div class="container">
              <div class="row gx-5">
                  <div class="col-lg-12">
                      <div class="main-info">
  
                          
                         
  
                          <h3 class="text-capitalize text-white text-center mt-2 mb-2"> Our Search Advertising Services</h3>
                          <div class="row">
                            <div class="col-lg-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/sa5.webp')}}" class="siconsiz" alt="Research"> <br> <h4 class="text-dark">Keyword Research And Analysis</h4><p>We find top Keywords that mean a lot to the people you want to reach. By knowing what users want, we make sure your ads show to those who really look for what you sell or do.
                            </p></div></div>
                            <div class="col-lg-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/sa6.webp')}}" class="siconsiz" alt="Strategic"> <br> <h4>Strategic Campaign Planning</h4><p>We work hand in hand with you to learn about your label, what you want to achieve, and how the market moves. This knowledge shapes the strategic campaign plan that fits in line with your business objectives.
                            </p></div></div>
                            <div class="col-lg-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/sa7.webp')}}" class="siconsiz" alt="Targeted"> <br> <h4>Targeted Audience Segmentation</h4><p>By splitting up our audience, we make sure your ads target the appropriate individuals at the best times. We focus on age groups, places, and how people act to really power up your ad runs.</p></div></div>
                            <div class="col-lg-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/sa8.webp')}}" class="siconsiz" alt="Local"> <br> <h4>Local Advertising</h4><p>For firms aiming at certain areas, what we do to push ads locally is super helpful. We make certain your ads pop up for people where you want to sell, helping you pull in local crowds.</p></div></div>

                            <div class="col-lg-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/sa9.webp')}}" class="siconsiz" alt="Remarketing"> <br> <h4>Remarketing And Retargeting</h4><p>If you're losing possible buyers, don't worry. With our strategic plans for remarking and targeting again, we bring back people who saw your content but didn't buy yet.
                            </p></div></div>
                            <div class="col-lg-6 p-2"><div class="btn-yel3"><img src="{{asset('img/sicon/sa10.webp')}}" class="siconsiz" alt="Customized"> <br> <h4>Customized Strategies</h4><p>The way we get your ads in searches is made just for you, fitting what your brand needs and wants to do. Whether you're new and want to grow fast, or big and want to get bigger, our approach changes according to your needs.</p>
                              <p>Let Digital Arabia guide you through the fast-changing online world and take your brand to new heights. Your brand's big change begins with our help.</p>
                            </div></div>
                           
                            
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
                            <h2 class="text-capitalize text-dark mb-20"> Take Your Business To The Next Level With Search Advertising Services
                            </h2>
                            <p class="mb-10 text-center">
                                Reach out to Digital Arabia and Schedule a Call To Get Started Today.
                            </p>
                            @include('layouts.contatus')
                          </div>

                            <h3 class="text-capitalize mt-4 text-center mb-20">Frequently Asked Question </h3>
                            <div class="accordion mb-4" id="accordionExample">
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                      What platforms can I pick for Search Ads?

                                    </button>
                                  </h2>
                                  <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      Search Ads are mostly done on search platforms like Google and Bing. Google Ads and Bing Ads are well-liked platforms where companies can set up and look after their ad campaigns.

                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                      How can I tell if my Search Ads are doing well?

                                    </button>
                                  </h2>
                                  <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      You can see if your Search Ads work by looking at metrics like click-through rate (CTR), conversion rate, and return on investment (ROI). If your ads get clicks and make buyers, that means they are doing well.

                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                      What's the difference between organic search results and Search Advertising?
                                    </button>
                                  </h2>
                                  <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      When you look up something online, you see two kinds of things: free listings, called organic search results, and paid ads, known as Search Advertising. The organic ones come up from good SEO work, while paid ads show right away because you pay for them to be there.
                                    </div>
                                  </div>
                                </div>

                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingfor">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefor" aria-expanded="false" aria-controls="collapsefor">
                                      Can I make changes to my ads after they're live?
                                    </button>
                                  </h2>
                                  <div id="collapsefor" class="accordion-collapse collapse" aria-labelledby="headingfor" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      Yes, you can change your live ads. Changing them often is actually a smart move. We keep an eye on how your ads do and tweak words, what the ads say, and who sees them to get better outcomes.
                                    </div>
                                  </div>
                                </div>

                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingfive">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefive" aria-expanded="false" aria-controls="collapsefive">
                                      Do I need a big budget for effective Search Advertising?
                                    </button>
                                  </h2>
                                  <div id="collapsefive" class="accordion-collapse collapse" aria-labelledby="headingfive" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                      No, you don't have to have a huge budget to do well in Search Ads. Sure, more money can help show your ads more, but that's not all that counts. Picking the right words, making solid ads, and aiming at the right people is key to spending what you have smartly and with good results.

                                    </div>
                                  </div>
                                </div>


                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingsix">
                                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsesix" aria-expanded="false" aria-controls="collapsesix">
                                        How do I know if Search Advertising is the right choice for my business?
                                      </button>
                                    </h2>
                                    <div id="collapsesix" class="accordion-collapse collapse" aria-labelledby="headingsix" data-bs-parent="#accordionExample">
                                      <div class="accordion-body">
                                        Search Ads can work for many types of businesses, but whether they're right for you depends on what you want to achieve and who you're trying to reach.  Our experts can assist in determining if Search Ads align with your business objectives.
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

