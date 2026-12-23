<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Lucky Spin UGX</title>

<style>
*{box-sizing:border-box}
body{
 margin:0;font-family:Arial,sans-serif;
 background:linear-gradient(145deg,#10133e,#28145b,#071c42);
 color:white;text-align:center;min-height:100vh;
}
header{padding:25px 12px}
h1{color:#ffd52a;font-size:34px;margin:5px}
header p{color:#d5d5ef}
.container{max-width:480px;margin:auto;padding:12px}
.wallet{
 background:#ffffff15;border:1px solid #ffffff35;
 border-radius:16px;padding:18px;margin:10px 0 25px;
}
.wallet small{color:#ddd}
.balance{font-size:30px;color:#ffd52a;font-weight:bold;margin-top:8px}
.wheel-wrap{position:relative;width:min(310px,85vw);margin:25px auto}
.pointer{
 position:absolute;top:-13px;left:50%;transform:translateX(-50%);
 z-index:3;width:0;height:0;
 border-left:17px solid transparent;
 border-right:17px solid transparent;
 border-top:35px solid white;
}
#wheel{
 width:100%;aspect-ratio:1;border-radius:50%;
 border:9px solid #fbd34b;
 background:conic-gradient(
 #ed3655 0deg 60deg,
 #f5bd20 60deg 120deg,
 #2586ee 120deg 180deg,
 #25b879 180deg 240deg,
 #8b55ed 240deg 300deg,
 #e76a25 300deg 360deg
 );
 box-shadow:0 0 25px #0009;
 transition:transform 4s cubic-bezier(.12,.75,.12,1);
 position:relative;
}
#wheel span{
 position:absolute;font-weight:bold;font-size:14px;
 color:white;text-shadow:1px 2px 3px black;
 left:50%;top:50%;transform-origin:0 0;
}
#wheel span:nth-child(1){transform:rotate(30deg) translate(82px,-8px)}
#wheel span:nth-child(2){transform:rotate(90deg) translate(82px,-8px)}
#wheel span:nth-child(3){transform:rotate(150deg) translate(82px,-8px)}
#wheel span:nth-child(4){transform:rotate(210deg) translate(82px,-8px)}
#wheel span:nth-child(5){transform:rotate(270deg) translate(82px,-8px)}
#wheel span:nth-child(6){transform:rotate(330deg) translate(82px,-8px)}
button{
 background:linear-gradient(90deg,#ffcf24,#ff9c13);
 border:0;border-radius:12px;padding:17px 55px;
 font-size:19px;font-weight:bold;color:#24123d;
 cursor:pointer;margin:15px;
}
button:disabled{opacity:.5}
#message{
 background:#ffffff15;padding:15px;border-radius:12px;
 min-height:50px;margin:15px 0;color:#ffdf55;
}
.note{font-size:12px;color:#c6c6dc;margin:25px}
</style>
</head>

<body>

<nav style="padding:15px;text-align:center;background:#ffffff15">
@if(auth()->check())
<a href="/dashboard" style="color:#ffdb38;margin:10px">MY ACCOUNT</a>
<form method="POST" action="/logout" style="display:inline">
@csrf
<button type="submit">LOG OUT</button>
</form>
@else
<a href="/login" style="color:#ffdb38;margin:10px">LOGIN</a>
<a href="/register" style="color:#ffdb38;margin:10px">REGISTER</a>
@endif
</nav>

<header>
<h1>👑 LUCKY SPIN UGX</h1>
<p>Spin for fun. Win virtual rewards!</p>
</header>

<div class="container">

<div class="wallet">
<small>YOUR VIRTUAL WALLET</small>
<div class="balance" id="balance">UGX {{ number_format($balance ?? session("demo_balance", 10000)) }}</div>
<small>Each spin costs UGX 100 virtual credits</small>
</div>

<div class="wheel-wrap">
<div class="pointer"></div>
<div id="wheel">
<span>0</span>
<span>50</span>
<span>100</span>
<span>200</span>
<span>500</span>
<span>1000</span>
</div>
</div>

<div style="text-align:center;margin:14px 0;">
<div style="color:#fbbf24;font-weight:bold;letter-spacing:1px;margin-bottom:8px;">PLACE YOUR BET</div>
<div style="display:flex;gap:8px;justify-content:center;flex-wrap:wrap;">
<button type="button" class="bet-btn" onclick="setBet(500,this)" style="padding:10px 14px;border:2px solid #fbbf24;border-radius:10px;background:#1a1a1a;color:#fff;font-weight:bold;cursor:pointer;">UGX 500</button>
<button type="button" class="bet-btn" onclick="setBet(1000,this)" style="padding:10px 14px;border:2px solid #fbbf24;border-radius:10px;background:#fbbf24;color:#000;font-weight:bold;cursor:pointer;">UGX 1,000</button>
<button type="button" class="bet-btn" onclick="setBet(2000,this)" style="padding:10px 14px;border:2px solid #fbbf24;border-radius:10px;background:#1a1a1a;color:#fff;font-weight:bold;cursor:pointer;">UGX 2,000</button>
<button type="button" class="bet-btn" onclick="setBet(5000,this)" style="padding:10px 14px;border:2px solid #fbbf24;border-radius:10px;background:#1a1a1a;color:#fff;font-weight:bold;cursor:pointer;">UGX 5,000</button>
<button type="button" class="bet-btn" onclick="setBet(10000,this)" style="padding:10px 14px;border:2px solid #fbbf24;border-radius:10px;background:#1a1a1a;color:#fff;font-weight:bold;cursor:pointer;">UGX {{ number_format($balance ?? session('demo_balance', 10000)) }}</button>
</div>
<div id="bet-display" style="margin-top:8px;color:#fff;font-size:14px;">Selected Bet: <b style="color:#fbbf24;">UGX 1,000</b></div>
<input type="hidden" id="bet_hidden" name="bet_amount" value="1000">
<script>
function setBet(amount, btn){
  document.getElementById('bet_hidden').value = amount;
  document.getElementById('bet-display').innerHTML = 'Selected Bet: <b style="color:#fbbf24;">UGX ' + amount.toLocaleString() + '</b>';
  document.querySelectorAll('.bet-btn').forEach(b => { b.style.background='#1a1a1a'; b.style.color='#fff'; });
  btn.style.background='#fbbf24'; btn.style.color='#000';
}
</script>
</div>
<button id="spinButton" onclick="spin()">🎯 SPIN NOW</button>

<div id="message">
Welcome! Try your first virtual spin.
</div>

<p class="note">
DEMO ONLY — All balances and rewards are virtual.
No real money deposits or withdrawals.
</p>

</div>

<script>
let rotation = 0;
let busy = false;

async function spin(){
 if(busy)return;

 busy=true;
 const button=document.getElementById('spinButton');
 const wheel=document.getElementById('wheel');
 const message=document.getElementById('message');

 button.disabled=true;
 message.textContent='Spinning... Good luck!';

 try{
  const response=await fetch('/spin',{
   method:'POST',
   headers:{
    'Content-Type':'application/json',
    'X-CSRF-TOKEN':document.querySelector(
     'meta[name="csrf-token"]'
    ).content,
    'Accept':'application/json'
   },
   body:JSON.stringify({})
  });

  const data=await response.json();

  if(!response.ok)throw new Error(
   data.message || 'Unable to spin.'
  );

  rotation += 1440 + Math.random()*360;
  wheel.style.transform=`rotate(${rotation}deg)`;

  setTimeout(()=>{
   document.getElementById('balance').textContent=
    'UGX '+Number(data.balance).toLocaleString();

   message.textContent=data.message;
   button.disabled=false;
   busy=false;
  },4100);

 }catch(error){
  message.textContent=error.message;
  button.disabled=false;
  busy=false;
 }
}
</script>
<div style="text-align:center; padding:20px; background:#f8f8f8; margin-top:40px;"><p style="font-size:12px; color:#888;">Demo Game - No Real Money</p><a href="/admin" style="display:inline-block; background:#111; color:#fff; padding:10px 20px; border-radius:8px; text-decoration:none; font-weight:bold;">Admin Dashboard</a></div></body>
</html>
