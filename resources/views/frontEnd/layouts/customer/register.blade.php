@extends('frontEnd.layouts.master')
@section('title','Customer Register')
@section('content')
<section class="auth-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-sm-5">
                <div class="form-content p-4 shadow rounded bg-white">
                    <p class="auth-title h4 mb-4 text-center" style="color: #2E0049;">
                        <i class="fa-solid fa-user-plus" style="color: #2E0049;"></i> Customer Registration
                    </p>
                    <form action="{{route('customer.store')}}" method="POST" data-parsley-validate="">
                        @csrf
                        
                        <div class="form-group mb-3">
                            <label for="name">
                                <i class="fa-solid fa-user" style="color: #2E0049;"></i> Full Name
                            </label>
                            <input type="text" id="name" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" placeholder="Enter your name" required>
                            @error('name')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="phone">
                                <i class="fa-solid fa-phone" style="color: #2E0049;"></i> Mobile Number
                            </label>
                            <input type="number" id="phone" class="form-control @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone') }}" placeholder="Enter mobile number" required>
                            @error('phone')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="form-group mb-4">
                            <label for="password">
                                <i class="fa-solid fa-lock" style="color: #2E0049;"></i> Password
                            </label>
                            <input type="password" id="password" class="form-control @error('password') is-invalid @enderror" name="password" placeholder="Enter password" required>
                            @error('password')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <button class="btn btn-primary w-100" style="background-color: #2E0049; border-color: #2E0049;">
                            <i class="fa-solid fa-user-plus"></i> Register
                        </button>

                        <div class="register-now no-account mt-3 text-center">
                            <p style="color: #2E0049;">
                                <i class="fa-solid fa-circle-question" style="color: #2E0049;"></i> Already registered?
                            </p>
                            <a href="{{route('customer.login')}}" class="text-decoration-none">
                                <i class="fa-solid fa-right-to-bracket" style="color: #2E0049;"></i> Login here
                            </a>
                        </div>
                    </form>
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