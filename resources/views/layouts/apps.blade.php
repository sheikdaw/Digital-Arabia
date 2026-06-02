<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Metas -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, target-densitydpi=device-dpi, minimum-scale=0.5, maximum-scale=3.0">
    <meta name="author" content="" />

    <!-- Title  -->
    @yield('metadetails')

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('img/favicon-150x150.png') }}" title="Favicon" sizes="16x16" />

    <!-- ====== bootstrap icons cdn ====== -->
    <link rel="stylesheet" href="{{ asset('css/lib/fontawesome.css') }}" media="print"
        onload="this.media='all'; this.onload=null">
    <link href="{{ asset('css/lib/font.css') }}" rel="stylesheet" type="text/css" media="print"
        onload="this.media='all'; this.onload=null">

    <!-- bootstrap 5 -->
    <link rel="preload stylesheet" href="{{ asset('css/lib/bootstrap.min.css') }}" as="style" />

    <!-- ====== font family ====== -->
    <link rel="stylesheet" href="{{ asset('css/lib/jquery.fancybox.min.css') }}" media="print"
        onload="this.media='all'; this.onload=null" />
    <link href="{{ asset('css/lib/swiper.min.css') }}" rel="stylesheet" media="print"
        onload="this.media='all'; this.onload=null" />
    <link href="{{ asset('css/lib/select2.min.css') }}" rel="stylesheet" media="print"
        onload="this.media='all'; this.onload=null" />

    <!-- Global style -->
    <link rel="preload stylesheet" href="{{ asset('css/style.min.css') }}?{{ rand(0, 99999) }}" as="style" />
