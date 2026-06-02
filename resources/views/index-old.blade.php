@extends('layouts.apps')
@section('content')


    <!-- ====== start header ====== -->
    <header class="section-padding bgs style-1">
        <div class="container">
            <div class="content">
                <div class="row">
                    <div class="col-lg-6 offset-lg-1">
                        <div class="info">
                            <div class="section-head mb-lg-5 mb-2">

                                <h1>
                                    Digital Marketing & IT Solutions
                                </h1>
                                <div class="text">
                                    We transform businesses of most major sectors with powerful and adaptable digital solutions that satisfy the needs of today.
                                </div>
                            </div>

                            <div class="container">
                                <div class="row justify-content-center">
                                    <div class="col-lg-12">

                                        <div class="info">

                                                <div class="row">
                                                <div class="col">
                                                <div class="form-group">
                                                    <select name="ser" required class="form-control" id="isa">

                                                        <option value="Web Development">Web Development</option>
                                                        <option value="Search Engine Optimization">Search Engine Optimization</option>
                                                        <option value="Digital Marketing">Digital Marketing</option>
                                                        <option value="Search Engine Marketing">Search Engine Marketing</option>
                                                        <option value="Industries">Industries</option>
                                                    </select>

                                                </div>
                                                  </div>
                                                  <div class="col">
                                                    <div class="form-group">
                                                    <button type="submit" id="signup_btn" class="btn rounded-pill butn-blue6 hover-blue2 sm-butn fw-bold">
                                                        <span>
                                                            Analyze Now
                                                            <i class="bi bi-arrow-right ms-1"></i>
                                                        </span>
                                                    </button>
                                                    </div>
                                                </div>


                                                    </div>
                                                    <div class="row">
                                                        <div class="col mt-3">

                                                        </div>
                                                        </div>


                                            <form class="form" method="post" id="opfom">
                                                <div class="row mb-2">
                                                    <div class="col">
                                                        <div class="form-group">
                                                            <input type="text" name="" placeholder="Name" class="form-control" id="">

                                                        </div>
                                                     </div>

                                                  <div class="col">
                                                    <div class="form-group">
                                                        <input type="text" name="" placeholder="Phone" class="form-control" id="">

                                                    </div>
                                                   </div>
                                                </div>

                                                <div class="row mb-2">
                                                    <div class="col">
                                                        <div class="form-group">
                                                            <input type="email" name="" placeholder="Email" class="form-control" id="">

                                                        </div>
                                                     </div>

                                                  <div class="col">
                                                    <div class="form-group">
                                                        <input type="text" name=""  placeholder="Company Name" class="form-control" id="">

                                                    </div>
                                                   </div>
                                                </div>
                                                <div class="row">

                                                    <div class="col">
                                                        <div class="form-group">
                                                        <input type="text" name="" class="form-control" value="seo" id="gtval">
                                                        </div>
                                                    </div>

                                                    <div class="col">
                                                            <div class="form-group">
                                                            <button type="submit" class="btn rounded-pill butn-blue6 hover-blue2 sm-butn fw-bold">
                                                                <span>
                                                                    Send
                                                                    <i class="bi bi-arrow-right ms-1"></i>
                                                                </span>
                                                            </button>
                                                            </div>
                                                        </div>
                                                </div>
                                            </form>
                                        </div>




                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="col-lg-5 ">
                        <div style="width:500px;max-width:100%;"><div style="height:0;padding-bottom:66.6%;position:relative;">
                            <iframe width="500" height="333" style="position:absolute;top:0;left:0;width:100%;height:100%;" frameBorder="0" src="https://imgflip.com/embed/7zjahg"></iframe></div>
                            
                    </div>

                </div>
            </div>
        </div>

    </header>
    <!-- ====== end header ====== -->


    <!--Contents-->
    <main>

        <!-- ====== start clients ====== -->
@include('layouts.clints')
<!-- ====== end clients ====== -->

