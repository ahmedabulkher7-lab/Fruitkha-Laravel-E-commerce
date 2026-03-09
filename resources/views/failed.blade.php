@extends('layouts.master')

@section('content')
    <!-- breadcrumb-section -->
    <div class="breadcrumb-section breadcrumb-bg">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="breadcrumb-text">
                        <h2 style="color:red">Payment Failed ❌</h2>
<p>Your payment was canceled or failed.</p>
<a href="{{ route('checkout') }}" class="btn btn-warning mt-3">
Try Again
</a>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end breadcrumb section -->

</div> --}}
@endsection