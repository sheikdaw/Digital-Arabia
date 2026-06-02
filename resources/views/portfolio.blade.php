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

      <!--Contents-->
    <main class="portfolio-page style-1">
        <!-- ====== start portfolio-projects ====== -->
        <section class="portfolio-projects section-padding pt-50 style-1">
            <div class="container">
                <div class="section-head text-center mb-60 style-5">
                    <h1 class="mb-20 text-center"> Our <span> Projects </span> </h1>
                    <p class="text-center"> We have an experienced team of production and inspection personnel to ensure quality. </p>
                </div>
                <div class="controls">
                    {{-- <button type="button" class="control sort-btn" data-sort="random" data-filter="all">All</button> --}}
                    <button type="button" class="control sort-btn" data-sort="random" data-filter=".consultation">Seo</button>
                    <button type="button" class="control sort-btn" data-sort="random" data-filter=".security">Digital Marketing</button>
                    <button type="button" class="control sort-btn" data-sort="random" data-filter=".website">Website</button>
                     {{-- <button type="button" class="control" data-filter=".design">UI/UX Design</button>
                    <button type="button" class="control" data-filter=".cloud">Mobile App </button>  --}}
                </div>
                <section class="portfolio style-1">
                    <div class="content">
                        <div class="row mix-container" id="mix-wrapper">
                            
                            <div data-order="1" class="col-lg-4 mix  security website mb-3">
                                <div class="portfolio-card">
                                    <div class="img">
                                        <img src="{{asset('img/p24.webp')}}" alt="Elite Style Polyclinic">
                                    </div>
                                    <div class="info">
                                        <h5>
                                            <a href="https://elitestylepolyclinic.com/" target="blank">  Elite Style Polyclinic  </a>
                                        </h5>
                                        
                                        
                                        <div class="tags">
                                            <a href="#">Wordpress</a>
                                            <a href="#">HTML5</a>
                                            <a href="#">CSS3</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div data-order="2" class="col-lg-4 mix   security website mb-3">
                                <div class="portfolio-card">
                                    <div class="img">
                                        <img src="{{asset('img/p16.webp')}}" alt="Laiba">
                                    </div>
                                    <div class="info">
                                        <h5>
                                            <a href="https://lredubai.com/" target="blank"> Laiba Real Estate </a>
                                        </h5>
                                        
                                        {{-- <div class="text">
                                            Lorem, ipsum dolor sit amet consectetur adipisicing elit. Eligendi, fugiat.
                                        </div> --}}
                                        <div class="tags">
                                            <a href="#">Laravel</a>
                                            <a href="#">HTML5</a>
                                            <a href="#">CSS3</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div data-order="2" class="col-lg-4 mix security website  mb-3">
                                <div class="portfolio-card">
                                    <div class="img">
                                        <img src="{{asset('img/p19.webp')}}" alt="Brandcare">
                                    </div>
                                    <div class="info">
                                        <h5>
                                            <a href="https://brandcare.ae/" target="blank"> Brandcare </a>
                                        </h5>
                                        
                                        
                                        <div class="tags">
                                            <a href="#">Laravel</a>
                                            <a href="#">HTML5</a>
                                            <a href="#">CSS3</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            


                            <div data-order="3" class="col-lg-4 mix   security website mb-3">
                                <div class="portfolio-card">
                                    <div class="img">
                                        <img src="{{asset('img/p21.webp')}}" alt="DoJoin">
                                    </div>
                                    <div class="info">
                                        <h5>
                                            <a href="https://www.dojoin.com/" target="blank"> DoJoin </a>
                                        </h5>
                                        
                                        
                                        <div class="tags">
                                            <a href="#">Laravel</a>
                                            <a href="#">HTML5</a>
                                            <a href="#">CSS3</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                             <div data-order="4" class="col-lg-4 mix security website  mb-3">
                                <div class="portfolio-card">
                                    <div class="img">
                                        <img src="{{asset('img/hardstone.ae (1).webp')}}" alt="HARDSTONE CONTRACTING">
                                    </div>
                                    <div class="info">
                                        <h5>
                                            <a href="https://hardstone.ae/" target="blank">Hardstone Contracting</a>
                                        </h5>
                                       
                                        
                                        <div class="tags">
                                            <a href="#">Wordpress</a>
                                            <a href="#">HTML5</a>
                                            <a href="#">CSS3</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div data-order="4" class="col-lg-4 mix security website  mb-3">
                                <div class="portfolio-card">
                                    <div class="img">
                                        <img src="{{asset('img/virmanigroup (1).webp')}}" alt="HARDSTONE CONTRACTING">
                                    </div>
                                    <div class="info">
                                        <h5>
                                            <a href="https://thevirmanigroup.com/" target="blank">The Virmani Group</a>
                                        </h5>
                                       
                                        
                                        <div class="tags">
                                            <a href="#">WebFlow</a>
                                            <a href="#">HTML5</a>
                                            <a href="#">CSS3/JS</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div data-order="4" class="col-lg-4 mix security website  mb-3">
                                <div class="portfolio-card">
                                    <div class="img">
                                        <img src="{{asset('img/tvg (1).webp')}}" alt="HARDSTONE CONTRACTING">
                                    </div>
                                    <div class="info">
                                        <h5>
                                            <a href="https://tvgmigration.com/" target="blank">TVG Migration</a>
                                        </h5>
                                       
                                        
                                        <div class="tags">
                                            <a href="#">HTML5</a>
                                            <a href="#">Bootstrap</a>
                                            <a href="#">CSS3/JS</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                             <div data-order="4" class="col-lg-4 mix security website  mb-3">
                                <div class="portfolio-card">
                                    <div class="img">
                                        <img src="{{asset('img/aasco.ae (2).webp')}}" alt="HARDSTONE CONTRACTING">
                                    </div>
                                    <div class="info">
                                        <h5>
                                            <a href="https://aasco.ae/" target="blank">AASCO Interior Decoration LLC</a>
                                        </h5>
                                       
                                        
                                        <div class="tags">
                                            <a href="#">Laravel/PHP</a>
                                            <a href="#">Bootstrap/HTML5</a>
                                            <a href="#">CSS3/JS</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div data-order="4" class="col-lg-4 mix security website  mb-3">
                                <div class="portfolio-card">
                                    <div class="img">
                                        <img src="{{asset('img/p23.webp')}}" alt="Infinite Creations">
                                    </div>
                                    <div class="info">
                                        <h5>
                                            <a href="https://infinitecreations.ae/" target="blank"> Infinite Creations </a>
                                        </h5>
                                       
                                        
                                        <div class="tags">
                                            <a href="#">Laravel</a>
                                            <a href="#">HTML5</a>
                                            <a href="#">CSS3</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div data-order="5" class="col-lg-4 mix  security website mb-3">
                                <div class="portfolio-card">
                                    <div class="img">
                                        <img src="{{asset('img/p13.webp')}}" alt="Sobha">
                                    </div>
                                    <div class="info">
                                        <h5>
                                            <a href="https://sobha-dubaiprojects.com/" target="blank"> Sobha Realty</a>
                                        </h5>
                                        
                                        
                                        <div class="tags">
                                            <a href="#">Wordpress</a>
                                            <a href="#">HTML5</a>
                                            <a href="#">CSS3</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div data-order="6" class="col-lg-4 mix security website mb-3">
                                <div class="portfolio-card">
                                    <div class="img">
                                        <img src="{{asset('img/p22.webp')}}" alt="Blossom Dry Cleaners">
                                    </div>
                                    <div class="info">
                                        <h5>
                                            <a href="https://blossomdrycleaners.com/" target="blank"> Blossom Dry Cleaners </a>
                                        </h5>
                                        
                                        
                                        <div class="tags">
                                            <a href="#">Wordpress</a>
                                            <a href="#">HTML5</a>
                                            <a href="#">CSS3</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div data-order="7" class="col-lg-4 mix  security website mb-3">
                                <div class="portfolio-card">
                                    <div class="img">
                                        <img src="{{asset('img/p14.webp')}}" alt="Blue Med">
                                    </div>
                                    <div class="info">
                                        <h5>
                                            <a href="https://bluemeduae.com/" target="blank"> Blue Med Home Health Care Center </a>
                                        </h5>
                                        
                                        
                                        <div class="tags">
                                            <a href="#">Laravel</a>
                                            <a href="#">HTML5</a>
                                            <a href="#">CSS3</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div data-order="8" class="col-lg-4 mix  security website mb-3">
                                <div class="portfolio-card">
                                    <div class="img">
                                        <img src="{{asset('img/p3.webp')}}" alt="Fish Farm">
                                    </div>
                                    <div class="info">
                                        <h5>
                                            <a href="https://www.fishfarm.ae/" target="blank"> Fish Farm </a>
                                        </h5>
                                        
                                        
                                        <div class="tags">
                                            <a href="#">Wordpress</a>
                                            <a href="#">HTML5</a>
                                            <a href="#">CSS3</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div data-order="10" class="col-lg-4 mix  security website mb-3">
                                <div class="portfolio-card">
                                    <div class="img">
                                        <img src="{{asset('img/p5.webp')}}" alt="Trevi Design ">
                                    </div>
                                    <div class="info">
                                        <h5>
                                            <a href="https://trevi-design.com/" target="blank"> Trevi Design </a>
                                        </h5>
                                        
                                       
                                        <div class="tags">
                                            <a href="#">Wordpress</a>
                                            <a href="#">HTML5</a>
                                            <a href="#">CSS3</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div data-order="11" class="col-lg-4 mix  security website mb-3">
                                <div class="portfolio-card">
                                    <div class="img">
                                        <img src="{{asset('img/p4.webp')}}" alt="ADCHEM">
                                    </div>
                                    <div class="info">
                                        <h5>
                                            <a href="https://adchem-me.com/" target="blank"> ADCHEM </a>
                                        </h5>
                                        
                                       
                                        <div class="tags">
                                            <a href="#">Wordpress</a>
                                            <a href="#">HTML5</a>
                                            <a href="#">CSS3</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div data-order="12" class="col-lg-4 mix  security website mb-3">
                                <div class="portfolio-card">
                                    <div class="img">
                                        <img src="{{asset('img/p9.webp')}}" alt="Al Zayed">
                                    </div>
                                    <div class="info">
                                        <h5>
                                            <a href="https://www.alzayedshades.com/" target="blank"> Al Zayed Shades & Tents Industry LLC </a>
                                        </h5>
                                        
                                        
                                        <div class="tags">
                                            <a href="#">Wordpress</a>
                                            <a href="#">HTML5</a>
                                            <a href="#">CSS3</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!--<div data-order="13" class="col-lg-4 mix  security website mb-3">-->
                            <!--    <div class="portfolio-card">-->
                            <!--        <div class="img">-->
                            <!--            <img src="{{asset('img/p8.webp')}}" alt="AQMC">-->
                            <!--        </div>-->
                            <!--        <div class="info">-->
                            <!--            <h5>-->
                            <!--                <a href="https://aqmc.ae/" target="blank"> AQMC </a>-->
                            <!--            </h5>-->
                                        
                                        
                            <!--            <div class="tags">-->
                            <!--                <a href="#">Wordpress</a>-->
                            <!--                <a href="#">HTML5</a>-->
                            <!--                <a href="#">CSS3</a>-->
                            <!--            </div>-->
                            <!--        </div>-->
                            <!--    </div>-->
                            <!--</div>-->
                            <div data-order="14" class="col-lg-4 mix">&nbsp;</div>
                            <div data-order="15" class="col-lg-4 mix">&nbsp;</div>
                            <div class="container">
                            <div class="row">
                            {{-- seo --}}
                            <div data-order="16" class="col-lg-6 mix consultation  mb-3">
                                <div class="portfolio-card">
                                    <div class="img hgt" >
                                        <img src="{{asset('img/p23.webp')}}" alt="Infinite Creations">
                                    </div>
                                    <div class="info">
                                        <h5>
                                            <a href="https://www.infinitecreations.ae/" target="blank"> Infinite Creations </a>
                                        </h5>
                                       
                                        
                                        <div class="tags">
                                            <a href="#">Laravel</a>
                                            <a href="#">HTML5</a>
                                            <a href="#">CSS3</a>
                                        </div>
                                        <table class="table mt-4 table-responsive table-striped">
                                            <tr><th>Keywords</th><th>Google Page #1 Ranking</th></tr>
                                            <tr><td>Gondola Retail Display</td><td class="text-center">1</td></tr>
                                            <tr><td>Gondola Retail Display Dubai</td><td class="text-center">1</td></tr>
                                            <tr><td>Gondolas in Dubai</td><td class="text-center">3</td></tr>
                                            <tr><td>Cosmetic Display Stand in Dubai</td><td class="text-center">3</td></tr>
                                            <tr><td>UV Printing Near Me</td><td class="text-center">3</td></tr>
                                            <tr><td>Mall Kiosk Manufacturers in UAE</td><td class="text-center">3</td></tr>
                                            <tr><td>Kiosk Manufacturers in Dubai</td><td class="text-center">4</td></tr>
                                            <tr><td>Display Stand Manufacturers in UAE</td><td class="text-center">3</td></tr>
                                            <tr><td>Display Stand Manufacturers in Dubai</td><td class="text-center">3</td></tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div data-order="17" class="col-lg-6 mix  consultation  mb-3">
                                <div class="portfolio-card">
                                    <div class="img hgt">
                                        <img src="{{asset('img/p20.webp')}}" alt="HL&A">
                                    </div>
                                    <div class="info">
                                        <h5>
                                            <a href="https://hlootahlaw.com/" target="blank"> Hussain Lootah & Associates </a>
                                        </h5>
                                        
                                        
                                        <div class="tags">
                                            <a href="#">Wordpress</a>
                                            <a href="#">HTML5</a>
                                            <a href="#">CSS3</a>
                                        </div>
                                        <table class="table mt-4 table-responsive table-striped">
                                            <tr><th>Keywords</th><th>Google Page #1 Ranking</th></tr>
                                            <tr><td>Best Lawyers in Dubai</td><td class="text-center">4</td></tr>
                                            <tr><td>Family Lawyer in Dubai</td><td class="text-center">3</td></tr>
                                            <tr><td>Private Notary Dubai</td><td class="text-center">1</td></tr>
                                            <tr><td>Hussain Lootah</td><td class="text-center">1</td></tr>
                                            <tr><td>Divorce Lawyer </td><td class="text-center">2</td></tr>
                                            <tr><td>Divorce Lawyers in Dubai</td><td class="text-center">3</td></tr>
                                            <tr><td>Real Estate Lawyer</td><td class="text-center">3</td></tr>
                                            <tr><td>Property Lawyers in Dubai</td><td class="text-center">3</td></tr>
                                            <tr><td>Corporate Lawyer in Dubai</td><td class="text-center">3</td></tr>
                                            <tr><td>Employment Lawyers in Dubai</td><td class="text-center">3</td></tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div data-order="18" class="col-lg-6 mix  consultation mb-3">
                                <div class="portfolio-card">
                                    <div class="img hgt">
                                        <img src="{{asset('img/p24.webp')}}" alt="Elite Style Polyclinic">
                                    </div>
                                    <div class="info">
                                        <h5>
                                            <a href="https://elitestylepolyclinic.com/" target="blank"> Elite Style Polyclinic </a>
                                        </h5>
                                        
                                        
                                        <div class="tags">
                                            <a href="#">Wordpress</a>
                                            <a href="#">HTML5</a>
                                            <a href="#">CSS3</a>
                                        </div>
                                        <table class="table mt-4 table-responsive table-striped">
                                            <tr><th>Keywords</th><th>Google Page #1 Ranking</th></tr>
                                            <tr><td>Elite Style PolyClinic</td><td class="text-center">1</td></tr>
                                            <tr><td>Fat Freezing Dubai</td><td class="text-center">3</td></tr>
                                            <tr><td>Tattoo Removal Dubai</td><td class="text-center">3</td></tr>
                                            <tr><td>Coolsculpting Dubai</td><td class="text-center">3</td></tr>
                                            <tr><td>Laser Tattoo Removal Dubai </td><td class="text-center">3</td></tr>
                                            <tr><td>Hifu Dubai Price</td><td class="text-center">1</td></tr>
                                            <tr><td>Fat Freezing</td><td class="text-center">3</td></tr>
                                            <tr><td>Cool Sculpting Dubai</td><td class="text-center">3</td></tr>
                                            <tr><td>Freeze Tummy Fat</td><td class="text-center">3</td></tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div data-order="19" class="col-lg-6 mix consultation mb-3">
                                <div class="portfolio-card">
                                    <div class="img hgt">
                                        <img src="{{asset('img/p22.webp')}}" alt="Blossom Dry Cleaners">
                                    </div>
                                    <div class="info">
                                        <h5>
                                            <a href="https://blossomdrycleaners.com/" target="blank"> Blossom Dry Cleaners </a>
                                        </h5>
                                        
                                        
                                        <div class="tags">
                                            <a href="#">Wordpress</a>
                                            <a href="#">HTML5</a>
                                            <a href="#">CSS3</a>
                                        </div>
                                        <table class="table mt-4 table-responsive table-striped">
                                            <tr><th>Keywords</th><th>Google Page #1 Ranking</th></tr>
                                            <tr><td>Blossom Laundry</td><td class="text-center">1</td></tr>
                                            <tr><td>Laundry Blossom</td><td class="text-center">1</td></tr>
                                            <tr><td>Blossom Laundry Dubai Marina</td><td class="text-center">1</td></tr>
                                            <tr><td>Laundry JBR Walk</td><td class="text-center">2</td></tr>
                                            <tr><td>Best Wedding Dress Cleaners in Dubai </td><td class="text-center">3</td></tr>
                                            <tr><td>Blossom Dry Cleaning</td><td class="text-center">1</td></tr>
                                            <tr><td>Express Laundry Near Me</td><td class="text-center">5</td></tr>
                                            <tr><td>Laundry Franchise in Dubai</td><td class="text-center">4</td></tr>
                                            <tr><td>Laundry Near Me Dubai</td><td class="text-center">5</td></tr>
                                            <tr><td>Laundry Near Me</td><td class="text-center">7</td></tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            {{-- seo --}}
                            </div></div>

                        </div>
                    </div>
                    {{-- <div class="text-center">
                        <a href="page-portfolio-5.html" class="btn rounded-pill blue5-3Dbutn hover-blue2 sm-butn fw-bold mt-30">
                            <span> Load More (24) </span>
                        </a>
                    </div> --}}
                </section>
            </div>
        </section>
        {{-- <section class="download section-padding style-5">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-9">
                        <div class="content text-center">
                            <h2>Access your business potentials today & find opportunity for
                                <span>
                                    bigger success
                                    <img src="{{asset('img/header/head5_line.png')}}" alt="" class="head-line">
                                    <img src="{{asset('img/header/head5_pen.png')}}" alt="" class="head-pen">
                                </span>
                            </h2>
                            <div class="butns mt-70">
                                <a href="page-contact-5.html" class="btn rounded-pill blue5-3Dbutn hover-blue2 sm-butn fw-bold mx-1">
                                    <span> Start A Project Now </span>
                                </a>
                                <a href="page-about-5.html" class="btn rounded-pill blue5-3Dbutn hover-blue2 sm-butn fw-bold mx-1">
                                    <span> See Pricing & Plan </span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <img src="{{asset('img/contact_globe.svg')}}" alt="" class="contact_globe">
        </section> --}}
        <!-- ====== end portfolio-projects ====== -->


    </main>
    <!--End-Contents-->

@endsection

