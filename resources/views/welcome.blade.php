@extends('layouts.app')

@section('content')
<div class="hero-section reveal">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 hero-content">
                <h1 class="hero-title">Your Health is our <span>Top Priority</span></h1>
                <p class="fs-5 mb-4 text-muted">Experience world-class healthcare with {{ config('app.name') }}. Our team of expert doctors and state-of-the-art technology ensure you get the best medical care possible.</p>
                <div class="d-flex gap-3">
                    <a href="{{ route('register') }}" class="btn btn-premium">Get Started Now</a>
                    <a href="#services" class="btn btn-premium-outline">Explore Services</a>
                </div>
                <div class="mt-5 d-flex align-items-center gap-4">
                    <div class="d-flex flex-column">
                        <span class="h4 mb-0 fw-bold">50+</span>
                        <span class="text-muted small text-uppercase">Specialists</span>
                    </div>
                    <div class="vr"></div>
                    <div class="d-flex flex-column">
                        <span class="h4 mb-0 fw-bold">10k+</span>
                        <span class="text-muted small text-uppercase">Patients</span>
                    </div>
                    <div class="vr"></div>
                    <div class="d-flex flex-column">
                        <span class="h4 mb-0 fw-bold">15+</span>
                        <span class="text-muted small text-uppercase">Awards</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mt-5 mt-lg-0">
                <div class="position-relative">
                    <img src="https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&q=80&w=1000" alt="Healthcare Professional" class="img-fluid rounded-4 shadow-lg">
                    <div class="position-absolute bottom-0 start-0 m-4 glass-card p-3 d-flex align-items-center gap-3" style="max-width: 250px;">
                        <div class="bg-primary text-white rounded-circle p-2">
                             <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <p class="mb-0 fw-bold">24/7 Support</p>
                            <small class="text-muted">Always here for you</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="services" class="py-5 bg-white">
    <div class="container py-5">
        <div class="text-center mb-5 reveal">
            <span class="text-primary fw-bold text-uppercase">Our Services</span>
            <h2 class="display-4 fw-bold">Comprehensive Care</h2>
            <p class="text-muted col-md-6 mx-auto">We provide a wide range of medical services tailored to meet your unique health needs.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4 reveal" style="animation-delay: 0.1s">
                <div class="glass-card h-100 text-center">
                    <div class="bg-primary-soft text-primary rounded-circle p-4 mb-4 d-inline-block" style="background: rgba(37, 99, 235, 0.1)">
                        <i class="fas fa-stethoscope fa-2x"></i>
                    </div>
                    <h3>General Checkup</h3>
                    <p class="text-muted">Regular health evaluations to keep your body in peak condition and detect issues early.</p>
                </div>
            </div>
            <div class="col-md-4 reveal" style="animation-delay: 0.2s">
                <div class="glass-card h-100 text-center border-primary border-2">
                    <div class="bg-primary text-white rounded-circle p-4 mb-4 d-inline-block shadow">
                        <i class="fas fa-heartbeat fa-2x"></i>
                    </div>
                    <h3>Cardiology</h3>
                    <p class="text-muted">Expert heart care using the latest diagnostic tools and treatment methods for all ages.</p>
                </div>
            </div>
            <div class="col-md-4 reveal" style="animation-delay: 0.3s">
                <div class="glass-card h-100 text-center">
                    <div class="bg-primary-soft text-primary rounded-circle p-4 mb-4 d-inline-block" style="background: rgba(37, 99, 235, 0.1)">
                        <i class="fas fa-brain fa-2x"></i>
                    </div>
                    <h3>Neurology</h3>
                    <p class="text-muted">Advanced neurological treatments for brain, spine, and nerve disorders by top neurologists.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="py-5 bg-light reveal">
    <div class="container py-5 text-center">
        <div class="glass-card p-5 bg-primary text-white shadow-lg overflow-hidden position-relative" style="background: linear-gradient(45deg, #2563eb, #1e40af)">
            <div class="position-relative z-index-1">
                <h2 class="display-5 fw-bold mb-4">Ready to Prioritize Your Health?</h2>
                <p class="fs-5 mb-5 opacity-75">Join thousands of patients who trust Lumina for their medical needs. Book your first appointment today.</p>
                <div class="d-flex gap-3 justify-content-center">
                    <a href="{{ route('register') }}" class="btn btn-light btn-lg px-5 py-3 fw-bold text-primary rounded-pill">Create Account</a>
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg px-5 py-3 fw-bold rounded-pill">Patient Login</a>
                </div>
            </div>
            <!-- Decorative Elements -->
            <div class="position-absolute top-0 end-0 m-n5 opacity-25" style="width: 300px; height: 300px; border: 40px solid white; border-radius: 50%;"></div>
        </div>
    </div>
</div>
@endsection
