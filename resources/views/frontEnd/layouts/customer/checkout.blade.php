@extends('frontEnd.layouts.master') @section('title', 'Customer Checkout') @push('css')
<link rel="stylesheet" href="{{ asset('frontEnd/css/select2.min.css') }}" />
@endpush @section('content')
<section class="chheckout-section">
    @php
        $subtotal = Cart::instance('shopping')->subtotal();
        $subtotal = str_replace(',', '', $subtotal);
        $subtotal = str_replace('.00', '', $subtotal);
        $shipping = Session::get('shipping') ? Session::get('shipping') : 0;
    @endphp
    <div class="container">
    <div class="row">
        <div class="col-sm-5 cus-order-2">
            <div class="checkout-shipping">
                <form action="{{ route('customer.ordersave') }}" method="POST" data-parsley-validate="">
                    @csrf
                    <div class="card" style="background: linear-gradient(135deg, #f3f4f6, #e0eafc); border-radius: 0px;">
                        <div class="card-header">
                            <h6><i class="fas fa-clipboard-list"></i> To confirm your order, fill in the information and click the "Order" button.</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <!-- Name Field -->
                                <div class="col-sm-12">
                                    <div class="form-group mb-3">
                                        <label for="name"><i class="fas fa-user"></i> Enter your name *</label>
                                        <input type="text" id="name" name="name"
                                            class="form-control @error('name') is-invalid @enderror"
                                            value="@if(Auth::guard('customer')->user()){{ Auth::guard('customer')->user()->name }}@else{{ old('name') }} @endif"
                                            required
                                            style="background: linear-gradient(to right, #ffffff, #f3f4f6); border-radius: 0px;" />
                                        @error('name')
                                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Phone Field -->
                                <div class="col-sm-12">
                                    <div class="form-group mb-3">
                                        <label for="phone"><i class="fas fa-phone-alt"></i> Enter your mobile number *</label>
                                        <input type="text" id="number" name="phone" minlength="11" maxlength="11" pattern="0[0-9]+"
                                            class="form-control @error('phone') is-invalid @enderror"
                                            value="@if(Auth::guard('customer')->user()){{ Auth::guard('customer')->user()->phone }}@else{{ old('phone') }}@endif"
                                            required
                                            style="background: linear-gradient(to right, #ffffff, #f3f4f6); border-radius: 0px;" />
                                        @error('phone')
                                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Address Field -->
                                <div class="col-sm-12">
                                    <div class="form-group mb-3">
                                        <label for="address"><i class="fas fa-map-marker-alt"></i> Enter address *</label>
                                        <input type="text" id="address" name="address"
                                            class="form-control @error('address') is-invalid @enderror"
                                            value="@if(Auth::guard('customer')->user()){{ Auth::guard('customer')->user()->address }}@else{{ old('address') }} @endif"
                                            required
                                            style="background: linear-gradient(to right, #ffffff, #f3f4f6); border-radius: 0px;" />
                                        @error('address')
                                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Area Field -->
                                <div class="col-sm-12">
                                    <div class="form-group mb-3">
                                        <label for="area"><i class="fas fa-location-dot"></i> Select delivery area *</label>
                                        <select id="area" name="area"
                                            class="form-control @error('area') is-invalid @enderror"
                                            style="background: linear-gradient(to right, #ffffff, #f3f4f6); border-radius: 0px;" required>
                                            @foreach ($shippingcharge as $key => $value)
                                                <option value="{{ $value->id }}">{{ $value->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('area')
                                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Payment Method -->
                                <div class="col-sm-12">
                                    <div class="radio_payment">
                                        <label id="payment_method"><i class="fas fa-money-bill-wave"></i> Payment Method (optional)</label>
                                    </div>
                                    <div class="payment-methods">
                                        <div class="form-check p_cash">
                                            <input class="form-check-input" type="radio" name="payment_method" id="inlineRadio1" value="Cash On Delivery" checked />
                                            <label class="form-check-label" for="inlineRadio1">
                                                Cash On Delivery
                                            </label>
                                        </div>
                                        @if($bkash_gateway)
                                        <div class="form-check p_bkash">
                                            <input class="form-check-input" type="radio" name="payment_method" id="inlineRadio2" value="bkash" />
                                            <label class="form-check-label" for="inlineRadio2">
                                                Bkash
                                            </label>
                                        </div>
                                        @endif
                                        @if($shurjopay_gateway)
                                        <div class="form-check p_shurjo">
                                            <input class="form-check-input" type="radio" name="payment_method" id="inlineRadio3" value="shurjopay" />
                                            <label class="form-check-label" for="inlineRadio3">
                                                Shurjopay
                                            </label>
                                        </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <div class="col-sm-12 mt-3">
                                    <div class="form-group">
                                        <button class="order_place btn btn-primary w-100" type="submit">
                                            <i class="fas fa-check-circle"></i> Place Confirm Order
                                        </button>
                                    </div>
                                </div>

                            </div> <!-- row end -->
                        </div> <!-- card-body end -->
                    </div> <!-- card end -->




                    </form>
                </div>
            </div>
            <!-- col end -->
<div class="col-sm-7 cust-order-1">
                <div class="cart_details table-responsive-sm">
                    <div class="card" style="background: linear-gradient(to right, #f2f5ff, #e4e2ff); border-radius: 0px; border: 1px solid #135deg;">
                        <div class="card-header">
                            <h5>Order information</h5>
                        </div>
                        <div class="card-body cartlist">
                            <table class="cart_table table table-bordered table-striped text-center mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 20%;">Delete</th>
                                        <th style="width: 40%;">Product</th>
                                        <th style="width: 20%;">Quantity</th>
                                        <th style="width: 20%;">Price</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach (Cart::instance('shopping')->content() as $value)
                                        <tr>
                                            <td>
                                                <a class="cart_remove" data-id="{{ $value->rowId }}"><i
                                                        class="fas fa-trash text-danger"></i></a>
                                            </td>
                                            <td class="text-left">
                                                <a href="{{ route('product', $value->options->slug) }}"> <img
                                                        src="{{ asset($value->options->image) }}" />
                                                    {{ Str::limit($value->name, 20) }}</a>
                                                @if ($value->options->product_size)
                                                    <p>Size: {{ $value->options->product_size }}</p>
                                                @endif
                                                @if ($value->options->product_color)
                                                    <p>Color: {{ $value->options->product_color }}</p>
                                                @endif
                                            </td>
                                            <td class="cart_qty">
                                                <div class="qty-cart vcart-qty">
                                                    <div class="quantity">
                                                        <button class="minus cart_decrement"
                                                            data-id="{{ $value->rowId }}">-</button>
                                                        <input type="text" value="{{ $value->qty }}" readonly />
                                                        <button class="plus cart_increment"
                                                            data-id="{{ $value->rowId }}">+</button>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><span class="alinur">৳ </span><strong>{{ $value->price }}</strong>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="3" class="text-end px-4">Total</th>
                                        <td class="px-4">
                                            <span id="net_total"><span class="alinur">৳
                                                </span><strong>{{ $subtotal }}</strong></span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th colspan="3" class="text-end px-4">Delivery charges</th>
                                        <td class="px-4">
                                            <span id="cart_shipping_cost"><span class="alinur">৳
                                                </span><strong>{{ $shipping }}</strong></span>
                                        </td>
                                    </tr>
                                     @if(Session::get('discount', 0) > 0)
                                     <tr>
                                        <th colspan="3" class="text-end px-4">Coupon discount</th>
                                        <td>
                                            <span id="discount"><span class="alinur">৳ </span><strong>{{ Session::get('discount', 0) }}</strong></span>
                                        </td>
                                    </tr>
                                    @endif
                                    <tr>
                                        <th colspan="3" class="text-end px-4">Total price</th>
                                        <td class="px-4">
                                            <span id="grand_total"><span class="alinur">৳
                                                </span><strong>{{ $subtotal + $shipping - Session::get('discount', 0) }}</strong></span>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <div class="card-footer">
                            <form id="coupon_form">
                                <div class="form-group">
                                    <label for="coupon_code">Have a coupon?</label>
                                    <input type="text" id="coupon_code" class="form-control" placeholder="Enter coupon code">
                                </div>
                                <button type="button" id="apply_coupon" class="btn btn-primary btn-sm mt-2">Apply Coupon</button>
                                <div id="coupon-message" class="mt-2"></div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- col end -->
        </div>
    </div>
</section>
@endsection @push('script')
<script src="{{ asset('frontEnd/') }}/js/parsley.min.js"></script>
<script src="{{ asset('frontEnd/') }}/js/form-validation.init.js"></script>
<script src="{{ asset('frontEnd/') }}/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        $(".select2").select2();
    });
