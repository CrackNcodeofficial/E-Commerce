@extends('backEnd.layouts.master')
@section('title','General Setting 1')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">


<style>
    /* Custom Blue Shadow */
    .shadow-blue {
        box-shadow: 0 4px 10px rgba(2, 2, 155, 0.4); 
    }
</style>

<div class="container-fluid">

    <!-- start page title -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
                <h4 class="page-title mb-0">⚙️ General Setting</h4>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <div class="row g-4">
        <!-- Card 1 -->
        <div class="col-md-6 col-lg-3">

            <div class="card shadow-blue border-0 p-3" style="width: 16.5rem;">
              <div class="d-flex align-items-start">
                <!-- Icon -->
                <div class="me-3">
                  <i class="bi bi-google fs-1 text-primary"></i>
                </div>
            
                <!-- Title & Subtitle -->
                <div>
                  <h6 class="mb-1 fw-bold">Tag Manager</h6>
                  <p class="text-muted mb-0" style="font-size: 0.9rem;">
                    Add & update your GTM id 
                  </p>
                </div>
              </div>
            
              <!-- Bottom Link -->
              <div class="mt-3">
                <a href="{{route('tagmanagers.index')}}" class="text-decoration-none fw-semibold">
                  Update →
                </a>
              </div>
            </div>
        </div>
        
        
        
                <!-- Card 2 -->
        <div class="col-md-6 col-lg-3">

            <div class="card shadow-blue border-0 p-3" style="width: 16.5rem;">
              <div class="d-flex align-items-start">
                <!-- Icon -->
                <div class="me-3">
                  <i class="bi bi-facebook fs-1 text-primary"></i>
                </div>
            
                <!-- Title & Subtitle -->
                <div>
                  <h6 class="mb-1 fw-bold">Pixel Manage</h6>
                  <p class="text-muted mb-0" style="font-size: 0.9rem;">
                    Add & update your Pixel id 
                  </p>
                </div>
              </div>
            
              <!-- Bottom Link -->
              <div class="mt-3">
                <a href="{{route('pixels.index')}}" class="text-decoration-none fw-semibold">
                  Update →
                </a>
              </div>
            </div>
        </div>



        <!-- Card 3 -->
        <div class="col-md-6 col-lg-3">

            <div class="card shadow-blue border-0 p-3" style="width: 16.5rem;">
              <div class="d-flex align-items-start">
                <!-- Icon -->
                <div class="me-3">
                  <i class="bi bi-currency-dollar fs-1 text-success"></i>
                </div>
            
                <!-- Title & Subtitle -->
                <div>
                  <h6 class="mb-1 fw-bold">Payment Gateway</h6>
                  <p class="text-muted mb-0" style="font-size: 0.9rem;">
                    Configure your payment gateway
                  </p>
                </div>
              </div>
            
              <!-- Bottom Link -->
              <div class="mt-3">
                <a href="{{route('paymentgeteway.manage')}}" class="text-decoration-none fw-semibold">
                  Manage →
                </a>
              </div>
            </div>
        </div>
        


        <!-- Card 4 -->
        <div class="col-md-6 col-lg-3">

            <div class="card shadow-blue border-0 p-3" style="width: 16.5rem;">
              <div class="d-flex align-items-start">
                <!-- Icon -->
                <div class="me-3">

                  <i class="bi bi-truck fs-1 text-warning"></i>
                </div>
            
                <!-- Title & Subtitle -->
                <div>
                  <h6 class="mb-1 fw-bold">Courier API</h6>
                  <p class="text-muted mb-0" style="font-size: 0.9rem;">
                    Integrate shipping services
                  </p>
                </div>
              </div>

              <!-- Bottom Link -->
              <div class="mt-3">
                <a href="{{route('courierapi.manage')}}" class="text-decoration-none fw-semibold">
                  Manage →
                </a>
              </div>
            </div>
        </div>
        
        

        <!-- Card 5 -->
        <div class="col-md-6 col-lg-3">


            <div class="card shadow-blue border-0 p-3" style="width: 16.5rem;">
                <div class="d-flex align-items-start">
                <!-- Icon -->
                <div class="me-3">

                  <i class="bi bi-shield-shaded fs-1 text-danger"></i>
                </div>
            
                <!-- Title & Subtitle -->
                <div>
                  <h6 class="mb-1 fw-bold">Fraud API</h6>
                  <p class="text-muted mb-0" style="font-size: 0.9rem;">
                    Integrate fraud check API services
                  </p>
                </div>
              </div>
            
              <!-- Bottom Link -->
              <div class="mt-3">
                <a href="{{ route('fraudapi.manage') }}" class="text-decoration-none fw-semibold">
                  Update →
                </a>
              </div>
            </div>
        </div>
        
        
        
                <!-- Card 6 -->
        <div class="col-md-6 col-lg-3">

            <div class="card shadow-blue border-0 p-3" style="width: 16.5rem;">
              <div class="d-flex align-items-start">
                <!-- Icon -->
                <div class="me-3">

                  <i class="bi bi-truck-flatbed fs-1 text-info"></i>
                </div>
            
                <!-- Title & Subtitle -->
                <div>
                  <h6 class="mb-1 fw-bold">Shipping Charge</h6>
                  <p class="text-muted mb-0" style="font-size: 0.9rem;">
                    Add & Update your shipping charge
                  </p>
                </div>
              </div>
            
              <!-- Bottom Link -->
              <div class="mt-3">
                <a href="{{route('shippingcharges.index')}}" class="text-decoration-none fw-semibold">
                  Create →
                </a>
              </div>
            </div>
        </div>

        
                <!-- Card 7 -->
        <div class="col-md-6 col-lg-3">

            <div class="card shadow-blue border-0 p-3" style="width: 16.5rem;">
              <div class="d-flex align-items-start">
                <!-- Icon -->
                <div class="me-3">

                  <i class="bi bi-bar-chart-line fs-1 text-primary"></i>
                </div>
            
                <!-- Title & Subtitle -->
                <div>
                  <h6 class="mb-1 fw-bold">Stock Report</h6>
                  <p class="text-muted mb-0" style="font-size: 0.9rem;">
                    Check Your product stock report
                  </p>
                </div>
              </div>
            
              <!-- Bottom Link -->
              <div class="mt-3">
                <a href="{{route('admin.stock_report')}}" class="text-decoration-none fw-semibold">
                  Check →
                </a>
              </div>
            </div>
        </div>
        


        <!-- Card 8 -->
        <div class="col-md-6 col-lg-3">

            <div class="card shadow-blue border-0 p-3" style="width: 16.5rem;">
              <div class="d-flex align-items-start">
                <!-- Icon -->
                <div class="me-3">

                  <i class="bi bi-envelope-open fs-1 text-success"></i>
                </div>
            
                <!-- Title & Subtitle -->
                <div>
                  <h6 class="mb-1 fw-bold">Mail SMTP</h6>
                  <p class="text-muted mb-0" style="font-size: 0.9rem;">
                    Manage your mail system
                  </p>
                </div>
              </div>

  <!-- Bottom Link -->
              <div class="mt-3">
                <a href="{{route('smtp.manage')}}" class="text-decoration-none fw-semibold">
                  Update →
                </a>
              </div>
            </div>
        </div>
        
        

        <!-- Card 9 -->
        <div class="col-md-6 col-lg-3">


            <div class="card shadow-blue border-0 p-3" style="width: 16.5rem;">
                <div class="d-flex align-items-start">
                <!-- Icon -->
                <div class="me-3">

                  <i class="bi bi-shield-lock fs-1 text-danger"></i>
                </div>
            
                <!-- Title & Subtitle -->
                <div>
                  <h6 class="mb-1 fw-bold">IP Block</h6>
                  <p class="text-muted mb-0" style="font-size: 0.9rem;">
                    Manage blocked IP addresses
                  </p>
                </div>
              </div>
            
              <!-- Bottom Link -->
              <div class="mt-3">
                <a href="{{ route('customers.ip_block') }}" class="text-decoration-none fw-semibold">
                  Security →
                </a>
              </div>
            </div>
        </div>
        
        
                        <!-- Card 10 -->
        <div class="col-md-6 col-lg-3">

            <div class="card shadow-blue border-0 p-3" style="width: 16.5rem;">
              <div class="d-flex align-items-start">
                <!-- Icon -->
                <div class="me-3">

                  <i class="bi bi-bar-chart-line fs-1 text-primary"></i>
                </div>
            
                <!-- Title & Subtitle -->
                <div>
                  <h6 class="mb-1 fw-bold">Order Reports</h6>
                  <p class="text-muted mb-0" style="font-size: 0.9rem;">
                    Check Your product order report
                  </p>
                </div>
              </div>
            
              <!-- Bottom Link -->
              <div class="mt-3">
                <a href="{{route('admin.order_report')}}" class="text-decoration-none fw-semibold">
                  Check →
                </a>
              </div>
            </div>
        </div>
        
        
                                <!-- Card 11 -->
        <div class="col-md-6 col-lg-3">

            <div class="card shadow-blue border-0 p-3" style="width: 16.5rem;">
              <div class="d-flex align-items-start">
                <!-- Icon -->
                <div class="me-3">

                  <i class="bi bi-envelope-check-fill fs-1 text-primary"></i>
                </div>
            
                <!-- Title & Subtitle -->
                <div>
                  <h6 class="mb-1 fw-bold">SMS Gateway</h6>
                  <p class="text-muted mb-0" style="font-size: 0.9rem;">
                    Add & update your SMS gateway
                  </p>
                </div>
              </div>
            
              <!-- Bottom Link -->
              <div class="mt-3">
                <a href="{{route('smsgeteway.manage')}}" class="text-decoration-none fw-semibold">
                  Update →
                </a>
              </div>
            </div>
        </div>
        
        
        <!-- Card 12 -->
        <div class="col-md-6 col-lg-3">

            <div class="card shadow-blue border-0 p-3" style="width: 16.5rem;">
              <div class="d-flex align-items-start">
                <!-- Icon -->
                <div class="me-3">

                  <i class="bi bi-file-earmark-plus fs-1 text-primary"></i>
                </div>
            
                <!-- Title & Subtitle -->
                <div>
                  <h6 class="mb-1 fw-bold">Create Page</h6>
                  <p class="text-muted mb-0" style="font-size: 0.9rem;">
                    Add & update your Landing page
                  </p>
                </div>
              </div>
            
              <!-- Bottom Link -->
              <div class="mt-3">
                <a href="{{route('pages.index')}}" class="text-decoration-none fw-semibold">
                  Add →
                </a>
              </div>
            </div>
        </div>
        
        
        
    </div>
</div>

@endsection
