<x-app-layout>

@php
    $recentNotes = $recentNotes ?? collect([]);
    $tasks = $tasks ?? collect([]);
    $total = $total ?? 0;
    $selesai = $selesai ?? 0;
    $belum = $belum ?? 0;
    $progres = $total > 0 ? round(($selesai / $total) * 100) : 0;
    $user = Auth::user();
@endphp

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    :root {
        --bg-main: #fcfaf8;
        --text-main: #4a4a4e; 
        --text-muted: #94a3b8;
        
        /* Palette Pastel */
        --p-work: #f3e8ff; --p-work-text: #a855f7;
        --p-school: #e0f2fe; --p-school-text: #0ea5e9;
        --p-personal: #dcfce7; --p-personal-text: #16a34a;
        --p-idea: #fef9c3; --p-idea-text: #ca8a04;
        --p-urgent: #ffe4e6; --p-urgent-text: #e11d48;
        --p-indigo: #eef2ff; --p-indigo-text: #6366f1;
        --p-gray: #f8fafc; --p-gray-text: #64748b;
    }

    .db-wrap * { font-family: 'Plus Jakarta Sans', sans-serif; box-sizing: border-box; }
    .db-wrap { min-height: 100vh; background: var(--bg-main); padding: 40px 20px; color: var(--text-main); }
    .db-inner { max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: 1fr 350px; gap: 30px; }

    /* Header Hero */
    .db-hero { 
        grid-column: 1 / -1; background: #fff; border-radius: 35px; padding: 30px 40px; 
        border: 1px solid #f1f5f9; box-shadow: 0 10px 30px rgba(0,0,0,0.02); 
        margin-bottom: 10px; display: flex; justify-content: space-between; align-items: center; 
    }
    .db-hero h1 { font-size: 28px; font-weight: 800; letter-spacing: -1px; margin: 0; color: var(--text-main); }

    /* Profil Ikon & Username */
    .header-profile { display: flex; align-items: center; gap: 12px; text-decoration: none; transition: 0.3s; }
    .profile-icon { 
        width: 42px; height: 42px; background: var(--p-indigo); color: var(--p-indigo-text); 
        border-radius: 14px; display: flex; align-items: center; justify-content: center; 
        font-weight: 800; font-size: 16px; border: 1px solid #eef2ff;
    }
    .profile-username { font-weight: 700; font-size: 15px; color: var(--text-main); }

    /* Card Styling */
    .db-card { background: #fff; border-radius: 30px; padding: 30px; border: 1px solid #f1f5f9; margin-bottom: 25px; }
    .db-card-title { font-size: 13px; font-weight: 800; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; text-transform: uppercase; color: var(--text-muted); letter-spacing: 0.5px; }

    /* Task Item Pastel */
    .task-item { 
        display: flex; align-items: center; gap: 15px; padding: 16px; border-radius: 20px; 
        background: var(--p-gray); margin-bottom: 10px; transition: 0.2s;
    }
    .task-item.completed { background: var(--p-personal); opacity: 0.8; }
    .task-circle { width: 10px; height: 10px; border-radius: 50%; background: #cbd5e1; }
    .task-item.completed .task-circle { background: var(--p-personal-text); }

    /* Note Grid */
    .note-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
    .note-card { padding: 25px; border-radius: 25px; text-decoration: none; transition: 0.3s; border: 1px solid rgba(0,0,0,0.01); }
    .note-card:hover { transform: translateY(-5px); box-shadow: 0 12px 20px rgba(0,0,0,0.02); }
    
    .cat-work { background: var(--p-work); color: var(--p-work-text); }
    .cat-school { background: var(--p-school); color: var(--p-school-text); }
    .cat-personal { background: var(--p-personal); color: var(--p-personal-text); }
    .cat-idea { background: var(--p-idea); color: var(--p-idea-text); }
    .cat-urgent { background: var(--p-urgent); color: var(--p-urgent-text); }
    .cat-general { background: var(--p-general); color: var(--p-general-text); }

    /* Stats Box */
    .stat-card { padding: 25px; border-radius: 28px; margin-bottom: 15px; border: 1px solid rgba(0,0,0,0.01); }
    .stat-num { font-size: 30px; font-weight: 800; display: block; }
    .stat-txt { font-size: 11px; font-weight: 700; text-transform: uppercase; opacity: 0.7; }

    /* Buttons Pastel */
    .btn-pastel { 
        display: block; padding: 15px; text-decoration: none; border-radius: 18px; 
        font-weight: 800; font-size: 14px; text-align: center; margin-bottom: 12px; transition: 0.3s;
    }
    .btn-indigo { background: var(--p-indigo); color: var(--p-indigo-text); }
    .btn-indigo:hover { filter: brightness(0.95); }
    .btn-outline { border: 2px solid var(--p-gray); color: var(--p-indigo-text); background: #fff; }
    .btn-outline:hover { background: var(--p-gray); }

    @media (max-width: 992px) { .db-inner { grid-template-columns: 1fr; } }
</style>

<div class="db-wrap">
    <div class="db-inner">
        
        <div class="db-hero">
            <div>
                <h1>To-Do List</h1>
                <p style="margin: 5px 0 0; color: var(--text-muted); font-size: 14px;">Selamat datang, silakan kelola aktivitas Anda.</p>
            </div>
            
            <a href="{{ route('profile.edit') }}" class="header-profile">
                <span class="profile-username">{{ $user->name }}</span>
                <div class="profile-icon">{{ substr($user->name, 0, 1) }}</div>
            </a>
        </div>

        <div class="db-left">
            
            <div class="db-card">
                <div class="db-card-title">
                    <span>Tugas Mendatang</span>
                    <span style="color: var(--p-personal-text); background: var(--p-personal); padding: 4px 12px; border-radius: 10px; font-size: 11px;">{{ $progres }}% Selesai</span>
                </div>
                
                <div class="task-list">
                    @forelse($tasks->take(3) as $task)
                        <div class="task-item {{ $task->status == 'completed' ? 'completed' : '' }}">
                            <div class="task-circle"></div>
                            <span style="font-size: 14px; font-weight: 700; color: var(--text-main); {{ $task->status == 'completed' ? 'text-decoration: line-through; opacity: 0.5;' : '' }}">
                                {{ $task->title }}
                            </span>
                        </div>
                    @empty
                        <p style="font-size: 13px; color: var(--text-muted); text-align: center;">Belum ada tugas.</p>
                    @endforelse
                </div>
                <a href="/tasks" style="display: block; text-align: center; margin-top: 15px; font-size: 12px; font-weight: 800; color: var(--p-indigo-text); text-decoration: none;">Buka Semua Tugas →</a>
            </div>

            <div class="db-card-title">
                <span>Catatan Terakhir</span>
                <a href="/notes" style="text-decoration: none; color: var(--p-indigo-text); font-size: 11px; font-weight: 800;">MENU CATATAN →</a>
            </div>
            <div class="note-grid">
                @forelse($recentNotes as $note)
                    @php
                        $categoryClass = match(strtolower($note->category)) {
                            'kerja', 'work' => 'cat-work',
                            'kuliah', 'school' => 'cat-school',
                            'pribadi', 'personal' => 'cat-personal',
                            'ide', 'idea' => 'cat-idea',
                            'penting', 'urgent' => 'cat-urgent',
                            default => 'cat-general',
                        };
                    @endphp
                    <a href="/notes" class="note-card {{ $categoryClass }}">
                        <div style="font-size: 9px; font-weight: 800; text-transform: uppercase; margin-bottom: 8px; opacity: 0.6; letter-spacing: 0.5px;">
                            {{ $note->category ?? 'General' }}
                        </div>
                        <h4 style="margin: 0 0 8px 0; font-size: 16px; font-weight: 800;">{{ $note->title }}</h4>
                        <p style="font-size: 12px; line-height: 1.5; margin: 0; opacity: 0.8; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                            {{ $note->content }}
                        </p>
                    </a>
                @empty
                    <div style="grid-column: 1/-1; text-align: center; padding: 40px; background: #fff; border-radius: 30px; border: 1px solid #f1f5f9; color: var(--text-muted); font-size: 13px;">
                        Belum ada catatan.
                    </div>
                @endforelse
            </div>
        </div>

        <div class="db-right">
            
            <div class="db-card-title">Statistik Kegiatan</div>
            
            <div class="stat-card" style="background: var(--p-indigo); color: var(--p-indigo-text);">
                <span class="stat-num">{{ $total }}</span>
                <span class="stat-txt">Total Tugas</span>
            </div>

            <div class="stat-card" style="background: var(--p-urgent); color: var(--p-urgent-text);">
                <span class="stat-num">{{ $belum }}</span>
                <span class="stat-txt">Belum Selesai</span>
            </div>

            <div class="db-card" style="margin-top: 15px; padding: 25px;">
                <div class="db-card-title" style="margin-bottom: 15px;">Aksi Cepat</div>
                
                <a href="{{ route('tasks.create') }}" class="btn-pastel btn-indigo">+ Tugas Baru</a>
                
                <a href="{{ route('notes.create') }}" class="btn-pastel btn-indigo">+ Catatan Baru</a>
                
                <form method="POST" action="{{ route('logout') }}" style="margin-top: 20px; border-top: 1px solid #f1f5f9; padding-top: 15px;">
                    @csrf
                    <button type="submit" style="width: 100%; background: none; border: none; color: var(--p-urgent-text); font-weight: 800; font-size: 12px; cursor: pointer;">Keluar Sesi</button>
                </form>
            </div>

        </div>

    </div>
</div>

</x-app-layout>