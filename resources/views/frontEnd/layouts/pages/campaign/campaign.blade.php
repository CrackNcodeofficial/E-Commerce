<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>{{ $generalsetting->name }}</title>
        <link rel="shortcut icon" href="{{asset($generalsetting->favicon)}}" type="image/x-icon" />
        <!-- fot awesome -->
        <link rel="stylesheet" href="{{ asset('frontEnd/campaign/css') }}/all.css" />
        <!-- core css -->
        <link rel="stylesheet" href="{{ asset('frontEnd/campaign/css') }}/bootstrap.min.css" />
        <link rel="stylesheet" href="{{ asset('frontEnd/campaign/css') }}/animate.css" />
        <!-- owl carousel -->
        <link rel="stylesheet" href="{{ asset('frontEnd/campaign/css') }}/owl.theme.default.css" />
        <link rel="stylesheet" href="{{ asset('frontEnd/campaign/css') }}/owl.carousel.min.css" />
        <!-- owl carousel -->
        <link rel="stylesheet" href="{{ asset('frontEnd/campaign/css') }}/select2.min.css" />
        <!-- common css -->
        <link rel="stylesheet" href="{{ asset('frontEnd/campaign/css') }}/style.css" />
        <link rel="stylesheet" href="{{ asset('frontEnd/campaign/css') }}/responsive.css" />
        @foreach($pixels as $pixel)
        <!-- Facebook Pixel Code -->
        <script>
          !function(f,b,e,v,n,t,s)
          {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
          n.callMethod.apply(n,arguments):n.queue.push(arguments)};
          if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
          n.queue=[];t=b.createElement(e);t.async=!0;
          t.src=v;s=b.getElementsByTagName(e)[0];
          s.parentNode.insertBefore(t,s)}(window, document,'script',
          'https://connect.facebook.net/en_US/fbevents.js');
          fbq('init', '{{{$pixel->code}}}');
          fbq('track', 'PageView');
        </script>
        <noscript>
          <img height="1" width="1" style="display:none" 
               src="https://www.facebook.com/tr?id={{{$pixel->code}}}&ev=PageView&noscript=1"/>
        </noscript>
        <!-- End Facebook Pixel Code -->
        @endforeach
        
        <meta name="app-url" content="{{route('campaign',$campaign_data->slug)}}" />
        <meta name="robots" content="index, follow" />
        <meta name="description" content="{{$campaign_data->description}}" />
        <meta name="keywords" content="{{ $campaign_data->slug }}" />
        
        <!-- Twitter Card data -->
        <meta name="twitter:card" content="product" />
        <meta name="twitter:site" content="{{$campaign_data->name}}" />
        <meta name="twitter:title" content="{{$campaign_data->name}}" />
        <meta name="twitter:description" content="{{ $campaign_data->description}}" />
        <meta name="twitter:creator" content="hellodinajpur.com" />
        <meta property="og:url" content="{{route('campaign',$campaign_data->slug)}}" />
        <meta name="twitter:image" content="{{asset($campaign_data->image_one)}}" />
        
        <!-- Open Graph data -->
        <meta property="og:title" content="{{$campaign_data->name}}" />
        <meta property="og:type" content="product" />
        <meta property="og:url" content="{{route('campaign',$campaign_data->slug)}}" />
        <meta property="og:image" content="{{asset($campaign_data->image_one)}}" />
        <meta property="og:description" content="{{ $campaign_data->description}}" />
        <meta property="og:site_name" content="{{$campaign_data->name}}" />
    </head>

    <body>
         @php
            $subtotal = Cart::instance('shopping')->subtotal();
            $subtotal=str_replace(',','',$subtotal);
            $subtotal=str_replace('.00', '',$subtotal);
            $shipping = Session::get('shipping')?Session::get('shipping'):0;
        @endphp






        <div class="row">
            <div class="col-12">
                <!-- Title -->
                <div class="campaign_content text-center mb-4" 
                    style="display:flex; justify-content:center; align-items:center;">
                    <h1 class="campaign_title" 
                        style="font-size:3rem; font-weight:bold; text-align:center; color:#333; text-shadow:2px 2px 8px rgba(0,0,0,0.3);">
                        {{$campaign_data->name}}
                    </h1>
                </div>
            </div>
        </div>
    <!-- titel end -->


        <div class="col-12">
                <!-- Media (Image/Video) -->
                <div class="campaign_content text-center mb-4"
                    style="display:flex; justify-content:center; align-items:center;">
                    <div class="campaign_media"
                        style="box-shadow: 0 10px 30px rgba(0,0,0,0.3); border-radius: 15px; overflow:hidden; width:90%; height:90vh;">
                        @if($campaign_data->media_type == 'video' && $campaign_data->video_one)
                            @php
                                // Extract YouTube video ID from URL
                                $video_url = $campaign_data->video_one;
                                $video_id = '';

                                if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $video_url, $matches)) {
                                    $video_id = $matches[1];
                                }
                            @endphp
                            @if($video_id)
                            <div style="position: relative; width: 100%; padding-bottom: 56.25%; height: 0; overflow: hidden;">
                                <iframe
                                    src="https://www.youtube.com/embed/{{ $video_id }}?autoplay=1&loop=1&playlist={{ $video_id }}&controls=0&modestbranding=1&rel=0&showinfo=0"
                                    frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                    allowfullscreen
                                    style="position:absolute; top:0; left:0; width:100%; height:100%;">
                                </iframe>
                            </div>

                            @else
                                <img src="{{ asset($campaign_data->image_one) }}"
                                    alt="Campaign Image"
                                    style="width:100%; height:100%; object-fit:cover;">
                            @endif
                        @else
                            <img src="{{ asset($campaign_data->image_one) }}"
                                alt="Campaign Image"
                                style="width:100%; height:100%; object-fit:cover;">
                        @endif
                    </div>

                </div>
        </div>

            
