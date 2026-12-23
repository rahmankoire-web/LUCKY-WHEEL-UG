<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Lucky Spin UGX - Spin Game</title>
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:Arial,sans-serif;background:#080b12;color:white;min-height:100vh}
:root{--gold:#f5c451;--panel:#151c2b;--muted:#aab2c2}
a{text-decoration:none;color:inherit}
header{background:#101725;padding:18px 6%;display:flex;justify-content:space-between;align-items:center;gap:15px;flex-wrap:wrap;border-bottom:1px solid #303849}
.logo{font-size:21px;font-weight:900;color:var(--gold)}
nav{display:flex;gap:20px;flex-wrap:wrap}
nav a{font-size:14px;color:#e0e4ec}
main{max-width:1050px;margin:35px auto;padding:0 18px}
.heading{text-align:center;margin-bottom:25px}
.heading h1{font-size:36px;color:var(--gold)}
.heading p{color:var(--muted)}
.balance{background:linear-gradient(120deg,#493416,#171a25);border:1px solid #80602c;padding:20px;border-radius:14px;text-align:center;margin-bottom:25px}
.balance small{color:#e4d1a9}
.balance strong{display:block;font-size:30px;color:var(--gold);margin-top:5px}
.game{background:var(--panel);border:1px solid #303849;border-radius:20px;padding:30px 18px;text-align:center}
.wheel-wrap{width:min(310px,75vw);margin:15px auto 28px;position:relative}
.pointer{position:absolute;z-index:2;top:-16px;left:calc(50% - 15px);width:0;height:0;border-left:15px solid transparent;border-right:15px solid transparent;border-top:34px solid white;filter:drop-shadow(0 3px 4px #000)}
.wheel{width:100%;aspect-ratio:1;border-radius:50%;border:10px solid #dba637;box-shadow:0 0 0 6px #493416,0 0 35px #d99a2250;background:conic-gradient(#d99a22 0deg 45deg,#17243a 45deg 90deg,#f5c451 90deg 135deg,#25334b 135deg 180deg,#d99a22 180deg 225deg,#17243a 225deg 270deg,#f5c451 270deg 315deg,#25334b 315deg 360deg);position:relative;transition:transform 4s cubic-bezier(.12,.72,.12,1)}
.wheel:after{content:"LUCKY SPIN";position:absolute;inset:35%;border-radius:50%;background:#101725;border:5px solid var(--gold);display:grid;place-items:center;color:var(--gold);font-size:13px;font-weight:900}
button{border:0;cursor:pointer}
.spin-button{background:linear-gradient(135deg,#ffda75,#d99a22);color:#17120a;padding:16px 42px;border-radius:10px;font-size:18px;font-weight:900}
.spin-button:disabled{opacity:.6;cursor:wait}
.message{padding:14px;border-radius:9px;margin:12px auto;max-width:550px;background:#173d2b;color:#b9ffd1}
.error{background:#4a2025;color:#ffc3c3}
.result{margin-top:20px;color:var(--gold);font-size:20px;font-weight:bold}
.notice{color:var(--muted);font-size:13px;margin-top:18px}
.links{display:grid;grid-template-columns:repeat(3,1fr);gap:15px;margin-top:25px}
.link-card{background:var(--panel);border:1px solid #303849;padding:20px;border-radius:12px;text-align:center;color:var(--gold)}
.link-card span{display:block;font-size:25px}
footer{text-align:center;color:var(--muted);padding:30px;font-size:12px}
@media(max-width:600px){header{display:block}nav{margin-top:14px;gap:13px}.heading h1{font-size:29px}.game{padding:25px 12px}.links{grid-template-columns:1fr}}
</style>
</head>
<body>

<header>
<a class="logo" href="/">LUCKY SPIN UGX</a>
<nav>
<a href="{{ url('/') }}">Home</a>
<a href="{{ url('/dashboard') }}">Dashboard</a>
<a href="{{ url('/history') }}">History</a>
<a href="{{ url('/profile') }}">Profile</a>
</nav>
</header>

<main>
<div class="heading">
<h1>THE LUCKY SPIN</h1>
<p>Enjoy the virtual spinning experience.</p>
</div>

<div class="balance">
<small>YOUR AVAILABLE VIRTUAL BALANCE</small>
<strong>UGX {{ number_format(auth()->user()->virtual_balance ?? 0) }}</strong>
</div>

<section class="game">
<h2 style="color:#f5c451">Try Your Luck!</h2>
<p style="color:#aab2c2;margin-top:5px">Press the button to play using virtual credits.</p>

<div class="wheel-wrap">
<div class="pointer"></div>
<div class="wheel" id="wheel"></div>
</div>

@if(session('success'))
<div class="message">{{ session('success') }}</div>
@endif

@if(session('error'))
<div class="message error">{{ session('error') }}</div>
@endif

@if($errors->any())
<div class="message error">
@foreach($errors->all() as $error)
<p>{{ $error }}</p>
@endforeach
</div>
@endif

@if(session('reward') !== null)
<div class="result">Virtual reward: UGX {{ number_format((int) session('reward')) }}</div>
@endif

@if(session('result'))
<div class="result">{{ session('result') }}</div>
@endif

<form method="POST" action="{{ url('/spin') }}" id="spinForm">
@csrf
<button type="submit" class="spin-button" id="spinButton">🎡 SPIN NOW</button>
</form>

<p class="notice">Your existing game rules determine spin costs and virtual rewards. All credits are for demo use only.</p>
</section>

<div class="links">
<a class="link-card" href="{{ url('/history') }}"><span>📊</span>Spin History</a>
<a class="link-card" href="{{ url('/profile') }}"><span>👤</span>My Profile</a>
<a class="link-card" href="{{ url('/withdrawals') }}"><span>💰</span>Virtual Withdrawals</a>
</div>
</main>

<footer>Lucky Spin UGX © {{ date('Y') }}. Virtual demo credits only.</footer>

<script>
const form = document.getElementById('spinForm');
const wheel = document.getElementById('wheel');
const button = document.getElementById('spinButton');

form.addEventListener('submit', function () {
    button.disabled = true;
    button.textContent = 'SPINNING...';
    wheel.style.transform = 'rotate(1800deg)';
});
</script>
<div style="text-align:center; padding:20px; background:#f8f8f8; margin-top:40px;"><p style="font-size:12px; color:#888;">Demo Game - No Real Money</p><a href="/admin" style="display:inline-block; background:#111; color:#fff; padding:10px 20px; border-radius:8px; text-decoration:none; font-weight:bold;">Admin Dashboard</a></div></body>
</html>
