<x-app-layout>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    :root {
        --bg-main: #fdfbf9;
        --text-main: #4a4a4e;
        --text-muted: #a0a0a5;
        --p-indigo-text: #818cf8;
        --p-danger-text: #ef4444;
    }

    .tp-wrap * { font-family: 'Plus Jakarta Sans', sans-serif; box-sizing: border-box; }
    .tp-wrap { min-height: 100vh; background: var(--bg-main); padding: 60px 20px; display: flex; justify-content: center; align-items: flex-start; }
    
    /* Container Ramping */
    .tp-container { width: 100%; max-width: 600px; }

    /* Header Horizontal */
    .tp-hero-mini { 
        display: flex; 
        align-items: center; 
        justify-content: center; 
        gap: 15px; /* Jarak antara tombol dan judul */
        margin-bottom: 40px; 
    }
    
    /* Tombol Kembali Segitiga */
    .tp-back-btn { 
        display: inline-flex; align-items: center; justify-content: center;
        width: 38px; height: 38px; background: #fff; border-radius: 12px;
        color: var(--p-indigo-text); text-decoration: none; border: 1px solid #f1f5f9;
        transition: 0.2s;
    }
    .tp-back-btn:hover { background: var(--p-indigo-text); color: #fff; transform: translateX(-3px); }

    .tp-hero-mini h1 { font-size: 30px; font-weight: 800; color: var(--text-main); letter-spacing: -1px; margin: 0; }

    /* Card Styling */
    .tp-card { 
        background: #fff; border-radius: 28px; padding: 35px; 
        border: 1px solid #f1f5f9; box-shadow: 0 15px 35px rgba(0,0,0,0.02); 
        margin-bottom: 24px; 
    }

    /* Form Elements */
    .tp-card input {
        width: 100%; background: #f9fbff; border: 2px solid #f1f5f9; border-radius: 14px;
        padding: 12px 18px; font-size: 14px; margin-top: 6px; transition: 0.3s;
    }
    .tp-card input:focus { outline: none; border-color: var(--p-indigo-text); background: #fff; }
    .tp-card label { font-size: 12px; font-weight: 700; color: var(--text-main); text-transform: uppercase; }

    /* Tombol Simpan */
    .tp-card button {
        background: var(--p-indigo-text) !important; color: #fff !important; border: none !important; 
        padding: 10px 20px !important; border-radius: 12px !important; font-weight: 800 !important; 
        font-size: 13px !important; cursor: pointer; transition: 0.2s; margin-top: 15px;
    }
    .tp-card button:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(129, 140, 248, 0.3); }

    .tp-danger-card { border-top: 5px solid var(--p-danger-text); }
</style>

<div class="tp-wrap">
    <div class="tp-container">
        
        <div class="tp-hero-mini">
            <a href="/dashboard" class="tp-back-btn">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
            </a>
            <h1>Profil Saya</h1>
        </div>

        <div class="tp-card">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="tp-card">
            @include('profile.partials.update-password-form')
        </div>

        <div class="tp-card tp-danger-card">
            @include('profile.partials.delete-user-form')
        </div>

    </div>
</div>

</x-app-layout>