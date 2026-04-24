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
    
    .auth-wrap * { font-family: 'Plus Jakarta Sans', sans-serif; box-sizing: border-box; }
    .auth-wrap { 
        min-height: 100vh; 
        display: flex; 
        flex-direction: column; 
        justify-content: center; 
        align-items: center; 
        padding: 40px 20px;
    }

    .auth-container { 
        width: 100%; 
        max-width: 480px; 
        background: #fff; 
        border-radius: 35px; 
        padding: 45px; 
        border: 1px solid #f1f5f9; 
        box-shadow: 0 20px 50px rgba(0,0,0,0.03); 
    }

    .auth-header { text-align: center; margin-bottom: 35px; }
    .auth-header h1 { font-size: 32px; font-weight: 800; color: var(--text-main); letter-spacing: -1.5px; margin: 0; }
    .auth-header p { color: var(--text-muted); font-size: 14px; margin-top: 8px; font-weight: 500; }

    /* Form Styling */
    .form-group { margin-bottom: 20px; }
    .form-label { display: block; font-size: 12px; font-weight: 800; color: var(--text-main); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px; }
    
    .form-input {
        width: 100%; background: #f9fbff; border: 2px solid #f1f5f9; border-radius: 16px;
        padding: 14px 20px; font-size: 15px; color: var(--text-main); transition: 0.3s;
    }
    .form-input:focus { outline: none; border-color: var(--p-indigo-text); background: #fff; box-shadow: 0 0 0 4px rgba(129, 140, 248, 0.1); }

    /* Button */
    .btn-auth {
        width: 100%; background: var(--p-indigo-text); color: #fff; border: none; padding: 16px;
        border-radius: 18px; font-size: 15px; font-weight: 800; cursor: pointer; transition: 0.3s;
        box-shadow: 0 10px 25px rgba(129, 140, 248, 0.25);
        margin-top: 10px;
    }
    .btn-auth:hover { transform: translateY(-3px); filter: brightness(1.1); box-shadow: 0 15px 30px rgba(129, 140, 248, 0.35); }

    /* Footer */
    .auth-footer { text-align: center; margin-top: 30px; padding-top: 25px; border-top: 1px solid #f1f5f9; }
    .auth-footer p { font-size: 14px; color: var(--text-muted); font-weight: 600; }
    .auth-link { color: var(--p-indigo-text); font-weight: 800; text-decoration: none; margin-left: 5px; }
    .auth-link:hover { text-decoration: underline; }
</style>

<div class="auth-wrap">
    <div class="auth-container">
        
        <div class="auth-header">
            <h1>Buat Akun</h1>
            <p>Mulai kelola tugas Anda hari ini</p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" class="form-input" value="{{ old('name') }}" required autofocus placeholder="Masukkan nama Anda">
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-input" value="{{ old('email') }}" required placeholder="nama@email.com">
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-input" required placeholder="Minimal 8 karakter">
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="form-group">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-input" required placeholder="Ulangi password">
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <button type="submit" class="btn-auth">
                DAFTAR SEKARANG ✨
            </button>
        </form>

        <div class="auth-footer">
            <p>Sudah punya akun? 
                <a href="{{ route('login') }}" class="auth-link">Masuk di sini</a>
            </p>
        </div>

    </div>
</div>

</x-guest-layout>