<section class="isn">
    <div class="container">
        <div class="row">
            <div class="section-head text-center mb-2 mt-4 style-5">
                <h2 class="mb-20"> Our Specific Sector</h2>
                
            </div>
            <div class="col-lg-3 p-1 col-6 mb-1">
                
                    <div class="isbx">
                        <a href="{{url('automotive')}}">
                            <img src="{{asset('img/i1.webp')}}" loading="lazy" class="img-fluid mb-4" alt="">
                            <h6>Automotive</h6>
                        </a>
                    </div>
                
            </div>
            <div class="col-lg-3 col-6 p-1 mb-1">
                <div class="isbx">
                    <a href="{{url('b2b-marketing')}}">
                        <img src="{{asset('img/i2.webp')}}" loading="lazy" class="mb-4" alt="">
                        <h6>B2B Marketing</h6>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-6 p-1 mb-1">
                <div class="isbx">
                    <a href="{{url('education')}}">
                        <img src="{{asset('img/i3.webp')}}" class="mb-4" loading="lazy" alt="">
                        <h6>Education</h6>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-6 p-1 mb-1">
                <div class="isbx">
                    <a href="{{url('ecommerce')}}">
                        <img src="{{asset('img/i4.webp')}}" class="mb-4" loading="lazy" alt="">
                        <h6>E-Commerce</h6>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-6 p-1 mb-1">
                <div class="isbx">
                    <a href="{{url('manufacturing')}}">
                        <img src="{{asset('img/i5.webp')}}" class="mb-4" loading="lazy" alt="">
                        <h6>Manufacturing</h6>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-6 p-1 mb-1">
                <div class="isbx">
                    <a href="{{url('retail-brands')}}">
                        <img src="{{asset('img/i6.webp')}}" class="mb-4" loading="lazy" alt="">
                        <h6>Retail Brands</h6>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-6 p-1 mb-1">
                <div class="isbx">
                    <a href="{{url('healthcare')}}">
                        <img src="{{asset('img/i7.webp')}}" class="mb-4" loading="lazy" alt="">
                        <h6>Healthcare</h6>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-6 p-1 mb-1">
                <div class="isbx">
                    <a href="{{url('realestate')}}">
                        <img src="{{asset('img/i8.webp')}}" class="mb-4" loading="lazy" alt="">
                        <h6>Realestate</h6>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

 <!-- ====== start about ====== -->
 <section class="about style-1">
    <div class="container-fluid">
        <div class="content">

            <div class="about-info">
                <div class="row justify-content-between">
                    <div class="col-lg-5 mb-5"><img src="{{asset('img/sidg.webp')}}" loading="lazy" class="img-fluid" alt=""></div>
                    <div class="col-lg-7 mb-5">
                        <h3>Future-Proof Your Business With Digital Arabia</h3>
                        <p>Ensure long-term growth and scalability for your business by enabling the cutting-edge
                            technologies provided by our team. </p>
                            <ul>
                                <li class="blim">Latest IT Solutions and Blockchain Integrations </li>
                                <li class="blim">Range of Payment Gateway Support </li>
                                <li class="blim">Top AI Solutions and Deep Learning </li>
                                <li class="blim">Dedicated 24/7 support </li>
                            </ul>

                            <h3>The Process That Makes Your Business Profitable</h3>
                            <span>Attract</span>
                            <p>
Reach the relevant audience with compelling digital marketing strategies by outsmarting the intense industry competition. 
                            </p>
                            
<span>Convert</span>
<p> 
Turn the high volume of leads into payable clients by partnering with our best digital marketing team. 
</p>
<span>Iterate</span> 
<p>
Track each campaign and improve the minute details to generate the desired returns from your investment. 

                            </p>
                    </div>
                   
                    <div class="col-lg-6">
                        <div class="info">
                            <h3 class=" wow fadeInUp slow mb-3"><span>We are the reputed</span><br> Digital Marketing Company</h3>
                            <p>Digital Arabia was established in 2016 with a vision of being the best Digital Marketing Company in Dubai. By providing innovative and effective integrated marketing solutions, we help brands to establish themselves in their respective markets.<br><br>

                                Our continued pursuit of professional knowledge and utilizing the best of technology keeps us ahead of the competition. With our clear vision and perfect strategy planning, we focus on client’s objectives to deliver the best digital outcomes.</p>

                            <a href="{{url('aboutus')}}" class="btn btn-outline-light mt-5 butn wow fadeInUp slow">
                                <span>more about us</span>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="title">
                            <img src="img/sid1.webp" loading="lazy" alt="">

                        </div>
                    </div>
                </div>
            </div>
            <div class="about-numbers">
                <div class="row">
                    <div class="col-lg-3">
                        <div class="num-item wow fadeInUp" data-wow-delay="0">
                            <div class="num">
                                <span class="counter">
                                   7
                                </span>
                                <span>
                                    <i class="fas fa-plus"></i>
                                </span>
                            </div>
                            <div class="inf">
                                Years of Experience
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="num-item wow fadeInUp" data-wow-delay="0.2s">
                            <div class="num">
                                <span class="counter">
                                    200
                                </span>
                                <span>
                                    <i class="fas fa-plus"></i>
                                </span>
                            </div>
                            <div class="inf">
                                Projects completed
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="num-item wow fadeInUp" data-wow-delay="0.4s">
                            <div class="num">
                                <span class="counter">
                                    240
                                </span>
                            </div>
                            <div class="inf">
                                Awards achievied
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="num-item wow fadeInUp" data-wow-delay="0.6s">
                            <div class="num">
                                <span class="counter">
                                    100
                                </span>
                                <span>
                                    <i class="fas fa-plus"></i>
                                </span>
                            </div>
                            <div class="inf">
                                Satisfied clients
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
<!-- ====== end about ====== -->



