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
                <div class="links">
                    <a href="#"> Home </a>
                    <a href="#"> careers </a>
                </div>
                <h1> careers</h1>
                <img src="{{asset('img/sericon/career.png')}}" alt="" class="side-img2 slide_up_down">
            </div>
        </div>
    </section>
    <!-- ====== end inner-header style-5 ====== -->

    <!--Contents-->
    <main class=" style-5 ">
 <div class="container">
            <div class="row pb-5 pt-5">
                <div class="col-lg-12 text-center mb-4">
                    <h3>Current Openings</h3>
                </div>
                <div class="col-lg-12 mb-3">
                    <div class="accordion" id="accordionExample">
                        <div class="accordion-item">
                          <h2 class="accordion-header" id="headingtwo">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapsetwo" aria-expanded="true" aria-controls="collapsetwo">
                                UI/UX Developer (Expert in PHP and WordPress)
                            </button>
                          </h2>
                          <div id="collapsetwo" class="accordion-collapse collapse " aria-labelledby="headingtwo" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                <div class="carplk"><b>Experience:</b> Minimum 3 years</div>
                                <div class="carplk"><b>Job Type:</b> Full-time</div>
                                <div class="carplk"><b>Location:</b> Work from home</div>
                                <div class="carplk"><b>Requirements:</b><br>
                                    <ul class="carplk">
                                        <li>At least 3 years of experience in UI/UX design and development</li>
                                        <li>Strong expertise in PHP and WordPress development</li>
                                        <li>Proficient in design software such as Adobe XD, Sketch, Figma, or similar tools</li>
                                        <li>Experience with front-end technologies including HTML, CSS, JavaScript, and jQuery</li>
                                        <li>Proven ability to create wireframes, prototypes, and high-fidelity mockups</li>
                                        <li>Knowledge of WordPress theme and plugin development and customization</li>
                                        <li>Understanding of user-centered design principles and best practices</li>
                                        <li>Familiarity with SEO best practices and website optimization</li>
                                        <li>Excellent communication and collaboration skills</li>
                                    </ul>
                                </div>
                                <div class="carplk"><b>Working Hours:</b> 10:00 AM to 7:00 PM</div>
                                <div class="carplk"><b>Working Days:</b> Monday to Saturday</div>
                                <div class="carplk"><b>Key Responsibilities:</b><br>
                                    <ul class="carplk">
                                        <li>Design and develop engaging user interfaces for web applications and websites</li>
                                        <li>Collaborate with product managers, developers, and stakeholders to define and implement innovative solutions for the product direction, visuals, and experience</li>
                                        <li>Execute all visual design stages from concept to final hand-off to engineering</li>
                                        <li>Customize and develop WordPress themes and plugins to meet project requirements</li>
                                        <li>Ensure the technical feasibility of UI/UX designs and optimize applications for maximum speed and scalability</li>
                                        <li>Conduct user research and evaluate user feedback to improve the product</li>
                                        <li>Establish and promote design guidelines, best practices, and standards</li>
                                        <li>Troubleshoot, test, and maintain the core product software and databases to ensure strong optimization and functionality</li>
                                        <li>Stay up-to-date with emerging technologies and industry trends</li>
                                    </ul>
                                    <p>If you meet the above requirements and are passionate about creating exceptional user experiences while leveraging your expertise in PHP and WordPress, we would love to hear from you. Please submit your resume and portfolio for consideration.</p>
                                </div>
                                
                                <a href="#aplfom" class="btn btn-success">Apply Now</a>
                            </div>
                          </div>
                        </div>
                      </div>
                </div>

                <div class="col-lg-12 mb-3">
                    <div class="accordion" id="accordionExample">
                        <div class="accordion-item">
                          <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                Content Writer
                            </button>
                          </h2>
                          <div id="collapseOne" class="accordion-collapse collapse " aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                <div class="carplk"><b>Experience:</b> Minimum 3 years</div>
                                <div class="carplk"><b>Job Type:</b> Full-time</div>
                                <div class="carplk"><b>Location:</b> Work from home</div>
                                <div class="carplk"><b>Requirements:</b><br>
                                    <ul class="carplk">
                                        <li>The candidate must have at least 3 years of experience in content writing</li>
                                        <li>The content must be unique, high-quality, and written manually without the assistance of AI tools</li>
                                        <li>The candidate should have a proven track record of creating content that ranks on the 1st page of Google and increases organic traffic.
                                        </li>
                                        <li>Excellent research skills and the ability to write on various topics are essential.
                                        </li>
                                    </ul>
                                </div>
                                <div class="carplk"><b>Working Hours:</b> 10:00 AM to 7:00 PM</div>
                                <div class="carplk"><b>Working Days:</b> Monday to Saturday</div>
                                <div class="carplk"><b>Key Responsibilities:</b><br>
                                    <ul class="carplk">
                                        <li>Develop and write engaging content for various platforms including blogs, articles, and social media</li>
                                        <li>Conduct thorough research to produce accurate and informative content</li>
                                        <li>Optimize content for SEO to ensure it ranks well on search engines</li>
                                        <li>Collaborate with the marketing team to develop content strategies</li>
                                        <li>Edit and proofread content to ensure it meets high standards of quality</li>
                                    </ul>
                                </div>
                                <div class="carplk"><b>Skills and Qualifications:</b><br>
                                    <ul class="carplk">
                                        <li>Excellent command of the English language</li>
                                        <li>Strong writing, editing, and proofreading skills</li>
                                        <li>Knowledge of SEO best practices</li>
                                        <li>Ability to work independently and meet deadlines</li>
                                        <li>Strong attention to detail</li>
                                    </ul>
                                    <p>If you meet the above requirements and are passionate about creating impactful content, we would love to hear from you. Please submit your resume and a few writing samples for consideration.</p>
                                </div>
                                <a href="#aplfom" class="btn btn-success">Apply Now</a>
                                
                            </div>
                          </div>
                        </div>
                      </div>
                </div>

                
            </div>
        </div>
