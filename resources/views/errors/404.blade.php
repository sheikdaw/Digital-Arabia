<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Metas --> 
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=0.5, maximum-scale=3.0">
    <meta name="keywords" content="HTML5 Template Iteck Multi-Purpose themeforest" />
    <meta name="author" content="" />

    <!-- Title  -->
    <title>Digital Arabia - 404 Page</title>
    <meta name="description" content="Digital Arabia - 404 Page" />
    <!-- Favicon -->
    <link rel="shortcut icon" href="{{asset('img/favicon-150x150.png')}}" title="Favicon" sizes="16x16" />

    <!-- ====== bootstrap icons cdn ====== -->
    <!--<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css"  media="print" onload="this.media='all'; this.onload = null">-->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.13.0/css/all.css"  media="print" onload="this.media='all'; this.onload = null">
    <link href="https://www.dafontfree.net/embed/bWljcm9zb2Z0LWhpbWFsYXlhLXJlZ3VsYXImZGF0YS80Ny9tLzU1MzA0L2hpbWFsYXlhLnR0Zg" rel="stylesheet" type="text/css"/  media="print" onload="this.media='all'; this.onload = null">
    <!-- bootstrap 5 -->
    <link rel="stylesheet" href="{{asset('css/lib/bootstrap.min.css')}}" media="all"/>

    <!-- ====== font family ====== -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="{{asset('css/lib/all.min.css')}}"  media="print" onload="this.media='all'; this.onload = null" />
    <!--<link rel="stylesheet" href="{{asset('css/lib/animate.css')}}"  media="print" onload="this.media='all'; this.onload = null" />-->
    <link rel="stylesheet" href="{{asset('css/lib/jquery.fancybox.css')}}"  media="print" onload="this.media='all'; this.onload = null" />
    <link rel="stylesheet" href="{{asset('css/lib/lity.css')}}"  media="print" onload="this.media='all'; this.onload = null"/>
    <link rel="stylesheet" href="{{asset('css/lib/swiper.min.css')}}"  media="print" onload="this.media='all'; this.onload = null" />
    <!-- ====== global style ====== -->
    <style>
        .bgs{
    background-image: url('./img/banbg4s.webp');
    background-position: top;
    background-repeat: no-repeat;
    background-size: cover;
}
@media (max-width: 764px)
{
    .bgs{
    background-image: none;
    background-color:#f9df2f;
    background-position: top;
    background-repeat: no-repeat;
    background-size: cover;
}
}
    </style>
    
    <link rel="stylesheet" href="{{asset('css/style.css')}}"/>
    

    <script type="text/javascript">
        //	window.addEventListener("resize", function() {
        //		"use strict"; window.location.reload();
        //	});


            document.addEventListener("DOMContentLoaded", function(){


                /////// Prevent closing from click inside dropdown
                document.querySelectorAll('.dropdown-menu').forEach(function(element){
                    element.addEventListener('click', function (e) {
                      e.stopPropagation();
                    });
                })



                // make it as accordion for smaller screens
                if (window.innerWidth < 992) {

                    // close all inner dropdowns when parent is closed
                    document.querySelectorAll('.navbar .dropdown').forEach(function(everydropdown){
                        everydropdown.addEventListener('hidden.bs.dropdown', function () {
                            // after dropdown is hidden, then find all submenus
                              this.querySelectorAll('.submenu').forEach(function(everysubmenu){
                                  // hide every submenu as well
                                  everysubmenu.style.display = 'none';
                              });
                        })
                    });

                    document.querySelectorAll('.dropdown-menu a').forEach(function(element){
                        element.addEventListener('click', function (e) {

                              let nextEl = this.nextElementSibling;
                              if(nextEl && nextEl.classList.contains('submenu')) {
                                  // prevent opening link if link needs to open dropdown
                                  e.preventDefault();
                                  console.log(nextEl);
                                  if(nextEl.style.display == 'block'){
                                      nextEl.style.display = 'none';
                                  } else {
                                      nextEl.style.display = 'block';
                                  }

                              }
                        });
                    })
                }
                // end if innerWidth

            });
            // DOMContentLoaded  end
        </script>
