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
                <h1 class="text-center"> Request Strategy </h1>
                <img src="{{asset('img/header/head7_rock.png')}}" alt="Request Strategy" class="side-img slide_up_down">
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
                            

                            <P class="mb-10 fnt">Effective customer strategy primarily consists of support and involvement. Expectations of customers are rising, and faster than the speed that company can improve the customer experience. Customers expect every interaction as the best experience they have with the company, so the question is remains, how can our organization create a great customer experience?</P>

                            <ul class="fnt">
                                <li>Creates a clear customer experience vision</li>
                                <li>Understand who your customers are</li>
                                <li>Create an emotional connection with our customers</li>
                                <li>Capture customer feedback in real time</li>
                                <li>Use a quality framework for development of our team</li>
                                <li>Deliver great customer experience</li>
                                <li>Act upon regular employee feedback</li>
                            </ul>



                        </div>
                    </div>
                </div>
            </div>

        </section>
        <!-- ====== end careers-features ====== -->




    </main>
    <!--End-Contents-->


@endsection

