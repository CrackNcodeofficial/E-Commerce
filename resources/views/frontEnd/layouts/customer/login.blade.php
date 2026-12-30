@extends('frontEnd.layouts.master')
@section('title','Customer Login')
@section('content')
<section class="auth-section">
    <div class="container"> 
        <div class="row justify-content-center">
            <div class="col-sm-10 col-md-6 col-lg-5">
                <div class="form-content p-4 rounded-4 shadow-lg" style="background: #ffffff; border: 1px solid #dee2e6;">
                    <div class="text-center mb-4">
                        <div class="bg-primary bg-gradient rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background-color: #2E0049 !important;">
                            <i class="fa-solid fa-user-lock text-white fa-lg"></i>
                        </div>
                        <h4 class="auth-title mt-3 mb-0 fw-semibold text-dark">Customer Login</h4>
                    </div>

                    <form action="{{route('customer.signin')}}" method="POST" data-parsley-validate="">
                        @csrf
                        <div class="form-group mb-3">
                            <label for="phone" class="form-label">Mobile Number</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fa-solid fa-phone" style="color: #2E0049;"></i></span>
                                <input type="number" id="phone" class="form-control @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone') }}" required>
                            </div>
                            @error('phone')
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fa-solid fa-lock" style="color: #2E0049;"></i></span>
                                <input type="password" id="password" class="form-control @error('password') is-invalid @enderror" name="password" required>
                            </div>
                            @error('password')
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="text-end mb-3">
                            <a href="{{route('customer.forgot.password')}}" class="text-decoration-none" style="color: #2E0049;">
                                <i class="fa-solid fa-unlock" style="color: #2E0049;"></i> Forgot Password?
                            </a>
                        </div>

                        <div class="form-group mb-3">
                            <button class="btn w-100 shadow-sm" style="background-color: #2E0049; color: white;">
                                <i class="fa-solid fa-right-to-bracket me-1"></i> Login
                            </button>
                        </div>
                    </form>

                    <div class="register-now text-center mt-3">
                        <p class="mb-2 text-muted">Don't have an account?</p>
                        <a href="{{route('customer.register')}}" class="btn btn-outline-primary px-4" style="border-color: #2E0049; color: #2E0049;">
                            <i class="fa-solid fa-user-plus me-1"></i> Register Now
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
@push('script')
<script src="{{asset('frontEnd/')}}/js/parsley.min.js"></script>
<script src="{{asset('frontEnd/')}}/js/form-validation.init.js"></script>
@endpush