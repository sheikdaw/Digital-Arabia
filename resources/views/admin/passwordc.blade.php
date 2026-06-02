@extends('layouts.app')

@section('content')
<div id="layoutSidenav">
    @include('layouts.sidenav')
    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid">
                <h1 class="mt-4">Password</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Password Change</li>
                </ol>
                <div class="row">
                <div class="col-lg-6 float-left">
                    @if(Session()->has('success'))
                    <div class="alert alert-success">{{Session()->get('success')}}</div>
                    @endif

                        <form action="{{url('passchang')}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="row mb-3">
                              <div class="col">
                                <input type="password" name="passw" class="form-control" placeholder="New Password">
                              </div>
                            </div>
                            <div class="row mb-3">
                              <div class="col">
                                <input type="password" name="confirpass" class="form-control" placeholder="Confirm Password">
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
