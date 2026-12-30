@extends('backEnd.layouts.master')
@section('title',$order_status->name.' Order')
@section('content')
<div class="container-fluid">
    
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <a href="{{route('admin.order.create')}}" class="btn btn-danger rounded-pill"><i class="fe-shopping-cart"></i> Add New</a>
                </div>
                <h4 class="page-title">{{$order_status->name}} Order ({{$order_status->orders_count}})</h4>
            </div>
        </div>
    </div>       
    <!-- end page title --> 
   <div class="row order_page">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-8">
                        <ul class="action2-btn">
                            <li><a data-bs-toggle="modal" data-bs-target="#asignUser" class="btn rounded-pill btn-success"><i class="fe-plus"></i> Assign User</a></li>
                            <li><a data-bs-toggle="modal" data-bs-target="#changeStatus" class="btn rounded-pill btn-primary"><i class="fe-plus"></i> Change Status</a></li>
                            <li><a href="{{route('admin.order.bulk_destroy')}}" class="btn rounded-pill btn-danger order_delete"><i class="fe-plus"></i> Delete All</a></li>
                            <li><a href="{{route('admin.order.order_print')}}" class="btn rounded-pill btn-info multi_order_print"><i class="fe-printer"></i> Print</a></li>
                            @if($steadfast)
                            <li><a href="{{route('admin.bulk_courier', 'steadfast')}}" class="btn rounded-pill btn-warning multi_order_courier"><i class="fe-truck"></i> Steadfast</a></li>
                            @endif
                            <li><a data-bs-toggle="modal" data-bs-target="#pathao" class="btn rounded-pill btn-info"><i class="fe-truck"></i> pathao</a></li>
                            <li><a href="#" class="btn rounded-pill btn-secondary export_excel_btn"><i class="fe-file-text"></i> Export Excel</a></li>
                            <li><a href="#" onclick="openSafeDeliveryModal()" class="btn btn-success rounded-pill"><i class="fe-truck"></i> Safe Delivery</a></li>
                        </ul>
                    </div>
                    <div class="col-sm-4">
                        <form class="custom_form">
                            <div class="form-group">
                                <input type="text" name="keyword" placeholder="Search">
                                <button class="btn  rounded-pill btn-info">Search</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="table-responsive ">
                <table id="datatable-buttons" class="table table-striped   w-100">

                    
                    <thead>
                        <tr>
                            <th style="width:2%"><div class="form-check"><label class="form-check-label">
                                <input type="checkbox" class="form-check-input checkall" value="">
                                </label></div>
                            </th>
                            
                            <th style="width:10%">Action</th>
                            <th style="width:35%">Invoice</th>
                            <th style="width:35%">Products</th>
                            <th style="width:15%">Status</th>
                            
                        </tr>
                    </thead>
                
                
                    <tbody>
                        @foreach($show_data as $key=>$value)
                        <tr>
                            <td><input type="checkbox" class="checkbox" value="{{$value->id}}"></td>

                            <td style="text-align: center; vertical-align: top;">
                                <div style="margin-bottom: 10px;">
                                    <a href="{{ route('admin.order.invoice', ['invoice_id' => $value->invoice_id]) }}" title="Invoice" style="display: inline-block; margin: 4px;">
                                        <i class="fe-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.order.process', ['invoice_id' => $value->invoice_id]) }}" title="Process" style="display: inline-block; margin: 4px;">
                                        <i class="fe-settings"></i>
                                    </a>
                                    <a href="{{ route('admin.order.edit', ['invoice_id' => $value->invoice_id]) }}" title="Edit" style="display: inline-block; margin: 4px;">
                                        <i class="fe-edit"></i>
                                    </a>
                                    <form method="post" action="{{ route('admin.order.destroy') }}" class="d-inline" style="display: inline-block; margin: 4px;">
                                        @csrf
                                        <input type="hidden" value="{{ $value->id }}" name="id">
                                        <button type="submit" title="Delete" class="delete-confirm" style="background: none; border: none; color: red;">
                                            <i class="fe-trash-2"></i>
                                        </button>
                                    </form>



                                    
                                </div>

                                <!-- Centered Fraud Check Button -->
                                <div style="display: flex; flex-direction: column; gap: 10px; padding-bottom: 10px;">
                                    <button type="button"
                                        title="Fraud Check"
                                        class="btn btn-sm btn-warning fraud-check-btn"
                                        data-phone="{{ $value->shipping ? $value->shipping->phone : '' }}">
                                        <i class="">Fraud Check</i>
                                    </button>


                                </div>

                            </td>

                            <td style="border:1px solid lightgray; padding: 10px;">
                                <div style="display: flex; flex-wrap: wrap; gap: 10px;">
                                    <div style="width: 48%;">
                                        SL: {{ $loop->iteration }} <br>
                                        Invoice: {{ $value->invoice_id }} <br>
                                        Date: {{ date('d-m-Y', strtotime($value->updated_at)) }} <br>
                                        Time: {{ date('h:i:s a', strtotime($value->updated_at)) }} <br>
                                        Name: <strong>{{ $value->shipping ? $value->shipping->name : '' }}</strong> <br>
                                        Address: {{ $value->shipping ? $value->shipping->address : '' }} <br>
                                        <strong>Check: 
                                         <span class="{{ $value->check == 1 ? 'text-danger' : '' }}">{{ $value->check == 1 ? 'Duplicate' : '' }}</span></strong> <br>


                                    </div>
                                    <div style="width: 40%;">
                                        Phone: {{ $value->shipping ? $value->shipping->phone : '' }} <br>
                                        Assign: {{ $value->user ? $value->user->name : '' }} <br>
                                        Amount: ৳{{ $value->amount }} <br>
                                        IP: {{ $value->user_ip }} <br>
                                        Comment: {{ $value->admin_note }} : '' <br>
                                        Status:
                                        <strong style="color: {{ $value->order_status == 8 ? 'red' : 'green' }}">
                                            {{ $value->status ? $value->status->name : '' }}
                                        </strong>
                                        <br>



                                        
                                    </div>
                                </div>
                            </td>
                            <td>
                                @php
                                    $products = json_decode($value->orderdetails, true);
                                @endphp

                                @if(!empty($products))
                                    @foreach($products as $product_key => $product_value)
                                        @php
                                            $product_image = \App\Models\Productimage::where('product_id', $product_value['product_id'])->select('image')->first();
                                        @endphp
                                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 8px; padding: 4px 0;">
                                            <!-- Product Details (Left Side) -->
                                            <div style="flex: 1; font-size: 13px; line-height: 1.4;">
                                                <strong>Product:</strong> 
                                                <span style="display:inline-block; max-width:200px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                                    {{ $product_value['product_name'] }}</span><br>

                                                <strong>Qty:</strong> {{ $product_value['qty'] }} <br>
                                                <strong>Size:</strong> {{ $product_value['product_size'] ?? 'N/A' }} <br>
                                                <strong>Color:</strong> {{ $product_value['product_color'] ?? 'N/A' }} <br>
                                                <strong>Price:</strong> ৳{{ $product_value['sale_price'] }}
                                            </div>

                                            <!-- Product Image (Right Side) -->
                                            <div style="margin-left: 4px;">
                                                <img src="{{ asset($product_image->image ?? 'default.jpg') }}"
                                                    alt="Product Image"
                                                    style="width: 70px; height: 50px; object-fit: cover; border-radius:1px;">


                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <p style="font-size: 13px;">No product details found.</p>
                                @endif
                            </td> 
                            
