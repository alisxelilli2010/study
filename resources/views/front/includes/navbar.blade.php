@php use Illuminate\Support\Facades\Route; @endphp
    <!-- Navbar Start -->
<nav class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top p-0">
    <a href="{{ route('front.home') }}" class="navbar-brand d-flex align-items-center px-4 px-lg-5">
        <h2 class="m-0 text-primary"><i class="fa fa-book me-3"></i>{{ config('app.name') }}</h2>
    </a>
    <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarCollapse">
        <div class="navbar-nav ms-auto p-4 p-lg-0">
            <a href="{{ route('front.home') }}"
               class="nav-item nav-link {{ Route::currentRouteName() == 'front.home' ? 'active' : '' }}">ƏSAS SƏHİFƏ</a>
            <a href="{{ route('front.about') }}" class="nav-item nav-link {{ Route::currentRouteName() == 'front.about' ? 'active' : '' }}">HAQQIMIZDA</a>
            <a href="{{ route('front.courses') }}" class="nav-item nav-link {{ Route::currentRouteName() == 'front.courses' ? 'active' : '' }}">KURSLAR</a>
            <a href="{{ route('front.contact') }}" class="nav-item nav-link {{ Route::currentRouteName() == 'front.contact' ? 'active' : '' }}">ƏLAQƏ</a>
        </div>
        <a href="" class="btn btn-primary py-4 px-lg-5 d-none d-lg-block">Join Now<i class="fa fa-arrow-right ms-3"></i></a>
    </div>
</nav>
<!-- Navbar End -->
