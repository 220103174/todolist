<x-app-layout>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    :root {
        --bg-main: #fdfbf9;
        --bg-card: #ffffff;
        --text-main: #4a4a4e;
        --text-muted: #a0a0a5;
        --p-indigo:   #eef2ff; --p-indigo-text:   #818cf8;
        
        /* Palet Pastel Kategori */
        --p-purple:   #f3e8ff; --p-purple-text:   #a855f7;
        --p-school:   #e0f2fe; --p-school-text:   #0ea5e9;
        --p-personal: #ecfdf5; --p-personal-text: #10b981;
        --p-idea:     #fffbeb; --p-idea-text:     #f59e0b;
    }

    .tp-wrap * { font-family: 'Plus Jakarta Sans', sans-serif; box-sizing: border-box; }
    .tp-wrap { min-height: 100vh; background: var(--bg-main); padding: 32px 28px 100px; color: var(--text-main); }
    .tp-inner { max-width: 800px; margin: 0 auto; }

    /* HERO HEADER (Senada dengan Task) */
    .tp-hero { 
        background: #fff; border-radius: 32px; padding: 40px; 
        display: flex; align-items: center; justify-content: space-between; 
        margin-bottom: 30px; border: 1px solid #f1f5f9; box-shadow: 0 10px 30px rgba(0,0,0,0.02); 
    }
    .tp-back-link { text-decoration: none; font-size: 11px; color: var(--p-indigo-text); font-weight: 800; letter-spacing: 1px; display: block; margin-bottom: 10px; text-transform: uppercase; }
    .tp-hero h1 { font-size: 40px; font-weight: 800; margin: 0; letter-spacing: -1px; }

    /* FORM CARD */
    .tp-card { background: #fff; border-radius: 32px; padding: 40px; border: 1px solid #f1f5f9; box-shadow: 0 20px 50px rgba(0,0,0,0.03); }
    
    .tp-form-group { margin-bottom: 28px; }
    .tp-label { display: block; font-size: 13px; font-weight: 800; color: var(--text-main); margin-bottom: 12px; text-transform: uppercase; letter-spacing: 1px; }
    
    .tp-input, .tp-textarea {
        width: 100%; background: #f9fbff; border: 2px solid #f1f5f9; border-radius: 20px;
        padding: 18px 24px; font-size: 16px; color: var(--text-main); transition: 0.3s;
    }
    .tp-input:focus, .tp-textarea:focus { outline: none; border-color: var(--p-indigo-text); background: #fff; box-shadow: 0 0 0 5px rgba(129, 140, 248, 0.08); }
    .tp-textarea { min-height: 180px; resize: vertical; line-height: 1.7; }

    /* CATEGORY PICKER */
    .tp-cat-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 12px; }
    .tp-cat-opt { cursor: pointer; position: relative; }
    .tp-cat-opt input { position: absolute; opacity: 0; }
    
    .tp-cat-ui { 
        display: block; padding: 15px; text-align: center; border-radius: 18px; 
        font-size: 14px; font-weight: 700; border: 2px solid transparent; transition: 0.2s; 
        background: #f8fafc; color: var(--text-muted);
    }
    .tp-cat-opt:hover .tp-cat-ui { transform: translateY(-2px); background: #f1f5f9; }

    /* Warna saat dipilih */
    .tp-cat-opt input:checked + .ui-work { background: var(--p-purple); color: var(--p-purple-text); border-color: var(--p-purple-text); }
    .tp-cat-opt input:checked + .ui-school { background: var(--p-school); color: var(--p-school-text); border-color: var(--p-school-text); }
    .tp-cat-opt input:checked + .ui-personal { background: var(--p-personal); color: var(--p-personal-text); border-color: var(--p-personal-text); }
    .tp-cat-opt input:checked + .ui-idea { background: var(--p-idea); color: var(--p-idea-text); border-color: var(--p-idea-text); }

    /* SAVE BUTTON */
    .tp-btn-save {
        width: 100%; background: var(--p-indigo-text); color: #fff; border: none; padding: 20px;
        border-radius: 22px; font-size: 16px; font-weight: 800; cursor: pointer; transition: 0.3s;
        box-shadow: 0 10px 25px rgba(129, 140, 248, 0.3); margin-top: 10px;
    }
    .tp-btn-save:hover { transform: translateY(-3px); box-shadow: 0 15px 35px rgba(129, 140, 248, 0.4); filter: brightness(1.1); }
</style>

<div class="tp-wrap">
    <div class="tp-inner">
        
        <div class="tp-hero">
            <div>
                <a href="{{ route('notes.index') }}" class="tp-back-link">← Kembali ke Koleksi</a>
                <h1>Buat Catatan</h1>
            </div>
            <div style="text-align:right;">
                <span style="font-size:40px;font-weight:800;color:var(--p-indigo-text);display:block;line-height:1;">{{ now()->format('d') }}</span>
                <span style="font-weight:700;text-transform:uppercase;font-size:13px;color:var(--text-muted);">{{ now()->format('M Y') }}</span>
            </div>
        </div>

        <div class="tp-card">
            <form action="{{ route('notes.store') }}" method="POST">
                @csrf

                <div class="tp-form-group">
                    <label class="tp-label">Judul Catatan</label>
                    <input type="text" name="title" class="tp-input" placeholder="Beri judul ide cemerlangmu..." required autofocus>
                </div>

                <div class="tp-form-group">
                    <label class="tp-label">Pilih Kategori</label>
                    <div class="tp-cat-grid">
                        <label class="tp-cat-opt">
                            <input type="radio" name="category" value="work" required>
                            <span class="tp-cat-ui ui-work">💼 Kerja</span>
                        </label>
                        <label class="tp-cat-opt">
                            <input type="radio" name="category" value="school">
                            <span class="tp-cat-ui ui-school">🎓 Sekolah</span>
                        </label>
                        <label class="tp-cat-opt">
                            <input type="radio" name="category" value="personal">
                            <span class="tp-cat-ui ui-personal">🌿 Pribadi</span>
                        </label>
                        <label class="tp-cat-opt">
                            <input type="radio" name="category" value="idea" checked>
                            <span class="tp-cat-ui ui-idea">💡 Ide</span>
                        </label>
                    </div>
                </div>

                <div class="tp-form-group">
                    <label class="tp-label">Isi Catatan</label>
                    <textarea name="content" class="tp-textarea" placeholder="Tuliskan detail catatan di sini..." required></textarea>
                </div>

                <button type="submit" class="tp-btn-save">
                    SIMPAN CATATAN ✨
                </button>
            </form>
        </div>
    </div>
</div>

</x-app-layout>