<td style="border:1px solid lightgray; padding: 10px;">
    <div class="dropdown status-list" data-order-id="{{ $value->id ?? '' }}">
        <button class="btn btn-primary dropdown-toggle" type="button" id="statusDropdown{{ $value->id }}" data-bs-toggle="dropdown" aria-expanded="false" style="width: 100%; text-align: left;">
            @foreach($order_statuses as $status)
                @if($value->order_status == $status->id)
                    <span style="color: {{ $status->id == 8 ? 'red' : '#ffffffff' }}; font-weight: bold;">
                        {{ $status->name }}
                    </span>
                @endif
            @endforeach
        </button>
        <ul class="dropdown-menu" aria-labelledby="statusDropdown{{ $value->id }}" style="width: 100%;">
            @foreach($order_statuses as $status)
                <li>
                    <a class="dropdown-item status-item" href="#" data-status-id="{{ $status->id }}" style="color: {{ $status->id == 8 ? 'red' : '#198754' }};">
                        {{ $status->name }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</td>



                        </tr>
                        @endforeach
                    </tbody>
                </table>
                </div>
                <div class="custom-paginate">
                    {{$show_data->links('pagination::bootstrap-4')}}
                </div>
            </div> <!-- end card body-->
           
        </div> <!-- end card -->
    </div><!-- end col-->
   </div>
</div>

<!-- Assign User End -->
<div class="modal fade" id="asignUser" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Assign User</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{route('admin.order.assign')}}" id="order_assign">
      <div class="modal-body">
        <div class="form-group">
            <select name="user_id" id="user_id" class="form-control">
                <option value="">Select..</option>
                @foreach($users as $key=>$value)
                <option value="{{$value->id}}">{{$value->name}}</option>
                @endforeach
            </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-success">Submit</button>
      </div>
      </form>
    </div>
  </div>
</div>
<!-- Assign User End-->

<!-- Assign User End -->
<div class="modal fade" id="changeStatus" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Assign User</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{route('admin.order.status')}}" id="order_status_form">
      <div class="modal-body">
        <div class="form-group">
            <select name="order_status" id="order_status" class="form-control">
                <option value="">Select..</option>
                @foreach($orderstatus as $key=>$value)
                <option value="{{$value->id}}">{{$value->name}}</option>
                @endforeach
            </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-success">Submit</button>
      </div>
      </form>
    </div>
  </div>