<!-- Image  end-->


<div class="col-12" style="display:flex; justify-content:center; align-items:center;">
    <!-- Centered Order Button -->
    <a href="#order_form" 
       class="btn btn-danger shadow-sm cam_order_now" 
       id="cam_order_now"
       style="
            font-size: 1.5rem;    /* বড় text */
            padding: 1rem 3rem;   /* বড় button */
       ">
        <i class="fa-solid fa-angle-right"></i> অর্ডার করতে ক্লিক করুন
    </a>
</div>


<style>
    /* ছোট ডিভাইসে টেক্সট সাইজ ছোট হবে */
    @media (max-width: 576px) {
        .campaign-card1.short-desc {
            font-size: 1.1rem !important;
        }
        .campaign-card1.long-desc {
            font-size: 0.9rem !important;
        }
        .campaign-card1 {
            padding: 1rem !important;
        }
    }

    /* লম্বা word বা লিঙ্ক ভেঙে যাবে */
    .campaign-card1 {
        word-wrap: break-word;
        overflow-wrap: break-word;
        word-break: break-word;
        max-width: 100%;
        overflow: hidden;
    }

    /* Ensure all child elements also wrap */
    .campaign-card1 * {
        word-wrap: break-word !important;
        overflow-wrap: break-word !important;
        word-break: break-word !important;
        max-width: 100%;
    }

    /* Responsive media container for small devices */
    @media (max-width: 768px) {
        .campaign_media {
            width: 100% !important;
            height: auto !important;
        }
    }
</style>

<div class="container my-5">
    <div class="row justify-content-center g-4">

        <!-- Short Description (col-6 desktop) -->
        <div class="col-12 col-lg-6">
            <div class="card shadow-sm p-4 w-100 text-justify text-break campaign-card1 short-desc"
                 style="font-size:1.5rem; line-height:1.8; color:#333;">
                {!! $campaign_data->short_description !!}
            </div>
        </div>

        <!-- Long Description (col-6 desktop) -->
        <div class="col-12 col-lg-6">
            <div class="card shadow-sm p-4 w-100 text-justify text-break campaign-card1 long-desc"
                 style="font-size:1rem; line-height:1.8; color:#666;">
                {!! $campaign_data->description !!}
            </div>
        </div>

    </div>
</div>














<div style="width: 100%; margin: 40px 0; box-sizing: border-box;">
    <hr style="width: 100%; border: 1px solid #333; margin: 0; padding: 0;">
</div>


<div class="col-12" style="display:flex; justify-content:center; align-items:center;">
    <!-- Centered Order Button -->
    <a href="#order_form" 
       class="btn btn-danger shadow-sm cam_order_now" 
       id="cam_order_now"
       style="
            font-size: 1.5rem;    /* বড় text */
            padding: 1rem 3rem;   /* বড় button */
       ">
        <i class="fa-solid fa-angle-right"></i> অর্ডার করতে ক্লিক করুন
    </a>
</div>

