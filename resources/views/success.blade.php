@extends('layouts.master')

@section('content')
    <!-- breadcrumb-section -->
    <div class="breadcrumb-section breadcrumb-bg">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="breadcrumb-text">
<h2 style="color:green">Payment Successful ✅</h2>
<p>Order ID : {{ $order->id }}</p>
<a href="{{ route('home') }}" class="btn btn-primary mt-3">
    Continue Shopping
</a>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end breadcrumb section -->

</div> --}}
@endsection