</div>
<!-- Assign User End-->
<!-- pathao coureir start -->
<div class="modal fade" id="pathao" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Pathao Courier</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{route('admin.order.pathao')}}" id="order_sendto_pathao">

      <div class="modal-body">
        <div class="form-group">
            <label for="pathaostore" class="form-label">Store</label>
           <select name="pathaostore" id="pathaostore" class="pathaostore form-control" >
             <option value="">Select Store...</option>
             @if(isset($pathaostore['data']['data']))
             @foreach($pathaostore['data']['data'] as $key=>$store)
             <option value="{{$store['store_id']}}">{{$store['store_name']}}</option>
             @endforeach
             @else
             @endif
           </select>
            @if ($errors->has('pathaostore'))
              <span class="invalid-feedback" role="alert">
                <strong>{{ $errors->first('pathaostore') }}</strong>
              </span>
              @endif
        </div>
        <!-- form group end -->
        <div class="form-group mt-3">
          <label for="pathaocity" class="form-label">City</label>
           <select name="pathaocity" id="pathaocity" class="chosen-select pathaocity form-control" style="width:100%" >
             <option value="">Select City...</option>
             @if(isset($pathaocities['data']['data']))
             @foreach($pathaocities['data']['data'] as $key=>$city)
             <option value="{{$city['city_id']}}">{{$city['city_name']}}</option>
             @endforeach
             @else
             @endif
           </select>
            @if ($errors->has('pathaocity'))
              <span class="invalid-feedback" role="alert">
                <strong>{{ $errors->first('pathaocity') }}</strong>
              </span>
              @endif
        </div>
        <!-- form group end -->
        <div class="form-group mt-3">
          <label for="" class="form-label">Zone</label>
             <select name="pathaozone" id="pathaozone" class="pathaozone chosen-select form-control  {{ $errors->has('pathaozone') ? ' is-invalid' : '' }}" value="{{ old('pathaozone') }}"  style="width:100%">
            </select>
             @if ($errors->has('pathaozone'))
              <span class="invalid-feedback" role="alert">
                <strong>{{ $errors->first('pathaozone') }}</strong>
              </span>
              @endif
        </div>
        <!-- form group end -->
        <div class="form-group mt-3">
          <label for="" class="form-label">Area</label>
             <select name="pathaoarea" id="pathaoarea" class="pathaoarea chosen-select form-control  {{ $errors->has('pathaoarea') ? ' is-invalid' : '' }}" value="{{ old('pathaoarea') }}"  style="width:100%">
            </select>
             @if ($errors->has('pathaoarea'))
              <span class="invalid-feedback" role="alert">
                <strong>{{ $errors->first('pathaoarea') }}</strong>
              </span>
              @endif
        </div>
        <!-- form group end -->
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-success">Submit</button>
      </div>
      </form>
    </div>
  </div>
</div>


<!-- Fraud Check Modal -->
<div class="modal fade" id="fraudCheckModal" tabindex="-1" aria-labelledby="fraudCheckModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="fraudCheckModalLabel">Fraud Check Result</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="fraudCheckResult">
        <p>Loading...</p>
      </div>
    </div>
  </div>
</div>













<!-- Safe Delivery Modal -->
<div class="modal fade" id="safeDelivery" tabindex="-1" aria-labelledby="safeDeliveryLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="safeDeliveryLabel">Safe Delivery Merchant</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <!-- Step 1: Login Section -->
        <div id="safeDeliveryLoginSection">
          <h6>Step 1: Login to Safe Delivery</h6>
          <form id="safeDeliveryLoginForm">
            <div id="safeDeliveryLoginFields">
              <div class="mb-3">
                <label for="safeDeliveryEmail" class="form-label">Email address</label>
                <input type="email" class="form-control" id="safeDeliveryEmail" name="email" value="{{ env('SAFE_DELIVERY_EMAIL') }}" required>
              </div>
              <div class="mb-3">
                <label for="safeDeliveryPassword" class="form-label">Password</label>
                <input type="password" class="form-control" id="safeDeliveryPassword" name="password" value="{{ env('SAFE_DELIVERY_PASSWORD') }}" required>
              </div>
            </div>
            <div id="safeDeliveryLoginMessage" class="text-danger"></div>
            <button type="submit" class="btn btn-primary" style="display:none;">Login</button>
          </form>

        <!-- Step 2: District Selection Section -->
        <div id="safeDeliveryDistrictSection" style="display: none;">
          <h6>Step 2: Select District</h6>
          <div class="mb-3">
            <label for="safeDeliveryDistrict" class="form-label">District</label>
            <select class="form-control" id="safeDeliveryDistrict" required>
              <option value="">Select District...</option>
            </select>
          </div>
          <div id="safeDeliveryDistrictMessage" class="text-danger"></div>

        </div>

        <!-- Step 3: Area Selection Section -->
        <div id="safeDeliveryAreaSection" style="display: none;">
          <h6>Step 3: Select Area</h6>
          <div class="mb-3">
            <label for="safeDeliveryArea" class="form-label">Area</label>
            <select class="form-control" id="safeDeliveryArea" required>
              <option value="">Select Area...</option>
            </select>
          </div>
          <div id="safeDeliveryAreaMessage" class="text-danger"></div>

        </div>

        <!-- Step 4: Weight Package Selection Section -->
        <div id="safeDeliveryWeightPackageSection" style="display: none;">
          <h6>Step 4: Select Weight Package</h6>
          <div class="mb-3">
            <label for="safeDeliveryWeightPackage" class="form-label">Weight Package</label>
            <select class="form-control" id="safeDeliveryWeightPackage" required>
              <option value="">Select Weight Package...</option>
            </select>
          </div>
          <div id="safeDeliveryWeightPackageMessage" class="text-danger"></div>
          <button type="button" id="safeDeliveryWeightPackageSubmit" class="btn btn-primary">Submit Selection</button>
        </div>


      </div>
    </div>
  </div>
