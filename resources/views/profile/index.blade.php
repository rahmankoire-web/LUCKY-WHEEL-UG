<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>My Profile - Lucky Spin UGX</title>
<style>
*{box-sizing:border-box}
body{margin:0;font-family:Arial,sans-serif;background:#101827;color:#fff}
header{background:#17243a;padding:18px 6%;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px}
header a{color:#ffd166;text-decoration:none;margin-left:15px}
main{max-width:850px;margin:30px auto;padding:0 16px}
h1{color:#ffd166}
.card{background:#1c2b43;padding:24px;border-radius:15px;margin:20px 0}
input{width:100%;padding:13px;margin:8px 0 16px;border:1px solid #52647d;border-radius:8px;background:#101827;color:white}
label{font-weight:bold}
button{background:#f4b400;color:#171717;border:0;padding:13px 22px;border-radius:8px;font-weight:bold;cursor:pointer}
.balance{font-size:25px;color:#ffd166;font-weight:bold}
.success{background:#164e36;padding:12px;border-radius:8px;color:#b8ffcf}
.error{color:#ff9d9d;font-size:14px;margin-top:-10px;margin-bottom:12px}
small{color:#b8c5d8}
@media(max-width:500px){header{display:block}header nav{margin-top:15px}header a{margin:0 12px 0 0}}
</style>
</head>
<body>
<header>
<strong>LUCKY SPIN UGX</strong>
<nav>
<a href="{{ url('/dashboard') }}">Dashboard</a>
<a href="{{ url('/history') }}">Spin History</a>
<a href="{{ url('/profile') }}">My Profile</a>
</nav>
</header>

<main>
<h1>My Account</h1>
<p>Manage your player information and account security.</p>

@if(session('success'))
<div class="success">{{ session('success') }}</div>
@endif

@if($errors->any())
<div class="card">
<strong>Please correct the following:</strong>
@foreach($errors->all() as $error)
<p class="error">{{ $error }}</p>
@endforeach
</div>
@endif

<div class="card">
<h2>Account Overview</h2>
<p>Virtual balance</p>
<div class="balance">UGX {{ number_format($user->virtual_balance ?? 0) }}</div>
<p><small>Member since: {{ $user->created_at?->format('d M Y') ?? 'Not available' }}</small></p>
</div>

<div class="card">
<h2>Personal Information</h2>
<form method="POST" action="{{ route('profile.update') }}">
@csrf
@method('PUT')

<label>Full name</label>
<input type="text" name="name" value="{{ old('name', $user->name) }}" required>

<label>Email address</label>
<input type="email" name="email" value="{{ old('email', $user->email) }}" required>

<button type="submit">Save Profile</button>
</form>
</div>

<div class="card">
<h2>Change Password</h2>
<form method="POST" action="{{ route('profile.password') }}">
@csrf
@method('PUT')

<label>Current password</label>
<input type="password" name="current_password" required>

<label>New password</label>
<input type="password" name="password" minlength="8" required>

<label>Confirm new password</label>
<input type="password" name="password_confirmation" minlength="8" required>

<button type="submit">Change Password</button>
</form>
</div>
</main>
<div style="text-align:center; padding:20px; background:#f8f8f8; margin-top:40px;"><p style="font-size:12px; color:#888;">Demo Game - No Real Money</p><a href="/admin" style="display:inline-block; background:#111; color:#fff; padding:10px 20px; border-radius:8px; text-decoration:none; font-weight:bold;">Admin Dashboard</a></div></body>
</html>
