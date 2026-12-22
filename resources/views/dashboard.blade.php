<!DOC
<div style="text-align:center;margin:14px 0;">
<div style="color:#fbbf24;font-weight:bold;letter-spacing:1px;margin-bottom:8px;">PLACE YOUR BET</div>
<div style="display:flex;gap:8px;justify-content:center;flex-wrap:wrap;">
<button type="button" class="bet-btn" data-bet="500" onclick="setBet(500,this)" style="padding:10px 14px;border:2px solid #fbbf24;border-radius:10px;background:#1a1a1a;color:#fff;font-weight:bold;cursor:pointer;">UGX 500</button>
<button type="button" class="bet-btn" data-bet="1000" onclick="setBet(1000,this)" style="padding:10px 14px;border:2px solid #fbbf24;border-radius:10px;background:#fbbf24;color:#000;font-weight:bold;cursor:pointer;">UGX 1,000</button>
<button type="button" class="bet-btn" data-bet="2000" onclick="setBet(2000,this)" style="padding:10px 14px;border:2px solid #fbbf24;border-radius:10px;background:#1a1a1a;color:#fff;font-weight:bold;cursor:pointer;">UGX 2,000</button>
<button type="button" class="bet-btn" data-bet="5000" onclick="setBet(5000,this)" style="padding:10px 14px;border:2px solid #fbbf24;border-radius:10px;background:#1a1a1a;color:#fff;font-weight:bold;cursor:pointer;">UGX 5,000</button>
<button type="button" class="bet-btn" data-bet="10000" onclick="setBet(10000,this)" style="padding:10px 14px;border:2px solid #fbbf24;border-radius:10px;background:#1a1a1a;color:#fff;font-weight:bold;cursor:pointer;">UGX 10,000</button>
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
</div>TYP
</form>
</nav>
</header>

<main>
<section class="welcome">
<h1>Welcome
<!-- REFERRAL BOX -->
<div style="background:#FFF3CD;border:2px dashed #FFB300;border-radius:12px;padding:14px;margin:12px 0;text-align:center;">
<b>Invite Friends & Earn</b><br><small>Share your link, get rewarded in demo credits</small><br><br>
<input id="refLink" readonly value="" style="width:100%;padding:8px;border-radius:8px;border:1px solid #ccc;text-align:center;"><br><br>
<button onclick="copyRef()" style="background:#FFB300;border:none;padding:10px 16px;border-radius:20px;font-weight:bold;width:100%;margin-bottom:8px;">Copy Link</button>
<button onclick="shareWhatsApp('group')" style="background:#25D366;color:white;border:none;padding:12px 16px;border-radius:20px;font-weight:bold;width:100%;margin-bottom:8px;">Share to WhatsApp GROUP - Earn UGX 15,000</button>
<button onclick="shareWhatsApp('friend')" style="background:#075E54;color:white;border:none;padding:12px 16px;border-radius:20px;font-weight:bold;width:100%;">Share to FRIEND - Earn UGX 5,000</button>
<p style="font-size:12px;color:#666;margin-top:8px;">Your code: {{ strtoupper(preg_replace('/[^A-Z0-9]/','', auth()->user()->name ?? 'PLAYER')) }}123 | Demo credits only</p>
</div>
<script>
let myName = "{{ auth()->user()->name ?? 'PLAYER' }}";
let cleanName = myName.toUpperCase().replace(/[^A-Z0-9]/g,'');
let myCode = cleanName + '123';
let myLink = window.location.origin + '/?ref=' + myCode;
document.getElementById('refLink').value = myLink;
let params = new URLSearchParams(window.location.search);
if(params.get('ref')){localStorage.setItem('referred_by', params.get('ref'));}
function copyRef(){navigator.clipboard.writeText(document.getElementById('refLink').value); alert('Link copied!');}
function shareWhatsApp(type){
let link=document.getElementById('refLink').value;
let reward=type==='group'?'15,000':'5,000';
let text=type==='group' ? 'Hey group! Join me on Lucky Wheels UG demo! '+link : 'Hey! Join me on Lucky Wheels UG demo! '+link;
fetch('/referral/reward', {method:'POST', headers:{'Content-Type':'application/json','X-CSRF-TOKEN': document.querySelector('meta[name=\"csrf-token\"]') ? document.querySelector('meta[name=\"csrf-token\"]').content : ''}, body: JSON.stringify({type: type})}).then(r=>r.json()).then(data=>{ alert('You earned UGX '+reward+' demo credits! New balance: UGX ' + (data.new_balance || '')); location.reload(); }).catch(e=>{ alert('You earned UGX '+reward+' demo credits!'); });
window.open('https://wa.me/?text='+encodeURIComponent(text));
}
</script>
, {{ auth()->user()->name }}!</h1>
<p>Your Lucky Spin UGX player dashboard.</p>
</section>

<section class="balance">
<small>YOUR VIRTUAL WALLET BALANCE</small>
<h2>UGX {{ number_format(auth()->user()->virtual_balance ?? 0) }}</h2>
<small>Demo credits only — no real-money value.</small>
</section>

<section class="stats">
<div class="stat">
<p>Total Spins</p>
<strong>{{ number_format($totalSpins ?? 0) }}</strong>
</div>

<input type="number" name="bet_amount_custom" placeholder="Or custom bet" min="100" style="margin-top:8px;padding:8px;border-radius:8px;width:180px;text-align:center;" oninput="if(this.value){document.querySelectorAll('input[name=bet_choice]').forEach(r=>r.checked=false);var h=document.getElementById('bet_hidden'); if(h) h.value=this.value;}">
<input type="hidden" id="bet_hidden" name="bet_amount" value="1000">
</div>