</div>



<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function(){
        $(".checkall").on('change',function(){
        $(".checkbox").prop('checked',$(this).is(":checked"));
        });

        // order assign
        $(document).on('submit', 'form#order_assign', function(e){
            e.preventDefault();
            var url = $(this).attr('action');
            var method = $(this).attr('method');
            let user_id=$(document).find('select#user_id').val();
        
            var order = $('input.checkbox:checked').map(function(){
            return $(this).val();
            });
            var order_ids=order.get();
            
            if(order_ids.length ==0){
                toastr.error('Please Select An Order First !');
                return ;
            }
            
            $.ajax({
            type:'GET',
            url:url,
            data:{user_id,order_ids},
            success:function(res){
                if(res.status=='success'){
                    toastr.success(res.message);
                    window.location.reload();
                    
                }else{
                    toastr.error('Failed something wrong');
                }
            }
            });
        
        });

        // order status change 
        $(document).on('submit', 'form#order_status_form', function(e){
            e.preventDefault();
            var url = $(this).attr('action');
            var method = $(this).attr('method');
            let order_status=$(document).find('select#order_status').val();
        
            var order = $('input.checkbox:checked').map(function(){
            return $(this).val();
            });
            var order_ids=order.get();
            
            if(order_ids.length ==0){
                toastr.error('Please Select An Order First !');
                return ;
            }
            
            $.ajax({
            type:'GET',
            url:url,
            data:{order_status,order_ids},
            success:function(res){
                if(res.status=='success'){
                    toastr.success(res.message);
                    window.location.reload();
                    
                }else{
                    toastr.error('Failed something wrong');
                }
            }
            });
        
        });
        // order delete
        $(document).on('click', '.order_delete', function(e){
            e.preventDefault();
            var url = $(this).attr('href');
            var order = $('input.checkbox:checked').map(function(){
            return $(this).val();
            });
            var order_ids=order.get();
            
            if(order_ids.length ==0){
                toastr.error('Please Select An Order First !');
                return ;
            }
            
            $.ajax({
            type:'GET',
            url:url,
            data:{order_ids},
            success:function(res){
                if(res.status=='success'){
                    toastr.success(res.message);
                    window.location.reload();
                    
                }else{
                    toastr.error('Failed something wrong');
                }
            }
            });
        
        });
        
        // multiple print
        $(document).on('click', '.multi_order_print', function(e){
            e.preventDefault();
            var url = $(this).attr('href');
            var order = $('input.checkbox:checked').map(function(){
            return $(this).val();
            });
            var order_ids=order.get();
            
            if(order_ids.length ==0){
                toastr.error('Please Select Atleast One Order!');
                return ;
            }
            $.ajax({
            type:'GET',
            url,
            data:{order_ids},
            success:function(res){
                if(res.status=='success'){
                    console.log(res.items, res.info);                          
                    var myWindow = window.open("", "_blank");                   
                    myWindow.document.write(res.view);
                }else{
                    toastr.error('Failed something wrong');
                }
            }
            });
        });
        // multiple courier
        $(document).on('click', '.multi_order_courier', function(e){
            e.preventDefault();
            var url = $(this).attr('href');
            var order = $('input.checkbox:checked').map(function(){
            return $(this).val();
            });
            var order_ids=order.get();
            
            if(order_ids.length ==0){
                toastr.error('Please Select An Order First !');
                return ;
            }
            
            $.ajax({
                type: 'GET',
                url: url,
                data: { order_ids },
                success: function (res) {
                    console.log(res);
            
                    // Partial success (some orders successful, some failed)
                    if (res.status === 'partial') {
                        if (res.success && res.success.length > 0) {
                            toastr.success(res.success.join("<br>"));
                        }
                        if (res.failed && res.failed.length > 0) {
                            toastr.error(res.failed.join("<br>"));
                        }
                        setTimeout(() => window.location.reload(), 1500);
                    }
                    // Complete success
                    else if (res.status === 'success') {
                        toastr.success(res.message || 'All orders placed successfully.');
                        setTimeout(() => window.location.reload(), 1500);
                    }
                    // Complete failure
                    else {
                        toastr.error(res.message || 'Something went wrong!');
                    }
                },
                error: function (xhr, status, error) {
                    let errorMessage = 'Error: ' + (xhr.responseJSON?.message || xhr.responseText || error || 'Something went wrong!');
                    toastr.error(errorMessage);
                    console.error('AJAX Error:', errorMessage);
                }
            });


        
        });
    })
