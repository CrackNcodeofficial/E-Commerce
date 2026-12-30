@extends('frontEnd.layouts.master')
@section('title','Order Track')
@section('content')
<section class="auth-section" style="background: linear-gradient(to right, #fdfbfb, #ebedee); min-height: 20vh; display: flex; align-items: center;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-sm-5">
                <div class="form-content p-4 shadow rounded" style="background: #fff;">
                    <p class="auth-title text-center mb-4" style="font-size: 24px; font-weight: bold;">Order Track</p>
                    
                    <form action="{{route('customer.order_track_result')}}" data-parsley-validate="">
                        @csrf
                        
                        <!-- Phone Field with Icon -->
                        <div class="form-group mb-3">
                            <label for="phone" class="form-label">Phone Number</label>
                            <div class="input-group">
                                <span class="input-group-text" style="background-color: #2E0049; color: #fff;">
                                    <i class="fas fa-phone"></i>
                                </span>
                                <input type="number" id="phone" class="form-control @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone') }}" placeholder="Enter Phone Number" required>
                            </div>
                            @error('phone')
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <!-- Invoice Field with Icon -->
                        <div class="form-group mb-3">
                            <label for="invoice_id" class="form-label">Invoice ID</label>
                            <div class="input-group">
                                <span class="input-group-text" style="background-color: #2E0049; color: #fff;">
                                    <i class="fas fa-file-invoice"></i>
                                </span>
                                <input type="number" id="invoice_id" class="form-control @error('invoice_id') is-invalid @enderror" name="invoice_id" value="{{ old('invoice_id') }}" placeholder="Enter Your Invoice ID">
                            </div>
                            @error('invoice_id')
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <div class="form-group mb-3 text-center">
                            <button class="submit-btn btn btn-primary w-100" style="background-color: #2E0049; border: none;">Submit</button>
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