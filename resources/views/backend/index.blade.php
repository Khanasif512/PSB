@extends('backend.layouts.main')
@section('content')
    <div class="wrapper">
        <!-- .page -->
        <div class="page">
            <!-- .page-inner -->
            <div class="page-inner">
                <!-- .page-title-bar -->
                <header class="page-title-bar">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item active">
                                <a href="#"> <i class="fa fa-home mr-1"></i>Home</a>
                            </li>
                            <li class="breadcrumb-item active">
                                <a href="#">Dashboard</a>
                            </li>
                        </ol>
                    </nav>
                </header>
                <!-- .page-section -->
                <div class="page-section">
                    <!-- .section-block -->
                    <div class="section-block">
                        <div class="text-center p-2">
                            <h2 class="text-uppercase">
                                {{ $settings?->site_name ?? 'Company Name' }}</h2>
                        </div>
                        <!-- metric row -->
                        <div class="metric-row">

                            <div class="col-lg-3">
                                <a href="{{route('home.index')}}" class="metric metric-bordered align-items-center"
                                    style="background-color: #006666 ;">
                                    <p class="metric-value h3">
                                        <sub><i class="fas fa-rocket"></i></sub>
                                    </p>
                                    <h2 class="metric-label">Add Slider</h2>

                                </a>
                            </div>

                            <div class="col-lg-3">
                                <a href="{{route('about.index')}}" class="metric metric-bordered align-items-center"
                                    style=" background-color: #32a832 ">
                                    <p class="metric-value h3">
                                        <sub><i class="fas fa-building"></i></sub>
                                    </p>
                                    <h2 class="metric-label">About</h2>

                                </a>
                            </div>
                            <div class="col-lg-3">
                                <a href="{{route('settings.index')}}" class="metric metric-bordered align-items-center"
                                    style="background-color: #911e1e;">
                                    <p class="metric-value h3">
                                        <sub><i class="fas fa-briefcase"></i></sub>
                                    </p>
                                    <h2 class="metric-label">Company Profile</h2>

                                </a>
                            </div>
                            <div class="col-lg-3">
                                <a href="{{route('register')}}" class="metric metric-bordered align-items-center"
                                    style="background-color: #442fb9;">
                                    <p class="metric-value h3">
                                        <sub><i class="fas fa-user-plus"></i></sub>
                                    </p>
                                    <h2 class="metric-label">Create User</h2>

                                </a>
                            </div>

                        </div>
                    </div>

                </div>
            </div><!-- /.page-inner -->
        </div><!-- /.page -->
    </div>
@endsection