</script>

<script>
    $(document).ready(function () {
        $('.fraud-check-btn').on('click', function () {
            const phone = $(this).data('phone');
            const apiToken = @json($activeApi?->api_key ?? '');
            const apiBaseUrl = @json($activeApi?->url ?? '');

            if (!phone) {
                alert("Phone number not found for this order.");
                return;
            }

            $('#fraudCheckResult').html('<p>Checking for <strong>' + phone + '</strong>...</p>');
            $('#fraudCheckModal').modal('show');


            console.log('API URL:', apiBaseUrl);
            console.log('API Token:', apiToken);

            $.ajax({
                url: apiBaseUrl,
                type: 'POST',
                contentType: 'application/json',
                headers: {
                    'Authorization': 'Bearer ' + apiToken
                },
                data: JSON.stringify({ phone: phone }),
                success: function (response) {
                    if (response.status !== "success" || !response.courierData) {
                        $('#fraudCheckResult').html('<p class="text-danger">Invalid response format.</p>');
                        return;
                    }

                    let courierData = response.courierData;
                    let tableHTML = `
                        <div class="table-responsive">
                        <table class="table table-bordered table-striped text-center align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>Logo</th>
                                    <th>Courier Name</th>
                                    <th>Total Parcel</th>
                                    <th>Success Parcel</th>
                                    <th>Cancelled Parcel</th>
                                    <th>Success Ratio (%)</th>
                                </tr>
                            </thead>
                            <tbody>
                    `;

                    for (let key in courierData) {
                        if (key === 'summary') continue;

                        let c = courierData[key];
                        tableHTML += `
                            <tr>
                                <td><img src="${c.logo}" alt="${c.name}" width="80"></td>
                                <td>${c.name}</td>
                                <td>${c.total_parcel}</td>
                                <td>${c.success_parcel}</td>
                                <td>${c.cancelled_parcel}</td>
                                <td>${c.success_ratio}%</td>
                            </tr>
                        `;
                    }

                    let summary = courierData.summary;
                    tableHTML += `
                            </tbody>
                            <tfoot class="table-light">
                                <tr class="fw-bold">
                                    <td colspan="2">Summary</td>
                                    <td>${summary.total_parcel}</td>
                                    <td>${summary.success_parcel}</td>
                                    <td>${summary.cancelled_parcel}</td>
                                    <td>${summary.success_ratio}%</td>
                                </tr>
                            </tfoot>
                        </table>
                        </div>
                    `;

                    $('#fraudCheckResult').html(tableHTML);
                },
                error: function (xhr, status, error) {
                    $('#fraudCheckResult').html('<p class="text-danger">Error: ' + xhr.status + ' - ' + xhr.responseText + '</p>');
                }
            });
        });
    });
</script>





<script>
    // Auto-login function for Safe Delivery
    function openSafeDeliveryModal() {
        // Open the modal
        const modal = new bootstrap.Modal(document.getElementById('safeDelivery'));
        modal.show();

        // Auto-fill login form with environment variables
        document.getElementById('safeDeliveryEmail').value = '{{ env("SAFE_DELIVERY_EMAIL") }}';
        document.getElementById('safeDeliveryPassword').value = '{{ env("SAFE_DELIVERY_PASSWORD") }}';

        // Auto-submit login form after a short delay
        setTimeout(() => {
            const loginForm = document.getElementById('safeDeliveryLoginForm');
            const submitEvent = new Event('submit', { cancelable: true });
            loginForm.dispatchEvent(submitEvent);
        }, 500); // Small delay to ensure modal is fully loaded
    }
