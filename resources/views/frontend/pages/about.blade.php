@extends('layouts.app')

@section('content')
    {{-- =========================
        BREADCRUMB
    ========================== --}}
    <div class="breadcrumb-kkt">
        <div class="container">
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('home') }}">Home</a>
                    </li>

                    <li class="breadcrumb-item active">
                        About Us
                    </li>
                </ol>
            </nav>
        </div>
    </div>


    {{-- =========================
        ABOUT SECTION
    ========================== --}}
    <section class="about-hero">
        <div class="container">

            <div class="row align-items-center g-lg-5 g-4">

                {{-- LEFT CONTENT --}}
                <div class="col-lg-6">

                    <span class="about-badge">
                        Welcome To Sanni Cad Cam Private Limited
                    </span>

                    <h1 class="about-title">
                        Leading Manufacturer of
                        <span>CNC & Laser</span>
                        Solutions
                    </h1>

                    <p class="about-description">
                        <strong>Sanni Cad Cam Private Limited</strong> is reckoned among the principal manufacturers
                        of CNC Router Spare Parts, Laser Marking Machines, CNC Routers, Laser Cutting Machines,
                        CNC Engraving Machines, Eco Solvent Printers, Digital Inkjet Printers, Laser Engraving Systems,
                        Laser Cutting Systems, Laser Marking Systems, Lamination Machines, Cold Lamination Machines,
                        and Vinyl Cutters/Plotters.
                    </p>
                    <p class="about-description mt-3">
                        We are one of the most trusted companies engaged in offering a wide range of industrial
                        machinery and automation solutions for various sectors. Our products are recognized for
                        their superior quality, reliability, easy installation, low maintenance requirements,
                        and cost-effective performance.
                    </p>
                    <div class="row">

                        <div class="col-sm-6 mb-3">
                            <div class="about-feature">
                                <div class="about-icon">
                                    <i class="bi bi-cpu"></i>
                                </div>
                                <div>
                                    <h6>Advanced Technology</h6>
                                    <p>Latest CNC & Laser solutions</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 mb-3">
                            <div class="about-feature">
                                <div class="about-icon">
                                    <i class="bi bi-tools"></i>
                                </div>
                                <div>
                                    <h6>Quality Products</h6>
                                    <p>Reliable & durable machinery</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 mb-3">
                            <div class="about-feature">
                                <div class="about-icon">
                                    <i class="bi bi-people"></i>
                                </div>
                                <div>
                                    <h6>Expert Team</h6>
                                    <p>Experienced engineers & staff</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 mb-3">
                            <div class="about-feature">
                                <div class="about-icon">
                                    <i class="bi bi-truck"></i>
                                </div>
                                <div>
                                    <h6>Timely Delivery</h6>
                                    <p>Fast service across India</p>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>


                {{-- RIGHT IMAGE --}}
                <div class="col-lg-6">

                    <div class="about-image-wrapper">

                        <img src="{{ base_public_url('assets/img/about-us.png') }}" alt="About Us" class="about-main-image">

                        <div class="experience-box">
                            <h2>10+</h2>
                            <p>Years Industry Experience</p>
                        </div>

                    </div>

                </div>

            </div>

        </div>
    </section>




@endsection
