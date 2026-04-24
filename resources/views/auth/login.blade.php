<x-guest-layout>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    :root {
        --bg-main: #fdfbf9;
        --text-main: #4a4a4e;
        --text-muted: #a0a0a5;
        --p-indigo: #eef2ff;
        --p-indigo-text: #818cf8;
    }

    /* Mengatur Layout Utama agar di Tengah */
    body { background-color: var(--bg-main) !important; }
    
    .login-wrap * { font-family: 'Plus Jakarta Sans', sans-serif; box-sizing: border-box; }
    .login-wrap { 
        min-height: 100vh; 
        display: flex; 
        flex-direction: column; 
        justify-content: center; 
        align-items: center; 
        padding: 20px;
    }

    .login-container { 
        width: 100%; 
        max-width: 450px; 
        background: #fff; 
        border-radius: 35px; 
        padding: 45px; 
        border: 1px solid #f1f5f9; 
        box-shadow: 0 20px 50px rgba(0,0,0,0.03); 
    }

    .login-header { text-align: center; margin-bottom: 35px; }
    .login-header h1 { font-size: 32px; font-weight: 800; color: var(--text-main); letter-spacing: -1.5px; margin: 0; }
    .login-header p { color: var(--text-muted); font-size: 14px; margin-top: 8px; font-weight: 500; }

    /* Form Styling */
    .form-group { margin-bottom: 22px; }
    .form-label { display: block; font-size: 12px; font-weight: 800; color: var(--text-main); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px; }
    
    .form-input {
        width: 100%; background: #f9fbff; border: 2px solid #f1f5f9; border-radius: 16px;
        padding: 14px 20px; font-size: 15px; color: var(--text-main); transition: 0.3s;
    }
    .form-input:focus { outline: none; border-color: var(--p-indigo-text); background: #fff; box-shadow: 0 0 0 4px rgba(129, 140, 248, 0.1); }

    /* Checkbox & Forgot Password */
    .form-options { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
    .remember-me { display: flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 600; color: var(--text-muted); cursor: pointer; }
    .remember-me input { border-radius: 6px; border: 2px solid #f1f5f9; color: var(--p-indigo-text); focus: ring-0; }
    .forgot-link { font-size: 13px; font-weight: 700; color: var(--p-indigo-text); text-decoration: none; }

    /* Button */
    .btn-login {
        width: 100%; background: var(--p-indigo-text); color: #fff; border: none; padding: 16px;
        border-radius: 18px; font-size: 15px; font-weight: 800; cursor: pointer; transition: 0.3s;
        box-shadow: 0 10px 25px rgba(129, 140, 248, 0.25);
    }
    .btn-login:hover { transform: translateY(-3px); filter: brightness(1.1); box-shadow: 0 15px 30px rgba(129, 140, 248, 0.35); }

    /* Register Footer */
    .register-footer { text-align: center; margin-top: 30px; padding-top: 25px; border-top: 1px solid #f1f5f9; }
    .register-footer p { font-size: 14px; color: var(--text-muted); font-weight: 600; }
    .register-link { color: var(--p-indigo-text); font-weight: 800; text-decoration: none; margin-left: 5px; }
    .register-link:hover { text-decoration: underline; }
</style>

<div class="login-wrap">
    <div class="login-container">
        
        <div class="login-header">
            <h1>Selamat Datang</h1>
            <p>Silakan masuk ke akun Anda</p>
        </div>

        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-input" value="{{ old('email') }}" required autofocus placeholder="nama@email.com">
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-input" required placeholder="••••••••">
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="form-options">
                <label class="remember-me">
                    <input type="checkbox" name="remember">
                    <span>Ingat saya</span>
                </label>
                @if (Route::has('password.request'))
                    <a class="forgot-link" href="{{ route('password.request') }}">Lupa sandi?</a>
                @endif
            </div>

            <button type="submit" class="btn-login">
                MASUK SEKARANG ✨
            </button>
        </form>

        <div class="register-footer">
            <p>Belum punya akun? 
                <a href="{{ route('register') }}" class="register-link">Daftar di sini</a>
            </p>
        </div>

    </div>
</div>

</x-guest-layout>