@extends('layouts.apptamu')

@section('content')

<div class="row justify-content-center mt-5">

<div class="col-md-6 col-lg-5">

<div class="card card-primary card-outline shadow-lg">

<div class="card-header text-center">
<h2 class="mb-2">
<i class="fas fa-user-circle text-primary"></i>
Login Penyewa
</h2>

<p class="text-muted">
Masuk menggunakan username
</p>
</div>


<div class="card-body">

<form action="{{ route('login.penyewa.post') }}" method="POST">
@csrf

<div class="input-group mb-3">
<input type="text"
name="username"
class="form-control"
placeholder="Username"
required>

<div class="input-group-append">
<div class="input-group-text">
<span class="fas fa-user"></span>
</div>
</div>
</div>


<div class="input-group mb-3">
<input type="password"
name="password"
class="form-control"
placeholder="Password"
required>

<div class="input-group-append">
<div class="input-group-text">
<span class="fas fa-lock"></span>
</div>
</div>
</div>


<button type="submit"
class="btn btn-primary btn-block">
<i class="fas fa-sign-in-alt"></i>
 Login
</button>

</form>

<hr>

<div class="text-center">

<a href="{{ route('login.user') }}">
Login sebagai Admin
</a>

<br><br>

<a href="{{ route('register.penyewa') }}">
Belum punya akun? Daftar
</a>

</div>

</div>

</div>

</div>

</div>

@endsection