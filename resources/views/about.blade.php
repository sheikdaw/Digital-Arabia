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
    <section class="container-fluid text-center p-0">
        {{-- <div class="container">
            {{-- <div class="content">
                <div class="links">
                    <a href="#"> Home </a>
                    <a href="#"> About Us </a>
                </div>
                <h1> About Our Company </h1>
                <img src="{{asset('img/sericon/about.png')}}" alt="aboutus" class="side-img2 slide_up_down">
            </div>
            
        </div> --}}
        <img src="{{asset('img/abous.webp')}}" class="img-fluid" alt="aboutus">
    </section>
    <!-- ====== end inner-header style-5 ====== -->

    <!--Contents-->
    <main class="about-page style-2">

        <!-- ====== start careers-features ====== -->
        <section class="about style-2 section-padding">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-12">
                        <p class="text-justify fnt">Digital Arabia was established in 2016, with 10 years of expertise in the region. By providing innovative and effective integrated marketing solutions, we help brands to establish themselves in their respective markets.<br><br>

                            Our continued pursuit of professional knowledge and utilizing the best of technology keeps us ahead of the competition. With our clear vision and perfect strategy planning, we focus on client’s objectives to deliver the best digital outcomes.<br><br>

                            Customer satisfaction is a priority for us as we work to provide the best solutions to grow their businesses and realize their goals. We invest in and collaborate with technology to bring the best ideas to work so that you may be benefited from the results.<br><br>

                            With a clear understanding of consumer attributes and how different audiences interact with your brand across all channels and devices, we deliver coordinated experiences that can maximize your business results. With Digital Arabia, explore multiple scenarios for future marketing efforts and predict performance based on your objectives.</p>
                    </div>
                    <div class="col-lg-6">
                        <div class="img img-cover">
                            <img src="{{asset('img/sie2.webp')}}" alt="aboutus">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="info px-lg-1">
                            <div class="section-head style-5 mb-40">
                                <h1 class="mb-20"> Work For Your Incredible Success </h1>
                            </div>
                            <ul class="nav nav-pills" id="pills-tab" role="tablist">
                                <li class="nav-item" role="presentation">
                                  <button class="nav-link active" id="abt1-tab" data-bs-toggle="pill" data-bs-target="#abt1" type="button" role="tab" aria-controls="pills-home" aria-selected="true">
                                        Our Mission
                                  </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                  <button class="nav-link" id="abt2-tab" data-bs-toggle="pill" data-bs-target="#abt2" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">
                                        Our vision
                                  </button>
                                </li>

                            </ul>
                            <div class="tab-content" id="pills-tabContent">
                                <div class="tab-pane fade show active" id="abt1" role="tabpanel">
                                    <p class="text"> Our mission is to combine passion & purpose and align it with our values to create a meaningful relationship with our clients. </p>
                                    
                                </div>
                                <div class="tab-pane fade" id="abt2" role="tabpanel">
                                    <p class="text"> Our vision is to work to build a better experience for our customers and enhance the business growth with great ideas that create value and reliable competitive advantage for our clients. </p>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </section>
        


      
        <!-- ====== start blog ====== -->
        {{-- <section class="blog style-8">
            <div class="container">
                <div class="content section-padding">
                    <div class="section-head text-center mb-70 style-5">
                        <h2 class="mb-20"> News & <span> Insights </span> </h2>
                        <p>More than 15,000 companies trust and choose Itech</p>
                    </div>
                    <div class="blog-content">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="main-post wow fadeInUp">
                                    <div class="img img-cover">
                                        <img src="{{asset('img/blog/18.jpg')}}" alt="Analysis">
                                        <div class="tags">
                                            <a href="#"> Analysis </a>
                                        </div>
                                    </div>
                                    <div class="info pt-30">
                                        <div class="date-author">
                                            <a href="#" class="date">
                                                Nov 21, 2022
                                            </a>
                                            <span class="color-999 mx-3"> | </span>
                                            <a href="#" class="author color-999">
                                                By <span class="color-000 fw-bold"> Admin </span>
                                            </a>
                                        </div>
                                        <h4 class="title">
                                            <a href="#"> Create Live Segments & Target The Right People For Your Amazing Team. </a>
                                        </h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="side-posts">
                                    <div class="item wow fadeInUp">
                                        <div class="img img-cover">
                                            <img src="{{asset('img/blog/19.jpg')}}" alt="digital">
                                        </div>
                                        <div class="info">
                                            <div class="date-author">
                                                <a href="#" class="date">
                                                    Nov 21, 2022
                                                </a>
                                                <span class="color-999 mx-3"> | </span>
                                                <a href="#" class="author color-999">
                                                    By <span class="color-000 fw-bold"> Admin </span>
                                                </a>
                                            </div>
                                            <h4 class="title">
                                                <a href="#"> Best unlocked me an striking perceive. </a>
                                            </h4>
                                        </div>
                                    </div>
                                    <div class="item wow fadeInUp" data-wow-delay="0.2s">
                                        <div class="img img-cover">
                                            <img src="{{asset('img/blog/20.jpg')}}" alt="arabia">
                                        </div>
                                        <div class="info">
                                            <div class="date-author">
                                                <a href="#" class="date">
                                                    Nov 21, 2022
                                                </a>
                                                <span class="color-999 mx-3"> | </span>
                                                <a href="#" class="author color-999">
                                                    By <span class="color-000 fw-bold"> Admin </span>
                                                </a>
                                            </div>
                                            <h4 class="title">
                                                <a href="#"> Me in resolution pianoforte continuing we. </a>
                                            </h4>
                                        </div>
                                    </div>
                                    <div class="item wow fadeInUp" data-wow-delay="0.4s">
                                        <div class="img img-cover">
                                            <img src="{{asset('img/blog/21.jpg')}}" alt="">
                                        </div>
                                        <div class="info">
                                            <div class="date-author">
                                                <a href="#" class="date">
                                                    Nov 21, 2022
                                                </a>
                                                <span class="color-999 mx-3"> | </span>
                                                <a href="#" class="author color-999">
                                                    By <span class="color-000 fw-bold"> Admin </span>
                                                </a>
                                            </div>
                                            <h4 class="title">
                                                <a href="#"> Most my no spot felt by no he in forfeited. </a>
                                            </h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> --}}
        <!-- ====== end blog ====== -->

    </main>
    <!--End-Contents-->


@endsection