</head>

<body>
<!-- ====== start top navbar ====== -->
<div class="top-navbar style-1">
    <div class="container">
        <div class="content">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="top-links">
                        <div class="text text-white">
                            <i class="fas fa-phone"></i>

                            <span><a href="tel:+971 585819677" class="p-0 text-white">+971 585819677</a></span>
                            &nbsp;
                            <i class="fas fa-envelope"></i>

                            <span><a href="mailto:info@digitalarabia.ae" class="p-0 text-white">info@digitalarabia.ae</a></span>
                            
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="r-side">
                        <div class="socail-icons">
                            <a href="http://linkedin.com/company/digital-arabia-fz-llc" aria-label="linkedin" target="blank">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            <a href="https://www.instagram.com/digitalarabia_official/" aria-label="instagram" target="blank">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="https://www.facebook.com/digitalarabiaofficial/" aria-label="facebook" target="blank">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="https://www.youtube.com/channel/UCyTzdbE_3yY4MygLKKsHGPA" aria-label="youtube" target="blank">
                                <i class="fab fa-youtube"></i>
                            </a>
                            <a href="https://twitter.com/da_dubai?lang=en" aria-label="twitter" target="blank">
                                <i class="fab fa-twitter"></i>
                            </a>
                        </div>
                        <div class="dropdown">
                            <a class="dropdown-toggle text-white" role="button" id="dropdownMenuLink"
                                data-bs-toggle="dropdown" aria-expanded="false">
                               <span class="d-inline-block text-white" id="engs"> <img src="{{ asset('img/usa.jpg') }}" alt="USA"> English</span>
                               <span class="d-none text-white" id="arbl"> <img src="{{ asset('img/uae.jpg') }}" alt="UAE"> Arabic</span>
                               <span class="d-none text-white" id="russ"> <img src="{{ asset('img/russia.jpg') }}" alt="Russia"> Russian</span>
                            </a>
                            
                            <ul class="dropdown-menu " aria-labelledby="dropdownMenuLink">
                                <li><a class="dropdown-item" href="#googtrans(en|en)" class="lang-en lang-select" id="lang-select"  onclick="myFunction()" data-lang="en"><img src="{{ asset('img/usa.jpg') }}" alt="USA"> English</a></li>
                                <li><a class="dropdown-item" href="#googtrans(en|ar)" class="lang-ar lang-select" id="lang-select2" data-lang="ar"><img src="{{ asset('img/uae.jpg') }}" alt="UAE"> Arabic</a></li>
                                <li><a class="dropdown-item" href="#googtrans(en|ru)" class="lang-ru lang-select" id="lang-select3" data-lang="ru"><img src="{{ asset('img/russia.jpg') }}" alt="Russia"> Russian</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- ====== end top navbar ====== -->


