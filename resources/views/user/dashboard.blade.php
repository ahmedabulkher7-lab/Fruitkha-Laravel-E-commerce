    @extends('layouts.app')

@section('content')

<div class="container">

<h2>Welcome {{ auth()->user()->name }}</h2>

<div class="row mt-4">

<div class="col-md-4">
<div class="card p-3">
<h4>My Profile</h4>
<p>{{ auth()->user()->email }}</p>

<a href="{{ route('profile.edit') }}">Edit Profile</a>
</div>
</div>

<div class="col-md-4">
<div class="card p-3">
<h4>My Orders</h4>

<p>You can track your orders here</p>

<a href="{{ route('my.orders') }}">View Orders</a>
</div>
</div>

<div class="col-md-4">
<div class="card p-3">
<h4>Logout</h4>

<form method="POST" action="{{ route('logout') }}">
@csrf
<button class="btn btn-danger">Logout</button>
</form>

</div>
</div>

</div>

</div>

@endsection