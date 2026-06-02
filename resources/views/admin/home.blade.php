@extends('layouts.app')

@section('content')
<div id="layoutSidenav">
    @include('layouts.sidenav')
    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid">
                <h1 class="mt-4">Dashboard</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>

                <div class="row">
                <div class="col-lg-12 float-left">
                    <div class="col-lg-3 float-left">
                        <div class="card p-4 text-center alert alert-primary">
                            Blog {{count($data)}}


                        </div>
                    </div>

            </div>
            </div>
            </div>
            </div>
        </main>
        @include('layouts.footer')
    </div>
</div>
@endsection
