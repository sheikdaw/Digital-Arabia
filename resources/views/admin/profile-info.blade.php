@extends('layouts.app')

@section('content')
<div id="layoutSidenav">
    @include('layouts.sidenav')
    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid">
                <h1 class="mt-4">Profile</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Dashboard</li>
                    <li class="breadcrumb-item active">Profile</li>
                </ol>
                <div class="row">
                    
<div class="col-lg-12">

<div class="row1">
@foreach($data as $datas)

<div class="col-lg-10 col-sm-12">
<div class="profi">
<div class="profifo">
<div class="cont">
<div class="conta">Name </div> <div class="conts">{{$datas->name}}</div>
<div class="conta">Email </div> <div class="conts text-lowercase">{{$datas->email}}</div>
<div class="conta">Mobile </div> <div class="conts ">{{$datas->mobile}}</div>

</div></div>

</div></div>
@endforeach
</div>
<!-- row 1  -->

<div class="profi">
<div class="profifo">
<div class="cont">
@if(Auth::user()->role=='employee')
@if((Auth::user()->c_profile=='0') | (Auth::user()->ejob_profile=='0'))

<h6 class="text-danger text-center">Complete Your Profile!</h6>

@if(session()->has('successentry'))
<div class="alert-success p-1 text-center">{{session()->get('successentry')}}</div>
    @endif
@include('form.employee')
<!-- fetch data or employee -->
@else
<div class="w-100 mt-4 mb-2 text-white p-2 bg-primary"><h4 class="float-left mr-4">Address Info</h4> <a href="" class="text-white text-decoration-none float-left"> <i class="fas fa-pen"></i></a></div>
@foreach($datae as $dataes)
<div class="conta">Age </div> <div class="conts">{{$dataes->age}}</div>
<div class="conta">gender </div> <div class="conts text-lowercase">{{$dataes->gender}}</div>
<div class="conta">address Line 1</div> <div class="conts ">{{$dataes->address1}}</div>
<div class="conta">address Line 2</div> <div class="conts ">{{$dataes->address2}}</div>
<div class="conta">City</div> <div class="conts ">{{$dataes->city}}</div>
<div class="conta">State</div> <div class="conts ">{{$dataes->state}}</div>
<div class="conta">Pincode</div> <div class="conts ">{{$dataes->pincode}}</div>
<div class="conta">Country</div> <div class="conts ">{{$dataes->country}}</div>
@endforeach


<div class="w-100 mt-4 mb-2 text-white p-2 bg-primary"><h4 class="float-left mr-4">Education Info</h4> <a href="" class="text-white text-decoration-none float-left"> <i class="fas fa-pen"></i></a></div>
@foreach($dataj as $dataj)
<div class="conta">Level of Education</div> <div class="conts">{{$dataj->loe}}</div>
<div class="conta">Field of Study</div> <div class="conts">{{$dataj->f_study}}</div>
<div class="conta">Collage / University</div> <div class="conts">{{$dataj->f_collage}}</div>
<div class="conta">Skills</div> <div class="conts">{{$dataj->skills}}</div>


<div class="w-100 mt-4 mb-2 text-white p-2 bg-primary"><h4 class="float-left mr-4">Work Experience</h4> <a href="" class="text-white text-decoration-none float-left"> <i class="fas fa-pen"></i></a></div>

<div class="conta">Experience</div> <div class="conts">{{$dataj->experience}}</div>
<div class="conta">Industry</div> <div class="conts">{{$dataj->e_industry}}</div>
<div class="conta">Job Role</div> <div class="conts">{{$dataj->job_title}}</div>
<div class="conta">Company Name</div> <div class="conts">{{$dataj->cmpany_name}}</div>
<div class="conta">City</div> <div class="conts">{{$dataj->city}}</div>

<div class="conta">Currently Working</div> <div class="conts">@if($dataj->still_working==0)No @else Yes @endif</div>
<div class="conta">Working From</div> <div class="conts">{{$dataj->from_working->format('d-m-Y')}}</div>
<div class="conta">Working To</div> <div class="conts">{{$dataj->t_working->format('d-m-Y')}}</div>
<div class="conta">Current Salary</div> <div class="conts">{{$dataj->current_salary}}/-</div>
<div class="conta">Expected Salary</div> <div class="conts">{{$dataj->expected_salary}}/-</div>
<div class="conta">	preferred Location</div> <div class="conts">{{$dataj->p_location}}</div>
<div class="conta">	preferred Industry</div> <div class="conts">{{$dataj->p_industry}}</div>

