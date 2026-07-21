@extends('layouts.app')

@section('title', $service->service_name)

@section('content')
    <div class="container py-5">

        <div class="main-service-card shadow-sm rounded-4 overflow-hidden mb-5">
            <div class="row g-0 align-items-center">
                @if($service->image)
                    <div class="col-md-5">
                        <div class="main-service-img-wrapper">
                            <img src="{{ asset('storage/' . $service->image) }}" class="img-fluid main-service-img"
                                alt="{{ $service->service_name }}">
                        </div>
                    </div>
                @endif

                <div class="col-md-7 p-4">
                    <h1 class="fw-bold mb-3 main-service-title">
                        <span class="title-arrow">➤</span> {{ $service->service_name }}
                    </h1>
                    <ul class="list-unstyled text-muted">
                        @foreach(explode("\n", $service->description) as $point)
                            @if(trim($point) != '')
                                <li class="mb-2 gradient-text">• {{ $point }}</li>
                            @endif
                        @endforeach
                    </ul>
                    <a href="{{ url('/services') }}" class="btn btn-outline-primary mt-3">← Back to Services</a>
                </div>
            </div>
        </div>
        <!-- Sub Services Section -->
        @if($service->subServices->count())
            <div class="subservices-section py-5">
                <div class="text-center mb-5">
                    <h5 class="text-primary text-uppercase fw-bold">Our Sub Services</h5>
                    <h2 class="fw-bold">Discover Our Specialized Solutions</h2>
                </div>

                <div class="row g-4">
                    @foreach($service->subServices as $sub)
                        <div class="col-md-6 col-lg-4">
                            <div class="subservice-card rounded-4 shadow-sm h-100 overflow-hidden" style="background-color:#f4f4f4">

                                <!-- Image -->
                                @if($sub->image)
                                    <img src="{{ asset('storage/' . $sub->image) }}" class="subservice-img w-100"
                                        alt="{{ $sub->name }}">
                                @else
                                    <img src="{{ asset('default-service.png') }}" class="subservice-img w-100" alt="{{ $sub->name }}">
                                @endif

                                <!-- Card Content -->
                                <div class="subservice-content text-center p-4">
                                    <h4 class="subservice-title fw-bold">{{ $sub->name }}</h4>
                                    <p class="subservice-desc text-muted">{{ Str::limit($sub->description, 120) }}</p>
                                    <a href="{{ Route('SubServicesFront.show',$sub->id) }}" class="btn subservice-readmore px-4 py-2 rounded-pill text-white fw-semibold">Read
                                        More</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <style>
                .title-arrow {
                    font-size: 1.5rem;
                    color: #6a11cb;
                    animation: arrow-move 1.2s infinite;
                }

                @keyframes arrow-move {

                    0%,
                    100% {
                        transform: translateX(0);
                    }

                    50% {
                        transform: translateX(5px);
                    }
                }

                .main-service-title {
                    background: linear-gradient(90deg, #6a11cb, #2575fc);
                    -webkit-background-clip: text;
                    -webkit-text-fill-color: transparent;
                }



                /* Main Service Card */
                .main-service-card {
                    background: #f4f4f4;
                    transition: transform 0.4s, box-shadow 0.4s;
                }

                .main-service-card:hover {
                    transform: translateY(-10px);
                    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
                }

                .main-service-img-wrapper {
                    overflow: hidden;
                    border-radius: 20px 0 0 20px;
                }

                .main-service-img {
                    width: 100%;
                    height: 100%;
                    object-fit: cover;
                    transition: transform 0.5s;
                }

                .main-service-img:hover {
                    transform: scale(1.07) rotate(0.5deg);
                }

                /* Subservice Card Base */
                .subservice-card {
                    background: #fff;
                    min-height: 440px;
                    cursor: pointer;
                    position: relative;
                    transition: transform 0.5s ease, box-shadow 0.5s ease;
                }

                /* Hover Lift + Shadow */
                .subservice-card:hover {
                    transform: translateY(-15px) scale(1.03);
                    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
                }

                /* Image Zoom */
                .subservice-img {
                    height: 240px;
                    object-fit: cover;
                    transition: transform 0.5s ease;
                }

                .subservice-card:hover .subservice-img {
                    transform: scale(1.12);
                }

                /* Content Slide Up */
                .subservice-content {
                    transition: transform 0.4s ease, opacity 0.4s ease;
                }

                .subservice-card:hover .subservice-content {
                    transform: translateY(-10px);
                }

                /* Titles & Description */
                .subservice-title,
                .subservice-desc {
                    transition: transform 0.3s ease, color 0.3s ease;
                }

                .subservice-card:hover .subservice-title {
                    color: #6a11cb;
                }

                .subservice-card:hover .subservice-desc {
                    color: #333;
                }

                /* Read More Button */
                .subservice-readmore {
                    margin-top: 10px;
                    display: inline-block;
                    background: linear-gradient(45deg, #6a11cb, #2575fc);
                    color: #fff;
                    border: none;
                    transition: transform 0.3s ease, box-shadow 0.3s ease;
                }

                .subservice-readmore:hover {
                    transform: scale(1.07);
                    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
                }
            </style>
        @endif

@endsection