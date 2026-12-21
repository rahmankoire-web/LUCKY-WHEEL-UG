<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Player Management | Lucky Spin UGX</title>

<style>
* {box-sizing:border-box}
body {
    margin:0;
    font-family:Arial,sans-serif;
    background:#f1f5f9;
    color:#172033;
}
header {
    background:#111827;
    color:white;
    padding:22px;
}
.container {
    max-width:1150px;
    margin:auto;
    padding:22px;
}
.panel {
    background:white;
    padding:20px;
    border-radius:13px;
    margin-top:20px;
    overflow-x:auto;
}
input {
    padding:12px;
    border:1px solid #cbd5e1;
    border-radius:7px;
    width:65%;
    max-width:350px;
}
button,.link {
    padding:11px 15px;
    border:0;
    border-radius:7px;
    cursor:pointer;
    text-decoration:none;
    color:white;
    background:#2563eb;
}
.suspend {background:#dc2626}
.activate {background:#15803d}
table {
    width:100%;
    min-width:650px;
    border-collapse:collapse;
}
td,th {
    padding:13px;
    text-align:left;
    border-bottom:1px solid #e5e7eb;
}
th {background:#f8fafc}
.status {
    padding:5px 9px;
    border-radius:15px;
    font-size:12px;
}
.active {background:#dcfce7;color:#166534}
.inactive {background:#fee2e2;color:#991b1b}
.message {
    padding:12px;
    background:#dcfce7;
    margin-top:15px;
    border-radius:7px;
}
.error {background:#fee2e2;color:#991b1b}
.pagination {margin-top:20px}
form.inline {display:inline}
</style>
</head>

<body>

<header>
    <h2>LUCKY SPIN UGX</h2>
    <p>Administrator | Player Management</p>
</header>

<div class="container">

    <h2>Registered Players</h2>
    <p>Manage and monitor player accounts.</p>

    <a class="link" href="{{ route('admin.dashboard') }}">
        Back to Admin Dashboard
    </a>

    @if(session('success'))
        <div class="message">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="message error">{{ session('error') }}</div>
    @endif

    <div class="panel">

        <form method="GET" action="{{ route('admin.players') }}">
            <input
                type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Search player name or email"
            >
            <button type="submit">Search</button>
            <a class="link" href="{{ route('admin.players') }}">Reset</a>
        </form>

    </div>

    <div class="panel">

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Player Name</th>
                    <th>Email Address</th>
                    <th>Virtual Balance</th>
                    <th>Account Status</th>
                    <th>Account Type</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

            @forelse($players as $player)
                <tr>
                    <td>{{ $player->id }}</td>
                    <td>{{ $player->name }}</td>
                    <td>{{ $player->email }}</td>

                    <td>
                        {{ number_format($player->virtual_balance) }} UGX
                    </td>

                    <td>
                        @if($player->is_suspended)
                            <span class="status inactive">Suspended</span>
                        @else
                            <span class="status active">Active</span>
                        @endif
                    </td>

                    <td>
                        {{ $player->is_admin ? 'Administrator' : 'Player' }}
                    </td>

                    <td>
                        @if(!$player->is_admin)
                            <form class="inline"
                                  method="POST"
                                  action="{{ route('admin.players.toggle', $player->id) }}">
                                @csrf

                                @if($player->is_suspended)
                                    <button class="activate" type="submit">
                                        Reactivate
                                    </button>
                                @else
                                    <button class="suspend" type="submit">
                                        Suspend
                                    </button>
                                @endif
                            </form>
                        @else
                            Protected
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No players found.</td>
                </tr>
            @endforelse

            </tbody>
        </table>

        <div class="pagination">
            {{ $players->links() }}
        </div>

    </div>

</div>

</body>
</html>