</script>
<script>
    $("#area").on("change", function() {
        var id = $(this).val();
        $.ajax({
            type: "GET",
            data: {
                id: id
            },
            url: "{{ route('shipping.charge') }}",
            dataType: "html",
            success: function(response) {
                $(".cartlist").html(response);
            },
        });
    });
    function cart_list(){
        $.ajax({
            type: "GET",
            url: "{{ route('shipping.charge') }}",
            dataType: "html",
            success: function(response) {
                $(".cartlist").html(response);
            },
        });
    }
    $('#apply_coupon').on('click',function(){

        let couponCode = $('#coupon_code').val();
        // cart_list();
        // if (!couponCode) {
        //     $('#coupon-message').html('<div class="alert alert-danger">Please enter a coupon code!</div>');
        //     return;
        // }

        $.ajax({
            url: "{{ route('coupon.apply') }}",  // Ensure this route matches the correct one
            type: 'POST',
            data: {
                coupon_code: couponCode,
                _token: "{{ csrf_token() }}" // CSRF token for Laravel
            },
            success: function (response) {
                
                if (response.status) {
                    
                    $('#coupon-message').html('<div class="alert alert-success">' + response.message + '</div>');
                    // Update discount and total prices on page
                    $('#discount').text(response.discount);
                    $('#grand_total').text(parseFloat({{ Cart::instance('shopping')->subtotal() }}) - response.discount);
                } else {
                    $('#coupon-message').html('<div class="alert alert-danger">' + response.message + '</div>');
                }
                cart_list();
            },
            error: function (response) {
               
                $('#coupon-message').html('<div class="alert alert-danger">Something went wrong! Please try again.</div>');
                cart_list();
            }
        });
    });