<!-- ====== start navbar ====== -->
<nav class="navbar navbar-expand-lg navbar-light style-1">
    <div class="container">
        <a class="navbar-brand w-lg-100 w-auto" aria-label="title" href="/">
            <img src="{{asset('img/danewlogos.svg')}}" style="max-height:none;width:245px;" alt="logo">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
            aria-label="Toggle navigation">
            <img src="{{asset('img/bar.png')}}" alt="nav">
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="/">
                        Home
                    </a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown2" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        Company
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown1">
                        <li><a class="dropdown-item" href="{{url('about-us')}}">About Us</a></li>
                        <li><a class="dropdown-item" href="{{url('career')}}">Career</a></li>
                        <!--<li><a class="dropdown-item" href="{{url('career')}}">Career</a></li>-->

                    </ul>
                </li>

                <li class="nav-item dropdown" id="myDropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">  What We Do  </a>
                    <ul class="dropdown-menu">
                      <li> <a class="dropdown-item" href="{{url('website-design-company-in-dubai')}}"> Web Development </a>
                        {{-- <ul class="submenu dropdown-menu">
                          <li><a class="dropdown-item" href="{{url('logo-design-company-dubai')}}">Logo Design  &raquo;</a></li>
                          <li><a class="dropdown-item" href="{{url('website-redesign-company-in-dubai')}}">Website Redesign</a></li>
                          <li><a class="dropdown-item" href="{{url('wordpress-development-company-dubai')}}">WordPress Development</a></li>
                          <li><a class="dropdown-item" href="{{url('ecommerce-website-development-dubai')}}">Ecommerce Web Design</a></li>
                          <li><a class="dropdown-item" href="{{url('shopify-web-design-company-in-dubai')}}">Shopify Web Design</a></li>
                          <li><a class="dropdown-item" href="{{url('custom-web-development-company-dubai')}}">Custom Web Development</a></li>
                          <li><a class="dropdown-item" href="{{url('web-maintenance-company-dubai')}}">Website Maintenance</a></li>
                          <li><a class="dropdown-item" href="{{url('php-web-development-company-in-dubai')}}">Php Development</a></li>
                        </ul> --}}
                      </li>
                      
                      <li> <a class="dropdown-item" href="{{url('seo-company-dubai')}}"> Search Engine Optimization </a>
                        {{-- <ul class="submenu dropdown-menu">
                            <li><a class="dropdown-item" href="{{url('franchise-seo')}}">Franchise Seo</a></li>
                            <li><a class="dropdown-item" href="{{url('local-seo-in-dubai')}}">Local Seo</a></li>
                            <li><a class="dropdown-item" href="{{url('technical-seo')}}">Technical Seo</a></li>
                            <li><a class="dropdown-item" href="{{url('link-building')}}">Link Building</a></li>
                            <li><a class="dropdown-item" href="{{url('ecommerce-seo')}}">Ecommerce Seo</a></li>
                        </ul> --}}
                      </li>

                      <li> <a class="dropdown-item" href="{{url('search-engine-marketing-dubai')}}"> Search Engine Marketing  </a>
                        {{-- <ul class="submenu dropdown-menu">
                          <li><a class="dropdown-item" href="{{url('pay-per-click-advertising')}}">Pay Per Click Advertising</a></li>
                          <li><a class="dropdown-item" href="{{url('search-advertising-company')}}">Search Advertising Company</a></li>
                          <li><a class="dropdown-item" href="{{url('display-advertising-company')}}">Display Advertising Company</a></li>
                          <li><a class="dropdown-item" href="{{url('remarketing-and-retargeting-ads')}}">Remarketing and Retargeting Ads</a></li>
                          <li><a class="dropdown-item" href="{{url('product-listing-ads-agency')}}">Product Listing Ads Agency</a></li>
                        </ul> --}}
                      </li>
                      
                      <li> <a class="dropdown-item" href="{{url('social-media-marketing-in-dubai')}}"> Social Media Marketing  </a>
                        {{-- <ul class="submenu dropdown-menu">
                          <li><a class="dropdown-item" href="{{url('facebook-marketing-agency-in-dubai')}}">Facebook Marketing</a></li>
                          <li><a class="dropdown-item" href="{{url('linkedin-marketing')}}">LinkedIn Marketing </a></li>
                          <li><a class="dropdown-item" href="{{url('twitter-marketing')}}">Twitter Marketing </a></li>
                          <li><a class="dropdown-item" href="{{url('instagram-marketing')}}">Instagram Marketing</a></li>
                          <li><a class="dropdown-item" href="{{url('youtube-marketing')}}">Youtube Marketing</a></li>
                          <li><a class="dropdown-item" href="{{url('snapchat-marketing')}}">Snap Chat Marketing</a></li>
                          <li><a class="dropdown-item" href="{{url('tiktok-marketing')}}">Tiktok Marketing</a></li>
                          <li><a class="dropdown-item" href="{{url('lead-generation-company-in-dubai')}}">Lead Generation</a></li>
                          <li><a class="dropdown-item" href="{{url('influncer-marketing-agency-dubai')}}">Influencer Marketing</a></li>
                        </ul> --}}
                      </li>
                      <li> <a class="dropdown-item" href="{{url('mobile-app-development-in-dubai')}}"> Mobile App Development </a></li>
                      <li> <a class="dropdown-item" href="{{url('email-marketing-agency')}}"> Email Marketing  </a></li>
                      <li> <a class="dropdown-item" href="{{url('sms-marketing-in-dubai')}}"> SMS Marketing </a></li>
                      
                      <li> <a class="dropdown-item" href="{{url('industries')}}"> Industries  </a>
                        {{-- <ul class="submenu dropdown-menu">
                          <li><a class="dropdown-item" href="{{url('automotive')}}">Automotive</a></li>
                          <li><a class="dropdown-item" href="{{url('b2b-marketing')}}">B2B Marketing</a></li>
                          <li><a class="dropdown-item" href="{{url('education')}}">Education</a></li>
                          <li><a class="dropdown-item" href="{{url('ecommerce')}}">E-commerce</a></li>
                          <li><a class="dropdown-item" href="{{url('manufacturing')}}">Manufacturing</a></li>
                          <li><a class="dropdown-item" href="{{url('retail-brands')}}">Retail Brands</a></li>
                          <li><a class="dropdown-item" href="{{url('healthcare')}}">Healthcare</a></li>
                          <li><a class="dropdown-item" href="{{url('realestate')}}">Realestate</a></li>
                        </ul> --}}
                      </li>
                    </ul>
                  </li>


                <li class="nav-item">
                    <a class="nav-link" href="{{url('our-portfolio')}}">
                        Works
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{url('seo-packages-dubai')}}">
                        Plans & Packages
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown2" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        Tips
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown1">
                        <li><a class="dropdown-item" href="{{url('tips-tricks')}}">Tips and Tricks</a></li>
                        <li><a class="dropdown-item" href="{{url('request-strategy')}}">Request Strategy</a></li>

                    </ul>
                </li>


                <li class="nav-item">
                    <a class="nav-link" href="{{url('blog')}}">
                        Blog
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{url('contacts')}}">
                        contact
                    </a>
                </li>
            </ul>

        </div>
    </div>
