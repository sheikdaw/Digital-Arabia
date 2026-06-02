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


                </div>
<div class="container">
    <div class="card">
        <div class="card-body">


            <table class="table table-striped">
                @foreach ($data as $asd)

                <tbody>
                    <tr>
                        <th>Name</th>
                        <td>{{$asd->name}}</td>
                    </tr>
                    <tr>
                        <th>Mobile</th>
                        <td>{{$asd->mobile}}</td>
                    </tr>
                    @if($asd->email)
                    <tr>
                        <th>Email</th>
                        <td>{{$asd->email}}</td>
                    </tr>
                    @endif
                    @if($asd->dridet->member_id)
                <tr>
                    <th>Member Id</th>
                    <td>{{$asd->dridet->member_id}}</td>
                </tr>
                @endif
                    <tr>
                        <th>Photo</th>


                        <td><a class="example-image-link" href="/img/upload/{{$asd->dridet->imgfold}}" data-lightbox="example-set"><img class="example-image" src="/img/upload/{{$asd->dridet->imgfold}}" width="250px" alt=""/></a></td>
                    </tr>
                    <tr>
                        <th>Aadhar Number</th>
                        <td>{{$asd->dridet->aadharnumber}}</td>
                    </tr>

                    <tr>
                        <th>Aadhar Proof</th>
                        <td><a class="example-image-link" href="/img/upload/{{$asd->dridet->aadharimg}}" data-lightbox="example-set"><img class="example-image" src="/img/upload/{{$asd->dridet->aadharimg}}" width="250px" alt=""/></a></td>

                    </tr>

                    <tr>
                        <th>Licence Number</th>
                        <td>{{$asd->dridet->licencenumber}}</td>
                    </tr>

                    <tr>
                        <th>Licence Proof</th>
                        <td><a class="example-image-link" href="/img/upload/{{$asd->dridet->licenceimg}}" data-lightbox="example-set"><img class="example-image" src="/img/upload/{{$asd->dridet->licenceimg}}" width="250px" alt=""/></a></td>
                    </tr>


                    <tr>
                        <th>Vehicle Name</th>
                        <td>{{$asd->dridet->vehiclename}}</td>
                    </tr>

                    <tr>
                        <th>Vehicle Number</th>
                        <td>{{$asd->dridet->vehiclenumber}}</td>
                    </tr>

                    <tr>
                        <th>RC Book</th>
                        <td><a class="example-image-link" href="/img/upload/{{$asd->dridet->rcbook}}" data-lightbox="example-set"><img class="example-image" src="/img/upload/{{$asd->dridet->rcbook}}" width="250px" alt=""/></a></td>
                    </tr>

                    <tr>
                        <th>Permit</th>
                        <td><a class="example-image-link" href="/img/upload/{{$asd->dridet->permitimg}}" data-lightbox="example-set"><img class="example-image" src="/img/upload/{{$asd->dridet->permitimg}}" width="250px" alt=""/></a></td>
                    </tr>

                    <tr>
                        <th>Insurance</th>
                        <td><a class="example-image-link" href="/img/upload/{{$asd->dridet->vinsurance}}" data-lightbox="example-set"><img class="example-image" src="/img/upload/{{$asd->dridet->vinsurance}}" width="250px" alt=""/></a></td>
                    </tr>

                    <tr>
                        <th>Pollution Certificate</th>
                        <td><a class="example-image-link" href="/img/upload/{{$asd->dridet->vpollution}}" data-lightbox="example-set"><img class="example-image" src="/img/upload/{{$asd->dridet->vpollution}}" width="250px" alt=""/></a></td>
                    </tr>

                    <tr>
                        <th>Bank Name</th>
                        <td>{{$asd->dridet->bankname}}</td>
                    </tr>

                    <tr>
                        <th>Bank Branch</th>
                        <td>{{$asd->dridet->bankbranch}}</td>
                    </tr>

                    <tr>
                        <th>Account Number</th>
                        <td>{{$asd->dridet->acountnumber}}</td>
                    </tr>

                    <tr>
                        <th>Account Name</th>
                        <td>{{$asd->dridet->acountname}}</td>
                    </tr>

                    <tr>
                        <th>IFSC Code</th>
                        <td>{{$asd->dridet->ifsccode}}</td>
                    </tr>

                    @endforeach

                </tbody>
            </table>


        </div>
    </div>
</div>
        </main>
    </div>
</div>
@endsection
