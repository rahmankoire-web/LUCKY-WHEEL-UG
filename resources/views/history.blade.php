<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Game History | Lucky Spin UGX</title>
<style>
body{margin:0;background:#0c1030;color:white;font-family:Arial}
header{text-align:center;padding:20px;background:#1c1647}
h1{color:#ffcf32}
main{max-width:800px;margin:auto;padding:20px}
.card{background:#1b2050;border-radius:15px;padding:18px}
table{width:100%;border-collapse:collapse}
td,th{padding:13px 6px;text-align:left;border-bottom:1px solid #41416b;font-size:13px}
.green{color:#65e6a1}
a{color:#ffdb38}
.pagination{display:flex;justify-content:space-between;margin-top:20px}
.pagination a{padding:10px;background:#39316c;border-radius:8px;text-decoration:none}
small{color:#ccc}
</style>
</head>
<body>
<header>
<h1>👑 LUCKY SPIN UGX</h1>
<p>MY GAME HISTORY</p>
</header>

<main>
<div class="card">
<h2>Game Transactions</h2>
<p><small>Your recorded virtual spins and rewards.</small></p>

<table>
<thead>
<tr>
<th>Date</th>
<th>Spin Cost</th>
<th>Reward</th>
</tr>
</thead>
<tbody>
@forelse($spins as $spin)
<tr>
<td>{{ $spin->created_at->format('d M Y H:i') }}</td>
<td>UGX {{ number_format($spin->spin_cost) }}</td>
<td class="green">UGX {{ number_format($spin->reward) }}</td>
</tr>
@empty
<tr>
<td colspan="3">No game transactions recorded yet.</td>
</tr>
@endforelse
</tbody>
</table>

<div class="pagination">
@if($spins->previousPageUrl())
<a href="{{ $spins->previousPageUrl() }}">Previous</a>
@else
<span></span>
@endif

<span>Page {{ $spins->currentPage() }} of {{ $spins->lastPage() }}</span>

@if($spins->nextPageUrl())
<a href="{{ $spins->nextPageUrl() }}">Next</a>
@endif
</div>

<p><a href="/dashboard">← Back to Dashboard</a></p>
<p><a href="/">← Return to Game</a></p>
</div>
</main>
<div style="text-align:center; padding:20px; background:#f8f8f8; margin-top:40px;"><p style="font-size:12px; color:#888;">Demo Game - No Real Money</p><a href="/admin" style="display:inline-block; background:#111; color:#fff; padding:10px 20px; border-radius:8px; text-decoration:none; font-weight:bold;">Admin Dashboard</a></div></body>
</html>
