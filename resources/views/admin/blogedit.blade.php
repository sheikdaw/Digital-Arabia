@extends('layouts.app')

@section('content')
<div id="layoutSidenav">
    @include('layouts.sidenav')
    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid">
                <h1 class="mt-4">Blog</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Blog Edit</li>
                </ol>
                <div class="row">
                <div class="col-lg-12 float-left">
                    @if(Session()->has('success'))
                    <div class="alert alert-success">{{Session()->get('success')}}</div>
                    @endif

                        <form action="{{url('blogaddupdb')}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <input type="text" name="id" hidden value="{{$data->id}}" class="form-control" placeholder="Blog Title">
                            <div class="row mb-3">
                              <div class="col">
                                <input type="text" name="title" value="{{$data->blog_title}}" class="form-control" placeholder="Blog Title">
                              </div>

                            </div>


                              <div class="row mb-3">
                                <div class="col">
                                  <textarea name="mesg" class="form-control"  id="summernote" cols="80" rows="10">{{$data->blog_content}}</textarea>
                                </div>
                              </div>

                              <div class="row mb-3">
                                <div class="col text-center">
                                    <img src="../public/images/blog/{{$data->imgfold}}" style="width: 50%;" class="img-thumnails">
                                </div>

                                <div class="col">
                                    <input type="file" name="imgf" class="form-control" placeholder="Email">
                                </div>
                              </div>
                              
                            <div class="row mb-3">
                                <div class="col">
                                    <input type="text" name="mettitle" value="{{$data->metatitle}}" class="form-control" placeholder="Meta Title">
                                </div>
                                <div class="col">
                                  <textarea name="metdesc" class="form-control"  id="" cols="80" placeholder="Meta Description" rows="1">{{$data->metadescription}}</textarea>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col">
                                    <label>Page Slug</label>
                                    <input type="text" name="pageslug" value="{{$data->slug}}" class="form-control" placeholder="Page Slug">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col">
                                    <label>Keyword</label>
                                    <input type="text" name="keyword" value="{{$data->keyword}}" class="form-control" placeholder="Keyword">
                                </div>
                                
                                <div class="col">
                                    <label>Category</label>
                                    <select name="categ" class="form-select">
                                        <option value="{{$data->category}}">{{$data->category}}</option>
                                        <option value="General">General</option>
                                        <option value="Digital Marketing">Digital Marketing</option>
                                        <option value="Social Media Marketing">Social Media Marketing</option>
                                        <option value="Website Designing">Website Designing</option>
                                        <option value="Application Development">Application Development</option>
                                        <option value="Search Engine Optimization">Search Engine Optimization</option>
                                        <option value="Mobile Marketing">Mobile Marketing</option>
                                    </select>
                                   
                                </div>
                            </div>
                            <div class="row mb-3">
                              <div class="col">
                                  <input type="text" name="autor" value="{{$data->blog_author}}" class="form-control" placeholder="Author">
                              </div>
                              <div class="col">
                                <input type="text" name="pbda" value="{{$data->publishdate}}" class="form-control" placeholder="Publish Date">
                              </div>
                            </div>
                              <div class="row mb-3">
                                <div class="col">
                                  <input type="submit" class="form-control" value="Submit">
                                </div>
                              </div>
                    </form>

                </div>
                </div>
            </div>
            </div>
        </main>
        @include('layouts.footer')
    </div>
</div>
@endsection
