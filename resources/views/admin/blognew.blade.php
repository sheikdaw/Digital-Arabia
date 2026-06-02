@extends('layouts.app')

@section('content')
<div id="layoutSidenav">
    @include('layouts.sidenav')
    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid">
                <h1 class="mt-4">Blog</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Blog</li>
                </ol>
                <div class="row">
                    <div class="col-lg-12 float-left">
                        
                        {{-- Show Success Message --}}
                        @if(session()->has('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session()->get('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                        
                        {{-- Show Error Message --}}
                        @if(session()->has('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                {{ session()->get('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                        
                        {{-- Show Validation Errors --}}
                        @if($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <form action="{{ url('blogadddb') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="row mb-3">
                                <div class="col">
                                    <input type="text" name="title" value="{{ old('title') }}" class="form-control" placeholder="Blog Title">
                                    @error('title')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="col">
                                    <input type="file" name="imgf" class="form-control">
                                    @error('imgf')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col">
                                    <textarea name="mesg" class="form-control" id="summernote" cols="80" rows="10">{{ old('mesg') }}</textarea>
                                    @error('mesg')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col">
                                    <input type="text" name="mettitle" value="{{ old('mettitle') }}" class="form-control" placeholder="Meta Title">
                                </div>
                                <div class="col">
                                    <textarea name="metdesc" class="form-control" cols="80" placeholder="Meta Description" rows="1">{{ old('metdesc') }}</textarea>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col">
                                    <input type="text" name="pageslug" value="{{ old('pageslug') }}" class="form-control" placeholder="Page Slug">
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col">
                                    <input type="text" name="keyword" value="{{ old('keyword') }}" class="form-control" placeholder="Keyword">
                                </div>
                                
                                <div class="col">
                                    <select name="categ" class="form-select">
                                        <option disabled selected value="">Choose Category</option>
                                        <option value="General" {{ old('categ') == 'General' ? 'selected' : '' }}>General</option>
                                        <option value="Digital Marketing" {{ old('categ') == 'Digital Marketing' ? 'selected' : '' }}>Digital Marketing</option>
                                        <option value="Social Media Marketing" {{ old('categ') == 'Social Media Marketing' ? 'selected' : '' }}>Social Media Marketing</option>
                                        <option value="Website Designing" {{ old('categ') == 'Website Designing' ? 'selected' : '' }}>Website Designing</option>
                                        <option value="Application Development" {{ old('categ') == 'Application Development' ? 'selected' : '' }}>Application Development</option>
                                        <option value="Search Engine Optimization" {{ old('categ') == 'Search Engine Optimization' ? 'selected' : '' }}>Search Engine Optimization</option>
                                        <option value="Mobile Marketing" {{ old('categ') == 'Mobile Marketing' ? 'selected' : '' }}>Mobile Marketing</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col">
                                    <input type="text" name="autor" value="{{ old('autor') }}" class="form-control" placeholder="Author">
                                </div>
                                <div class="col">
                                    <input type="text" name="pbda" value="{{ old('pbda') }}" class="form-control" placeholder="Publish Date">
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col">
                                    <input type="submit" class="btn btn-primary form-control" value="Submit">
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>
        @include('layouts.footer')
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        let alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            let bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);
</script>
@endpush