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
                            @if(Session()->has('success'))
                            <div class="alert alert-success">{{Session()->get('success')}}</div>
                            @endif

                            <div class="col-lg-12 float-left">
                                <table id="example" class="table table-border ctble " style="width:100%">
                                    <thead class="bg-primary text-white font-weight-bold">
                                    <th>
                                    Sl.No
                                    </th>

                                    <th >
                                    Blog Title
                                    </th>
                                    <th>Author</th>
                                    <th></th>

                                    <th class="text-right">Action</th>
                                    </thead>
                                    <tbody>


                                    @foreach($data as $data)
                                    <tr>

                                        <td>{{$data->id}}</td>
                                        <td class="">{{$data->blog_title}}</td>
                                        <td class="">{{$data->blog_author}}</td>
                                        <td class=""></td>

                                        <td class="text-right">
                                    <button class="btn btn-primary"><a href="{{url('blog-info')}}/{{$data->id}}" class="text-white text-decoration-none d-block">View</a></button>

                                        &nbsp; <a href="delete_blog/{{$data->id}}"  onclick="return confirm('Are you sure? You want to delete: {{$data->blog_title}}')"  class="text-danger"><i class="fas fa-trash"></i></a>
                                        </td>

                                    </tr>
                                    @endforeach
                                    </tbody>
                                </table>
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
