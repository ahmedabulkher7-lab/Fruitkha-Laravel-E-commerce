@extends('layouts.master')


@section('content')
    <!-- breadcrumb-section -->
    <div class="breadcrumb-section breadcrumb-bg">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="breadcrumb-text">
                        <p>Fresh and Organic</p>
                        <h1>Shop</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end breadcrumb section -->
    <!-- categories section -->
    <div class="categories-bar text-center mb-5">
        <a href="{{ route('shope') }}" class="btn btn-outline-dark m-1">All</a>

        @foreach ($categories as $category)
            <a href="{{ route('shope', $category->id) }}" class="btn btn-outline-warning m-1">
                {{ $category->name }}
            </a>
        @endforeach
    </div>
    <!-- end categories section -->

    <!-- product section -->
    <div class="product-section mt-150 mb-150">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="section-title">
                        @if (session('message'))
                            <h3><span class="orange-text">Search</span> Results</h3>
                            <p>{{ session('message') }}</p>
                        @else
                            <h3><span class="orange-text">Our</span> Products</h3>
                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aliquid, fuga quas itaque eveniet
                                beatae optio.</p>
                        @endif
                    </div>
                </div>
            </div>
            <div class="row">

                @foreach ($products as $product)
                    <div class="col-lg-4 col-md-6 offset-md-3 offset-lg-0 text-center">
                        <div class="product_details">
                            <div class="product-image">
                                <a href="{{ route('show_details', $product->id) }}"><img
                                        src="{{ url($product->image_url) }}" alt="{{ $product->name }}"></a>
                            </div>

                            <h3>{{ $product->name }}</h3>
                            <p class="product-price">${{ $product->price }} </p>

                            </form>
                            <form action="{{ route('cart.add') }}" method="POST">
                                @csrf

                                <input type="hidden" name="id" value="{{ $product->id }}">
                                <input type="hidden" name="name" value="{{ $product->name }}">
                                <input type="hidden" name="price" value="{{ $product->price }}">
                                <input type="hidden" name="image" value="{{ $product->image_url }}">

                                <a href="#" onclick="this.closest('form').submit();" class="cart-btn">
                                    <i class="fas fa-shopping-cart"></i> Add to Cart
                                </a>

                        </div>
                    </div>
                @endforeach

            </div>
        </div>
        <!-- end product section -->
    @endsection
