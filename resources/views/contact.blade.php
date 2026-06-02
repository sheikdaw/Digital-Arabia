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
<section class="container-fluid p-0 text-center">
    <img src="{{asset('img/contact.webp')}}" class="img-fluid" alt="contact">
</section>
<!--Contents-->
<main class="contact-page style-5">
    <!-- ====== start contact page ====== -->
    <section class="contact section-padding pt-50 style-6">
        <div class="container">
            <div class="row bghst">
                <div class="col-lg-6 p-5">
                    <div class="section-head text-center style-5">
                        <h1 class=""> Contact Us  </h1>
                        
                    </div>
                    
                    <div class=" mb-5 ">
                        <h4 class="fw-normal mb-10 fnt ">702 - Aspin Commercial Tower, <br>Sheikh Zayed Road - Dubai </h4>

                        <h4 class="fw-normal fnt mt-30"> <a href="tel:+971585819677" class=""> <i class="fas fa-phone"></i> +971 585819677</a><br>
                            <a href="tel:+971509976535" class=""> <i class="fas fa-phone"></i> +971 509976535</a></h4>
                        <h4 class="fw-normal mb-20 fnt "> <a href="mailto:info@digitalarabia.ae" class=""><i class="fas fa-envelope"></i> info@digitalarabia.ae</a></h4>

                    </div>
                    <div class="social_iconsc">
                        <a href="https://linkedin.com/company/digital-arabia-fz-llc">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="https://www.instagram.com/digitalarabia_official/">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="https://www.facebook.com/digitalarabiaofficial/">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://www.youtube.com/channel/UCyTzdbE_3yY4MygLKKsHGPA">
                            <i class="fab fa-youtube"></i>
                        </a>
                        <a href="https://twitter.com/da_dubai?lang=en">
                            <i class="fab fa-twitter"></i>
                        </a>


                    </div>
                </div>
                <div class="col-lg-6 p-3">
                    <iframe title="map" width="100%" src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d28883.576441765414!2d55.261728!3d25.188142!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x1eb206bb6c69bdfd!2sDigital%20Arabia%20-%20Digital%20Marketing%20Agency%20Dubai!5e0!3m2!1sen!2sin!4v1602763882013!5m2!1sen!2sin" height="500" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>


        </div>
    </section>
    <!-- ====== end contact page ====== -->

    <!-- ====== start contact page ====== -->
    <div class="map">

    </div>
    <!-- ====== start contact page ====== -->
</main>
<!--End-Contents-->

@endsection