<section class="prosa">
    <div class="container p-0">
        <div class="row m-0 p-0">
            <div class="section-head mb-1 mb-lg-5">
                <h6 class="text-uppercase wow fadeInUp">Our Services</h6>
                <h2 class="wow fadeInUp">
                    Explore All Our Growth-Oriented Services
                </h2>
            </div>
            <div class="col-lg-4 p-1">
                <div class="bko">
                    <img src="{{asset('img/s1.webp')}}" loading="lazy" class="img-fluid" alt="">
                    <h5><a href="{{url('web-development')}}">Website Development</a></h5>
                    <p>Trust our top minds to eliminate workflow pain points, 
                        implement new tech & app.</p>
                </div>
            </div>
            <div class="col-lg-4 p-1">
                <div class="bko">
                    <img src="{{asset('img/s2.webp')}}" class="img-fluid" loading="lazy" alt="">
                    <h5><a href="{{asset('img/servicesimg/digital.jpg')}}"> Digital Marketing </a></h5>
                    <p>Trust our top minds to eliminate workflow pain points, 
                        implement new tech & app.</p>
                </div>
            </div>
            <div class="col-lg-4 p-1">
                <div class="bko">
                    <img src="{{asset('img/s3.webp')}}" class="img-fluid" loading="lazy" alt="">
                    <h5><a href="{{ url('search-engine-optimization')}}">Search Engine Optimization</a></h5>
                    <p>Trust our top minds to eliminate workflow pain points, 
                        implement new tech & app.</p>
                </div>
            </div>
            <div class="col-lg-4 p-1">
                <div class="bko">
                    <img src="{{asset('img/s4.webp')}}" class="img-fluid" loading="lazy" alt="">
                    <h5><a href="{{url('search-engine-marketing')}}">Search Engine Marketing</a></h5>
                    <p>Trust our top minds to eliminate workflow pain points, 
                        implement new tech & app.</p>
                </div>
            </div>
            <div class="col-lg-4 p-1">
                <div class="bko">
                    <img src="{{asset('img/s5.webp')}}" class="img-fluid" loading="lazy" alt="">
                    <h5><a href="{{ url('industries')}}">Industries</a></h5>
                    <p>Trust our top minds to eliminate workflow pain points, 
                        implement new tech & app.</p>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="oass">
    <div class="container">
        <div class="row">
            <h5>Our Association & Certification</h5>
            <div class="col-lg-4 mb-2 text-center"><img src="{{asset('img/os1.webp')}}" loading="lazy" alt=""></div>
            <div class="col-lg-4 mb-2 text-center"><img src="{{asset('img/os2.webp')}}" loading="lazy" alt=""></div>
            <div class="col-lg-4 mb-2 text-center"><img src="{{asset('img/os3.webp')}}" loading="lazy" alt=""></div>
            
        </div>
    </div>
