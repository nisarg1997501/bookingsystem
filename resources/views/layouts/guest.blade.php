<!DOCTYPE html>
<html>
<head>
    <title>Booking System</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: Arial, sans-serif; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .auth-box { 
            background: #fff; 
            padding: 2rem; 
            border-radius: 10px; 
            width: 400px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        .auth-box h2 { text-align: center; margin-bottom: 1.5rem; }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-weight: bold; }
        .form-group input, .form-group select { 
            width: 100%; 
            padding: 0.75rem; 
            border: 1px solid #ddd; 
            border-radius: 5px; 
        }
        .btn { 
            width: 100%; 
            padding: 0.75rem; 
            background: #667eea; 
            color: #fff; 
            border: none; 
            border-radius: 5px; 
            cursor: pointer; 
            font-size: 1rem;
        }
        .btn:hover { background: #5568d3; }
        .text-center { text-align: center; margin-top: 1rem; }
        .text-center a { color: #667eea; }
        .alert { padding: 1rem; margin-bottom: 1rem; border-radius: 5px; }
        .alert-success { background: #d4edda; color: #155724; }
        .alert-error { background: #f8d7da; color: #721c24; }
        .error { color: red; font-size: 0.875rem; margin-top: 0.25rem; }
    </style>
</head>
<body>
    <div class="auth-box">
        @yield('content')
    </div>
</body>
</html>