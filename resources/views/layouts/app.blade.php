<!-- resources/views/layouts/app.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Booking System</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f4f4f4; }
        .navbar { background: #333; color: #fff; padding: 1rem 2rem; display: flex; justify-content: space-between; }
        .navbar a, .navbar button { color: #fff; text-decoration: none; margin-left: 1rem; background: none; border: none; cursor: pointer; }
        .container { max-width: 1200px; margin: 2rem auto; padding: 0 1rem; }
        .card { background: #fff; padding: 2rem; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .alert { padding: 1rem; margin-bottom: 1rem; border-radius: 5px; }
        .alert-success { background: #d4edda; color: #155724; }
        .alert-error { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <div class="navbar">
        <div>Booking System</div>
        <div>
            <a href="{{ route('bookings.create') }}">Create</a>
            <a href="{{ route('bookings.index') }}">My Bookings</a>
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button>Logout</button>
            </form>
        </div>
    </div>
    <div class="container">
        @yield('content')
    </div>
</body>
</html>