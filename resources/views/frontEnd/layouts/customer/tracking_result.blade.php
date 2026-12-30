@extends('frontEnd.layouts.master')
@section('title','Order Track Result')
@section('content')
<section class="auth-section" style="background: linear-gradient(to right, #fdfbfb, #ebedee); min-height: 10vh; display: flex; align-items: center; padding: 40px 0;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-sm-6">
                @foreach($order as $key=>$value)
                <div class="form-content p-4 shadow-sm rounded" style="background: #fff;">
                    <p class="auth-title fs-4 fw-bold mb-4">🧾 Order Track Result</p>

                    <div class="track_info mb-4 p-3 rounded" style="background: #f1f3f5;">
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2"><strong>📄 Invoice ID:</strong> {{$value->invoice_id}}</li>
                            <li class="mb-2"><strong>📅 Date:</strong> {{$value->created_at}}</li>
                            <li><strong>🚚 Status:</strong> {{App\Models\Orderstatus::where('id',$value->order_status)->first()->name}}</li>
                        </ul>
                    </div>

                    <table class="table table-bordered tracktable">
                        <thead style="background-color: #2E0049; color: #fff;">
                            <tr>
                                <th>Product Name</th>
                                <th class="text-center">Quantity</th>
                                <th class="text-end">Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php 
                                $orderdetails = App\Models\OrderDetails::where(['order_id'=>$value->id])->get();
                            @endphp
                            @foreach($orderdetails as $key=>$product)
                            <tr>
                                <td>{{$product->product_name}}</td>
                                <td class="text-center">{{$product->qty}}</td>
                                <td class="text-end">{{$product->sale_price * $product->qty}} TK</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="2" class="text-end fw-bold">Delivery Charge:</td>
                                <td class="text-end">{{$value->shipping_charge}} TK</td>
                            </tr>
                            <tr>
                                <td colspan="2" class="text-end fw-bold">Total:</td>
                                <td class="text-end text-white" style="background-color: #2E0049;">{{$value->amount}} TK</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endsection
@push('script')
<script src="{{asset('frontEnd/')}}/js/parsley.min.js"></script>
<script src="{{asset('frontEnd/')}}/js/form-validation.init.js"></script>
@endpush