<section id="aplfom" class="contact style-5 px-0 px-lg-4 py-3 section-padding">
            <div class="container">
                <div class="section-head text-center  mb-3  style-5">
                    
                    @if(session()->has('msgsend'))
                    <div class="alert alert-success">
                    {{session()->get('msgsend')}}
                    </div>
                    @endif
                </div>
                <div class="contact-form">
                    <h3 class="text-center mb-5 "> Resume </h3>
                    
                    
                    <form action="{{ url('jobfom')}}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <input type="text" required name="name" class="form-control" placeholder="Name">
                                    <span class="icon"> <i class="fas fa-user"></i> </span>
                                </div>
                            </div>
                            
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <input type="text" required name="phone" class="form-control" placeholder="Phone number">
                                    <span class="icon"> <i class="fas fa-phone"></i> </span>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <input type="text" required class="form-control" name="email" placeholder="Email address">
                                    <span class="icon"> <i class="fas fa-envelope"></i> </span>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <input type="text" required class="form-control" name="qualification" placeholder="Education Qualification">
                                    <span class="icon"> <i class="fas fa-envelope"></i> </span>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <select name="jr" required class="form-select" id="">
                                        <option selected disabled>Job Role</option>
                                        <option value="Content Writer">Content Writer</option>
                                        <option value="UI/UX Developer">UI/UX Developer</option>
                                        <option value="Frontend Developer">Frontend Developer</option>
                                        <option value="Backend Developer">Backend Developer</option>
                                        <option value="Wordpress Developer">Wordpress Developer</option>
                                        <option value="Seo Developer">Seo Developer</option>
                                        
                                    </select>
                                    
                                    <span class="icon"> <i class="fas fa-rocket"></i> </span>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <select name="yoe" required class="form-select" id="">
                                        <option selected disabled>Years of Experience</option>
                                        <option value="Fresher">Fresher</option>
                                        <option value="0-1">0-1</option>
                                        <option value="1-3">1-3</option>
                                        <option value="3-5">3-5</option>
                                        <option value="Above 5">Above 5</option>
                                    </select>
                                    
                                    <span class="icon"> <i class="fas fa-rocket"></i> </span>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="input-group custom-file-button">
                                    <div class="col-lg-12"><span class="ghds">Only PDF Format</span></div>
                                    <label class="input-group-text" for="inputGroupFile">Upload Your Resume</label>
                                    <input type="file" required name="fle" accept=".pdf" class="form-control" id="inputGroupFile">
                                    
                                </div>
                            </div>
                            {{-- <div class="col-lg-12">
                                <div class="form-group">
                                    <textarea rows="6" placeholder="Message" name="msg" class="form-control"></textarea>
                                    <span class="icon"> <i class="fas fa-pen"></i> </span>
                                </div>
                            </div> --}}
                        </div>
                        <div class="text-center">
                            <button class="butn ybtn rounded-3 mt-20 py-3 text-white border-0 text-black-100 " type="submit">Submit <i class="fas fa-arrow-right m-1"></i></button>
                            {{-- <a href="#" class="butn ybtn rounded-3 mt-20 py-3 text-white">
                                <span> Make A Request <i class="far fa-long-arrow-right ms-2"></i> </span>
                            </a> --}}
                        </div>
                    </form>
                </div>
            </div>
         </section>
        <!-- ====== start careers-features ====== -->
        <!--<section class="careers-features pb-70">-->
        <!--    <div class="container">-->
        <!--        <div class="content">-->
        <!--            <div class="row">-->
        <!--                <div class="col-lg-3">-->
        <!--                    <div class="careers-feat-card">-->
        <!--                        <div class="icon">-->
        <!--                            <img src="{{asset('img/icons/features/14.png')}}" alt="">-->
        <!--                        </div>-->
        <!--                        <div class="info">-->
        <!--                            <h4> Innovation for all of goods tune. </h4>-->
        <!--                            <p> We proud of our 5star rating with over 200 reviews. </p>-->
        <!--                        </div>-->
        <!--                    </div>-->
        <!--                </div>-->
        <!--                <div class="col-lg-3">-->
        <!--                    <div class="careers-feat-card">-->
        <!--                        <div class="icon">-->
        <!--                            <img src="{{asset('img/icons/features/15.png')}}" alt="">-->
        <!--                        </div>-->
        <!--                        <div class="info">-->
        <!--                            <h4> You can act & get power like boss. </h4>-->
        <!--                            <p> We proud of our 5star rating with over 200 reviews. </p>-->
        <!--                        </div>-->
        <!--                    </div>-->
        <!--                </div>-->
        <!--                <div class="col-lg-3">-->
        <!--                    <div class="careers-feat-card">-->
        <!--                        <div class="icon">-->
        <!--                            <img src="{{asset('img/icons/features/16.png')}}" alt="">-->
        <!--                        </div>-->
        <!--                        <div class="info">-->
        <!--                            <h4> In it together with all of time. </h4>-->
        <!--                            <p> We proud of our 5star rating with over 200 reviews. </p>-->
        <!--                        </div>-->
        <!--                    </div>-->
        <!--                </div>-->
        <!--                <div class="col-lg-3">-->
        <!--                    <div class="careers-feat-card">-->
        <!--                        <div class="icon">-->
        <!--                            <img src="{{asset('img/icons/features/17.png')}}" alt="">-->
        <!--                        </div>-->
        <!--                        <div class="info">-->
        <!--                            <h4> Get weekly reward in the mean time. </h4>-->
        <!--                            <p> We proud of our 5star rating with over 200 reviews. </p>-->
        <!--                        </div>-->
        <!--                    </div>-->
        <!--                </div>-->
        <!--            </div>-->
        <!--        </div>-->
        <!--    </div>-->
        <!--</section>-->
        <!-- ====== end careers-features ====== -->



        <!-- ====== start careers positions ====== -->
        <!--<section class="careers-positions pb-100">-->
        <!--    <div class="container">-->
        <!--        <div class="section-head text-center mb-60 style-5">-->
        <!--            <h2 class="mb-20"> Opening <span> Positions </span> </h2>-->
        <!--            <div class="text text-white txtsix">More than 15,000 companies trust and choose Itech</div>-->
        <!--        </div>-->
        <!--        <div class="row">-->
        <!--            <div class="col-lg-4">-->
        <!--                <a href="#" class="position-card mb-4">-->
        <!--                    <h5> Product Designer </h5>-->
        <!--                    <p> We’re looking for a mid-level product designer to join our team </p>-->
        <!--                    <div class="time">-->
        <!--                        <span class="me-4"> <i class="fal fa-clock me-1 color-main"></i> Full-time </span>-->
        <!--                        <span> <i class="fal fa-dollar-sign me-1 color-main"></i> 10k - $20k </span>-->
        <!--                    </div>-->
        <!--                </a>-->
        <!--            </div>-->
        <!--            <div class="col-lg-4">-->
        <!--                <a href="#" class="position-card mb-4">-->
        <!--                    <h5> Wesite Developer </h5>-->
        <!--                    <p> We’re looking for a Senior Website Developer to join our team </p>-->
        <!--                    <div class="time">-->
        <!--                        <span class="me-4"> <i class="fal fa-clock me-1 color-main"></i> Full-time </span>-->
        <!--                        <span> <i class="fal fa-dollar-sign me-1 color-main"></i> 10k - $20k </span>-->
        <!--                    </div>-->
        <!--                    <span class="trend-mark"> <i class="fas fa-bolt"></i> </span>-->
        <!--                </a>-->
        <!--            </div>-->
        <!--            <div class="col-lg-4">-->
        <!--                <a href="#" class="position-card mb-4">-->
        <!--                    <h5> Game Developer </h5>-->
        <!--                    <p> We’re looking for a rockstar Pro Game Developer to join our team </p>-->
        <!--                    <div class="time">-->
        <!--                        <span class="me-4"> <i class="fal fa-clock me-1 color-main"></i> Full-time </span>-->
        <!--                        <span> <i class="fal fa-dollar-sign me-1 color-main"></i> 10k - $20k </span>-->
        <!--                    </div>-->
        <!--                </a>-->
        <!--            </div>-->
        <!--            <div class="col-lg-4">-->
        <!--                <a href="#" class="position-card mb-4 mb-lg-0">-->
        <!--                    <h5> UI & UX Designer </h5>-->
        <!--                    <p> We’re looking for a Super Kicks Junior UI & UX Designer to join our team </p>-->
        <!--                    <div class="time">-->
        <!--                        <span class="me-4"> <i class="fal fa-clock me-1 color-main"></i> Full-time </span>-->
        <!--                        <span> <i class="fal fa-dollar-sign me-1 color-main"></i> 10k - $20k </span>-->
        <!--                    </div>-->
        <!--                </a>-->
        <!--            </div>-->
        <!--            <div class="col-lg-4">-->
        <!--                <a href="#" class="position-card mb-4 mb-lg-0">-->
        <!--                    <h5> Content Writer </h5>-->
        <!--                    <p> We’re looking for a mid-level Content Writer to join our team </p>-->
        <!--                    <div class="time">-->
        <!--                        <span class="me-4"> <i class="fal fa-clock me-1 color-main"></i> Full-time </span>-->
        <!--                        <span> <i class="fal fa-dollar-sign me-1 color-main"></i> 10k - $20k </span>-->
        <!--                    </div>-->
        <!--                </a>-->
        <!--            </div>-->
        <!--            <div class="col-lg-4">-->
        <!--                <a href="#" class="position-card">-->
        <!--                    <h5> iOs App Developer </h5>-->
        <!--                    <p> We’re looking for a mid-level Android & iOs App Developer to join </p>-->
        <!--                    <div class="time">-->
        <!--                        <span class="me-4"> <i class="fal fa-clock me-1 color-main"></i> Full-time </span>-->
        <!--                        <span> <i class="fal fa-dollar-sign me-1 color-main"></i> 10k - $20k </span>-->
        <!--                    </div>-->
        <!--                </a>-->
        <!--            </div>-->
        <!--        </div>-->
        <!--    </div>-->
        <!--</section>-->
        <!-- ====== end careers positions ====== -->



    </main>
    <!--End-Contents-->

@endsection

