<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Admin Masjid TV</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; box-sizing: border-box; margin: 0; padding: 0; }
        body { background: #f0fdfa; min-height: 100vh; display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden; }
        body::before { content: ''; position: absolute; top: -50%; left: -50%; width: 200%; height: 200%; background: radial-gradient(circle at 30% 50%, rgba(20, 184, 166, 0.08) 0%, transparent 50%), radial-gradient(circle at 70% 50%, rgba(13, 148, 136, 0.06) 0%, transparent 50%); animation: bgPulse 8s ease-in-out infinite; }
        @keyframes bgPulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.6; } }
        .login-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 1rem; padding: 2.5rem; width: 100%; max-width: 420px; box-shadow: 0 4px 24px rgba(0,0,0,0.06); position: relative; z-index: 1; animation: slideUp 0.5s ease-out; }
        @keyframes slideUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        .logo-wrap { text-align: center; margin-bottom: 2rem; }
        .logo-icon { width: 3.5rem; height: 3.5rem; background: linear-gradient(135deg, #0d9488, #14b8a6); border-radius: 0.75rem; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 1rem; }
        h1 { font-size: 1.5rem; font-weight: 800; color: #1e293b; text-align: center; margin-bottom: 0.25rem; }
        .subtitle { font-size: 0.85rem; color: #64748b; text-align: center; margin-bottom: 2rem; }
        .form-group { margin-bottom: 1.25rem; }
        label { display: block; font-size: 0.8rem; font-weight: 600; color: #475569; margin-bottom: 0.4rem; text-transform: uppercase; letter-spacing: 0.025em; }
        input[type="email"], input[type="password"] { width: 100%; padding: 0.7rem 1rem; background: #fff; border: 1px solid #e2e8f0; border-radius: 0.5rem; color: #1e293b; font-size: 0.9rem; transition: all 0.2s; outline: none; }
        input:focus { border-color: #14b8a6; box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.1); }
        input::placeholder { color: #94a3b8; }
        .remember-row { display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem; }
        .remember-row label { margin: 0; text-transform: none; font-weight: 400; font-size: 0.85rem; display: flex; align-items: center; gap: 0.5rem; cursor: pointer; color: #64748b; }
        .remember-row input[type="checkbox"] { width: 1rem; height: 1rem; accent-color: #0d9488; }
        .btn-login { width: 100%; padding: 0.75rem; background: linear-gradient(135deg, #0d9488, #14b8a6); color: white; border: none; border-radius: 0.5rem; font-size: 0.95rem; font-weight: 700; cursor: pointer; transition: all 0.2s; }
        .btn-login:hover { background: linear-gradient(135deg, #14b8a6, #2dd4bf); transform: translateY(-1px); box-shadow: 0 4px 20px rgba(13, 148, 136, 0.25); }
        .error-msg { background: rgba(239, 68, 68, 0.08); border: 1px solid rgba(239, 68, 68, 0.2); color: #dc2626; padding: 0.6rem 0.875rem; border-radius: 0.5rem; font-size: 0.85rem; margin-bottom: 1.25rem; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="logo-wrap">
            <div class="logo-icon">
                <svg width="24" height="24" fill="white" viewBox="0 0 24 24"><path d="M12 2L2 7v10l10 5 10-5V7L12 2zm0 2.18L19.35 7.5 12 10.82 4.65 7.5 12 4.18z"/></svg>
            </div>
            <h1>Masjid TV</h1>
            <p class="subtitle">Masuk ke Admin Panel</p>
        </div>

        @if($errors->any())
            <div class="error-msg">
                @foreach($errors->all() as $error)
                    {{ $error }}
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login') }}">
            @csrf
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="admin@masjid.com" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
            </div>

            <div class="remember-row">
                <label>
                    <input type="checkbox" name="remember"> Ingat saya
                </label>
            </div>

            <button type="submit" class="btn-login">Masuk</button>
        </form>
    </div>
</body>
</html>
