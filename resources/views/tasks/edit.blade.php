<x-app-layout>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    :root {
        --bg-main: #fdfbf9;
        --bg-card: #ffffff;
        --text-main: #5d5d66;
        --text-muted: #a0a0a5;
        --p-indigo: #eef2ff;
        --p-indigo-text: #818cf8;
        
        /* Palet Pastel Kategori (Serasi dengan Notes) */
        --p-work: #f3e8ff; --p-work-text: #a855f7;
        --p-school: #e0f2fe; --p-school-text: #0ea5e9;
        --p-personal: #ecfdf5; --p-personal-text: #10b981;
        --p-idea: #fffbeb; --p-idea-text: #f59e0b;
    }

    .tp-wrap * { font-family: 'Plus Jakarta Sans', sans-serif; box-sizing: border-box; }
    .tp-wrap { min-height: 100vh; background: var(--bg-main); padding: 40px 20px; display: flex; justify-content: center; align-items: flex-start; }
    
    .tp-container { width: 100%; max-width: 650px; background: #fff; border-radius: 32px; padding: 40px; border: 1px solid #f1f5f9; box-shadow: 0 20px 50px rgba(0,0,0,0.03); }

    .tp-header { margin-bottom: 32px; }
    .tp-back { text-decoration: none; font-size: 11px; color: var(--p-indigo-text); font-weight: 800; letter-spacing: 1px; display: block; margin-bottom: 10px; text-transform: uppercase; }
    .tp-header h1 { font-size: 32px; font-weight: 800; color: var(--text-main); letter-spacing: -1px; margin: 0; }

    .tp-form-group { margin-bottom: 24px; }
    .tp-label { display: block; font-size: 13px; font-weight: 700; color: var(--text-main); margin-bottom: 10px; text-transform: uppercase; letter-spacing: 0.5px; }
    
    .tp-input {
        width: 100%; background: #f9fbff; border: 2px solid #f1f5f9; border-radius: 18px;
        padding: 16px 20px; font-size: 15px; color: var(--text-main); transition: 0.3s;
    }
    .tp-input:focus { outline: none; border-color: var(--p-indigo-text); background: #fff; box-shadow: 0 0 0 4px rgba(129, 140, 248, 0.1); }

    /* Kategori Radio Buttons */
    .tp-cat-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); gap: 12px; margin-top: 5px; }
    .tp-cat-opt { cursor: pointer; position: relative; }
    .tp-cat-opt input { position: absolute; opacity: 0; cursor: pointer; }
    
    .tp-cat-ui { 
        display: block; padding: 12px; text-align: center; border-radius: 15px; 
        font-size: 13px; font-weight: 700; border: 2px solid transparent; transition: 0.2s; 
        background: #f1f5f9; color: var(--text-muted);
    }

    /* Logic Warna saat Terpilih */
    .tp-cat-opt input:checked + .ui-work { background: var(--p-work); color: var(--p-work-text); border-color: var(--p-work-text); }
    .tp-cat-opt input:checked + .ui-school { background: var(--p-school); color: var(--p-school-text); border-color: var(--p-school-text); }
    .tp-cat-opt input:checked + .ui-personal { background: var(--p-personal); color: var(--p-personal-text); border-color: var(--p-personal-text); }
    .tp-cat-opt input:checked + .ui-idea { background: var(--p-idea); color: var(--p-idea-text); border-color: var(--p-idea-text); }

    .tp-btn-save {
        width: 100%; background: var(--p-indigo-text); color: #fff; border: none; padding: 18px;
        border-radius: 20px; font-size: 15px; font-weight: 800; cursor: pointer; transition: 0.3s;
        margin-top: 10px; box-shadow: 0 10px 20px rgba(129, 140, 248, 0.2);
    }
    .tp-btn-save:hover { transform: translateY(-3px); box-shadow: 0 15px 30px rgba(129, 140, 248, 0.3); filter: brightness(1.1); }
</style>

<div class="tp-wrap">
    <div class="tp-container">
        <div class="tp-header">
            <a href="{{ route('tasks.index') }}" class="tp-back">← KEMBALI KE DAFTAR TUGAS</a>
            <h1>Edit Tugas</h1>
        </div>

        <form action="{{ route('tasks.update', $task->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="tp-form-group">
                <label class="tp-label">Judul Tugas</label>
                <input type="text" name="title" class="tp-input" value="{{ old('title', $task->title) }}" required>
            </div>

            <div class="tp-form-group">
                <label class="tp-label">Kategori</label>
                <div class="tp-cat-grid">
                    @php
                        $cats = [
                            'work' => '💼 Kerja',
                            'school' => '🎓 Sekolah',
                            'personal' => '🌿 Pribadi',
                            'idea' => '💡 Ide'
                        ];
                    @endphp
                    @foreach($cats as $val => $label)
                        <label class="tp-cat-opt">
                            <input type="radio" name="category" value="{{ $val }}" {{ (old('category', $task->category) == $val) ? 'checked' : '' }}>
                            <span class="tp-cat-ui ui-{{ $val }}">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="tp-form-group">
                <label class="tp-label">Tenggat Waktu</label>
                <input type="date" name="deadline" class="tp-input" value="{{ old('deadline', $task->due_date) }}">
            </div>

            <div class="tp-form-group">
                <label class="tp-label">Status Saat Ini</label>
                <select name="status" class="tp-input">
                    <option value="pending" {{ (old('status', $task->status) == 'pending') ? 'selected' : '' }}>⏳ Menunggu</option>
                    <option value="in_progress" {{ (old('status', $task->status) == 'in_progress') ? 'selected' : '' }}>🚀 Proses</option>
                    <option value="completed" {{ (old('status', $task->status) == 'completed') ? 'selected' : '' }}>✅ Selesai</option>
                </select>
            </div>

            <button type="submit" class="tp-btn-save">
                SIMPAN PERUBAHAN ✨
            </button>
        </form>
    </div>
</div>

</x-app-layout>