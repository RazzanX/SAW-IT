<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Saw-It</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; min-height: 100vh; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #1B5E20 0%, #2E7D32 40%, #4CAF50 70%, #81C784 100%); position: relative; overflow: hidden; }
        body::before { content: ''; position: absolute; width: 600px; height: 600px; border-radius: 50%; background: rgba(255,255,255,.04); top: -200px; right: -100px; }
        body::after { content: ''; position: absolute; width: 400px; height: 400px; border-radius: 50%; background: rgba(255,255,255,.03); bottom: -150px; left: -100px; }
        .login-card { background: rgba(255,255,255,.95); backdrop-filter: blur(20px); border-radius: 20px; padding: 48px 40px; width: 420px; max-width: 90vw; box-shadow: 0 25px 60px rgba(0,0,0,.2); position: relative; z-index: 1; animation: fadeUp .5s; }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .login-brand { text-align: center; margin-bottom: 32px; }
        .login-brand .icon { font-size: 3rem; margin-bottom: 8px; }
        .login-brand h1 { font-size: 1.8rem; color: #1B5E20; font-weight: 700; }
        .login-brand p { color: #666; font-size: .85rem; margin-top: 4px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-size: .85rem; font-weight: 500; margin-bottom: 6px; color: #333; }
        .form-group input { width: 100%; padding: 12px 16px; border: 2px solid #e0e0e0; border-radius: 10px; font-size: .95rem; font-family: inherit; transition: all .2s; }
        .form-group input:focus { outline: none; border-color: #2E7D32; box-shadow: 0 0 0 3px rgba(46,125,50,.12); }
        .form-error { color: #e53e3e; font-size: .8rem; margin-top: 5px; }
        .remember { display: flex; align-items: center; gap: 8px; margin-bottom: 24px; }
        .remember input { accent-color: #2E7D32; }
        .remember label { font-size: .85rem; color: #555; cursor: pointer; }
        .btn-login { width: 100%; padding: 13px; background: linear-gradient(135deg, #2E7D32, #4CAF50); color: #fff; border: none; border-radius: 10px; font-size: 1rem; font-weight: 600; font-family: inherit; cursor: pointer; transition: all .2s; }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(46,125,50,.3); }
        .alert-error { background: #fff5f5; border: 1px solid #fecaca; color: #e53e3e; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: .85rem; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-brand">
            <div class="icon">🌴</div>
            <h1>Saw-It</h1>
            <p>Sistem Monitoring & Pencatatan Sawit</p>
        </div>

        @if($errors->any())
            <div class="alert-error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Masukkan password" required>
            </div>
            <div class="remember">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember">Ingat saya</label>
            </div>
            <button type="submit" class="btn-login">Masuk</button>
        </form>
    </div>
</body>
</html>