</nav>
<!-- ====== end navbar ====== -->
<div class="container mt-5 pt-5">
    <div class="row justify-content-center">
        <div class="col-lg-12 text-center offset-md-2">
            <h1>404</h1>
            <h2>Page Not Found</h2>
            <p class=" text-center">we are sorry, the page you requested could not be found. Please go back to Home page</p>
            <a href="/" class="btn btn-success">Visit Homepage</a>
        </div>
    </div>
</div>



     
    <!-- ====== end timeline ====== -->
 





<!-- ====== request ====== -->
<script src="{{asset('js/lib/jquery-3.0.0.min.js')}}"></script>
<script src="{{asset('js/lib/jquery-migrate-3.0.0.min.js')}}"></script>
<script src="{{asset('js/lib/bootstrap.bundle.min.js')}}"></script>
<script src="{{asset('js/lib/wow.min.js')}}"></script>
<script src="{{asset('js/lib/jquery.fancybox.js')}}"></script>
<script src="{{asset('js/lib/lity.js')}}"></script>
<script src="{{asset('js/lib/swiper.min.js')}}"></script>
<script src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit" type="text/javascript"></script>

<script src="{{asset('js/lib/jquery.waypoints.min.js')}}"></script>
<script src="{{asset('js/lib/jquery.counterup.js')}}"></script>
<script src="{{asset('js/lib/pace.js')}}"></script>
<script src="{{asset('js/lib/mixitup.min.js')}}"></script>
<script src="{{asset('js/lib/scrollIt.min.js')}}"></script>
<script src="{{asset('js/main.js')}}"></script>


<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
<script>


   $("#signup_btn").click(function(){
    let a = $('#isa').val();
    $('#gtval').val(a);
    $("#signup_btn").hide();
    $("#isa").hide();
  $("#opfom").show();
});
</script>
<script>
    // ---------- portfolio mixitup -----------
    var containerEl = document.querySelector('.mix-container');

    var mixer = mixitup(containerEl);
</script>
</body>

</html>


