@extends('layouts.app')

@section('content')
<div id="layoutSidenav">
    @include('layouts.sidenav')
    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid">
                <h1 class="mt-4">Pages</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Page Edit</li>
                </ol>
                <div class="row">
                <div class="col-lg-12 float-left">
                    @if(Session()->has('success'))
                    <div class="alert alert-success">{{Session()->get('success')}}</div>
                    @endif

                        <form action="{{url('newmetlistupdb')}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <input type="text" name="id" hidden value="{{$data->id}}" class="form-control" placeholder="Blog Title">
                            <div class="row mb-3">
                                <div class="col">
                                  <label for="">Page Name</label>
                                  <input type="text" name="pagename" value="{{$data->pagename}}" class="form-control" placeholder="Blog Title">
                                </div>
                            </div>
                            <div class="row mb-3">
                              <div class="col">
                                <label for="">Page Title</label>
                                <input type="text" name="title" value="{{$data->pagetitle}}" class="form-control" placeholder="Blog Title">
                              </div>
                                <div class="col">
                                  <textarea name="mesg" class="form-control"  id="editor" cols="80" rows="10">{!!$data->metadescription!!}</textarea>
                                </div>
                              

                            </div>


                              <div class="row mb-3">
                                  <div class="col">
                                    <label for="">Keyword</label>
                                    <input type="text" name="keyword" value="{{$data->keyword}}" class="form-control" placeholder="Keyword">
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
