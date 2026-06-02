<div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
        <div class="sb-sidenav-menu">
            <div class="nav">


                {{-- <a class="nav-link collapsed" href="{{url('home')}}">
                    <div class="sb-nav-link-icon"><i class="fas fa-user"></i></div>
                    Dashboard
                </a> --}}

                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseLayouts" aria-expanded="false" aria-controls="collapseLayouts">
                    <div class="sb-nav-link-icon"><i class="fas fa-pen"></i></div>
                    Blogs
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>

                <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link" href="{!! url('bloglist')!!}"><i class="fas fa-list"></i>&nbsp; Blog List</a>
                        <a class="nav-link" href="{!! url('blogadd')!!}"><i class="fas fa-plus-circle"></i>&nbsp; New Blog</a>


                    </nav>
                </div>
                
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseLayoutsa" aria-expanded="false" aria-controls="collapseLayouts">
                    <div class="sb-nav-link-icon"><i class="fas fa-image"></i></div>
                    Blog Images
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>

                <div class="collapse" id="collapseLayoutsa" aria-labelledby="headingOne" data-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link" href="{!! url('blogimgadd')!!}"><i class="fas fa-image"></i>&nbsp; Blog Image</a>
                    </nav>
                </div>
                
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#pags" aria-expanded="false" aria-controls="collapseLayouts">
                    <div class="sb-nav-link-icon"><i class="fas fa-book"></i></div>
                    Pages
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>

                <div class="collapse" id="pags" aria-labelledby="headingOne" data-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link" href="{!! url('metlist')!!}"><i class="fas fa-file"></i>&nbsp; Pages</a>
                        <a class="nav-link" href="{!! url('newmetlist')!!}"><i class="fas fa-file"></i>&nbsp; New Pages</a>



                    </nav>
                </div>

                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#hdfo" aria-expanded="false" aria-controls="collapseLayouts">
                    <div class="sb-nav-link-icon"><i class="fas fa-pen"></i></div>
                    Header & Footer
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>

                <div class="collapse" id="hdfo" aria-labelledby="headingOne" data-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link" href="{!! url('headerandfooter')!!}"><i class="fas fa-list"></i>&nbsp; Header & Footer</a>
                    </nav>
                </div>
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#passw" aria-expanded="false" aria-controls="collapseLayouts">
                    <div class="sb-nav-link-icon"><i class="fas fa-lock"></i></div>
                    Password
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>

                <div class="collapse" id="passw" aria-labelledby="headingOne" data-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link" href="{!! url('passwordchange')!!}"><i class="fas fa-lock"></i>&nbsp; New Password</a>


                    </nav>
                </div>


            </div>
        </div>
        <div class="sb-sidenav-footer">
            <div class="small">Logged in as: {{Auth::user()->name}}</div>

        </div>
    </nav>
</div>
