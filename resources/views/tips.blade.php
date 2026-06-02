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
    <section class="inner-header style-5">
        <div class="container">
            <div class="content">
                <h1 class="text-center"> Tips and Tricks </h1>
                <img src="{{asset('img/header/head7_rock.png')}}" alt="Tips and Tricks" class="side-img slide_up_down">
            </div>
        </div>
    </section>
    <!-- ====== end inner-header style-5 ====== -->

    <!--Contents-->
    <main class="about-page style-2">

        <!-- ====== start careers-features ====== -->
        <section class="about style-2 pt-4">
            <div class="container">
                <div class="row align-items-center">

                    <div class="col-lg-12">
                        <div class="info px-lg-5">
                            
                            <h3 class="mb-2 ">Why digital marketing is essential in digital era</h3>
                            <P class="mb-10 fnt">In this era, there are many businesses that grow rapidly. Digital marketing strategy helps you to achieve your goal using online marketing. With the help of these new technologies, there is some new marketing strategy to learn for business people to promote their product and services.</P>

                            <P class="mb-10 fnt">Digital Marketing is not about the website, social networks, blogs or even digital advertising. Marketing in the digital era is about nourishing, sharing and caring. In other words, transforming prospects into customers. Bringing your visitors or fans into faithful customers. Digital marketing is about building trustworthy relationships through content creation, inbound marketing, influencers relations.</P>

                            <P class="mb-10 fnt">People spend more and more time on the Internet, mainly browsing information. This is a great opportunity for business to share content and information about their business. And it goes further than business and services descriptions. It is about stories, tutorials, news snacks, testimonials, and advice.</P>

                            <br>
                            <h3 class="mb-2 ">10 tips to increase brand growth online</h3>
                            <P class="mb-10 fnt">Capture the attention of your targeted audience by creating an online brand presence. Today consumer’s look to connect directly with business owners and hear their stories before they make a decision on whether to buy their products or services. With that in mind, let’s examine insights as to how to effectively increase your online brand growth</P>

<div class="accordion" id="accordionExample">
  <div class="accordion-item">
    <h2 class="accordion-header" id="headingOne">
      <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
       <b> Be Consistent With Branding </b>
      </button>
    </h2>
    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
      <div class="accordion-body">
        It’s important to display a consistent branding strategy across all online channels. This creates brand recognition and helps to reinforce the brand.
      </div>
    </div>
  </div>
  <div class="accordion-item">
    <h2 class="accordion-header" id="headingTwo">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
        <b>  Build your Online Brand
        </b>
      </button>
    </h2>
    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
      <div class="accordion-body">
        Know your target market. Get to understand who they are, what are they searching for. Finally, set up your website with the target market in mind.
      </div>
    </div>
  </div>
  <div class="accordion-item">
    <h2 class="accordion-header" id="headingThree">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
        <b> Produce and Distribute Great Quality Content
        </b>
      </button>
    </h2>
    <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
      <div class="accordion-body">
        Creating quality content has become essential to any successful marketing strategy today.
      </div>
    </div>
  </div>


  <div class="accordion-item">
    <h2 class="accordion-header" id="headingfour">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefour" aria-expanded="false" aria-controls="collapsefour">
        <b> Research Your Audience More Deeply
        </b>
      </button>
    </h2>
    <div id="collapsefour" class="accordion-collapse collapse" aria-labelledby="headingfour" data-bs-parent="#accordionExample">
      <div class="accordion-body">
        Before creating a new product, survey your audience through your email communication to see what they want and need.
      </div>
    </div>
  </div>

  <div class="accordion-item">
    <h2 class="accordion-header" id="headingfive">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefive" aria-expanded="false" aria-controls="collapsefive">
        <b> Search Engine Optimization
        </b>
      </button>
    </h2>
    <div id="collapsefive" class="accordion-collapse collapse" aria-labelledby="headingfive" data-bs-parent="#accordionExample">
      <div class="accordion-body">
        An effective SEO plan will increase your search ranking and generate traffic of leads and sales to your website. Enhance your online branding through great strategies that will get you present online.
      </div>
    </div>
  </div>

  <div class="accordion-item">
    <h2 class="accordion-header" id="headingsix">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsesix" aria-expanded="false" aria-controls="collapsesix">
        <b> Increase your Online Presence
        </b>
      </button>
    </h2>
    <div id="collapsesix" class="accordion-collapse collapse" aria-labelledby="headingsix" data-bs-parent="#accordionExample">
      <div class="accordion-body">
        Online is a great way of gaining the right attention of your audience and finding the best ways to enhance your online branding.
      </div>
    </div>
  </div>

  <div class="accordion-item">
    <h2 class="accordion-header" id="headingseven">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseseven" aria-expanded="false" aria-controls="collapseseven">
        <b> Optimize Your Website
        </b>
      </button>
    </h2>
    <div id="collapseseven" class="accordion-collapse collapse" aria-labelledby="headingseven" data-bs-parent="#accordionExample">
      <div class="accordion-body">
        Website creation is one of the most important branding tools for business and it helps to improve your brand visibility.
      </div>
    </div>
  </div>

  <div class="accordion-item">
    <h2 class="accordion-header" id="headingeite">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseeite" aria-expanded="false" aria-controls="collapseeite">
        <b> Social Media
        </b>
      </button>
    </h2>
    <div id="collapseeite" class="accordion-collapse collapse" aria-labelledby="headingeite" data-bs-parent="#accordionExample">
      <div class="accordion-body">
        Social media is one of the most effective ways to promote business and helps to enhance the visibility of your brand.
      </div>
    </div>
  </div>

  <div class="accordion-item">
    <h2 class="accordion-header" id="headingnine">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsenine" aria-expanded="false" aria-controls="collapsenine">
        <b> Start a Blog
        </b>
      </button>
    </h2>
    <div id="collapsenine" class="accordion-collapse collapse" aria-labelledby="headingnine" data-bs-parent="#accordionExample">
      <div class="accordion-body">
        The most effective way to improve the visibility of your brand online is blogging. A blog can enhance your brand and helps to improve the chances of success.
      </div>
    </div>
  </div>

  <div class="accordion-item">
    <h2 class="accordion-header" id="headingten">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseten" aria-expanded="false" aria-controls="collapseten">
        <b> Make all of your decisions
        </b>
      </button>
    </h2>
    <div id="collapseten" class="accordion-collapse collapse" aria-labelledby="headingten" data-bs-parent="#accordionExample">
      <div class="accordion-body">
        Think about the purpose of your website. Make a plan to sell products and services online.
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

