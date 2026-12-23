<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Register - Lucky Spin UGX</title>
<style>
body{background:#10133e;color:white;font-family:Arial;padding:20px}
.box{max-width:420px;margin:45px auto;background:#ffffff18;padding:25px;border-radius:18px}
h1{color:#ffd52a;text-align:center}
input{width:100%;padding:14px;margin:9px 0;box-sizing:border-box;border:0;border-radius:8px}
button{width:100%;padding:15px;background:#ffca28;border:0;border-radius:8px;font-weight:bold}
a{color:#ffda42}.error{color:#ff9999}
</style>
</head>
<body>
<div class="box">
<h1>👑 Create Account</h1>

@if($errors->any())
<div class="error">
@foreach($errors->all() as $error)
<p>{{ $error }}</p>
@endforeach
</div>
@endif

<form method="POST" action="/register">
@csrf
<input name="name" placeholder="Full name" value="{{ old('name') }}" required>
<input type="email" name="email" placeholder="Email address" value="{{ old('email') }}" required>
<input type="password" name="password" placeholder="Password (8 characters minimum)" required>
<input type="password" name="password_confirmation" placeholder="Confirm password" required>
<button type="submit">CREATE ACCOUNT</button>
</form>

<p>Already registered? <a href="/login">Login</a></p>
<a href="/">Back to homepage</a>
</div>
<div style="text-align:center; padding:20px; background:#f8f8f8; margin-top:40px;"><p style="font-size:12px; color:#888;">Demo Game - No Real Money</p><a href="/admin" style="display:inline-block; background:#111; color:#fff; padding:10px 20px; border-radius:8px; text-decoration:none; font-weight:bold;">Admin Dashboard</a></div></body>
</html>
