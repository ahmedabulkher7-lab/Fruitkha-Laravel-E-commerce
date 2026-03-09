@extends('layouts.master')

@section('content')
    <!-- breadcrumb-section -->
    <div class="breadcrumb-section breadcrumb-bg">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="breadcrumb-text">
                        <h2 style="color:red"> Cart is Empty </h2>
<p>Your cart is currently empty.</p>
<a href="{{ route('shope') }}" class="btn btn-warning mt-3">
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