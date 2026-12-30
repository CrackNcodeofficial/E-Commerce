@extends('frontEnd.layouts.master')
@section('title','Customer Account')
@section('content')
<section class="customer-section py-5" style="background-color: #f9f9f9;">
    <div class="container">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 mb-4">
                <div class="customer-sidebar shadow rounded p-3 bg-white">
                    @include('frontEnd.layouts.customer.sidebar')
                </div>
            </div>

            <!-- Account Content -->
            <div class="col-md-9">
                <div class="customer-content shadow rounded bg-white p-4">
                    <h5 class="account-title mb-4 fw-bold text-primary" style="color: #2E0049;">👤 My Account</h5>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0">
                            @php
                                $customer = \App\Models\Customer::with('cust_area')->find(Auth::guard('customer')->user()->id);
                            @endphp
                            <tbody>
                                <tr>
                                    <th style="width: 25%;">Name</th>
                                    <td>{{$customer->name}}</td>
                                </tr>
                                <tr>
                                    <th>Phone</th>
                                    <td>{{$customer->phone}}</td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td>{{$customer->email}}</td>
                                </tr>
                                <tr>
                                    <th>Address</th>
                                    <td>{{$customer->address}}</td>
                                </tr>
                                <tr>
                                    <th>District</th>
                                    <td>{{$customer->district}}</td>
                                </tr>
                                <tr>
                                    <th>Area</th>
                                    <td>{{$customer->cust_area ? $customer->cust_area->area_name : ''}}</td>
                                </tr>
                                <tr>
                                    <th>Image</th>
                                    <td>
                                        <img src="{{asset($customer->image)}}" alt="Customer Image" class="img-thumbnail" style="max-width: 120px;">
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div> <!-- /.table-responsive -->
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