@extends('layouts.app')

@section('content')
<div id="layoutSidenav">
    @include('layouts.sidenav')
    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid">
                <h1 class="mt-4">Blog Image</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Blog Image</li>
                </ol>
                <div class="row">
                  <div class="col-lg-12 float-left">
                          @if(Session()->has('success'))
                          <div class="alert alert-success">{{Session()->get('success')}}</div>
                          @endif

                          <form action="{{url('blogimgadddb')}}" method="post" enctype="multipart/form-data">
                              @csrf
                              <div class="row mb-3">
                                <div class="col">
                                  <input type="text" name="imgname" class="form-control" placeholder="Image Name">
                                </div>
                                
                                <div class="col">
                                  <input type="file" name="imgf" class="form-control" placeholder="Email">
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


                <div class="col-lg-12 float-left">
                  @if(Session()->has('dsuccess'))
                  <div class="alert alert-success">{{Session()->get('dsuccess')}}</div>
                  @endif

                  <div class="col-lg-12 float-left">
                      <table id="example" class="table table-border ctble " style="width:100%">
                          <thead class="bg-primary text-white font-weight-bold">
                          <th>
                          Sl.No
                          </th>

                          <th >
                          Blog Image
                          </th>
                          
                          <th>Image Name</th>

                          <th class="text-right">Action</th>
                          </thead>
                          <tbody>


                          @foreach($data as $data)
                          <tr>

                              <td>{{$data->id}}</td>
                              <td class=""><img src="{{asset('public/images/blog')}}/{{$data->blogimg}}" class="img-thumbnail" onclick="copy(this.src)" style="height: 120px; cursor:pointer;" alt=""></td>
                              
                              <td class="">{{$data->imgname}}</td>

                              <td class="text-right">
                          {{-- <button class="btn btn-primary"><a href="{{url('blog-info')}}/{{$data->id}}" class="text-white text-decoration-none d-block">Copy Url</a></button> --}}

                              &nbsp; <a href="delete_blogimg/{{$data->id}}"  onclick="return confirm('Are you sure? You want to delete: {{$data->blog_title}}')"  class="text-danger"><i class="fas fa-trash"></i></a>
                              </td>

                          </tr>
                          @endforeach
                          </tbody>
                      </table>
                  </div>


              </div>
            </div>
            </div>
        </main>
        @include('layouts.footer')
    </div>
</div>
<script>
  function copy(txt) {
  var input = document.createElement('input');
  input.value = txt;
  document.body.append(input);
  input.select();
  document.execCommand('copy');
  input.remove();
  alert('Image URL Copied')
}
</script>
@endsection
