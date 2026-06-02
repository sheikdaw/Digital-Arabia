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
       <main class="blog-page style-5">


        <!-- ====== start blog-slider ====== -->
        <section class="blog-slider pt-50 pb-1 bgysa mb-2 style-1">
            <div class="container">
                <div class="section-head text-center mb-60 style-5">
                    <h1 class="mb-1 text-center"> Our <span> Blog </span> </h1>
                    
                </div>
                
            </div>
        </section>
        <!-- ====== end blog-slider ====== -->

        <section class="popular-posts bg-white pb-100 border-bottom brd-gray">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 mb-4 mt-4 justify-content-center flex-wrap d-flex">
                        @foreach($cate as $categ)
                        <a class="cabglnk" href="{{ url('blog/category/'.str_replace(' ', '-', Illuminate\Support\Str::lower($categ->category))) }}">{{$categ->category}}</a>
                        @endforeach
                        
                    </div>
                </div>
            </div>
            <div class="container">
                {{-- <h5 class="post-sc-title text-center text-uppercase mb-70">Popular Posts</h5> --}}
                <div class="col-lg-12 side-blog">
                    <div class="row">
                        <div class="col-lg-8"></div>
                        <div class="col-lg-4">
                            <form action="{{url('')}}"  class="search-form mb-50 dif" id="searchForm" method="post">
                                @csrf
                                <h6 class="title mb-20 text-uppercase fw-normal">
                                    search
                                </h6>
                                <div class="form-group position-relative">
                                    <input type="text" name="catename" class="form-control rounded-pill fdf" autocomplete="off" id="user_name" placeholder="Search">
                                    <button class="search-btn border-0 bg-transparent"> <i class="fas fa-search"></i> </button>
                                    <input type="text"  name="catelocs" hidden id="" value="" autocomplete="off" class="form-control gtlos fdf">
                                
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
                
                <ul class="row gx-5" id="myList">
                    @foreach ($datas as $data)
                    <li class="col-lg-4 px-3 border-end brd-gray">
                        <div class="card border-0 bg-transparent rounded-0 mb-30 mb-lg-0 d-block">
                            <div class="img radius-2 overflow-hidden img-cover">
                                <a href="{{url($data->slug)}}"><img src="{{asset('public/images/blog')}}/{{$data->imgfold}}" class="card-img-top" alt="{{$data->blog_title}}"></a>
                            </div>
                            <div class="card-body px-0">
                               <small class="d-block date mt-10 fs-10px fw-bold">
                                    <a href="#" class=" border-end brd-gray pe-3 me-3 color-blue5">{{$data->blog_author}}</a>
                                    <i class="bi bi-clock me-1"></i>
                                    <a href="#" class="op-8">{{$data->publishdate}}</a>
                                </small>
                                <h6 class="fw-bold mt-lg-1 mt-0 title">
                                    <a href="{{url($data->slug)}}">{{$data->blog_title}}</a>
                                </h6>
                                <p class="small mt-2 ffiten op-8 ">{!! \Illuminate\Support\Str::limit(strip_tags($data->blog_content), 100, $end='...') !!}
                                </p>
                                <div class="d-flex small mt-0 mt-lg-2 align-items-center justify-content-between op-9">
                                    
                                    <a href="{{url($data->slug)}}" class="njhk">Read More</a>
                                </div>
                            </div>
                        </div>
                    </li>
                    @endforeach
                   
                </ul>
                <div class="container mt-5">
                <div class="row justify-content-center">
                 <div id="loadMore" class="loadmore">Load more</div>
                </div>
                </div>
            </div>
        </section>


      

    </main>
    <!--End-Contents-->

@endsection

