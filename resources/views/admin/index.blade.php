@extends('admin.layout.layout')
@section('content')
    <section class="content home">
        <div class="block-header">
            <div class="row">
                <div class="col-lg-5 col-md-5 col-sm-12">
                    <h2>
                        Dashboard
                        <small class="text-white">Welcome to Zenith</small>
                    </h2>
                </div>
                <div class="col-lg-7 col-md-7 col-sm-12 text-right">
                    
                    <button class="btn btn-white btn-icon btn-round float-right m-l-10" type="button">
                        <i class="zmdi zmdi-plus"></i>
                    </button>
                    <ul class="breadcrumb float-md-right">
                        <li class="breadcrumb-item">
                            <a href="index.html"><i class="zmdi zmdi-home"></i> Zenith</a>
                        </li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="container-fluid">
            <div class="row clearfix">
                <div class="col-lg-12 col-md-12">
                    <div class="row clearfix">
                        <div class="col-lg-4 col-md-6">
                            <div class="card top_counter">
                                <div class="body">
                                    <div class="icon xl-slategray">
                                        <i class="zmdi zmdi-account-o"></i>
                                    </div>
                                    <div class="content">
                                        <div class="text">Student</div>
                                        <h5>1</h5>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6">
                            <div class="card top_counter">
                                <div class="body">
                                    <div class="icon xl-slategray">
                                        <i class="zmdi zmdi-account-circle"></i>
                                    </div>
                                    <div class="content">
                                        <div class="text">Teacher</div>
                                        <h5>2</h5>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6">
                            <div class="card top_counter">
                                <div class="body">
                                    <div class="icon xl-slategray">
                                        <i class="zmdi zmdi-account-circle"></i>
                                    </div>
                                    <div class="content">
                                        <div class="text">Staff</div>
                                        <h5>3</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection