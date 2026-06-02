@extends('layouts.apps')
@section('metadetails')
<title>{{$data->metatitle}}</title>
<meta name="description" content="{{ strip_tags($data->metadescription)}}" />
<meta name="keywords" content="{{$data->keyword}}" />
@endsection
@section('content')

    <!--Contents-->
    <main class="blog-page style-5">


        <!-- ====== start all-news ====== -->
        <section class="all-news section-padding pt-50 blog bg-transparent style-3">
            <div class="container">
                <div class="blog-details-slider mb-2 mb-lg-5">
                    <div class="section-head text-center mb-2 mb-lg-5 style-5">
                        <h1 class="mb-20 text-center"> {{$data->blog_title}} </h1>

                    </div>
                    <div class="content-card">
                        <div class="img">
                            <img src="{{asset('public/images/blog')}}/{{$data->imgfold}}" alt="{{$data->blog_title}}">
                        </div>
                        <div class="info">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="cont">
                                        <small class="date small mb-20"> <span class="text-uppercase border-end brd-gray pe-3 me-3"> News </span> <i class="far fa-clock me-1"></i> Posted on 3 Days ago </small>
                                        <h2 class="title">
                                            Solutions For Big Data Issue, Expert Perspective
                                        </h2>
                                        <p class="fs-12px mt-10 text-light text-info">If there’s one way that wireless technology has changed the way we work, it’s that will everyone is now connected [...]</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row gx-4 gx-lg-5">
                    <div class="d-flex small align-items-center justify-content-between mb-10 fs-12px">
                            <div class="l_side d-flex align-items-center">
                                <a href="#" class="me-3 me-lg-5">
                                    <span class="icon-20 rounded-circle d-inline-flex justify-content-center align-items-center text-uppercase bg-main p-1 me-2 text-white">
                                        a
                                    </span>
                                    <span class="">
                                       {{$data->blog_author}}
                                    </span>
                                </a>
                                <a href="#" class="me-3 me-lg-5">
                                    <i class="bi bi-chat-left-text me-1"></i>
                                    <span>{{$data->publishdate}}</span>
                                </a>
                                
                            </div>
                            
                        </div>
                    <div class="col-lg-8">
                        <div class="blog-content-info">
                             <div class="text mb-10 fnt ">
                                {!!$data->blog_content!!}
                            </div>


                        </div>
                        <hr>
                        <div class="row mt-4">
                        <div class="col-lg-2 m-auto">
                            <img src="{{asset('img/dakl.png')}}" height="100px" alt="Digital">
                        </div>
                        <div class="col-lg-10">
                            <div class="contentBox"> <div class="subTitle">Author</div> <div class="authorName"><h5 class="text-bold">Digital Arabia Team</h5></div> <div class="decTitle">The Digital Arabia Team is a group of marketing experts and content developers that are passionate about helping businesses flourish. With years of marketing and content marketing experience, we develop compelling content for websites, blogs, and social media.</div> </div>
                        </div>
                        </div>

                    </div>

                    <div class="col-lg-4">
                        <div class="side-blog style-5 ps-lg-5 mt-5 mt-lg-0">


                            <div class="side-recent-post mb-50">
                                <h6 class="title mb-20 text-uppercase fw-normal">
                                    recent post
                                </h6>
                                @foreach ($datas as $datas)


                                <a href="{{url($datas->slug)}}" class="post-card pb-3 mb-3 border-bottom brd-gray">
                                    <div class="img me-3">
                                        <img src="{{asset('public/images/blog')}}/{{$datas->imgfold}}" alt="{{$datas->blog_title}}">
                                    </div>
                                    <div class="inf">
                                        <h6> {{$datas->blog_title}}</h6>
                                    </div>
                                </a>
                                @endforeach
                            </div>



                            {{-- <div class="side-newsletter mb-50">
                                <h6 class="title mb-10 text-uppercase fw-normal">
                                    newsletter
                                </h6>
                                <div class="text">
                                    Register now to get latest updates on promotions & coupons.
                                </div>
                                <form action="contact.php" class="form-subscribe" method="post">
                                    <div class="email-input d-flex align-items-center py-3 px-3 bg-white mt-3 radius-5">
                                        <span class="icon me-2 flex-shrink-0">
                                            <i class="far fa-envelope"></i>
                                        </span>
                                        <input type="text" placeholder="Email Address" class="border-0 bg-transparent fs-12px">
                                    </div>
                                    <button class="btn bg-blue5 sm-butn text-white hover-darkBlue w-100 mt-3 radius-5 py-3">
                                        <span>Subscribe</span>
                                    </button>
                                </form>
                            </div> --}}

                            {{-- <div class="side-share mb-50">
                                <h6 class="title mb-20 text-uppercase fw-normal">
                                    social
                                </h6>
                                <a href="#" class="social-icon">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="#" class="social-icon">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="#" class="social-icon">
                                    <i class="fab fa-pinterest"></i>
                                </a>
                                <a href="#" class="social-icon">
                                    <i class="fab fa-goodreads-g"></i>
                                </a>
                                <a href="#" class="social-icon">
                                    <i class="fab fa-linkedin-in"></i>
                                </a>
                            </div> --}}


                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ====== end all-news ====== -->


        <!-- ====== start Popular Posts ====== -->
        <section class="popular-posts related Posts section-padding pb-100 bg-gray5">
            <div class="container">
                <h5 class="fw-bold text-uppercase mb-50">Related Posts</h5>
                <div class="related-postes-slider position-relative">
                    <div class="swiper-container">
                        <div class="swiper-wrapper">
                            @foreach ($datasl as $datasl)
                            <div class="swiper-slide">
                                <div class="card border-0 bg-transparent rounded-0 p-0  d-block">
                                    <a href="{{$datasl->slug}}" class="img radius-7 overflow-hidden img-cover">
                                        <img src="{{asset('public/images/blog')}}/{{$datasl->imgfold}}" class="card-img-top" alt="{{$datasl->blog_title}}">
                                    </a>
                                    <div class="card-body px-0">

                                        <h5 class="fw-bold mt-10 title">
                                            <a href="{{$datasl->slug}}">{{$datasl->blog_title}}</a>
                                        </h5>
                                        <p class="small mt-2 op-8">
                                            {!! \Illuminate\Support\Str::limit(strip_tags($datasl->blog_content), 50, $end='...') !!}
                                        </p>
                                        
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                </div>
            </div>
        </section>
        <!-- ====== end Popular Posts ====== -->

    </main>
    <!--End-Contents-->

@endsection