<div style="width: 100%; margin: 40px 0; box-sizing: border-box;">
    <hr style="width: 100%; border: 1px solid #333; margin: 0; padding: 0;">
</div>


            <div class="campain_review_section">
                <div class="row">
                    <div class="col-sm-12">
                        <h2 class="review_title">Review</h2>
                        <div class="review_slider owl-carousel">
                            @foreach($campaign_data->images as $key=>$value)
                            <div class="review_item">
                                <img src="{{asset($value->image)}}" alt="">
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-12">
                    <div class="cam_discount">
                        <div class="card">
                            <div class="card-header">@php $discount=(((($product->old_price)-($product->new_price))*100) / ($product->old_price)) @endphp {{number_format($discount,0)}}% ডিসকাউন্ট এ এখনি অর্ডার করুন</div>
                            <div class="card-body">
                                <p class="cam_price"><del> {{$product->old_price}} টাকা </del>   {{$product->new_price}} টাকা </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row order_by">
            <div class="col-sm-5 cus-order-2">
                <div class="checkout-shipping" id="order_form">
                    <form action="{{route('customer.ordersave')}}" method="POST" data-parsley-validate="">
                    @csrf
                    <div class="card">
                        <div class="card-header">
                            <h5 class="potro_font">আপনার ইনফরমেশন দিন  </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group mb-3">
                                        <label for="name">আপনার নাম লিখুন * </label>
                                        <input type="text" id="name" class="form-control @error('name') is-invalid @enderror" name="name" value="{{old('name')}}" placeholder="নাম" required>
                                        @error('name')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <!-- col-end -->
                                <div class="col-sm-12">
                                    <div class="form-group mb-3">
                                        <label for="phone">আপনার মোবাইল লিখুন *</label>
                                        <input type="number" minlength="11" id="number" maxlength="11" pattern="0[0-9]+" title="please enter number only and 0 must first character" title="Please enter an 11-digit number." id="phone" class="form-control @error('phone') is-invalid @enderror" name="phone" value="{{old('phone')}}" placeholder="+৮৮ বাদে ১১ সংখ্যা "  required>
                                        @error('phone')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <!-- col-end -->
                                <div class="col-sm-12">
                                    <div class="form-group mb-3">
                                        <label for="address">আপনার ঠিকানা লিখুন   *</label>
                                        <input type="address" id="address" class="form-control @error('address') is-invalid @enderror" placeholder="জেলা, থানা, গ্রাম " name="address" value="{{old('address')}}"  required>
                                        @error('email')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group mb-3">
                                        <label for="area">আপনার এরিয়া সিলেক্ট করুন  *</label>
                                        <select type="area" id="area" class="form-control @error('area') is-invalid @enderror" name="area"   required>
                                            @foreach($shippingcharge as $key=>$value)
                                            <option value="{{$value->id}}">{{$value->name}}</option>
                                            @endforeach
                                        </select>
                                        @error('email')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <!-- col-end -->
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <button class="order_place" type="submit">অর্ডার কন্ফার্ম করুন </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- card end -->
                </form>
                </div>
            </div>
            <!-- col end -->
            <div class="col-sm-7 cust-order-1">
                <div class="cart_details">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="potro_font">পণ্যের বিবরণ </h5>
                        </div>
                        <div class="card-body cartlist  table-responsive">
                            <table class="cart_table table table-bordered table-striped text-center mb-0">
                                <thead>
                                   <tr>
                                      <th style="width: 20%;">ডিলিট</th>
                                      <th style="width: 40%;">প্রোডাক্ট</th>
                                      <th style="width: 20%;">পরিমাণ</th>
                                      <th style="width: 20%;">মূল্য</th>
                                     </tr>
                                </thead>

                                <tbody>
                                    @foreach(Cart::instance('shopping')->content() as $value)
                                    <tr>
                                        <td>
                                            <a href="{{route('product',$value->options->slug)}}"><i class="fas fa-trash text-danger"></i></a>
                                        </td>
                                        <td class="text-left">
                                             <a style="font-size: 14px;" href="{{route('product',$value->options->slug)}}"><img src="{{asset($value->options->image)}}" height="30" width="30"> {{Str::limit($value->name,20)}}</a>
                                        </td>
                                        <td width="15%" class="cart_qty">
                                            <div class="qty-cart vcart-qty">
                                                <div class="quantity">
                                                    <button class="minus cart_decrement"  data-id="{{$value->rowId}}">-</button>
                                                    <input type="text" value="{{$value->qty}}" readonly />
                                                    <button class="plus  cart_increment" data-id="{{$value->rowId}}">+</button>
                                                </div>
                                            </div>
                                        </td>
                                        <td>৳{{$value->price*$value->qty}}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                     <tr>
                                      <th colspan="3" class="text-end px-4">মোট</th>
                                      <td>
                                       <span id="net_total"><span class="alinur">৳ </span><strong>{{$subtotal}}</strong></span>
                                      </td>
                                     </tr>
                                     <tr>
                                      <th colspan="3" class="text-end px-4">ডেলিভারি চার্জ</th>
                                      <td>
                                       <span id="cart_shipping_cost"><span class="alinur">৳ </span><strong>{{$shipping}}</strong></span>
                                      </td>
                                     </tr>
                                     <tr>
                                      <th colspan="3" class="text-end px-4">সর্বমোট</th>
                                      <td>
                                       <span id="grand_total"><span class="alinur">৳ </span><strong>{{$subtotal+$shipping}}</strong></span>
                                      </td>
                                     </tr>
                                    </tfoot>
                            </table>

                        </div>
                    </div>
                </div>
            </div>
            <!-- col end -->
        </div>

        <script src="{{ asset('frontEnd/campaign/js') }}/jquery-2.1.4.min.js"></script>
        <script src="{{ asset('frontEnd/campaign/js') }}/all.js"></script>
        <script src="{{ asset('frontEnd/campaign/js') }}/bootstrap.min.js"></script>
        <script src="{{ asset('frontEnd/campaign/js') }}/owl.carousel.min.js"></script>
        <script src="{{ asset('frontEnd/campaign/js') }}/select2.min.js"></script>
        <script src="{{ asset('frontEnd/campaign/js') }}/script.js"></script>
        <!-- bootstrap js -->
        <script>
            $(document).ready(function () {
                $(".owl-carousel").owlCarousel({
                    margin: 15,
                    loop: true,
                    dots: false,
                    autoplay: true,
                    autoplayTimeout: 6000,
                    autoplayHoverPause: true,
                    items: 1,
                    });
                $('.owl-nav').remove();
            });
        </script>
        <script>
            $(document).ready(function() {
                $('.select2').select2();
            });
        </script>
        <script>
             $("#area").on("change", function () {
                var id = $(this).val();
                $.ajax({
                    type: "GET",
                    data: { id: id },
                    url: "{{route('shipping.charge')}}",
                    dataType: "html",
                    success: function(response){
                        $('.cartlist').html(response);
                    }
                });
            });
        </script>
           <script>
            $(".cart_remove").on("click", function () {
                var id = $(this).data("id");
                $("#loading").show();
                if (id) {
                    $.ajax({
                        type: "GET",
                        data: { id: id },
                        url: "{{route('cart.remove')}}",
                        success: function (data) {
                            if (data) {
                                $(".cartlist").html(data);
                                $("#loading").hide();
                                return cart_count() + mobile_cart() + cart_summary();
                            }
                        },
                    });
                }
            });
            $(".cart_increment").on("click", function () {
                var id = $(this).data("id");
                $("#loading").show();
                if (id) {
                    $.ajax({
                        type: "GET",
                        data: { id: id },
                        url: "{{route('cart.increment')}}",
                        success: function (data) {
                            if (data) {
                                $(".cartlist").html(data);
                                $("#loading").hide();
                                return cart_count() + mobile_cart();
                            }
                        },
                    });
                }
            });

            $(".cart_decrement").on("click", function () {
                var id = $(this).data("id");
                $("#loading").show();
                if (id) {
                    $.ajax({
                        type: "GET",
                        data: { id: id },
                        url: "{{route('cart.decrement')}}",
                        success: function (data) {
                            if (data) {
                                $(".cartlist").html(data);
                                $("#loading").hide();
                                return cart_count() + mobile_cart();
                            }
                        },
                    });
                }
            });

        </script>
        <script>
            $('.review_slider').owlCarousel({   
                dots: false,
                arrow: false,
                autoplay: true,
                loop: true,
                margin: 10,
                smartSpeed: 100,
                mouseDrag: true,
                touchDrag: true,
                items: 6,
                responsiveClass: true,
                responsive: {
                    300: {
                        items: 1,
                    },
                    480: {
                        items: 2,
                    },
                    768: {
                        items: 5,
                    },
                    1170: {
                        items: 5,
                    },
                }
            });
        </script>
    </body>
</html>