</script>
<script>
        function showSafeDeliveryLogin() {
            // Hide all sections
            document.querySelectorAll('[id^="safeDelivery"][id$="Section"]').forEach(section => {
                section.style.display = 'none';
            });
            // Show login section
            document.getElementById('safeDeliveryLoginSection').style.display = 'block';
        }

        function showSafeDeliveryDistrict() {
            // Show district section
            document.getElementById('safeDeliveryDistrictSection').style.display = 'block';
        }
        function hideSafeDeliveryDistrict() {
            // Hide district section only
            document.getElementById('safeDeliveryDistrictSection').style.display = 'none';
        }

        function showSafeDeliveryArea() {
            // Hide all sections
            document.querySelectorAll('[id^="safeDelivery"][id$="Section"]').forEach(section => {
                section.style.display = 'none';
            });
            // Show area section
            document.getElementById('safeDeliveryAreaSection').style.display = 'block';
        }

        function showSafeDeliveryWeightPackage() {
            // Hide all sections
            document.querySelectorAll('[id^="safeDelivery"][id$="Section"]').forEach(section => {
                section.style.display = 'none';
            });
            // Show weight package section
            document.getElementById('safeDeliveryWeightPackageSection').style.display = 'block';
        }



        document.getElementById('safeDeliveryLoginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const email = document.getElementById('safeDeliveryEmail').value;
            const password = document.getElementById('safeDeliveryPassword').value;
            const messageDiv = document.getElementById('safeDeliveryLoginMessage');
            const submitBtn = this.querySelector('button[type="submit"]');

            // Show loading state
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Logging in...';
            messageDiv.textContent = '';

            fetch('{{ route("admin.safe_delivery.login") }}?email=' + encodeURIComponent(email) + '&password=' + encodeURIComponent(password))
            .then(response => response.json())
            .then(data => {
                if(data.status === 'success') {
                    messageDiv.textContent = 'Login successful! Loading districts...';
                    messageDiv.classList.remove('text-danger');
                    messageDiv.classList.add('text-success');
                    // Hide only login fields after successful login
                    document.getElementById('safeDeliveryLoginFields').style.display = 'none';
                    // Automatically load districts and show district section
                    loadSafeDeliveryDistricts();
                } else {
                    messageDiv.textContent = 'Login failed: ' + data.message;
                    messageDiv.classList.remove('text-success');
                    messageDiv.classList.add('text-danger');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = 'Login';
                }
            })
            .catch(error => {
                messageDiv.textContent = 'Error: ' + error.message;
                messageDiv.classList.remove('text-success');
                messageDiv.classList.add('text-danger');
                submitBtn.disabled = false;
                submitBtn.innerHTML = 'Login';
            });
        });

        // Load Districts
        function loadSafeDeliveryDistricts() {
            const messageDiv = document.getElementById('safeDeliveryLoginMessage');

            fetch('{{ route("admin.safe_delivery.districts") }}')
            .then(response => response.json())
            .then(data => {
                if(data.status === 'success' || data.districts) {
                    const districts = data.districts || data;
                    const select = document.getElementById('safeDeliveryDistrict');
                    select.innerHTML = '<option value="">Select District...</option>';
                    districts.forEach(district => {
                        const option = document.createElement('option');
                        option.value = district.id;
                        option.textContent = district.name;
                        select.appendChild(option);
                    });
                    messageDiv.textContent = 'Districts loaded successfully!';
                    showSafeDeliveryDistrict();
                    // Automatically load areas when a district is selected
                    document.getElementById('safeDeliveryDistrict').addEventListener('change', function() {
                        loadSafeDeliveryAreas();
                    });
                } else {
                    messageDiv.textContent = 'Failed to load districts: ' + data.message;
                    messageDiv.classList.remove('text-success');
                    messageDiv.classList.add('text-danger');
                    // Re-enable login button
                    document.querySelector('#safeDeliveryLoginForm button[type="submit"]').disabled = false;
                    document.querySelector('#safeDeliveryLoginForm button[type="submit"]').innerHTML = 'Login';
                }
            })
            .catch(error => {
                messageDiv.textContent = 'Error loading districts: ' + error.message;
                messageDiv.classList.remove('text-success');
                messageDiv.classList.add('text-danger');
                // Re-enable login button
                document.querySelector('#safeDeliveryLoginForm button[type="submit"]').disabled = false;
                document.querySelector('#safeDeliveryLoginForm button[type="submit"]').innerHTML = 'Login';
            });
        }

        // Load Areas
        function loadSafeDeliveryAreas() {
            const districtId = document.getElementById('safeDeliveryDistrict').value;
            const messageDiv = document.getElementById('safeDeliveryDistrictMessage');

            if (!districtId) {
                messageDiv.textContent = 'Please select a district first.';
                messageDiv.classList.remove('text-success');
                messageDiv.classList.add('text-danger');
                return;
            }

            messageDiv.textContent = 'Loading areas...';
            messageDiv.classList.remove('text-danger');
            messageDiv.classList.add('text-info');

            console.log('Loading areas for district:', districtId);

            fetch('{{ route("admin.safe_delivery.areas") }}?district_id=' + districtId)
            .then(response => {
                console.log('Areas response status:', response.status);
                return response.json();
            })
            .then(data => {
                console.log('Areas response data:', data);

                if(data.status === 'success' || data.areas || (Array.isArray(data) && data.length > 0)) {
                    const areas = data.areas || data;
                    const select = document.getElementById('safeDeliveryArea');
                    select.innerHTML = '<option value="">Select Area...</option>';

                    if (Array.isArray(areas)) {
                        areas.forEach(area => {
                            const option = document.createElement('option');
                            option.value = area.id || area.area_id || area.code;
                            option.textContent = area.name || area.area_name || area.area;
                            select.appendChild(option);
                        });
                    }

                    messageDiv.textContent = 'Areas loaded successfully!';
                    messageDiv.classList.remove('text-info', 'text-danger');
                    messageDiv.classList.add('text-success');
                    // Show area section below district section (don't hide district)
                    document.getElementById('safeDeliveryAreaSection').style.display = 'block';
                    // Automatically load weight packages when an area is selected
                    document.getElementById('safeDeliveryArea').addEventListener('change', function() {
                        loadSafeDeliveryWeightPackages();
                    });
                } else {
                    console.error('Areas loading failed:', data);
                    messageDiv.textContent = 'Failed to load areas: ' + (data.message || 'No areas found');
                    messageDiv.classList.remove('text-info', 'text-success');
                    messageDiv.classList.add('text-danger');
                }
            })
            .catch(error => {
                console.error('Areas loading error:', error);
                messageDiv.textContent = 'Error loading areas: ' + error.message;
                messageDiv.classList.remove('text-info', 'text-success');
                messageDiv.classList.add('text-danger');
            });
        }

        // Load Weight Packages
        function loadSafeDeliveryWeightPackages() {
            const areaId = document.getElementById('safeDeliveryArea').value;
            const messageDiv = document.getElementById('safeDeliveryAreaMessage');

            if (!areaId) {
                messageDiv.textContent = 'Please select an area first.';
                messageDiv.classList.remove('text-success');
                messageDiv.classList.add('text-danger');
                return;
            }

            messageDiv.textContent = 'Loading weight packages...';
            messageDiv.classList.remove('text-danger');
            messageDiv.classList.add('text-info');

            console.log('Loading weight packages for area:', areaId);

            fetch('{{ route("admin.safe_delivery.weight_packages") }}')
            .then(response => {
                console.log('Weight packages response status:', response.status);
                return response.json();
            })
            .then(data => {
                console.log('Weight packages response data:', data);

                // Handle different response structures
                let packages = null;

                // Check for nested structure first (based on console logs)
                if (data.weight_packages && data.weight_packages.weightPackages && Array.isArray(data.weight_packages.weightPackages)) {
                    packages = data.weight_packages.weightPackages;
                } else if (data.weightPackages && Array.isArray(data.weightPackages)) {
                    packages = data.weightPackages;
                } else if (data.weight_packages && Array.isArray(data.weight_packages)) {
                    packages = data.weight_packages;
                } else if (data.packages && Array.isArray(data.packages)) {
                    packages = data.packages;
                } else if (data.data && Array.isArray(data.data)) {
                    packages = data.data;
                } else if (Array.isArray(data)) {
                    packages = data;
                }

                if (packages && packages.length > 0) {
                    const select = document.getElementById('safeDeliveryWeightPackage');
                    select.innerHTML = '<option value="">Select Weight Package...</option>';

                    packages.forEach(pkg => {
                        const option = document.createElement('option');
                        option.value = pkg.id;
                        // Use the correct property names from the API response
                        const name = pkg.name || pkg.title || 'Package';
                        const weight = pkg.name || pkg.title || 'N/A'; // The name already contains the weight
                        option.textContent = name;
                        select.appendChild(option);
                    });

                    console.log('Weight packages loaded successfully:', packages.length, 'packages');
                    messageDiv.textContent = 'Weight packages loaded successfully!';
                    messageDiv.classList.remove('text-info', 'text-danger');
                    messageDiv.classList.add('text-success');
                    // Show weight package section below area section (don't hide previous sections)
                    document.getElementById('safeDeliveryWeightPackageSection').style.display = 'block';
                    // Weight package selected - ready for submission
                    document.getElementById('safeDeliveryWeightPackage').addEventListener('change', function() {
                        if (this.value) {
                            // Weight package selected - user can now submit selection
                            console.log('Weight package selected:', this.value);
                        }
                    });
                } else {
                    console.error('Weight packages loading failed - no valid data:', data);
                    messageDiv.textContent = 'Failed to load weight packages: No packages found';
                    messageDiv.classList.remove('text-info', 'text-success');
                    messageDiv.classList.add('text-danger');
                }
            })
            .catch(error => {
                console.error('Weight packages loading error:', error);
                messageDiv.textContent = 'Error loading weight packages: ' + error.message;
                messageDiv.classList.remove('text-info', 'text-success');
                messageDiv.classList.add('text-danger');
            });
        }





        // Weight Package Submit Button Handler
        document.getElementById('safeDeliveryWeightPackageSubmit').addEventListener('click', function() {
            const districtId = document.getElementById('safeDeliveryDistrict').value;
            const areaId = document.getElementById('safeDeliveryArea').value;
            const weightPackageId = document.getElementById('safeDeliveryWeightPackage').value;

            // Get order IDs from checked checkboxes
            const orderIds = Array.from(document.querySelectorAll('input.checkbox:checked')).map(cb => cb.value);

            if (orderIds.length === 0) {
                const messageDiv = document.getElementById('safeDeliveryWeightPackageMessage');
                messageDiv.textContent = 'Please select at least one order.';
                messageDiv.classList.remove('text-success');
                messageDiv.classList.add('text-danger');
                return;
            }

            // Get recipient data from the first selected order
            const firstOrderRow = document.querySelector('input.checkbox:checked').closest('tr');
            const recipientName = firstOrderRow.querySelector('td:nth-child(3) strong')?.textContent?.trim() || '';
            const recipientPhone = firstOrderRow.querySelector('td:nth-child(3)').textContent.match(/Phone:\s*([^\n]+)/)?.[1]?.trim() || '';
            const recipientAddress = firstOrderRow.querySelector('td:nth-child(3)').textContent.match(/Address:\s*([^\n]+)/)?.[1]?.trim() || '';
            const codAmount = firstOrderRow.querySelector('td:nth-child(3)').textContent.match(/Amount:\s*৳([^\n]+)/)?.[1]?.trim() || '0';

            const messageDiv = document.getElementById('safeDeliveryWeightPackageMessage');
            const submitBtn = this;

            // Show loading state
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Creating Parcel...';
            messageDiv.textContent = 'Creating parcel...';
            messageDiv.classList.remove('text-danger');
            messageDiv.classList.add('text-info');

            // Prepare data for createParcel method
            const parcelData = {
                recipient_name: recipientName,
                recipient_phone: recipientPhone,
                recipient_address: recipientAddress,
                cod_amount: parseFloat(codAmount.replace(/,/g, '')),
                item_weight: 0.5, // Default weight, you can modify this
                item_description: 'Order items', // Default description, you can modify this
                district_id: parseInt(districtId),
                area_id: parseInt(areaId),
                weight_package_id: parseInt(weightPackageId)
            };

            console.log('Sending data to createParcel:', parcelData);

            // Send AJAX request to createParcel method
            fetch('{{ route("admin.safe_delivery.create_parcel") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(parcelData)
            })
            .then(response => response.json())
            .then(data => {
                console.log('Create Parcel Response:', data);

                if (data.status === 'success') {
                    messageDiv.textContent = 'Parcel created successfully! Tracking ID: ' + (data.tracking_id || 'N/A');
                    messageDiv.classList.remove('text-info', 'text-danger');
                    messageDiv.classList.add('text-success');
                } else {
                    messageDiv.textContent = 'Failed to create parcel: ' + (data.message || 'Unknown error');
                    messageDiv.classList.remove('text-info', 'text-success');
                    messageDiv.classList.add('text-danger');
                }

                // Reset button
                submitBtn.disabled = false;
                submitBtn.innerHTML = 'Submit Selection';
            })
            .catch(error => {
                console.error('Create Parcel Error:', error);
                messageDiv.textContent = 'Error: ' + error.message;
                messageDiv.classList.remove('text-info', 'text-success');
                messageDiv.classList.add('text-danger');

                // Reset button
                submitBtn.disabled = false;
                submitBtn.innerHTML = 'Submit Selection';
            });
        });

        // Reset modal when closed
        document.getElementById('safeDelivery').addEventListener('hidden.bs.modal', function () {
            // Hide all sections except login
            document.querySelectorAll('[id^="safeDelivery"][id$="Section"]:not(#safeDeliveryLoginSection)').forEach(section => {
                section.style.display = 'none';
            });
            // Show login section and login fields
            document.getElementById('safeDeliveryLoginSection').style.display = 'block';
            document.getElementById('safeDeliveryLoginFields').style.display = 'block';
            // Clear all form fields
            document.getElementById('safeDeliveryLoginForm').reset();
            // Clear messages
            document.querySelectorAll('[id$="Message"]').forEach(div => div.textContent = '');
        });

        // Export Excel functionality
        $(document).on('click', '.export_excel_btn', function(e){
            e.preventDefault();
            var order = $('input.checkbox:checked').map(function(){
                return $(this).val();
            });
            var order_ids = order.get();

            if(order_ids.length == 0){
                toastr.error('Please Select Atleast One Order!');
                return;
            }

            // Create a form to submit the selected order IDs
            var form = $('<form>', {
                'method': 'POST',
                'action': '{{ route("admin.order.export_excel") }}',
                'target': '_blank'
            });

            // Add CSRF token
            form.append($('<input>', {
                'type': 'hidden',
                'name': '_token',
                'value': '{{ csrf_token() }}'
            }));

            // Add order IDs
            order_ids.forEach(function(id) {
                form.append($('<input>', {
                    'type': 'hidden',
                    'name': 'order_ids[]',
                    'value': id
                }));
            });

            // Append form to body and submit
            $('body').append(form);
            form.submit();
            form.remove();
        });

        // Status select change functionality
$(document).on('click', '.status-item', function(){
    var orderId = $(this).closest('.status-list').data('order-id');
    var statusId = $(this).data('status-id');

    if(statusId && orderId){
        $.ajax({
            url: '{{ route("admin.order.status_update") }}',
            method: 'POST',
            data: {
                order_ids: [orderId],
                order_status: statusId,
                _token: '{{ csrf_token() }}'
            },
            success: function(response){
                if(response.status == 'success'){
                    toastr.success('Order status updated successfully');
                    setTimeout(function(){
                        location.reload();
                    }, 1000);
                } else {
                    toastr.error('Failed to update order status');
                }
            },
            error: function(){
                toastr.error('Error updating order status');
            }
        });
    }
});

</script>

@endsection