</script>
<script type = "text/javascript">
    dataLayer.push({ ecommerce: null });  // Clear the previous ecommerce object.
    dataLayer.push({
        event    : "view_cart",
        ecommerce: {
            items: [@foreach (Cart::instance('shopping')->content() as $cartInfo){
                item_name     : "{{$cartInfo->name}}",
                item_id       : "{{$cartInfo->id}}",
                price         : "{{$cartInfo->price}}",
                item_brand    : "{{$cartInfo->options->brand}}",
                item_category : "{{$cartInfo->options->category}}",
                item_size     : "{{$cartInfo->options->size}}",
                item_color     : "{{$cartInfo->options->color}}",
                currency      : "BDT",
                quantity      : {{$cartInfo->qty ?? 0}}
            },@endforeach]
        }
    });
</script>
<script type="text/javascript">
    // Clear the previous ecommerce object.
    dataLayer.push({ ecommerce: null });

    // Push the begin_checkout event to dataLayer.
    dataLayer.push({
        event: "begin_checkout",
        ecommerce: {
            items: [@foreach (Cart::instance('shopping')->content() as $cartInfo)
                {
                    item_name: "{{$cartInfo->name}}",
                    item_id: "{{$cartInfo->id}}",
                    price: "{{$cartInfo->price}}",
                    item_brand: "{{$cartInfo->options->brands}}",
                    item_category: "{{$cartInfo->options->category}}",
                    item_size: "{{$cartInfo->options->size}}",
                    item_color: "{{$cartInfo->options->color}}",
                    currency: "BDT",
                    quantity: {{$cartInfo->qty ?? 0}}
                },
            @endforeach]
        }
    });
</script>
@endpush