@verbatim
<script type="application/ld+json">
{
  "@context": "https://schema.org/",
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

<script type="application/ld+json">
{
  "@context": "https://schema.org/",
  "@type": "CreativeWorkSeries",
  "name": "Best Website Design Company in Dubai",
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
  "mainEntity": [
    {
      "@type": "Question",
      "name": "How does Digital Arabia ensure that my website resonates with my brand identity?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "We begin our process by deeply understanding your business, goals, and target audience. This knowledge forms the foundation for designing a website that aligns perfectly with your brand identity and values."
      }
    },
    {
      "@type": "Question",
      "name": "Can Digital Arabia create e-commerce websites that drive conversions?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Absolutely. We specialize in creating user-friendly e-commerce platforms that enhance user experience and drive conversions. From seamless navigation to secure payment gateways, we ensure your e-commerce website is optimized for success."
      }
    },
    {
      "@type": "Question",
      "name": "Does Digital Arabia provide ongoing support after the website is launched?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes, we provide post-launch support, updates, and maintenance to ensure your website's optimal performance and security. Our team is always available to address any concerns or make necessary adjustments."
      }
    },
    {
      "@type": "Question",
      "name": "How do you ensure the security of my website?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "We implement robust security measures, including secure sockets layer (SSL) certificates and other encryption techniques, to protect your website and user data from potential threats."
      }
    },
    {
      "@type": "Question",
      "name": "Can Digital Arabia handle specific requirements for my industry?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes, we pride ourselves on our adaptability. We have experience working across various industries, and our team can tailor web development solutions to meet the unique needs of your industry."
      }
    }
  ]
}
</script>
@endverbatim

    <!-- Font Display Swap -->
    <style>
        @font-face {
            font-family: 'Font Awesome 5 Free';
            font-display: swap;
        }

        @font-face {
            font-family: 'Font Awesome 5 Brands';
            font-display: swap;
        }

        /* Cookie Policy Styles - Enhanced for visibility */
        .alert-cookie-policy {
            display: none;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 9999;
            background: rgba(237 226 226 / 95%);
            box-shadow: 0 -5px 20px rgba(0, 0, 0, 0.3);
            padding: 15px;
        }

        .alert-cookie-policy .alert {
            margin-bottom: 0;
            background: transparent;
            border: none;
            color: #fff;
            padding: 0;
        }

        .alert-cookie-policy .btn-close-custom {
            background: #fff;
            border: none;
            border-radius: 50%;
            width: 32px;
            height: 32px;
            font-size: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #000;
            font-weight: bold;
        }

        .alert-cookie-policy .btn-close-custom:hover {
            background: #ff4444;
            color: #fff;
            transform: rotate(90deg);
        }

        .alert-cookie-policy .btn-light {
            background-color: #f8f9fa;
            color: #000;
            border: none;
            padding: 8px 25px;
            font-weight: 500;
            margin: 0 5px;
            transition: all 0.3s ease;
        }

        .alert-cookie-policy .btn-primary {
            background-color: #007bff;
            color: #fff;
            border: none;
            padding: 8px 25px;
            font-weight: 500;
            margin: 0 5px;
            transition: all 0.3s ease;
        }

        .alert-cookie-policy .btn-light:hover,
        .alert-cookie-policy .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        .alert-cookie-policy a {
            color: #ffc107;
            text-decoration: underline;
        }

        .alert-cookie-policy a:hover {
            color: #ffca2c;
        }

        @media (max-width: 768px) {
            .alert-cookie-policy {
                padding: 15px;
            }

            .alert-cookie-policy .text-end {
                text-align: center !important;
                margin-top: 10px;
            }

            .alert-cookie-policy .btn-close-custom {
                width: 28px;
                height: 28px;
                font-size: 16px;
            }
        }

        .bgs {
            background-image: url('./img/banbg4s.webp');
            background-position: top;
            background-repeat: no-repeat;
            background-size: cover;
        }

        .albghx {
            background-color: white;
            border-top: 1px solid grey;
        }

        .kjmh {
            font-size: 22px;
            text-align: left;
            margin-bottom: 0px;
            color: #000;
            line-height: 1;
            font-weight: 600;
        }

        .bnbt {
            font-family: 'Gilroy-Bold';
            line-height: 1.3;
            text-align: left;
            margin-bottom: 3px;
            color: #000;
            font-size: 28px !important;
        }

        .bnbt span {
            color: #000;
        }

        .abnbt {
            font-family: 'Gilroy-Bold';
            line-height: 1.3;
            text-align: left;
            margin-bottom: 3px;
            color: #000;
            font-size: 36px !important;
        }

        .abnbt span {
            color: #000;
        }

        @media (max-width: 764px) {

            .abnbt {
                color: #fff !important;
                text-align: center !important;
                line-height: 1.4;
                font-size: 28px !important;
            }

            .abnbt span {
                color: #fee32b;
            }

            .bnbt {
                color: #fff !important;
                text-align: center !important;
                line-height: 1.4;
            }

            .bnbt span {
                color: #fee32b;
            }

            .kjmh {
                font-size: 32px !important;
            }

            .bgs {
                background-image: url('./img/hban.webp');
                background-color: #f9df2f;
                background-position: top;
                background-repeat: no-repeat;
                background-size: cover;
            }
        }

        .stext {
            font-size: 16px;
            color: #000;
            line-height: 2;
            width: 100%;
            font-family: 'Gilroy-Bold';
        }

        #preloader {
            width: 100%;
            height: 100vh;
            overflow: hidden;
            position: fixed;
            z-index: 9999999;
            pointer-events: none;
        }

        #preloader .logo_img {
            width: 300px;
            max-width: 70%;
            position: absolute;
            top: 50%;
            left: 50%;
            -webkit-transform: translate(-50%, -50%);
            -ms-transform: translate(-50%, -50%);
            transform: translate(-50%, -50%);
            z-index: 20;
            opacity: 0.5;
        }

        #preloader:after,
        #preloader:before {
            content: "";
            position: fixed;
            left: 0;
            height: 50%;
            width: 100%;
            background: -webkit-gradient(linear, left top, right top, from(#7491f8), to(#80d3ff));
            background: -o-linear-gradient(left, #7491f8, #80d3ff);
            background: linear-gradient(to right, #7491f8, #80d3ff);
            -webkit-transition-timing-function: cubic-bezier(0.19, 1, 0.22, 1);
            -o-transition-timing-function: cubic-bezier(0.19, 1, 0.22, 1);
            transition-timing-function: cubic-bezier(0.19, 1, 0.22, 1);
        }

        #preloader:before {
            top: 0;
        }

        #preloader:after {
            bottom: 0;
        }

        #preloader.isdone {
            visibility: hidden;
            -webkit-transition-delay: .5s;
            -o-transition-delay: .5s;
            transition-delay: .5s;
        }

        #preloader.isdone #loading-wrapper {
            opacity: 0;
            -webkit-transform: scale(3);
            -ms-transform: scale(3);
            transform: scale(3);
            -webkit-filter: blur(2px);
            filter: blur(2px);
        }

        #preloader.isdone:after,
        #preloader.isdone:before {
            height: 0;
            -webkit-transition: all 0.7s cubic-bezier(1, 0, 0.55, 1);
            -o-transition: all 0.7s cubic-bezier(1, 0, 0.55, 1);
            transition: all 0.7s cubic-bezier(1, 0, 0.55, 1);
            -webkit-transition-delay: .3s;
            -o-transition-delay: .3s;
            transition-delay: .3s;
        }

        /*----------- upload loader ------------*/
        #loading-wrapper {
            position: fixed;
            width: 100%;
            height: 100%;
            left: 0;
            top: 0;
            z-index: 999;
            background-color: rgba(0, 0, 0, 0.3333333333);
            display: none;
            -webkit-transition: all 0.5s ease;
            -o-transition: all 0.5s ease;
            transition: all 0.5s ease;
        }

        #loading-wrapper.show {
            display: block;
        }

        #loading-text {
            display: -webkit-box;
            display: -ms-flexbox;
            display: flex;
            -webkit-box-align: center;
            -ms-flex-align: center;
            align-items: center;
            -webkit-box-pack: center;
            -ms-flex-pack: center;
            justify-content: center;
            position: absolute;
            top: calc(50% - 5px);
            left: 50%;
            color: #fff;
            width: 200px;
            height: 100px;
            margin: -7px 0 0 -45px;
            text-align: center;
            font-size: 20px;
        }

        #loading-text img {
            width: 200px;
        }

        #loading-content {
            display: block;
            position: absolute;
            left: 50%;
            top: 50%;
            width: 270px;
            height: 270px;
            margin: -85px 0 0 -85px;
            border: 3px solid #F00;
        }

        #loading-content:after {
            content: "";
            position: absolute;
            border: 3px solid #0F0;
            left: 15px;
            right: 15px;
            top: 15px;
            bottom: 15px;
        }

        #loading-content:before {
            content: "";
            position: absolute;
            border: 3px solid #00F;
            left: 5px;
            right: 5px;
            top: 5px;
            bottom: 5px;
        }

        #loading-content {
            border: 3px solid transparent;
            border-top-color: var(--primary);
            border-bottom-color: var(--primary);
            border-radius: 50%;
            -webkit-animation: loader 2s linear infinite;
            animation: loader 2s linear infinite;
        }

        #loading-content:before {
            border: 3px solid transparent;
            border-top-color: #0aafde;
            border-bottom-color: #0aafde;
            border-radius: 50%;
            -webkit-animation: loader 3s linear infinite;
            animation: loader 3s linear infinite;
        }

        #loading-content:after {
            border: 3px solid transparent;
            border-top-color: #fff;
            border-bottom-color: #fff;
            border-radius: 50%;
            -webkit-animation: loader 1.5s linear infinite;
            animation: loader 1.5s linear infinite;
            -moz-animation: loader 2s linear infinite;
            -o-animation: loader 2s linear infinite;
        }

        @-webkit-keyframes loaders {
            0% {
                -webkit-transform: rotate(0deg);
                -ms-transform: rotate(0deg);
                transform: rotate(0deg);
            }

            100% {
                -webkit-transform: rotate(360deg);
                -ms-transform: rotate(360deg);
                transform: rotate(360deg);
            }
        }

        @-webkit-keyframes loader {
            0% {
                -webkit-transform: rotate(0deg);
                -ms-transform: rotate(0deg);
                transform: rotate(0deg);
            }

            100% {
                -webkit-transform: rotate(360deg);
                -ms-transform: rotate(360deg);
                transform: rotate(360deg);
            }
        }

        @keyframes loader {
            0% {
                -webkit-transform: rotate(0deg);
                -ms-transform: rotate(0deg);
                transform: rotate(0deg);
            }

            100% {
                -webkit-transform: rotate(360deg);
                -ms-transform: rotate(360deg);
                transform: rotate(360deg);
            }
        }

        #content-wrapper {
            color: #FFF;
            position: fixed;
            left: 0;
            top: 20px;
            width: 100%;
            height: 100%;
        }
    </style>
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-9TGEMZREZ7"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'G-9TGEMZREZ7');
    </script>
    <!-- Google Analytics snippet added by Site Kit -->
    <script data-two_delay_id="two_66472650a601b" type='text/javascript'
        data-two_delay_src='https://www.googletagmanager.com/gtag/js?id=UA-92286401-1' id='google_gtagjs-js' async></script>
    <script data-two_delay_src='inline' data-two_delay_id="two_66472650a6049" type='text/javascript'
        id='google_gtagjs-js-after'></script>

    <!-- End Google Analytics snippet added by Site Kit -->

    <link rel='shortlink' href='https://www.digitalarabia.ae/' />

    <meta name="generator" content="Site Kit by Google 1.90.1" /><noscript>
        <style>
            .lazyload {
                display: none;
            }

            .lazyload[class*="lazy-loader-background-element-"] {
                display: block;
                opacity: 1;
            }
        </style>
    </noscript>
    <meta name="facebook-domain-verification" content="2n6i9uint44c9s7tusej0ye6j48fjq" />
    <!-- Meta Pixel Code -->
    <script data-two_delay_src='inline' data-two_delay_id="two_66472650a6087"></script>
    <noscript><img height="1" width="1" alt="as" style="display:none"
            src="https://www.facebook.com/tr?id=2274724459352995&ev=PageView&noscript=1" /></noscript>
    <!-- End Meta Pixel Code -->
    <!-- Google Tag Manager -->
    <script data-two_delay_src='inline' data-two_delay_id="two_66472650a60bd"></script>
    <!-- End Google Tag Manager -->


    <noscript>
        <style>
            .wpb_animate_when_almost_visible {
                opacity: 1;
            }
        </style>
    </noscript> <!-- Google Tag Manager -->
    <script data-two_delay_src='inline' data-two_delay_id="two_66472650a6148"></script>
    <!-- End Google Tag Manager -->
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

                                <span><a href="mailto:info@digitalarabia.ae"
                                        class="p-0 text-white">info@digitalarabia.ae</a></span>

                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="r-side">
                            <div class="socail-icons">
                                <a href="https://wa.me/971585819677" aria-label="whatsapp" target="blank">
                                    <i class="fab fa-whatsapp"></i>
                                </a>
                                <a href="http://linkedin.com/company/digital-arabia-fz-llc" aria-label="linkedin"
                                    target="blank">
                                    <i class="fab fa-linkedin-in"></i>
                                </a>
                                <a href="https://www.instagram.com/digitalarabia_official/" aria-label="instagram"
                                    target="blank">
                                    <i class="fab fa-instagram"></i>
                                </a>
                                <a href="https://www.facebook.com/digitalarabiaofficial/" aria-label="facebook"
                                    target="blank">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="https://www.youtube.com/channel/UCyTzdbE_3yY4MygLKKsHGPA" aria-label="youtube"
                                    target="blank">
                                    <i class="fab fa-youtube"></i>
                                </a>
                                <a href="https://twitter.com/da_dubai?lang=en" aria-label="twitter" target="blank">
                                    <i class="fab fa-twitter"></i>
                                </a>
                            </div>
                            <div class="dropdown">
                                <a class="dropdown-toggle text-white" role="button" id="dropdownMenuLink"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <span class="d-inline-block text-white" id="engs"> <img
                                            src="{{ asset('img/usa.jpg') }}" loading="lazy" alt="USA">
                                        English</span>
                                    <span class="d-none text-white" id="arbl"> <img
                                            src="{{ asset('img/uae.jpg') }}" loading="lazy" alt="UAE">
                                        Arabic</span>
                                    <span class="d-none text-white" id="russ"> <img
                                            src="{{ asset('img/russia.jpg') }}" loading="lazy" alt="Russia">
                                        Russian</span>
                                    <span class="d-none text-white" id="frn"> <img
                                            src="{{ asset('img/fre.jpg') }}" loading="lazy" alt="French">
                                        French</span>
                                </a>

                                <ul class="dropdown-menu " aria-labelledby="dropdownMenuLink">
                                    <li><a class="dropdown-item" href="#googtrans(en|en)" class="lang-en lang-select"
                                            id="lang-select" onclick="myFunction()" data-lang="en"><img
                                                src="{{ asset('img/usa.jpg') }}" loading="lazy" alt="USA">
                                            English</a></li>
                                    <li><a class="dropdown-item" href="#googtrans(en|ar)" class="lang-ar lang-select"
                                            id="lang-select2" data-lang="ar"><img src="{{ asset('img/uae.jpg') }}"
                                                loading="lazy" alt="UAE"> Arabic</a></li>
                                    <li><a class="dropdown-item" href="#googtrans(en|ru)" class="lang-ru lang-select"
                                            id="lang-select3" data-lang="ru"><img
                                                src="{{ asset('img/russia.jpg') }}" loading="lazy" alt="Russia">
                                            Russian</a></li>
                                    <li><a class="dropdown-item" href="#googtrans(en|fr)" class="lang-fr lang-select"
                                            id="lang-select4" data-lang="fr"><img src="{{ asset('img/fre.jpg') }}"
                                                loading="lazy" alt="French"> French</a></li>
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
                <img src="{{ asset('img/danewlogos.svg') }}" style="max-height:none;width:245px;" width='245px'
                    height='45px' alt="logo">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <img src="{{ asset('img/bar.png') }}" loading="lazy" alt="nav">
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
                            <li><a class="dropdown-item" href="{{ url('about-us') }}">About Us</a></li>
                            <li><a class="dropdown-item" href="{{ url('career') }}">Career</a></li>
                        </ul>
                    </li>

                    <li class="nav-item dropdown" id="myDropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown"> What We Do </a>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="{{ url('website-design-company-in-dubai') }}">
                                    Website Design & Development
                                </a>
                                <ul class="submenu dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ url('logo-design-company-dubai') }}">Logo
                                            Design</a></li>
                                    <li><a class="dropdown-item"
                                            href="{{ url('website-redesign-company-in-dubai') }}">Website Redesign</a>
                                    </li>
                                    <li><a class="dropdown-item"
                                            href="{{ url('wordpress-development-company-dubai') }}">WordPress
                                            Development</a></li>
                                    <li><a class="dropdown-item"
                                            href="{{ url('ecommerce-website-development-dubai') }}">Ecommerce Web
                                            Design</a></li>
                                    <li><a class="dropdown-item"
                                            href="{{ url('shopify-web-design-company-in-dubai') }}">Shopify Web
                                            Design</a></li>
                                    <li><a class="dropdown-item"
                                            href="{{ url('custom-web-development-company-dubai') }}">Custom Web
                                            Development</a></li>
                                    <li><a class="dropdown-item"
                                            href="{{ url('web-maintenance-company-dubai') }}">Website Maintenance</a>
                                    </li>
                                    <li><a class="dropdown-item"
                                            href="{{ url('php-web-development-company-in-dubai') }}">Php
                                            Development</a></li>
                                </ul>
                            </li>

                            <li>
                                <a class="dropdown-item" href="{{ url('seo-company-dubai') }}"> Search Engine
                                    Optimization </a>
                                <ul class="submenu dropdown-menu">
                                    <li><a class="dropdown-item"
                                            href="{{ url('franchise-seo-agency-dubai') }}">Franchise SEO</a></li>
                                    <li><a class="dropdown-item" href="{{ url('local-seo-in-dubai') }}">Local SEO</a>
                                    </li>
                                    <li><a class="dropdown-item" href="{{ url('technical-seo') }}">Technical SEO</a>
                                    </li>
                                    <li><a class="dropdown-item"
                                            href="{{ url('link-building-services-dubai') }}">Link Building</a></li>
                                    <li><a class="dropdown-item"
                                            href="{{ url('ecommerce-seo-agency-dubai') }}">Ecommerce SEO</a></li>
                                </ul>
                            </li>

                            <li>
                                <a class="dropdown-item" href="{{ url('lead-generation-company-in-dubai') }}"> Lead
                                    Generation </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="{{ url('search-engine-marketing-dubai') }}"> Search
                                    Engine Marketing </a>
                                <ul class="submenu dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ url('pay-per-click-advertising') }}">Pay
                                            Per Click Advertising</a></li>
                                    <li><a class="dropdown-item"
                                            href="{{ url('search-advertising-company') }}">Search Advertising
                                            Company</a></li>
                                    <li><a class="dropdown-item"
                                            href="{{ url('display-advertising-company') }}">Display Advertising
                                            Company</a></li>
                                    <li><a class="dropdown-item"
                                            href="{{ url('remarketing-and-retargeting-ads') }}">Remarketing and
                                            Retargeting Ads</a></li>
                                    <li><a class="dropdown-item"
                                            href="{{ url('product-listing-ads-agency') }}">Product Listing Ads
                                            Agency</a></li>
                                </ul>
                            </li>

                            <li>
                                <a class="dropdown-item" href="{{ url('social-media-marketing-in-dubai') }}"> Social
                                    Media Marketing </a>
                                <ul class="submenu dropdown-menu">
                                    <li><a class="dropdown-item"
                                            href="{{ url('facebook-marketing-agency-in-dubai') }}">Facebook
                                            Marketing</a></li>
                                    <li><a class="dropdown-item"
                                            href="{{ url('linkedin-marketing-agency-dubai') }}">LinkedIn Marketing</a>
                                    </li>
                                    <li><a class="dropdown-item"
                                            href="{{ url('twitter-marketing-agency-dubai') }}">Twitter Marketing</a>
                                    </li>
                                    <li><a class="dropdown-item"
                                            href="{{ url('instagram-marketing-agency-dubai') }}">Instagram
                                            Marketing</a></li>
                                    <li><a class="dropdown-item"
                                            href="{{ url('youtube-marketing-agency-dubai') }}">Youtube Marketing</a>
                                    </li>
                                    <li><a class="dropdown-item"
                                            href="{{ url('snapchat-marketing-agency-dubai') }}">Snap Chat
                                            Marketing</a></li>
                                    <li><a class="dropdown-item"
                                            href="{{ url('tiktok-marketing-agency-dubai') }}">Tiktok Marketing</a>
                                    </li>
                                    <li><a class="dropdown-item"
                                            href="{{ url('lead-generation-company-in-dubai') }}">Lead Generation</a>
                                    </li>
                                    <li><a class="dropdown-item"
                                            href="{{ url('influncer-marketing-agency-dubai') }}">Influencer
                                            Marketing</a></li>
                                </ul>
                            </li>

                            <li>
                                <a class="dropdown-item" href="{{ url('influncer-marketing-agency-dubai') }}">
                                    Influencer Marketing </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="{{ url('mobile-app-development-in-dubai') }}"> Mobile
                                    App Development </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="{{ url('email-marketing-agency') }}"> Email Marketing
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="{{ url('sms-marketing-in-dubai') }}"> SMS Marketing
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item"
                                    href="{{ url('digital-marketing-industries-dubai') }}">Industries</a>
                                <ul class="submenu dropdown-menu">
                                    <li><a class="dropdown-item"
                                            href="{{ url('automotive-digital-marketing-agency-dubai') }}">Automotive</a>
                                    </li>
                                    <li><a class="dropdown-item"
                                            href="{{ url('b2b-digital-marketing-agency-dubai') }}">B2B Marketing</a>
                                    </li>
                                    <li><a class="dropdown-item"
                                            href="{{ url('education-digital-marketing-agency-dubai') }}">Education</a>
                                    </li>
                                    <li><a class="dropdown-item"
                                            href="{{ url('ecommerce-digital-marketing-agency-dubai') }}">E-commerce</a>
                                    </li>
                                    <li><a class="dropdown-item"
                                            href="{{ url('manufacturing-digital-marketing-agency-dubai') }}">Manufacturing</a>
                                    </li>
                                    <li><a class="dropdown-item"
                                            href="{{ url('retail-digital-marketing-agency-dubai') }}">Retail
                                            Brands</a></li>
                                    <li><a class="dropdown-item"
                                            href="{{ url('healthcare-digital-marketing-agency-dubai') }}">Healthcare</a>
                                    </li>
                                    <li><a class="dropdown-item"
                                            href="{{ url('real-estate-digital-marketing-agency-dubai') }}">Real
                                            Estate</a></li>
                                </ul>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('our-portfolio') }}">
                            Works
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('seo-packages-dubai') }}">
                            SEO Packages
                        </a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown2" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            Tips
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdown1">
                            <li><a class="dropdown-item" href="{{ url('tips-tricks') }}">Tips and Tricks</a></li>
                            <li><a class="dropdown-item"
                                    href="{{ url('digital-marketing-strategy-consultation-dubai') }}">Request
                                    Strategy</a></li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('blog') }}">
                            Blog
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('contacts') }}">
                            Contact
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- ====== end navbar ====== -->

    @yield('content')


    @if (Request::url() === 'https://www.digitalarabia.ae/career' ||
            Request::url() === 'https://www.digitalarabia.ae/privacy-policy')
    @else
        <!-- ====== start timeline ====== -->
        <section class="contact style-5 px-0 px-lg-4 py-3 section-padding">
            <div class="container">
                <div class="section-head text-center  mb-3  style-5">

                    @if (session()->has('msgsend'))
                        <div class="alert alert-success">
                            {{ session()->get('msgsend') }}
                        </div>
                    @endif
                </div>
                <div class="contact-form">
                    <h3 class="text-center mb-5 text-dark d-none d-lg-block"> Didn’t find what you were looking
                        for?<br>
                        Please provide us with your contact details and we’ll be in touch shortly. </h3>

                    <h4 class="text-center text-dark mb-5 mt-4 d-block d-lg-none">
                        Request a Quotation
                    </h4>
                    <form action="{{ url('contaform') }}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <input type="text" name="FName" class="form-control" required
                                        placeholder="Name">
                                    <span class="icon"> <i class="fas fa-user"></i> </span>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="form-group">
                                    <input type="text" required name="CName" class="form-control"
                                        placeholder="Company Name">
                                    <span class="icon"> <i class="fas fa-user"></i> </span>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <input type="text" required name="phone" class="form-control"
                                        placeholder="Phone number">
                                    <span class="icon"> <i class="fas fa-phone"></i> </span>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <input type="text" required class="form-control" name="email"
                                        placeholder="Email address">
                                    <span class="icon"> <i class="fas fa-envelope"></i> </span>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <select name="pmls" required class="form-select" id="">
                                        <option selected disabled>Select Service</option>
                                        <option value="Web Development">Web Development</option>
                                        <option value="Search Engine Optimization">Search Engine Optimization</option>
                                        <option value="Search Engine Marketing">Search Engine Marketing</option>
                                        <option value="Social Media Marketing">Social Media Marketing</option>
                                        <option value="Mobile App Development">Mobile App Development</option>
                                        <option value="Email Marketing">Email Marketing</option>
                                        <option value="SMS Marketing">SMS Marketing</option>
                                        <option value="Youtube Marketing">Youtube Marketing</option>
                                        <option value="Lead Generation">Lead Generation</option>
                                        <option value="Influencer Marketing">Influencer Marketing</option>
                                    </select>

                                    <span class="icon"> <i class="fas fa-rocket"></i> </span>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <textarea rows="2" placeholder="Message" name="msg" class="form-control"></textarea>
                                    <span class="icon"> <i class="fas fa-pen"></i> </span>
                                </div>
                            </div>

                        </div>
                        <div class="text-center">
                            <button class="butn ybtn rounded-3 mt-20 py-3 text-white border-0 text-black-100 "
                                type="submit">Submit <i class="fas fa-arrow-right m-1"></i></button>
                            {{-- <a href="#" class="butn ybtn rounded-3 mt-20 py-3 text-white">
                            <span> Make A Request <i class="far fa-long-arrow-right ms-2"></i> </span>
                        </a> --}}
                        </div>
                    </form>
                </div>
            </div>
        </section>
        <!-- ====== end timeline ====== -->
    @endif
    <!-- ====== start footer ====== -->
    <footer class="style-1">
        <div class="container">
            <div class="content">
                <div class="row justify-content-center">
                    <div class="col-lg-4">
                        <div class="foot_info">
                            <h5 class="link_title">
                                Address
                            </h5>
                            <ul class="mb-4">
                                <li class="d-flex">
                                    <i class="fas fa-home mx-3"></i>
                                    <a href="#">
                                        <span>702 - Aspin Commercial Tower,<br>
                                            Sheikh Zayed Road - Dubai
                                        </span>
                                    </a>
                                </li>
                                <li class="d-flex">
                                    <i class="fas fa-envelope mx-3"></i>
                                    <a href="mailto:info@digitalarabia.ae">
                                        <span>info@digitalarabia.ae</span>
                                    </a>
                                </li>
                                <li class="d-flex">
                                    <i class="fas fa-phone mx-3"></i>
                                    <a href="tel:+971585819677">
                                        <span>+971 585819677</span>
                                    </a>
                                </li>
                                <li class="d-flex">
                                    <i class="fas fa-phone mx-3"></i>
                                    <a href="tel:+971509976535">
                                        <span>+971 509976535</span>
                                    </a>
                                </li>
                            </ul>
                            <div class="social_icons">
                                <a href="https://twitter.com/da_dubai?lang=en" aria-label="twitter" target="_blank"
                                    rel="nofollow">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="https://www.facebook.com/digitalarabiaofficial/" aria-label="facebook"
                                    target="_blank" rel="nofollow">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="https://linkedin.com/company/digital-arabia-fz-llc" aria-label="linkedin"
                                    target="_blank" rel="nofollow">
                                    <i class="fab fa-linkedin-in"></i>
                                </a>
                                <a href="https://www.instagram.com/digitalarabia_official/" aria-label="instagram"
                                    target="_blank" rel="nofollow">
                                    <i class="fab fa-instagram"></i>
                                </a>
                                <a href="https://www.youtube.com/channel/UCyTzdbE_3yY4MygLKKsHGPA"
                                    aria-label="youtube" target="_blank" rel="nofollow">
                                    <i class="fab fa-youtube"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-2">
                        <div class="links">
                            <div class="cont">
                                <h5 class="link_title">
                                    Services
                                </h5>
                                <ul>
                                    <li>
                                        <a href="{{ url('website-design-company-in-dubai') }}">Website Design &
                                            Development</a>
                                    </li>
                                    <li>
                                        <a href="{{ url('seo-company-dubai') }}">Search Engine Optimization</a>
                                    </li>
                                    <li>
                                        <a href="{{ url('social-media-marketing-in-dubai') }}">Social Media
                                            Marketing</a>
                                    </li>
                                    <li>
                                        <a href="{{ url('search-engine-marketing-dubai') }}">Search Engine
                                            Marketing</a>
                                    </li>
                                    <li>
                                        <a href="{{ url('digital-marketing-industries-dubai') }}">Industries</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-2">
                        <div class="links">
                            <div class="cont">
                                <h5 class="link_title">
                                    Information
                                </h5>
                                <ul>
                                    <li>
                                        <a href="{{ url('about-us') }}">About Us</a>
                                    </li>
                                    <li>
                                        <a href="{{ url('our-portfolio') }}">Works</a>
                                    </li>
                                    <li>
                                        <a href="{{ url('blog') }}">Blog</a>
                                    </li>
                                    <li>
                                        <a href="{{ url('career') }}">Career</a>
                                    </li>
                                    <li>
                                        <a href="{{ url('contacts') }}">Contact</a>
                                    </li>
                                    <li>
                                        <a href="{{ url('tips-tricks') }}">Tips and Tricks</a>
                                    </li>
                                    <li>
                                        <a href="{{ url('digital-marketing-strategy-consultation-dubai') }}">Request
                                            Strategy</a>
                                    </li>
                                    <li>
                                        <a href="{{ url('privacy-policy') }}">Privacy Policy</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="foot_subscribe">
                            <h5 class="link_title">
                                Newsletter
                            </h5>
                            <p>
                                Register now to get latest updates on promotions & coupons.
                            </p>
                            <div class="input-group my-4">
                                <input type="email" class="form-control" placeholder="Enter your email"
                                    aria-label="Enter your email" aria-describedby="button-addon2">
                                <button class="btn butn-gard border-0 text-white px-3" type="button"
                                    id="button-addon2">
                                    <span>Subscribe</span>
                                </button>
                            </div>
                            <p class="fst-italic">By subscribing, you accepted the our <a
                                    href="{{ url('privacy-policy') }}" class="text-decoration-underline">Policy</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="foot">
                        <p class="text-center">
                            © {{ date('Y') }} Copyrights by <a href="/"
                                class="text-white text-decoration-underline">Digital Arabia &reg;</a> All Rights
                            Reserved. Digital Arabia is rated 5.0 stars - based on 41 reviews in Google Business
                            listing.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </footer>


    <div class="cotac">

        <div class="whatsup d-none d-lg-block dskp">
            <a href="https://web.whatsapp.com/send?phone=971509976535&text=Hi" aria-label="whatsapp"
                target="blank"><img src="{{ asset('img/watsapp.png') }}" loading="lazy" width="66px"
                    height="66px" alt="watsapp" srcset=""></a>
        </div>
        <div class="whatsup d-block d-lg-none mobd">
            <a href="whatsapp://send?phone=971509976535&text=Hi" target="blank" aria-label="watsapp"><img
                    src="{{ asset('img/watsapp.png') }}" loading="lazy" width="50px" height="50px"
                    alt="mwatsapp" srcset=""></a>
        </div>


        <div class="callus d-none d-lg-block">
            <a href="tel:+971585819677" target="blank" aria-label="call"><img src="{{ asset('img/call.png') }}"
                    width="66px" height="66px" loading="lazy" alt="call" srcset=""></a>
        </div>

        <div class="callus d-block d-lg-none">
            <a href="tel:+971585819677" target="blank" aria-label="call"><img src="{{ asset('img/mcall.png') }}"
                    width="50px" height="50px" loading="lazy" alt="call" srcset=""></a>
        </div>



    </div>
    <!-- ====== end footer ====== -->
    <!-- Modal -->
    <div class="modal modal-xl fade ctaModal lkjm" id="" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body ">
                    <section class="contact style-5 px-0 px-lg-1 py-1 section-padding">
                        <div class="container">
                            <div class="section-head text-center  mb-3  style-5">
                                <h2> Reach Us Now </h2>

                                @if (session()->has('msgsend'))
                                    <div class="alert alert-success">
                                        {{ session()->get('msgsend') }}
                                    </div>
                                @endif
                            </div>
                            <div class="contact-form">
                                <form action="{{ url('contaform') }}" method="post">
                                    @csrf
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <input type="text" name="Fname" class="form-control" required
                                                    placeholder="Name">
                                                <span class="icon"> <i class="fas fa-user"></i> </span>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <input type="text" required name="CName" class="form-control"
                                                    placeholder="Company Name">
                                                <span class="icon"> <i class="fas fa-building"></i> </span>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <input type="text" required name="phone" class="form-control"
                                                    placeholder="Phone number">
                                                <span class="icon"> <i class="fas fa-phone"></i> </span>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <input type="text" required class="form-control" name="email"
                                                    placeholder="Email address">
                                                <span class="icon"> <i class="fas fa-envelope"></i> </span>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <select name="pmls" required class="form-select" id="">
                                                    <option selected disabled>Select Service</option>
                                                    <option value="Web Development">Web Development</option>
                                                    <option value="Search Engine Optimization">Search Engine
                                                        Optimization</option>
                                                    <option value="Search Engine Marketing">Search Engine Marketing
                                                    </option>
                                                    <option value="Social Media Marketing">Social Media Marketing
                                                    </option>
                                                    <option value="Mobile App Development">Mobile App Development
                                                    </option>
                                                    <option value="Email Marketing">Email Marketing</option>
                                                    <option value="SMS Marketing">SMS Marketing</option>
                                                    <option value="Youtube Marketing">Youtube Marketing</option>
                                                    <option value="Lead Generation">Lead Generation</option>
                                                    <option value="Influencer Marketing">Influencer Marketing</option>
                                                </select>

                                                <span class="icon"> <i class="fas fa-rocket"></i> </span>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <textarea rows="2" placeholder="Message" name="msg" class="form-control"></textarea>
                                                <span class="icon"> <i class="fas fa-pen"></i> </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-center">
                                        <button
                                            class="butn ybtn rounded-3 mt-20 py-3 text-white border-0 text-black-100 "
                                            type="submit">Submit <i class="fas fa-arrow-right m-1"></i></button>
                                        {{-- <a href="#" class="butn ybtn rounded-3 mt-20 py-3 text-white">
                                    <span> Make A Request <i class="far fa-long-arrow-right ms-2"></i> </span>
                                </a> --}}
                                    </div>
                                </form>
                            </div>
                        </div>
                    </section>
                </div>

            </div>
        </div>
    </div>

    <!-- ====== start to top button ====== -->
    <a href="#" class="to_top">
        <i class="fas fa-chevron-up"></i>
        <small>top</small>
    </a>
    <!-- ====== end to top button ====== -->

    <!-- === START COOKIE POLICY WITH VISIBLE CLOSE BUTTON ====== -->
    <div id="alertCookiePolicy" class="alert-cookie-policy">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-lg-11 col-md-10 col-9">
                    <div class="cookie-content">
                        <i class="fas fa-cookie-bite me-2"></i>
                        This website uses cookies to enhance your experience and deliver personalized services, both on
                        our
                        site and through other channels. For detailed information on the cookies we use, please visit
                        our
                        <a href="https://www.digitalarabia.ae/privacy-policy" class="alert-link">Privacy Policy</a>.
                        <br><br>
                        Should you choose to decline, we will not track your information during your visit. We will use
                        a
                        single cookie in your browser to remember your preference.
                        <a href="https://www.digitalarabia.ae/privacy-policy" class="alert-link">Learn more</a>
                    </div>
                </div>
                <div class="col-lg-1 col-md-2 col-3 text-end">
                    <button id="btnCloseCookiePolicy" class="btn-close-custom" aria-label="Close">✕</button>
                </div>
                <div class="col-lg-12 text-center mt-3">
                    <button id="btnDeclineCookiePolicy" class="btn btn-light" type="button">Decline</button>
                    <button id="btnAcceptCookiePolicy" class="btn btn-primary" type="button">Accept</button>
                </div>
            </div>
        </div>
    </div>
    <!-- === END COOKIE POLICY ====== -->

    <!-- Load Scripts Deferred -->
    <script src="{{ asset('js/lib/jquery-3.0.0.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/mixitup@3/dist/mixitup.min.js"></script>
    <script src="{{ asset('js/lib/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/lib/wow.min.js') }}" defer></script>
    <script src="{{ asset('js/lib/jquery.fancybox.min.js') }}" defer></script>
    <script src="{{ asset('js/lib/swiper.min.js') }}"></script>
    <script src="{{ asset('js/lib/jquery.counterup.min.js') }}" defer></script>

    <script src="{{ asset('js/lib/select2.min.js') }}" defer></script>
    <script src="{{ asset('js/main.js') }}" defer></script>

    <script src="{{ asset('js/lib/bootstrap3-typeahead.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/js-cookie@2/src/js.cookie.min.js"></script>


    <script type="text/javascript">
        const tabLinks = document.querySelectorAll('.tab-link');
        const tabContents = document.querySelectorAll('.tab-content');

        tabLinks.forEach(link => {
            link.addEventListener('click', () => {
                // Remove active class from all links
                tabLinks.forEach(link => link.classList.remove('active'));
                // Add active class to clicked link
                link.classList.add('active');

                // Hide all tab contents
                tabContents.forEach(content => content.classList.remove('active'));

                // Show current tab content
                const targetTab = document.getElementById(link.dataset.tab);
                targetTab.classList.add('active');
            });
        });
        // mkl
        var swiper = new Swiper('.portfolioslideraa .swiper-container', {
            slidesPerView: 1,
            spaceBetween: 30,
            speed: 1000,
            pagination: {
                el: ".portfolioslideraa .swiper-pagination"
            },
            navigation: {
                nextEl: '.portfolioslideraa .swiper-button-next',
                prevEl: '.portfolioslideraa .swiper-button-prev',
            },
            mousewheel: false,
            keyboard: true,
            autoplay: {
                delay: 4000,
            },
            loop: true,
            breakpoints: {
                0: {
                    slidesPerView: 1,
                },
                480: {
                    slidesPerView: 1,
                },
                787: {
                    slidesPerView: 1,
                },
                991: {
                    slidesPerView: 1,
                },
                1200: {
                    slidesPerView: 1,
                }
            }
        });
        var swiper = new Swiper('.blog-slider', {
            spaceBetween: 30,
            effect: 'fade',
            loop: true,
            autoplay: {
                delay: 5000,
            },
            mousewheel: {
                invert: false,
            },
            // autoHeight: true,
            pagination: {
                el: '.blog-slider__pagination',
                clickable: true,
            }
        });
        //	window.addEventListener("resize", function() {
        //		"use strict"; window.location.reload();
        //	});

        $(window).on('load', function() {
            // Check cookie preference
            if (Cookies.get("acceptedCookiesPolicy") !== "yes" && Cookies.get("acceptedCookiesPolicy") !==
                "closed") {
                $("#alertCookiePolicy").fadeIn();
            }

            // Accept button - remember for 30 days
            $("#btnAcceptCookiePolicy").on("click", function() {
                Cookies.set("acceptedCookiesPolicy", "yes", {
                    expires: 30
                });
                $("#alertCookiePolicy").fadeOut();
            });

            // Decline button - remember for 30 days
            $("#btnDeclineCookiePolicy").on("click", function() {
                Cookies.set("acceptedCookiesPolicy", "no", {
                    expires: 30
                });
                $("#alertCookiePolicy").fadeOut();
            });

            // Close button (X) - hide banner and remember for 1 day
            $("#btnCloseCookiePolicy").on("click", function() {
                Cookies.set("acceptedCookiesPolicy", "closed", {
                    expires: 1
                });
                $("#alertCookiePolicy").fadeOut();
            });
        });

        document.addEventListener("DOMContentLoaded", function() {


            /////// Prevent closing from click inside dropdown
            document.querySelectorAll('.dropdown-menu').forEach(function(element) {
                element.addEventListener('click', function(e) {
                    e.stopPropagation();
                });
            })



            // make it as accordion for smaller screens
            if (window.innerWidth < 992) {

                // close all inner dropdowns when parent is closed
                document.querySelectorAll('.navbar .dropdown').forEach(function(everydropdown) {
                    everydropdown.addEventListener('hidden.bs.dropdown', function() {
                        // after dropdown is hidden, then find all submenus
                        this.querySelectorAll('.submenu').forEach(function(everysubmenu) {
                            // hide every submenu as well
                            everysubmenu.style.display = 'none';
                        });
                    })
                });

                document.querySelectorAll('.dropdown-menu a').forEach(function(element) {
                    element.addEventListener('click', function(e) {

                        let nextEl = this.nextElementSibling;
                        if (nextEl && nextEl.classList.contains('submenu')) {
                            // prevent opening link if link needs to open dropdown
                            e.preventDefault();
                            console.log(nextEl);
                            if (nextEl.style.display == 'block') {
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
    <script type="text/javascript">
        $(document).ready(function() {
            $('.sendButton').attr('disabled', true);
            $('#webfoer').keyup(function() {
                if ($(this).val().length != 0)
                    $('.sendButton').attr('disabled', false);
                else
                    $('.sendButton').attr('disabled', true);
            })
        });
        var swiper = new Swiper(".banerSwiper", {
            slidesPerView: 1,
            loop: true,
            spaceBetween: 50,
            centeredSlides: true,
            autoplay: {
                delay: 3500,
                disableOnInteraction: false,
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
        });

        var swiper = new Swiper(".banerSwiperw", {
            slidesPerView: 1,
            loop: true,
            spaceBetween: 30,
            centeredSlides: true,
            autoplay: {
                delay: 3500,
                disableOnInteraction: false,
            },

            pagination: {
                el: ".banerSwiperw .swiper-pagination",
                clickable: true,
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
        });
        $(window).on("load", function() {
            $("#preloader").addClass("isdone");
        });
        // function cookiesPolicyPrompt() {

        // }




        $(function() {
            x = 9;
            $('#myList li').slice(0, 9).show();
            $('#loadMore').on('click', function(e) {
                e.preventDefault();
                x = x + 6;
                $('#myList li').slice(0, x).slideDown();
            });
        });

        $(document).ready(function() {
            $("#show_hide").on("click", function() {
                var txt = $(".testicontent").hasClass('visible') ? 'Read More' : 'Read Less';
                $("#show_hide").text(txt);
                $(".testicontent").toggleClass("visible");
            });

            $("#show_hide2").on("click", function() {
                var txt = $(".testicontent2").hasClass('visible') ? 'Read More' : 'Read Less';
                $("#show_hide2").text(txt);
                $(".testicontent2").toggleClass("visible");
            });
        });

        $(document).ready(function() {
            if (window.location.href.includes('googtrans(en|ar)')) {
                $('#russ').removeClass('d-inline-block');
                $('#engs').removeClass('d-inline-block');
                $('#arbl').removeClass('d-none');
                $('#frn').removeClass('d-inline-block');
                $('#engs').addClass('d-none');
                $('#russ').addClass('d-none');
                $('#frn').addClass('d-none');
                $('#arbl').addClass('d-inline-block');
            }
            if (window.location.href.includes('googtrans(en|ru)')) {
                $('#russ').removeClass('d-none');
                $('#engs').removeClass('d-inline-block');
                $('#arbl').removeClass('d-inline-block');
                $('#frn').removeClass('d-inline-block');
                $('#engs').addClass('d-none');
                $('#russ').addClass('d-inline-block');
                $('#frn').addClass('d-none');
                $('#arbl').addClass('d-none');
            }
            if (window.location.href.includes('googtrans(en|fr)')) {
                $('#russ').removeClass('d-inline-block');
                $('#engs').removeClass('d-inline-block');
                $('#arbl').removeClass('d-inline-block');
                $('#frn').removeClass('d-none');
                $('#engs').addClass('d-none');
                $('#russ').addClass('d-none');
                $('#arbl').addClass('d-none');
                $('#frn').addClass('d-inline-block');
            }
        });
        $(function() {
            $(".fdf").on('change', function(e) {

                $(".dif").attr("action", "/search/" + $(this).val().split(/[ ]+/).join('-').trim());
            });
        });
        var path = "/typeahead_autocomplete/action";
        $('#user_name').typeahead({
            source: function(query, process) {
                return $.get(path, {
                    query: query
                }, function(data) {
                    return process(data);
                });
            }
        });
        // sdf

        const multipleItemCarousel = document.querySelector("#testimonialCarousel");

        if (window.matchMedia("(min-width:576px)").matches) {
            const carousel = new bootstrap.Carousel(multipleItemCarousel, {
                interval: false
            });

            var carouselWidth = $(".carousel-inner")[0].scrollWidth;
            var cardWidth = $(".carousel-item").width();

            var scrollPosition = 0;

            $(".carousel-control-next").on("click", function() {
                if (scrollPosition < carouselWidth - cardWidth * 3) {
                    console.log("next");
                    scrollPosition = scrollPosition + cardWidth;
                    $(".carousel-inner").animate({
                        scrollLeft: scrollPosition
                    }, 800);
                }
            });
            $(".carousel-control-prev").on("click", function() {
                if (scrollPosition > 0) {
                    scrollPosition = scrollPosition - cardWidth;
                    $(".carousel-inner").animate({
                        scrollLeft: scrollPosition
                    }, 800);
                }
            });
        } else {
            $(multipleItemCarousel).addClass("slide");
        }


        // end sdf
        $(window).on('load', function() {
            if ($(window).width() >= 768) {
                setTimeout(function() {
                    $(".ctaModal").modal('show');
                }, 50000);
            }

        });
    </script>


    <script type="text/javascript">
        let valueDisplays = document.querySelectorAll(".num1");
        let interval = 4000;

        valueDisplays.forEach((valueDisplay) => {
            let startValue = 567855100;
            let endValue = parseInt(valueDisplay.getAttribute("data-val"));
            let duration = Math.floor(interval / endValue);
            let counter = setInterval(function() {
                startValue += 1;
                valueDisplay.textContent = startValue;
                if (startValue == endValue) {
                    clearInterval(counter);
                }
            }, duration);
        });



        let valueDisplays2 = document.querySelectorAll(".num2");
        let interval2 = 4000;

        valueDisplays2.forEach((valueDisplay2) => {
            let startValue2 = 4569100;
            let endValue2 = parseInt(valueDisplay2.getAttribute("data-id"));
            let duration2 = Math.floor(interval2 / endValue2);
            let counter2 = setInterval(function() {
                startValue2 += 1;
                valueDisplay2.textContent = startValue2;
                if (startValue2 == endValue2) {
                    clearInterval(counter2);
                }
            }, duration2);
        });



        let valueDisplays3 = document.querySelectorAll(".num3");
        let interval3 = 4000;

        valueDisplays3.forEach((valueDisplay3) => {
            let startValue3 = 22498100;
            let endValue3 = parseInt(valueDisplay3.getAttribute("data-val"));
            let duration3 = Math.floor(interval3 / endValue3);
            let counter3 = setInterval(function() {
                startValue3 += 1;
                valueDisplay3.textContent = startValue3;
                if (startValue3 == endValue3) {
                    clearInterval(counter3);
                }
            }, duration3);
        });

        function googleTranslateElementInit() {

            window.googleTranslator = new google.translate.TranslateElement({
                includedLanguages: "en,ru,ar,fr",
                layout: google.translate.TranslateElement.InlineLayout.SIMPLE
            }, 'google_translate_element');
        }




        // s
        function myFunction() {

            var restored = false;
            Object.keys(window.googleTranslator).forEach((k) => {
                if (restored) {
                    return;
                }
                if (typeof window.googleTranslator[k]?.restore === 'function') {
                    window.googleTranslator[k].restore();
                    restored = true;
                }
            });
            // Also, flush the cookie that preserves the lang change across reloads
            document.cookie = "googtrans="

        }
    </script>
    <script>
        var links = document.getElementsByTagName("a");

        for (var i = 0, l = links.length; i < l; i++) {
            var link = links[i];
            if (link.href.indexOf("digitalarabia") !== -1) {
                link.setAttribute("target", "_self");
            } else {
                link.setAttribute("target", "_blank");
                link.setAttribute("rel", "nofollow");
            }
        }
    </script>

    <script>
        function triggerHtmlEvent(element, eventName) {
            var event;
            if (document.createEvent) {
                event = document.createEvent('HTMLEvents');
                event.initEvent(eventName, true, true);
                element.dispatchEvent(event);
            } else {
                event = document.createEventObject();
                event.eventType = eventName;
                element.fireEvent('on' + event.eventType, event);
            }
        }
        //     $('#lang-select').click(function() {
        //         // html.attr(translate).hide();
        // 	  var theLang = $(this).attr('data-lang');
        // 	  $('.goog-te-combo').val(theLang);

        //       window.location = $(this).attr('href');
        // 	  location.reload();
        // 	});
        $('#lang-select').click(function() {
            // html.attr(translate).hide();
            var theLang = $(this).attr('data-lang');
            $('.goog-te-combo').val(theLang);

            window.location = $(this).attr('href');
            location.reload();
            $('#russ').removeClass('d-inline-block');
            $('#engs').removeClass('d-none');
            $('#arbl').removeClass('d-inline-block');
            $('#engs').addClass('d-inline-block');
            $('#russ').addClass('d-none');
            $('#arbl').addClass('d-none');

        });
        $('#lang-select2').click(function() {
            var theLang = $(this).attr('data-lang');
            $('.goog-te-combo').val(theLang);
            window.location = $(this).attr('href');
            location.reload();
        });
        $('#lang-select3').click(function() {
            var theLang = $(this).attr('data-lang');
            $('.goog-te-combo').val(theLang);
            window.location = $(this).attr('href');
            location.reload();
        });
        $('#lang-select4').click(function() {
            var theLang = $(this).attr('data-lang');
            $('.goog-te-combo').val(theLang);
            window.location = $(this).attr('href');
            location.reload();
        });

        // s
        jQuery(document).on("change", "#google_language_translator select", function() {
            if (jQuery(this).val() == 'en') { //value needs to be equal to default language, in my case nl
                location.reload();
            }
        });
    </script>
    <script src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit" type="text/javascript">
    </script>

    <script>
        $("#signup_btn").click(function() {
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

        // var mixer = mixitup(containerEl);

        mixitup('.mix-container', {
            load: {
                sort: 'order:asc'
            },
            animation: {
                effects: 'fade rotateZ(-180deg)',
                duration: 700
            },
            classNames: {
                block: 'consultation',
                elementFilter: 'filter-btn',
                elementSort: 'sort-btn'
            },
            selectors: {
                target: '.mix'
            }
        });
    </script>

    <!-- Meta Pixel Code -->
    <script>
        ! function(f, b, e, v, n, t, s) {
            if (f.fbq) return;
            n = f.fbq = function() {
                n.callMethod ?
                    n.callMethod.apply(n, arguments) : n.queue.push(arguments)
            };
            if (!f._fbq) f._fbq = n;
            n.push = n;
            n.loaded = !0;
            n.version = '2.0';
            n.queue = [];
            t = b.createElement(e);
            t.async = !0;
            t.src = v;
            s = b.getElementsByTagName(e)[0];
            s.parentNode.insertBefore(t, s)
        }(window, document, 'script',
            'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '911187550911355');
        fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
            src="https://www.facebook.com/tr?id=911187550911355&ev=PageView&noscript=1" /></noscript>
    <!-- End Meta Pixel Code -->

</body>

</html>
