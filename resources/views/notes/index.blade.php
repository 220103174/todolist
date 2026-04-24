<x-app-layout>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    :root {
        --bg-main: #fdfbf9;
        --bg-card: #ffffff;
        --text-main: #4a4a4e;
        --text-muted: #a0a0a5;
        
        /* Palet Pastel Kategori */
        --p-purple:   #f3e8ff; --p-purple-text:   #a855f7;
        --p-school:   #e0f2fe; --p-school-text:   #0ea5e9;
        --p-personal: #ecfdf5; --p-personal-text: #10b981;
        --p-idea:     #fffbeb; --p-idea-text:     #f59e0b;
        --p-indigo:   #eef2ff; --p-indigo-text:   #818cf8;
    }

    .tp-wrap * { font-family: 'Plus Jakarta Sans', sans-serif; box-sizing: border-box; }
    .tp-wrap { min-height: 100vh; background: var(--bg-main); padding: 32px 28px 100px; color: var(--text-main); }
    .tp-inner { max-width: 1100px; margin: 0 auto; }

    /* HERO HEADER DENGAN PADDING EXTRA (Senada dengan Task) */
    .tp-hero { 
        background: #fff; 
        border-radius: 32px; 
        padding: 45px; /* Padding luas sesuai permintaan */
        display: flex; 
        align-items: center; 
        justify-content: space-between; 
        margin-bottom: 35px; 
        border: 1px solid #f1f5f9; 
        box-shadow: 0 10px 30px rgba(0,0,0,0.02); 
    }
    .tp-back-link { text-decoration: none; font-size: 11px; color: var(--p-indigo-text); font-weight: 800; letter-spacing: 1px; display: block; margin-bottom: 12px; text-transform: uppercase; }
    .tp-hero h1 { font-size: 42px; font-weight: 800; margin: 0; letter-spacing: -1.5px; line-height: 1; }
    .tp-hero-badge { display: inline-block; padding: 8px 16px; border-radius: 14px; font-size: 12px; font-weight: 700; background: var(--p-indigo); color: var(--p-indigo-text); margin-top: 18px; }

    /* CATEGORY FILTER */
    .tp-cats { display: flex; gap: 12px; flex-wrap: wrap; margin-bottom: 35px; }
    .tp-cat { 
        padding: 14px 28px; border-radius: 20px; font-size: 14px; font-weight: 700; 
        text-decoration: none; transition: 0.3s; background: #fff; color: var(--text-muted); 
        border: 1px solid #f1f5f9; 
    }
    .tp-cat:hover { transform: translateY(-3px); box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
    .tp-cat.on-all { background: var(--p-indigo); color: var(--p-indigo-text); border-color: var(--p-indigo-text); }
    .tp-cat.on-work { background: var(--p-purple); color: var(--p-purple-text); border-color: var(--p-purple-text); }
    .tp-cat.on-school { background: var(--p-school); color: var(--p-school-text); border-color: var(--p-school-text); }
    .tp-cat.on-personal { background: var(--p-personal); color: var(--p-personal-text); border-color: var(--p-personal-text); }
    .tp-cat.on-idea { background: var(--p-idea); color: var(--p-idea-text); border-color: var(--p-idea-text); }

    /* GRID NOTES */
    .tp-notes-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 28px; }
    
    .tp-note-card { 
        background: #fff; border-radius: 32px; padding: 30px; 
        border: 1px solid #f1f5f9; transition: 0.4s; 
        position: relative; display: flex; flex-direction: column; min-height: 220px;
    }
    .tp-note-card:hover { transform: translateY(-10px); box-shadow: 0 25px 50px rgba(0,0,0,0.06); }

    /* Indikator Samping & Tombol Silang */
    .note-work { border-left: 10px solid var(--p-purple-text); }
    .note-school { border-left: 10px solid var(--p-school-text); }
    .note-personal { border-left: 10px solid var(--p-personal-text); }
    .note-idea { border-left: 10px solid var(--p-idea-text); }

    .tp-btn-close {
        position: absolute; top: 20px; right: 20px;
        background: transparent; border: none; color: var(--text-muted);
        cursor: pointer; padding: 8px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center; transition: 0.2s;
    }
    .tp-btn-close:hover { background: #fee2e2; color: #ef4444; transform: rotate(90deg); }

    .tp-note-badge { 
        display: inline-block; padding: 6px 14px; border-radius: 12px; 
        font-size: 10px; font-weight: 800; text-transform: uppercase; margin-bottom: 18px;
    }
    .badge-work { background: var(--p-purple); color: var(--p-purple-text); }
    .badge-school { background: var(--p-school); color: var(--p-school-text); }
    .badge-personal { background: var(--p-personal); color: var(--p-personal-text); }
    .badge-idea { background: var(--p-idea); color: var(--p-idea-text); }

    .tp-note-card h3 { font-size: 22px; font-weight: 800; margin: 0 0 14px; color: #2d2d30; padding-right: 30px; }
    .tp-note-card p { font-size: 15px; color: #6b7280; line-height: 1.7; flex-grow: 1; margin-bottom: 25px; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }

    .tp-note-footer { 
        display: flex; justify-content: space-between; align-items: center; 
        padding-top: 20px; border-top: 1px solid #f9fafb;
    }
    .tp-date { font-size: 12px; font-weight: 700; color: var(--text-muted); }
    .tp-btn-edit { 
        font-size: 11px; font-weight: 800; color: var(--p-indigo-text); 
        text-decoration: none; padding: 8px 16px; background: var(--p-indigo); border-radius: 12px;
    }

    .tp-fab { 
        position: fixed; bottom: 40px; right: 40px; width: 68px; height: 68px; 
        background: var(--p-indigo-text); color: #fff; border-radius: 50%; 
        display: flex; align-items: center; justify-content: center; font-size: 34px; 
        text-decoration: none; box-shadow: 0 15px 35px rgba(129, 140, 248, 0.4); z-index: 99; transition: 0.3s; 
    }
</style>

<div class="tp-wrap">
    <div class="tp-inner">
        
        <div class="tp-hero">
            <div>
                <a href="/dashboard" class="tp-back-link">← Dashboard</a>
                <h1>Catatan Saya</h1>
                <div class="tp-hero-badge">📝 {{ $notes->count() }} Koleksi Catatan</div>
            </div>
            <div style="text-align:right;">
                <span style="font-size:45px;font-weight:800;color:var(--p-indigo-text);display:block;line-height:0.9;">{{ now()->format('d') }}</span>
                <span style="font-weight:700;text-transform:uppercase;font-size:14px;color:var(--text-muted);">{{ now()->format('M Y') }}</span>
            </div>
        </div>

        <div class="tp-cats">
            @php
                $activeCat = request('category', 'all');
                $categories = [
                    'all'      => '🗂 Semua',
                    'work'     => '💼 Kerja',
                    'school'   => '🎓 Sekolah',
                    'personal' => '🌿 Pribadi',
                    'idea'     => '💡 Ide'
                ];
            @endphp
            @foreach($categories as $slug => $name)
                <a href="{{ route('notes.index', ['category' => $slug]) }}" 
                   class="tp-cat {{ $activeCat === $slug ? 'on-'.$slug : '' }}">
                    {{ $name }}
                </a>
            @endforeach
        </div>

        <div class="tp-notes-grid">
            @forelse($notes as $note)
                @php $c = $note->category ?? 'idea'; @endphp
                <div class="tp-note-card note-{{ $c }}">
                    
                    <form action="{{ route('notes.destroy', $note) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" class="tp-btn-close" onclick="return confirm('Hapus catatan?')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                        </button>
                    </form>

                    <div class="tp-note-content">
                        <span class="tp-note-badge badge-{{ $c }}">
                            {{ $categories[$c] ?? $c }}
                        </span>
                        <h3>{{ $note->title }}</h3>
                        <p>{{ $note->content }}</p>
                    </div>

                    <div class="tp-note-footer">
                        <span class="tp-date">🗓️ {{ $note->created_at->format('d M Y') }}</span>
                        <a href="{{ route('notes.edit', $note) }}" class="tp-btn-edit">EDIT</a>
                    </div>
                </div>
            @empty
                <div style="grid-column: 1/-1; text-align: center; padding: 80px; background: #fff; border-radius: 35px; border: 2px dashed #f1f5f9;">
                    <div style="font-size: 50px; margin-bottom: 20px;">✍️</div>
                    <h3 style="font-weight: 800; color: var(--text-main);">Belum ada catatan</h3>
                </div>
            @endforelse
        </div>
    </div>
</div>

<a href="{{ route('notes.create') }}" class="tp-fab">+</a>

</x-app-layout>