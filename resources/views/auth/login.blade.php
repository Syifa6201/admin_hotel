<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>Hotel Admin Login</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="stylesheet"
href="{{ asset('assets/css/login.css') }}">

</head>

<body>

<div class="login-wrapper">

<div class="login-card">

<div class="login-left">

<div class="brand">

<i class="bi bi-buildings-fill"></i>

<h2>Hotel Admin</h2>

<p>

Hotel Booking Management System

</p>

</div>

<img src="{{ asset('assets/images/hotel-login.png') }}"
class="login-image">

</div>

<div class="login-right">

<h3>

Welcome Back

</h3>

<p>

Silakan login untuk melanjutkan.

</p>

<form method="POST"
action="{{ route('login') }}">

@csrf

<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
required
autocomplete="email">

</div>

<div class="mb-4">

<label>Password</label>

<input
type="password"
name="password"
class="form-control"
required
autocomplete="current-password">

</div>

<div class="form-check mb-4">

<input
class="form-check-input"
type="checkbox"
name="remember">

<label class="form-check-label">

Remember Me

</label>

</div>

<button
class="btn btn-primary w-100">

<i class="bi bi-box-arrow-in-right"></i>

Login

</button>

</form>

</div>

</div>

</div>

</body>

</html>