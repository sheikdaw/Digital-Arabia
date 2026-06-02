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
    <!--<section class="inner-header style-5">-->
    <!--    <div class="container">-->
    <!--        <div class="content">-->
    <!--            <div class="links">-->
    <!--                <a href="#"> Home </a>-->
    <!--                <a href="#"> Privacy Policy </a>-->
    <!--            </div>-->
    <!--            <h1> Privacy Policy </h1>-->
    <!--            <img src="{{asset('img/header/head7_rock.png')}}" alt="" class="side-img slide_up_down">-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</section>-->
    <!-- ====== end inner-header style-5 ====== -->

    <!--Contents-->
    <main class="services-details-page style-2">

        <!-- ====== start careers-features ====== -->
        <section class="ser-details style-2 section-padding">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-12">
                        <div class="main-info">
                        <h1 class="text-capitalize mb-10">Privacy Policy for  Digital Arabia LLC</h1>
                        <p class="text-justify  fnt">At Digital Arabia, accessible from www.digitalarabia.ae, one of our main priorities is the privacy of our visitors. This Privacy Policy document contains types of information that is collected and recorded by Digital Arabia and how we use it.
                            <br><br>
                            If you have additional questions or require more information about our Privacy Policy, do not hesitate to contact us.
                            <br><br>
                            This Privacy Policy applies only to our online activities and is valid for visitors to our website with regards to the information that they shared and/or collect in Digital Arabia. This policy is not applicable to any information collected offline or via channels other than this website.
                           </p>
                           <h3 class="text-capitalize mb-10">Consent</h3>
                           <p class="text-justify  fnt">By using our website, you hereby consent to our Privacy Policy and agree to its terms.</p>

                           <h3 class="text-capitalize mb-10">Information we collect </h3>
                           <p class="text-justify  fnt">The personal information that you are asked to provide, and the reasons why you are asked to provide it, will be made clear to you at the point we ask you to provide your personal information.

                            <br><br>
                            If you contact us directly, we may receive additional information about you such as your name, email address, phone number, the contents of the message and/or attachments you may send us, and any other information you may choose to provide.
                            <br><br>
                            When you register for an Account, we may ask for your contact information, including items such as name, company name, address, email address, and telephone number.
                           </p>
                           <h3 class="text-capitalize mb-10">How we use your information </h3>

                           <p class="text-justify  fnt">
                            We use the information we collect in various ways, including to:
                            <ul class="text-justify  fnt">
                                <li>Provide, operate, and maintain our website</li>
                                <li>Improve, personalize, and expand our website</li>
                                <li>Understand and analyze how you use our website</li>
                                <li>Develop new products, services, features, and functionality</li>
                                <li>Communicate with you, either directly or through one of our partners, including for customer service, to provide you with updates and other information relating to the website, and for marketing and promotional purposes</li>
                                <li>Send you emails</li>
                                <li>Find and prevent fraud</li>
                            </ul>
                           </p>
                           <h3 class="text-capitalize mb-10">Log  Files </h3>
                           <p class="text-justify fnt">Digital Arabia follows a standard procedure of using log files. These files log visitors when they visit websites. All hosting companies do this and a part of hosting services’ analytics. The information collected by log files include internet protocol (IP) addresses, browser type, Internet Service Provider (ISP), date and time stamp, referring/exit pages, and possibly the number of clicks. These are not linked to any information that is personally identifiable. The purpose of the information is for analyzing trends, administering the site, tracking users’ movement on the website, and gathering demographic information.</p>

                           <h3 class="text-capitalize mb-10">Cookies and  Web Beacons </h3>
                           <p class="text-justify  fnt">
                            Like any other website, Digital Arabia uses ‘cookies’. These cookies are used to store information including visitors’ preferences, and the pages on the website that the visitor accessed or visited. The information is used to optimize the users’ experience by customizing our web page content based on visitors’ browser type and/or other information.
                           </p>

                           <h3 class="text-capitalize mb-10">Advertising Partners Privacy Policies </h3>
                           <p class="text-justify  fnt">You may consult this list to find the Privacy Policy for each of the advertising partners of Digital Arabia.
                            <br><br>
                            Third-party ad servers or ad networks uses technologies like cookies, JavaScript, or Web Beacons that are used in their respective advertisements and links that appear on Digital Arabia, which are sent directly to users’ browser. They automatically receive your IP address when this occurs. These technologies are used to measure the effectiveness of their advertising campaigns and/or to personalize the advertising content that you see on websites that you visit.
                            <br><br>
                            Note that Digital Arabia has no access to or control over these cookies that are used by third-party advertisers.</p>


                           <h3 class="text-capitalize mb-10">Third Party Privacy Policies </h3>
                            <p class="text-justify  fnt">Digital Arabia’s Privacy Policy does not apply to other advertisers or websites. Thus, we are advising you to consult the respective Privacy Policies of these third-party ad servers for more detailed information. It may include their practices and instructions about how to opt-out of certain options.
                            <br><br>
                            You can choose to disable cookies through your individual browser options. To know more detailed information about cookie management with specific web browsers, it can be found at the browsers’ respective websites.</p>

                          <h3 class="text-capitalize mb-10">CCPA Privacy Rights (Do Not Sell My Personal Information) </h3>
                            <p class="text-justify  fnt">
                                Under the CCPA, among other rights, California consumers have the right to:
                                <br><br>
                                Request that a business that collects a consumer’s personal data disclose the categories and specific pieces of personal data that a business has collected about consumers.
                                <br><br>
                                Request that a business delete any personal data about the consumer that a business has collected.
                                <br><br>
                                Request that a business that sells a consumer’s personal data, not sell the consumer’s personal data.
                                <br><br>
                                If you make a request, we have one month to respond to you. If you would like to exercise any of these rights, please contact us.
                            </p>

                          <h3 class="text-capitalize mb-10">GDPR Data  Protection Rights </h3>
                            <p class="text-justify  fnt">We would like to make sure you are fully aware of all of your data protection rights. Every user is entitled to the following:
                                <br><br>
                                The right to access – You have the right to request copies of your personal data. We may charge you a small fee for this service.
                                <br><br>
                                The right to rectification – You have the right to request that we correct any information you believe is inaccurate. You also have the right to request that we complete the information you believe is incomplete.
                                <br><br>
                                The right to erasure – You have the right to request that we erase your personal data, under certain conditions.
                                <br><br>
                                The right to restrict processing – You have the right to request that we restrict the processing of your personal data, under certain conditions.
                                <br><br>
                                The right to object to processing – You have the right to object to our processing of your personal data, under certain conditions.
                                <br><br>
                                The right to data portability – You have the right to request that we transfer the data that we have collected to another organization, or directly to you, under certain conditions.
                                <br><br>
                                If you make a request, we have one month to respond to you. If you would like to exercise any of these rights, please contact us.</p>

                          <h3 class="text-capitalize mb-10">Children’s Information </h3>
                                <p class="text-justify  fnt">Another part of our priority is adding protection for children while using the internet. We encourage parents and guardians to observe, participate in, and/or monitor and guide their online activity.
                                    <br><br>
                                    Digital Arabia does not knowingly collect any Personal Identifiable Information from children under the age of 13. If you think that your child provided this kind of information on our website, we strongly encourage you to contact us immediately and we will do our best efforts to promptly remove such information from our records.</p>
                                </div>
                    </div>

                </div>
            </div>

        </section>
        <!-- ====== end careers-features ====== -->


        <!-- ====== start timeline ====== -->
        {{-- <section class="timeline section-padding bg-gray5">
            <div class="container">
                <div class="section-head text-center mb-70 style-5">
                    <h2 class="mb-20"> Journey Was <span> Started </span> </h2>
                    <p>More than 15,000 companies trust and choose Itech</p>
                </div>
                <div class="timeline-content">
                    <div class="timeline-card">
                        <div class="row justify-content-around align-items-center">
                            <div class="col-lg-4">
                                <div class="card-year text-lg-end wow left_to_right_apperance ">
                                    <h3> 2000 </h3>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="card-info wow left_to_right_apperance ">
                                    <h6> Built New Team </h6>
                                    <p> Sass which stands for 'Syntactically awesome style sheet is an extension of that enables you to use things like variables. </p>
                                    <span class="num"> 01 </span>
                                </div>
                            </div>
                        </div>
                        <div class="line wow"></div>
                    </div>
                    <div class="timeline-card">
                        <div class="row justify-content-around align-items-center">
                            <div class="col-lg-4">
                                <div class="card-info wow left_to_right_apperance">
                                    <h6> Got Design Rewards </h6>
                                    <p> Sass which stands for 'Syntactically awesome style sheet is an extension of that enables you to use things like variables. </p>
                                    <span class="num"> 02 </span>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="card-year wow left_to_right_apperance ">
                                    <h3> 2005 </h3>
                                </div>
                            </div>
                        </div>
                        <div class="line wow"></div>
                    </div>
                    <div class="timeline-card">
                        <div class="row justify-content-around align-items-center">
                            <div class="col-lg-4">
                                <div class="card-year text-lg-end wow left_to_right_apperance ">
                                    <h3> 2015 </h3>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="card-info wow left_to_right_apperance ">
                                    <h6> Best Team In Egypt </h6>
                                    <p> Sass which stands for 'Syntactically awesome style sheet is an extension of that enables you to use things like variables. </p>
                                    <span class="num"> 03 </span>
                                </div>
                            </div>
                        </div>
                        <div class="line wow"></div>
                    </div>
                    <div class="timeline-card">
                        <div class="row justify-content-around align-items-center">
                            <div class="col-lg-4">
                                <div class="card-info wow left_to_right_apperance ">
                                    <h6> Design Rewards In NYC </h6>
                                    <p> Sass which stands for 'Syntactically awesome style sheet is an extension of that enables you to use things like variables. </p>
                                    <span class="num"> 04 </span>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="card-year wow left_to_right_apperance ">
                                    <h3> 2018 </h3>
                                </div>
                            </div>
                        </div>
                        <div class="line wow"></div>
                    </div>
                    <div class="timeline-card">
                        <div class="row justify-content-around align-items-center">
                            <div class="col-lg-4">
                                <div class="card-year text-lg-end wow left_to_right_apperance ">
                                    <h3> 2022 </h3>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="card-info wow left_to_right_apperance ">
                                    <h6> Featured On Envato </h6>
                                    <p> Sass which stands for 'Syntactically awesome style sheet is an extension of that enables you to use things like variables. </p>
                                    <span class="num"> 05 </span>
                                </div>
                            </div>
                        </div>
                        <div class="line wow"></div>
                    </div>
                </div>
            </div>
        </section> --}}
        <!-- ====== end timeline ====== -->


   <!-- ====== start clients ====== -->
   
<!-- ====== end clients ====== -->

        <!-- ====== start blog ====== -->
        
        <!-- ====== end blog ====== -->

    </main>
    <!--End-Contents-->


@endsection

