@extends('layouts.app')

@section('content')
<div id="layoutSidenav">
    @include('layouts.sidenav')
    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid">
                <h1 class="mt-4">New Page</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">New Page</li>
                </ol>
                <div class="row">
                <div class="col-lg-12 float-left">
                    @if(Session()->has('success'))
                    <div class="alert alert-success">{{Session()->get('success')}}</div>
                    @endif

                        <form action="{{url('newmetlistadddb')}}" method="post" enctype="multipart/form-data">
                            @csrf

                            <div class="row mb-3">

                                <div class="col">
                                  <label for="">Page Name</label>
                                  <input type="text" name="pagename" class="form-control" placeholder="Page Name">
                                </div>

                              </div>

                            <div class="row mb-3">

                              <div class="col">
                                <label for="">Page Title</label>
                                <input type="text" name="title" class="form-control" placeholder="Page Name">
                              </div>
                              <div class="col">
                                    <label for="">Meta Description</label>
                                  <textarea name="metdesc" class="form-control" placeholder="Meta Description" id="editor" cols="80" rows="10"></textarea>
                                </div>
                            </div>


                              <div class="row mb-3">
                                  <div class="col">
                                    <label for="">Keyword</label>
                                    <input type="text" name="keyword" value="" class="form-control" placeholder="Keyword">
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
