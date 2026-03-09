@extends('layouts.master')

@section('content')
    <!-- breadcrumb-section -->
    <div class="breadcrumb-section breadcrumb-bg">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="breadcrumb-text">
                        <p>Fresh and Organic</p>
                        <h1>Check Out Product</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end breadcrumb section -->

    <!-- check out section -->
    <div class="checkout-section mt-150 mb-150">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="checkout-accordion-wrap">
                        <div class="accordion" id="accordionExample">
                            <div class="card single-accordion">
                                <div class="card-header" id="headingOne">
                                    <h5 class="mb-0">
                                        <button class="btn btn-link" type="button" data-toggle="collapse"
                                            data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                            Billing Address
                                        </button>
                                    </h5>
                                </div>

                                <div id="collapseOne" class="collapse show" aria-labelledby="headingOne"
                                    data-parent="#accordionExample">
                                    <div class="card-body">
                                        <div class="billing-address-form">
                                            <form
                                                action="
                                                {{ route('order.store') }}"
                                                method="POST">
                                                @csrf
                                                <p><input type="text" name="name" placeholder="Name"
                                                        value="{{ old('name') }}"></p>
                                                @error('name')
                                                    <div class="text-danger">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                                <p><input type="tel" name="phone" placeholder="Phone"
                                                        value=" {{ old('phone') }}"></p>
                                                @error('phone')
                                                    <div class="text-danger">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                                <p><input type="email" name="email" placeholder="Email"
                                                        value="{{ old('email') }}"></p>
                                                @error('email')
                                                    <div class="text-danger">


                                                        {{ $message }}
                                                    </div>
                                                @enderror

                                                <p><input type="text" name="address" placeholder="Address"
                                                        value="{{ old('address') }}"></p>
                                                @error('address')
                                                    <div class="text-danger">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                                <p>
                                                    <textarea name="note" id="note" cols="30" rows="10" placeholder="Say Something">{{ old('note') }}</textarea>
                                                </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- <div class="card single-accordion">
                                <div class="card-header" id="headingTwo">
                                    <h5 class="mb-0">
                                        <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                            data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                            Shipping Address
                                        </button>
                                    </h5>
                                </div>
                                <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo"
                                    data-parent="#accordionExample">
                                    <div class="card-body">
                                        <div class="shipping-address-form">
                                            <div class="shipping-address-form">

                                                <div class="form-group">
                                                    <label>Full Name</label>
                                                    <input type="text" class="form-control" placeholder="Full Name">
                                                </div>

                                                <div class="form-group">
                                                    <label>Email Address</label>
                                                    <input type="email" class="form-control" placeholder="Email">
                                                </div>

                                                <div class="form-group">
                                                    <label>Street Address</label>
                                                    <input type="text" class="form-control" placeholder="Street Address">
                                                </div>

                                                <div class="form-row">

                                                    <div class="form-group col-md-6">
                                                        <label>City</label>
                                                        <input type="text" class="form-control" placeholder="City">
                                                    </div>

                                                    <div class="form-group col-md-6">
                                                        <label>Postal Code</label>
                                                        <input type="text" class="form-control"
                                                            placeholder="Postal Code">
                                                    </div>

                                                </div>

                                                <div class="form-group">
                                                    <label>Phone Number</label>
                                                    <input type="text" class="form-control" placeholder="Phone Number">
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div> --}}

                        </div>

                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="order-details-wrap">
                        <table class="order-details">
                            <thead>
                                <tr>
                                    <th>Your order Details</th>
                                    <th>Price</th>
                                </tr>
                            </thead>
                            <tbody class="order-details-body">
                                @foreach ($cart as $item)
                                    <tr>
                                        <td>{{ $item['name'] }}</td>
                                        <td>${{ number_format($item['price'] * $item['quantity'], 2) }}</td>
                                    </tr>
                                @endforeach

                            </tbody>
                            <tbody class="checkout-details">
                                <tr>
                                    <td>Subtotal</td>
                                    <td>{{ number_format($subtotal, 2) }}</td>
                                </tr>
                                <tr>
                                    <td>Shipping</td>
                                    <td>{{ number_format($shipping, 2) }}</td>
                                </tr>
                                <tr>
                                    <td>Total</td>
                                    <td>{{ number_format($total, 2) }}</td>
                                </tr>
                            </tbody>
                        </table>
                        {{-- <a href="#" class="boxed-btn">Place Order</a> --}}

                        <button type="submit" class="button">Place Order</button>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end check out section -->
@endsection