<div class="conta">Resume</div> <div class="conts"><a href="{{$dataj->imgfold}}" target="blank">	View Resume</a></div>





@endforeach
@endif
<!-- employee close -->




@endif


<!-- end employee -->
<div class="col-lg-12">





@if(Auth::user()->role=='employer')
@if(Auth::user()->c_profile=='0')
<h6 class="text-danger text-center">Complete Your Profile!</h6>

@include('form.employer')



@else
@foreach($cdata as $cdatas)
@if(session()->has('succ'))
<div class="alert-success p-1 text-center">{{session()->get('succ')}}</div>
    @endif

    @if(session()->has('usucc'))
<div class="alert-success p-1 text-center">{{session()->get('usucc')}}</div>
    @endif

    <form action="{{url('ucprofile')}}" method="post">
        @csrf
<div class="col-lg-6 float-left">

<div class="form-group" hidden>
    <input type="text" class="form-control" name="id" value="{{$cdatas->id}}" placeholder="Company Name" id="">
</div>

<div class="form-group">
    <input type="text" class="form-control" name="comname" value="{{$cdatas->company_name}}" placeholder="Company Name" id="">
</div>

<div class="form-group">
    <input type="text" class="form-control" name="indus" value="{{$cdatas->c_industry}}"  placeholder="Industry" id="">
</div>

<div class="form-group">
<textarea name="abut" id="" class="form-control" placeholder="About Company" cols="30" rows="10"> value="{{$cdatas->c_about}}"</textarea>
</div>




</div>

<!-- first half -->

<div class="col-lg-6 float-left">
<div class="form-group">
<input type="text" class="form-control" name="adds" value="{{$cdatas->c_address}}" placeholder="Address Line 1" id="">
</div>

<div class="form-group">
<input type="text" class="form-control" name="adds2" value="{{$cdatas->c_address2}}" placeholder="Address Line 2" id="">
</div>

<div class="form-group">
<input type="text" class="form-control" name="city" value="{{$cdatas->c_city}}" placeholder="City" id="">
</div>

<div class="form-group">
<input type="text" class="form-control" name="state" value="{{$cdatas->c_state}}" placeholder="State" id="">
</div>

<div class="form-group">
<input type="text" class="form-control" name="pincode" value="{{$cdatas->c_pincode}}" placeholder="Pincode" id="">
</div>

<div class="form-group">
<input type="text" class="form-control" name="country" value="{{$cdatas->c_country}}" placeholder="Country" id="">
</div>
    

</div>
<!-- second half -->
<input type="submit" value="Update" class="form-control btn btn-warning">
</form>


<div class="col-lg-12 mt-3 bg bgsecondary">
    <h6>Logo</h6>
    @if(session()->has('usucci'))
<div class="alert-success p-1 text-center">{{session()->get('usucci')}}</div>
    @endif

    <div>

        <img src="{{$cdatas->imgfold}}" alt="" srcset="">
    </div>

    @endforeach
<form action="{{url('ucprofileimg')}}" method="post" enctype="multipart/form-data">
@csrf
<div class="form-group">
<div class="form-group" hidden>
    <input type="text" class="form-control" name="id" value="{{$cdatas->id}}" placeholder="Company Name" id="">
</div>
<input type="file" class="form-control" name="uphoto" required placeholder="Logo" id="">
</div>
<input type="submit" value="Update Image" class="form-control btn btn-outline-success">
</form>
</div>
@endif
    @endif

</div>

</div></div></div>
</div>
                    

                </div>


            </div>
        </main>



        

        @include('layouts.footer')
    </div>
</div>

<script>
    $('.addAttr').click(function() {
    var id = $(this).data('id');      
    var name = $(this).data('name');  
      

    $('#id').val(id);  
    $('#district').val(name);  
   
    } );
 </script>
@endsection

