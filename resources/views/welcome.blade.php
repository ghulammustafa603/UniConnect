@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <!-- Hero Section -->
    <div class="hero-bg py-5 my-0 position-relative" style="background: linear-gradient(135deg, #0d6efd 0%, #0dcaf0 100%); min-height: 600px; display: flex; align-items: center; justify-content: center; overflow: hidden;">
        <div class="position-absolute w-100 h-100" style="background: url('https://www.transparenttextures.com/patterns/cubes.png'); opacity: 0.1;"></div>
        
        <div class="row align-items-center justify-content-center text-center px-4">
            <div class="col-lg-8 text-white z-2">
                <h1 class="display-3 fw-bold mb-4 animate__animated animate__fadeInDown">Empowering Global Education</h1>
                <p class="lead fs-4 mb-5 animate__animated animate__fadeIn">UniConnect is your centralized gateway for discovering world-class universities, securing scholarships, and receiving expert mentorship from a global alumni network.</p>
                <div class="d-grid gap-3 d-sm-flex justify-content-sm-center">
                    @guest
                        <a href="{{ route('register') }}" class="btn btn-light btn-lg px-5 py-3 fw-bold rounded-pill shadow-lg text-primary hover-scale transition">Get Started Today <i class="bi bi-rocket-takeoff ms-2"></i></a>
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg px-5 py-3 fw-bold rounded-pill hover-scale transition">Login to Portal</a>
                    @else
                        <a href="{{ route('dashboard') }}" class="btn btn-light btn-lg px-5 py-3 fw-bold rounded-pill shadow-lg text-primary hover-scale transition">Access Dashboard <i class="bi bi-speedometer2 ms-2"></i></a>
                    @endguest
                </div>
            </div>
        </div>
    </div>

    <!-- Platform Statistics -->
    <div class="container py-5">
        <div class="row text-center g-4 mt-n5 position-relative z-3">
            <div class="col-md-4">
                <div class="glass-card shadow-lg p-5 border-0 rounded-4 h-100 transition hover-shadow">
                    <i class="bi bi-bank2 fs-1 text-primary mb-3"></i>
                    <h2 class="fw-bold text-dark">{{ number_format($stats['universities']) }}</h2>
                    <p class="text-secondary fw-semibold mb-0">Global Institutions Registry</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="glass-card shadow-lg p-5 border-0 rounded-4 h-100 transition hover-shadow">
                    <i class="bi bi-mortarboard fs-1 text-success mb-3"></i>
                    <h2 class="fw-bold text-dark">{{ number_format($stats['scholarships']) }}</h2>
                    <p class="text-secondary fw-semibold mb-0">Active Scholarship Opportunities</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="glass-card shadow-lg p-5 border-0 rounded-4 h-100 transition hover-shadow">
                    <i class="bi bi-people fs-1 text-info mb-3"></i>
                    <h2 class="fw-bold text-dark">{{ number_format($stats['users']) }}</h2>
                    <p class="text-secondary fw-semibold mb-0">Registered Community Users</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Feature Pillars -->
    <div class="container py-5">
        <div class="row align-items-center g-5 py-5">
            <div class="col-md-6 order-md-2 text-center text-md-start">
                <h6 class="text-primary fw-bold text-uppercase border-bottom border-primary border-3 d-inline-block pb-1 mb-3">Integrated Discovery</h6>
                <h2 class="fw-bold display-5 text-dark mb-4">University Matching Engine</h2>
                <p class="text-muted fs-5 lh-lg mb-4">Finding the right institution is the first step in your global journey. Our automated discovery registry fetches high-ranking global universities and filters them based on your exact program requirements, country targets, and budget constraints.</p>
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Massive Global University Database</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Ranked Institutional Search</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Program-Specific Filtering</li>
                </ul>
            </div>
            <div class="col-md-6 order-md-1">
                <div class="p-5 glass-card bg-light border-0 shadow rounded-4 text-center">
                    <i class="bi bi-search fs-1 text-primary mb-3"></i>
                    <div class="d-flex justify-content-center gap-2">
                        <span class="badge bg-primary px-3 py-2">Discover Institutions</span>
                        <span class="badge bg-secondary px-3 py-2">Filter Programs</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row align-items-center g-5 py-5 bg-light rounded-4 px-4 my-5 shadow-sm">
            <div class="col-md-6 text-center text-md-start">
                <h6 class="text-success fw-bold text-uppercase border-bottom border-success border-3 d-inline-block pb-1 mb-3">Funding & Eligibility</h6>
                <h2 class="fw-bold display-5 text-dark mb-4">Smart Scholarship Eligibility Checker</h2>
                <p class="text-muted fs-5 lh-lg mb-4">Leave the complicated criteria checking to us. Based on your unique student profile, our algorithm automatically calculates your "Fit Score" for thousands of global scholarships, saving you time and increasing your success rate.</p>
                <div class="bg-white p-3 rounded border border-success d-inline-flex align-items-center">
                    <div class="display-6 fw-bold text-success me-2">100%</div>
                    <span class="fw-semibold">Personalised Match Confidence</span>
                </div>
            </div>
            <div class="col-md-6 text-center">
                <i class="bi bi-shield-check display-1 text-success opacity-50"></i>
            </div>
        </div>
    </div>

    <!-- Final CTA -->
    <div class="container py-5 mb-5 text-center">
        <div class="glass-card shadow-xl p-5 border-0 rounded-5 transition">
            <h2 class="fw-bold display-6 text-dark mb-4">Ready to Launch Your Global Career?</h2>
            <p class="text-secondary mb-5">Join the thousand of students and alumni already connected on the portal.</p>
            <a href="{{ route('register') }}" class="btn btn-primary-custom btn-lg px-5 py-3 fw-bold rounded-pill shadow-lg transition hover-scale">Start Your Application Now</a>
        </div>
    </div>
</div>

<style>
    .transition { transition: all 0.3s ease-in-out; }
    .hover-scale:hover { transform: scale(1.05); }
    .hover-shadow:hover { box-shadow: 0 1rem 3rem rgba(0,0,0,.175) !important; }
</style>
@endsection
