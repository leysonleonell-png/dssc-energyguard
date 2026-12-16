<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard</title>
</head>
<body>
    <main>
        <h1>EnergyGuard Dashboard</h1>

        @if (session('status'))
            <div role="status">{{ session('status') }}</div>
        @endif

        <p>Signed in as {{ $user->email }}</p>

        <form method="POST" action="{{ route('dashboard.sync') }}">
            @csrf
            <button type="submit">Sync state</button>
        </form>

        <form method="POST" action="{{ route('dashboard.reset') }}">
            @csrf
            <button type="submit">Reset state</button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Sign out</button>
        </form>
    </main>
</body>
</html>