<div class="stat">
<p>Total Virtual Rewards</p>
<strong>UGX {{ number_format($totalRewards ?? 0) }}</strong>
</div>
<div class="stat">
<p>Total Virtual Credits Spent</p>
<strong>UGX {{ number_format($totalSpent ?? 0) }}</strong>
</div>
</section>

<h2 style="margin-bottom:15px">Quick Access</h2>
<section class="actions">
<a class="action" href="{{ url('/spin') }}">
<span>🎡</span><strong>Spin Game</strong>
<p class="muted">Open the game</p>
</a>
<a class="action" href="{{ url('/history') }}">
<span>📊</span><strong>Spin History</strong>
<p class="muted">View your game records</p>
</a>
<a class="action" href="{{ url('/profile') }}">
<span>👤</span><strong>My Profile</strong>
<p class="muted">Manage your account</p>
</a>
<a class="action" href="{{ url('/withdrawals') }}">
<span>💰</span><strong>Virtual Withdrawals</strong>
<p class="muted">View demo withdrawal requests</p>
</a>
<a class="action" href="{{ url('/#features') }}">
<span>⭐</span><strong>Game Features</strong>
<p class="muted">Explore Lucky Spin</p>
</a>
<a class="action" href="{{ url('/') }}">
<span>🏠</span><strong>Website Home</strong>
<p class="muted">Return to homepage</p>
</a>
</section>

<section class="panel">
<h2>Recent Spin Activity</h2>
@if(isset($recentSpins) && $recentSpins->count())
<div style="overflow-x:auto">
<table>
<thead>
<tr>
<th>Date</th>
<th>Spin Cost</th>
<th>Virtual Reward</th>
<th>Result</th>
</tr>
</thead>
<tbody>
@foreach($recentSpins as $spin)
<tr>
<td>{{ $spin->created_at?->format('d M Y') }}</td>
<td>UGX {{ number_format($spin->spin_cost ?? 0) }}</td>
<td>UGX {{ number_format($spin->reward ?? 0) }}</td>
<td>{{ $spin->result ?? 'Completed' }}</td>
</tr>
@endforeach
</tbody>
</table>
</div>
@else
<p class="empty">You have no recent spins yet. Visit the game to get started.</p>
@endif
<p style="margin-top:18px"><a href="{{ url('/history') }}" style="color:#f5c451">View all spin history →</a></p>
</section>
</main>

<footer>
Lucky Spin UGX © {{ date('Y') }}. Virtual demo credits only.
</footer>



</body>
</html>E html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Player Dashboard | Lucky Spin UGX</title>
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:Arial,sans-serif;background:#080b12;color:white;line-height:1.6}
:root{--gold:#f5c451;--panel:#151c2b;--muted:#aab2c2}
a{text-decoration:none;color:inherit}
header{background:#101725;padding:18px 6%;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;border-bottom:1px solid #303849}
.logo{font-size:21px;font-weight:900;color:var(--gold)}
nav{display:flex;gap:20px;flex-wrap:wrap;align-items:center}
nav a{font-size:14px;color:#e0e4ec}
nav a:hover{color:var(--gold)}
main{max-width:1150px;margin:35px auto;padding:0 18px}
h1,h2{color:var(--gold)}
.welcome{margin-bottom:28px}
.welcome p,.muted{color:var(--muted)}
.balance{background:linear-gradient(120deg,#493416,#171a25 75%);border:1px solid #80602c;border-radius:18px;padding:30px;margin-bottom:25px}
.balance small{color:#e4d1a9}
.balance h2{font-size:clamp(30px,6vw,45px);margin:8px 0}
.stats{display:grid;grid-template-columns:repeat(3,1fr);gap:17px;margin-bottom:25px}
.stat,.panel{background:var(--panel);border:1px solid #303849;border-radius:14px;padding:22px}
.stat p{color:var(--muted);font-size:14px}
.stat strong{font-size:25px;color:white}
.actions{display:grid;grid-template-columns:repeat(3,1fr);gap:15px;margin-bottom:25px}
.action{display:block;background:#182337;border:1px solid #39465c;padding:20px;border-radius:13px;text-align:center}
.action:hover{border-color:var(--gold);transform:translateY(-2px)}
.action span{display:block;font-size:28px;margin-bottom:7px}
.action strong{color:var(--gold)}
.panel{margin-bottom:25px;overflow-x:auto}
.panel h2{margin-bottom:15px}
table{width:100%;border-collapse:collapse;min-width:450px}
th,td{text-align:left;padding:13px;border-bottom:1px solid #303849}
th{color:var(--gold)}
.empty{color:var(--muted);padding:15px 0}
footer{text-align:center;padding:25px;color:var(--muted);font-size:12px}
@media(max-width:650px){
 header{display:block}
 nav{margin-top:15px;gap:14px}
 .stats{grid-template-columns:1fr}
 .actions{grid-template-columns:1fr}
 main{margin-top:25px}
}
</style>
</head>
<body>

<header>
<a class="logo" href="/">LUCKY SPIN UGX</a>
<nav>
<a href="/">Home</a>
<a href="{{ url('/dashboard') }}">Dashboard</a>
<a href="{{ url('/history') }}">Spin History</a>
<a href="{{ url('/profile') }}">My Profile</a>
<a href="{{ url('/withdrawals') }}">Withdrawals</a>
<form method="POST" action="{{ url('/logout') }}">
@csrf
<button type="submit" style="background:none;border:0;color:#f5c451;cursor:pointer;font-size:14px">Logout</button>
