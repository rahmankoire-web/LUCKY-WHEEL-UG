<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Lucky Spin US$ | Admin Dashboard</title>

<style>
* { box-sizing:border-box; }
body {
    margin:0;
    font-family:Arial,sans-serif;
    background:#f3f5fa;
    color:#172033;
}
header {
    background:#111827;
    color:white;
    padding:22px;
}
header h2 { margin:0; }
header p { color:#cbd5e1; margin-bottom:0; }
.container {
    max-width:1200px;
    margin:auto;
    padding:22px;
}
.cards {
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(190px,1fr));
    gap:16px;
}
.card {
    background:white;
    padding:22px;
    border-radius:14px;
    box-shadow:0 3px 12px #0000000d;
}
.card small { color:#64748b; }
.card h2 {
    font-size:27px;
    margin-bottom:0;
    color:#14532d;
    overflow-wrap:anywhere;
}
.section {
    background:white;
    margin-top:25px;
    padding:20px;
    border-radius:14px;
    overflow-x:auto;
}
table {
    width:100%;
    border-collapse:collapse;
    min-width:600px;
}
th,td {
    text-align:left;
    padding:13px;
    border-bottom:1px solid #e5e7eb;
    font-size:14px;
}
th { background:#f8fafc; }
.badge {
    background:#dcfce7;
    color:#166534;
    padding:5px 9px;
    border-radius:20px;
}
.logout {
    color:white;
    background:#dc2626;
    border:0;
    padding:10px 15px;
    border-radius:7px;
    cursor:pointer;
}
.top {
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:12px;
    flex-wrap:wrap;
}
</style>
</head>

<body>

<header>
    <div class="top">
        <div>
            <h2>LUCKY SPIN US$</h2>
            <p>Administrator Control Centre</p>
        </div>

        <form method="POST" action="{{ url('/logout') }}">
            @csrf
            <button class="logout">Logout</button>
        </form>
    </div>
</header>

<div class="container">

<h2>Admin Overview</h2>
<p>Monitor your demo game and player activities.</p>

<div class="cards">

    <div class="card">
        <small>Registered Players</small>
        <h2>{{ number_format($totalPlayers) }}</h2>
    </div>

    <div class="card">
        <small>Total Spins</small>
        <h2>{{ number_format($totalSpins) }}</h2>
    </div>

    <div class="card">
        <small>Virtual Rewards Issued</small>
        <h2>{{ number_format($totalRewards) }} US$</h2>
    </div>

    <div class="card">
        <small>Total Player Balances</small>
        <h2>{{ number_format($totalBalance) }} US$</h2>
    </div>

</div>

<div class="section">
<h3>Registered Players</h3>

<table>
<thead>
<tr>
    <th>ID</th>
    <th>Player</th>
    <th>Email</th>
    <th>Virtual Balance</th>
    <th>Joined</th>
</tr>
</thead>

<tbody>
@forelse($players as $player)
<tr>
    <td>{{ $player->id }}</td>
    <td>{{ $player->name }}</td>
    <td>{{ $player->email }}</td>
    <td>{{ number_format($player->virtual_balance) }} US$</td>
    <td>{{ $player->created_at }}</td>
</tr>
@empty
<tr><td colspan="5">No players registered yet.</td></tr>
@endforelse
</tbody>
</table>
</div>

<div class="section">
<h3>Recent Game History</h3>

<table>
<thead>
<tr>
    <th>Player</th>
    <th>Spin Cost</th>
    <th>Reward</th>
    <th>Result</th>
    <th>Date</th>
</tr>
</thead>

<tbody>
@forelse($history as $spin)
<tr>
    <td>{{ $spin->player_name ?? 'Unknown' }}</td>
    <td>{{ number_format($spin->spin_cost) }} US$</td>
    <td>{{ number_format($spin->reward) }} US$</td>
    <td><span class="badge">{{ $spin->result }}</span></td>
    <td>{{ $spin->created_at }}</td>
</tr>
@empty
<tr><td colspan="5">No game records available.</td></tr>
@endforelse
</tbody>
</table>
</div>

</div>
</body>
</html>
