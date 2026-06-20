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
                            Welcome To Centre For Piles & Fistula
                        </span>

                        <h1 class="about-title">
                            We Provide the
                            <span>Highest Level of Care</span>
                        </h1>

                        <p class="about-description">
                            <strong>Centre For Piles & Fistula</strong> is one of the leading centres in Delhi/NCR, offering a perfect blend of Ayurveda and modern science for the treatment of Ano-Rectal disorders. We specialize in providing effective treatment for Piles, Fistula, Fissure, Rectal Polyps, and Pilonidal Sinus.
                        </p>

                        <p class="about-description mt-3">
                            Our aim is to improve the quality of human health through time-tested Ayurvedic therapies and Kshar Sutra treatment. Supported by experienced professionals, we carefully study every patient's condition and provide safe, natural, and cost-effective solutions for long-lasting relief and overall wellness.
                        </p>

                    </div>

                    {{-- RIGHT IMAGE --}}
                    <div class="col-lg-6">

                        <div class="about-image-wrapper">

                            <img src="{{ base_public_url('assets/img/about-us.png') }}"
                                alt="Centre For Piles & Fistula"
                                class="about-main-image">
                        </div>

                    </div>

                </div>

            </div>
        </section>


   



@endsection