</section>
  
   







    <!-- ====== start portfolio ====== -->
    <section class="portfolio section-padding style-1">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="section-head mb-60">
                        <h6 class="color-yellow text-uppercase wow fadeInUp">Portfolio</h6>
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
                                        <img src="{{asset('img/p18.webp')}}" loading="lazy" alt="">
                                    </div>
                                    <div class="info">
                                        <h5>
                                            <a href="#"> JACQUES LA COUPE </a>
                                        </h5>
                                        <small class="d-block text-uppercase">Hair and Beauty Salon</small>
                                        <div class="text">
                                            Lorem, ipsum dolor sit amet consectetur adipisicing elit. Eligendi, fugiat.
                                        </div>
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
                                        <img src="{{asset('img/p16.webp')}}" loading="lazy" alt="">
                                    </div>
                                    <div class="info">
                                        <h5>
                                            <a href="#"> Laiba Real Estate </a>
                                        </h5>
                                        <small class="d-block text-uppercase">Real Estate</small>
                                        <div class="text">
                                            Lorem, ipsum dolor sit amet consectetur adipisicing elit. Eligendi, fugiat.
                                        </div>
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
                                        <img src="{{asset('img/p15.webp')}}" loading="lazy" alt="">
                                    </div>
                                    <div class="info">
                                        <h5>
                                            <a href="#"> Vegas Properties </a>
                                        </h5>
                                        <small class="d-block text-uppercase">Property Seller</small>
                                        <div class="text">
                                            Lorem, ipsum dolor sit amet consectetur adipisicing elit. Eligendi, fugiat.
                                        </div>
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
                                        <img src="{{asset('img/p13.webp')}}" loading="lazy" alt="">
                                    </div>
                                    <div class="info">
                                        <h5>
                                            <a href="#"> Sobha </a>
                                        </h5>
                                        <small class="d-block text-uppercase">Realestate</small>
                                        <div class="text">
                                            Lorem, ipsum dolor sit amet consectetur adipisicing elit. Eligendi, fugiat.
                                        </div>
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
                    <div class="swiper-pagination"></div>

                    <!-- ====== slider navigation ====== -->
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                </div>
            </div>
        </div>

    </section>
    <!-- ====== end portfolio ====== -->


    <!-- ====== start testimonials ====== -->


    <section class="testis section-padding style-1">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="section-head mb-60">
                        <h2 class="wow text-center fadeInUp">
                            TESTIMONIALS
                        </h2>
                        <p class="text-center">Learn Why Digital Arabia is the ardent digital marketing service for 100+ businesses.</p>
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

                                        <div class="text  ">
                                            We must have researched at least 10 companies before choosing Idea Web Development. We are extremely satisfied with the results and services we had received from Digital Arabia ,executives (no matter at what time you call him, he will always pick up the phone for sure). Very professional company, fast service and great advice! Your people really are the best and have done a great job for us.
                                        </div>
                                        

                                    </div>
                                    <h5>JACQUES HANNA </h5>
                                    <div class="citp">Jacques La Coupe, Dubai</div>
                                    <div class="rate_stars">
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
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
                                    <h5>JOSEPH LAMERA </h5>
                                    <div class="citp">Trevi Group, Dubai</div>
                                    <div class="rate_stars">
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="testis-card">

                                    <div class="info">

                                        <div class="text">
                                            When it comes to creating professional, attractive, and effective websites, selection of a better team of professionals is the most critical decision. We choose Digital Arabia as their attention to details is fabulous, in a matter of days, we had a tremendous proposal, above and beyond our expectations. The quality of their code and their flexibility were two stand-out qualities of their team.
                                        </div>

                                    </div>
                                    <h5>AAMIR MOHAMMED </h5>
                                    <div class="citp">Managing Director, Adchem, Dubai.</div>
                                    <div class="rate_stars">
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="testis-card">

                                    <div class="info">

                                        <div class="text">
                                            We've had a terrific experience with the team at Digital Arabia! After having a terrible experience with our two prior SEO & digital provider agencies, we were absolutely blown away by Shahid and the team at Digital Arabia. They listen to our goals and have provided thoughtful recommendations and ideas that produced immediate and tangible results for our business. We highly recommend them.
                                        </div>

                                    </div>
                                    <h5>IBRAHIM BERCHHAWALA</h5>
                                    <div class="citp">Infinite Creations, Dubai</div>
                                    <div class="rate_stars">
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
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



    <!-- ====== start blog ====== -->
    <section class="blog section-padding style-1">
        <div class="container">
            <div class="row">
                <div class="col ">
                    <div class="section-head mb-60">
                        <h6 class="blakc text-uppercase wow fadeInUp">our press</h6>
                        <h2 class="wow fadeInUp blakch2">
                            Latest <span class="fw-normal">Blog</span>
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
                                        <img src="{{asset('images/blog')}}/{{$datalat->imgfold}}" loading="lazy" alt="">
                                    </div>
                                    <div class="info">
                                        <h6><a href="{{url('blog')}}/{{$datalat->slug}}">{{$datalat->blog_title}}</a></h6>

                                        <div class="text">
                                            {!! \Illuminate\Support\Str::limit(strip_tags($datalat->blog_content), 50, $end='...') !!}
                                        </div>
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
    </section>
    <!-- ====== end blog ====== -->

        <!-- ====== start Plan ====== -->
       
    <!-- ====== End Plan ====== -->


</main>
    <!--End-Contents-->



@endsection
