@extends('layouts.app')

@section('content')
<div id="layoutSidenav">
    @include('layouts.sidenav')
    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid">
                <h1 class="mt-4">Header & Footer</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Header & Footer</li>
                </ol>
                <div class="row">
                <div class="col-lg-12 float-left">
                    @if(Session()->has('success'))
                    <div class="alert alert-success">{{Session()->get('success')}}</div>
                    @endif

                        <form action="{{url('headerupddb')}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="row mb-3">
                            <input type="text" name="id" hidden value="{{$data->id}}" class="form-control" placeholder="Blog Title">

                              <div class="col">
                                <label for="">Header Script</label>
                                <textarea name="header" class="form-control"  cols="80" rows="10">{{$data->header}}</textarea>
                              </div>
                            </div>


                              <div class="row mb-3">
                                <div class="col">
                                    <label for="">Footer Script</label>
                                  <textarea name="foter" class="form-control"  cols="80" rows="10">{{$data->foter}}</textarea>
                                </div>
                              </div>

                              <div class="row mb-3">
                                <div class="col">
                                  <input type="submit" class="form-control" value="Update">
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
