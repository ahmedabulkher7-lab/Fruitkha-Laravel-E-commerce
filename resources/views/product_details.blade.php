@extends('layouts.master')


@section('content')
	
	<!-- breadcrumb-section -->
	<div class="breadcrumb-section breadcrumb-bg">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 offset-lg-2 text-center">
					<div class="breadcrumb-text">
						<p>See more Details</p>
						<h1>Single Product</h1>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end breadcrumb section -->

	<!-- single product -->
	<div class="single-product mt-150 mb-150">
		<div class="container">
			<div class="row">
				<div class="col-md-5">
					<div class="single-product-img">
						<img src="{{ url($product->image_url) }}" alt="{{ $product->name }}">
					</div>
				</div>
				<div class="col-md-7">
					<div class="single-product-content">
						<h3>{{ $product->name }}</h3>
						<p class="single-product-pricing"><span>Per Kg</span> ${{ $product->price }}</p>
						<p>{{ $product->description }}</p>
						<div class="single-product-form">
							<form action="index.html">
								<input type="number" placeholder="0">
							</form><form action="{{ route('cart.add') }}" method="POST">
@csrf

<input type="hidden" name="id" value="{{ $product->id }}">
<input type="hidden" name="name" value="{{ $product->name }}">
<input type="hidden" name="price" value="{{ $product->price }}">
<input type="hidden" name="image" value="{{ $product->image_url }}">

<a href="#" onclick="this.closest('form').submit();" class="cart-btn">
<i class="fas fa-shopping-cart"></i> Add to Cart
</a>

</form>
							<p><strong>Categorie: </strong>{{ $product->category->name }}</p>
						</div>
						<h4>Share:</h4>
						<ul class="product-share">
							<li><a href=""><i class="fab fa-facebook-f"></i></a></li>
							<li><a href=""><i class="fab fa-twitter"></i></a></li>
							<li><a href=""><i class="fab fa-google-plus-g"></i></a></li>
							<li><a href=""><i class="fab fa-linkedin"></i></a></li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end single product -->

	<!-- more products -->
	<div class="more-products mb-150">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 offset-lg-2 text-center">
					<div class="section-title">	
						<h3><span class="orange-text">Related</span> Products</h3>
						<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aliquid, fuga quas itaque eveniet beatae optio.</p>
					</div>
				</div>
			</div>
			<div class="row">
				@foreach ( $product->category->products->where('id', '!=', $product->id)->take(3) as $relatedProduct )
					
					
				
				<div class="col-lg-4 col-md-6 text-center">	
					<div class="single-product-item">
						<div class="product-image">
							<a href="{{ $relatedProduct->id }}"><img src="{{ url($relatedProduct->image_url) }}" alt="{{ $relatedProduct->name }}"></a>
						</div>
						<h3>{{ $relatedProduct->name }}</h3>
						<p class="product-price"><span>Per Kg</span> ${{ $relatedProduct->price }}	</p>
							</form><form action="{{ route('cart.add') }}" method="POST">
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
				@endforeach ()


			</div>
		</div>
	</div>
	<!-- end more products -->

	<!-- logo carousel -->
	<div class="logo-carousel-section">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<div class="logo-carousel-inner">
						<div class="single-logo-item">
							<img src="assets/img/company-logos/1.png" alt="">
						</div>
						<div class="single-logo-item">
							<img src="assets/img/company-logos/2.png" alt="">
						</div>
						<div class="single-logo-item">
							<img src="assets/img/company-logos/3.png" alt="">
						</div>
						<div class="single-logo-item">
							<img src="assets/img/company-logos/4.png" alt="">
						</div>
						<div class="single-logo-item">
							<img src="assets/img/company-logos/5.png" alt="">
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end logo carousel -->

    @endsection()