<x-app-layout>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    :root {
        --bg-main: #fdfbf9;
        --bg-card: #ffffff;
        --text-main: #4a4a4e;
        --text-muted: #a0a0a5;
        --p-purple:   #f3e8ff; --p-purple-text:   #a855f7;
        --p-school:   #e0f2fe; --p-school-text:   #0ea5e9;
        --p-personal: #ecfdf5; --p-personal-text: #10b981;
        --p-idea:     #fffbeb; --p-idea-text:     #f59e0b;
        --p-indigo:   #eef2ff; --p-indigo-text:   #818cf8;
    }

    .tp-wrap * { font-family: 'Plus Jakarta Sans', sans-serif; box-sizing: border-box; }
    .tp-wrap { min-height: 100vh; background: var(--bg-main); padding: 32px 28px 100px; color: var(--text-main); }
    .tp-inner { max-width: 1100px; margin: 0 auto; }

    /* HERO */
    .tp-hero { background: #fff; border-radius: 32px; padding: 40px; display: flex; align-items: center; justify-content: space-between; margin-bottom: 30px; border: 1px solid #f1f5f9; box-shadow: 0 10px 30px rgba(0,0,0,0.02); }
    .tp-back-link { text-decoration: none; font-size: 11px; color: var(--p-indigo-text); font-weight: 800; letter-spacing: 1px; display: block; margin-bottom: 10px; text-transform: uppercase; }
    .tp-hero h1 { font-size: 40px; font-weight: 800; margin: 0; letter-spacing: -1px; }
    .tp-hero-badges { display: flex; gap: 10px; margin-top: 14px; }
    .tp-hero-badge { padding: 7px 16px; border-radius: 12px; font-size: 12px; font-weight: 700; background: var(--p-indigo); color: var(--p-indigo-text); }

    /* GRID */
    .tp-grid { display: grid; grid-template-columns: 1fr 320px; gap: 30px; }
    .tp-card { background: var(--bg-card); border-radius: 28px; padding: 28px; border: 1px solid #f1f5f9; margin-bottom: 24px; }

    /* CATEGORY FILTER */
    .tp-cats { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 24px; }
    .tp-cat { padding: 10px 22px; border-radius: 16px; font-size: 13px; font-weight: 700; text-decoration: none; transition: 0.2s; background: #fff; color: var(--text-muted); border: 1px solid #f1f5f9; }
    .tp-cat:hover { border-color: var(--p-indigo-text); color: var(--p-indigo-text); background: var(--p-indigo); }
    .tp-cat.on-all      { background: var(--p-indigo);   color: var(--p-indigo-text);   border-color: var(--p-indigo-text); }
    .tp-cat.on-work     { background: var(--p-purple);   color: var(--p-purple-text);   border-color: var(--p-purple-text); }
    .tp-cat.on-school   { background: var(--p-school);   color: var(--p-school-text);   border-color: var(--p-school-text); }
    .tp-cat.on-personal { background: var(--p-personal); color: var(--p-personal-text); border-color: var(--p-personal-text); }
    .tp-cat.on-idea     { background: var(--p-idea);     color: var(--p-idea-text);     border-color: var(--p-idea-text); }

    /* PROGRESS */
    .tp-progress-wrap { background: #f8fafc; border-radius: 20px; padding: 16px 20px; margin-bottom: 24px; display: flex; align-items: center; gap: 16px; }
    .tp-progress-bar-wrap { flex: 1; height: 6px; background: #f1f5f9; border-radius: 10px; overflow: hidden; }
    .tp-progress-bar { height: 100%; background: linear-gradient(90deg, var(--p-indigo-text), #a78bfa); border-radius: 10px; transition: width 0.5s; }
    .tp-progress-text { font-size: 12px; font-weight: 700; color: var(--text-muted); white-space: nowrap; }

    /* TASK ITEMS */
    .tp-task-list { display: flex; flex-direction: column; gap: 14px; }
    .tp-task-item { border-radius: 24px; padding: 20px 24px; display: flex; align-items: center; justify-content: space-between; transition: 0.2s; gap: 16px; }
    .tp-task-item:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(0,0,0,0.06); }
    .tp-task-item.is-done { opacity: 0.5; }

    .item-work     { background: var(--p-purple);   color: var(--p-purple-text); }
    .item-school   { background: var(--p-school);   color: var(--p-school-text); }
    .item-personal { background: var(--p-personal); color: var(--p-personal-text); }
    .item-idea     { background: var(--p-idea);     color: var(--p-idea-text); }
    .item-default  { background: var(--p-indigo);   color: var(--p-indigo-text); }

    .tp-task-info { flex: 1; min-width: 0; }
    .tp-task-info h4 { margin: 6px 0 0; font-size: 17px; font-weight: 800; color: inherit; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .tp-task-info h4.done { text-decoration: line-through; opacity: 0.5; }
    .tp-task-meta { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
    .tp-badge { padding: 3px 10px; border-radius: 8px; font-size: 10px; font-weight: 800; background: rgba(255,255,255,0.4); color: inherit; text-transform: uppercase; }
    .tp-status-badge { font-size: 10px; font-weight: 700; opacity: 0.75; }
    .tp-due { font-size: 11px; font-weight: 700; opacity: 0.7; margin-top: 6px; display: block; }

    /* Checkbox */
    .btn-check { width: 32px; height: 32px; border-radius: 10px; border: 2px solid currentColor; background: transparent; color: inherit; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: 0.2s; flex-shrink: 0; padding: 0; }
    .btn-check.active { background: currentColor; }
    .btn-check svg { display: none; }
    .btn-check.active svg { display: block; stroke: #fff; }

    /* Actions */
    .tp-task-actions { display: flex; gap: 8px; align-items: center; flex-shrink: 0; }
    .tp-btn-action { width: 36px; height: 36px; border-radius: 12px; display: flex; align-items: center; justify-content: center; background: rgba(255,255,255,0.4); color: inherit; border: none; text-decoration: none; transition: 0.2s; cursor: pointer; font-size: 14px; }
    .tp-btn-action:hover { background: rgba(255,255,255,0.7); }

    /* CALENDAR */
    .calendar-widget { text-align: center; }
    .calendar-header { font-weight: 800; font-size: 14px; margin-bottom: 15px; text-transform: uppercase; color: var(--p-indigo-text); }
    .calendar-days { display: grid; grid-template-columns: repeat(7, 1fr); gap: 4px; }
    .day-name { font-size: 10px; font-weight: 700; color: var(--text-muted); padding-bottom: 6px; }
    .day-num { font-size: 12px; padding: 7px 0; border-radius: 10px; font-weight: 600; color: var(--text-main); position: relative; }
    .day-num.active { background: var(--p-indigo-text); color: #fff; }
    .day-num.muted { color: #e2e8f0; }
    
    /* Dot Dateline */
    .day-dot { position: absolute; bottom: 4px; left: 50%; transform: translateX(-50%); width: 4px; height: 4px; background: #ff4d4d; border-radius: 50%; }
    .day-num.active .day-dot { background: #fff; }

    /* FAB */
    .tp-fab { position: fixed; bottom: 36px; right: 36px; width: 64px; height: 64px; background: var(--p-indigo-text); color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 32px; text-decoration: none; box-shadow: 0 10px 30px rgba(129,140,248,0.35); z-index: 99; transition: 0.3s; }
    .tp-fab:hover { transform: scale(1.1) rotate(90deg); }

    .tp-toast { position: fixed; top: 24px; left: 50%; transform: translateX(-50%); background: #2d1b69; color: #fff; padding: 11px 28px; border-radius: 20px; font-size: 13px; font-weight: 700; box-shadow: 0 4px 20px rgba(0,0,0,0.15); z-index: 200; animation: tIn .3s ease, tOut .3s ease 2.7s forwards; }
    @keyframes tIn  { from{opacity:0;top:8px} to{opacity:1;top:24px} }
    @keyframes tOut { to{opacity:0} }

    .tp-empty { text-align: center; padding: 60px 20px; color: var(--text-muted); }
    .tp-empty-icon { font-size: 48px; margin-bottom: 12px; }
</style>

<div class="tp-wrap">
<div class="tp-inner">

    @if(session('success'))
        <div class="tp-toast">{{ session('success') }}</div>
    @endif

    <div class="tp-hero">
        <div>
            <a href="/dashboard" class="tp-back-link">← Dashboard</a>
            <h1>Daftar Tugas</h1>
            <div class="tp-hero-badges">
                <div class="tp-hero-badge">✔ {{ $selesai ?? 0 }} selesai</div>
                <div class="tp-hero-badge">⏳ {{ $belum ?? 0 }} belum</div>
            </div>
        </div>
        <div style="text-align:right;">
            <span style="font-size:40px;font-weight:800;color:var(--p-indigo-text);display:block;line-height:1;">{{ now()->format('d') }}</span>
            <span style="font-weight:700;text-transform:uppercase;font-size:13px;color:var(--text-muted);">{{ now()->format('M Y') }}</span>
        </div>
    </div>

    <div class="tp-grid">
    <div class="tp-left">

        @php
            $activeCategory = request('category', 'all');
            $catLabels = [
                'all'      => '🗂 Semua',
                'work'     => '💼 Kerja',
                'school'   => '🎓 Sekolah',
                'personal' => '🌿 Pribadi',
                'idea'     => '💡 Ide',
            ];
        @endphp
        <div class="tp-cats">
            @foreach($catLabels as $key => $label)
                <a href="{{ route('tasks.index', array_merge(request()->except('category'), ['category' => $key])) }}"
                   class="tp-cat {{ $activeCategory === $key ? 'on-'.$key : '' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        @if(($total ?? 0) > 0)
        <div class="tp-progress-wrap">
            <div class="tp-progress-bar-wrap">
                <div class="tp-progress-bar" style="width: {{ ($selesai / max($total,1)) * 100 }}%"></div>
            </div>
            <span class="tp-progress-text">{{ $selesai }}/{{ $total }} selesai</span>
        </div>
        @endif

        <div class="tp-task-list">
            @forelse($tasks as $task)
                @php
                    $cat      = $task->category ?? 'default';
                    $catValid = in_array($cat, ['work','school','personal','idea']) ? $cat : 'default';
                    $catLabels2 = ['work'=>'💼 Kerja','school'=>'🎓 Sekolah','personal'=>'🌿 Pribadi','idea'=>'💡 Ide'];
                    $statusLabel = match($task->status) {
                        'completed'   => '✅ Selesai',
                        'in_progress' => '🚀 Proses',
                        default       => '⏳ Menunggu',
                    };
                @endphp

                <div class="tp-task-item item-{{ $catValid }} {{ $task->status === 'completed' ? 'is-done' : '' }}">
                    <div class="tp-task-info">
                        <div class="tp-task-meta">
                            <span class="tp-badge">{{ $catLabels2[$catValid] ?? strtoupper($catValid) }}</span>
                            <span class="tp-status-badge">{{ $statusLabel }}</span>
                        </div>
                        <h4 class="{{ $task->status === 'completed' ? 'done' : '' }}">{{ $task->title }}</h4>
                        @if($task->due_date)
                            <span class="tp-due">🗓️ {{ \Carbon\Carbon::parse($task->due_date)->format('d M Y') }}</span>
                        @endif
                    </div>

                    <div class="tp-task-actions">
                        <form action="{{ route('tasks.toggle', $task) }}" method="POST">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn-check {{ $task->status === 'completed' ? 'active' : '' }}">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                            </button>
                        </form>
                        <a href="/tasks/{{ $task->id }}/edit" class="tp-btn-action" title="Edit">✏️</a>
                        <form action="/tasks/{{ $task->id }}" method="POST" style="display:contents">
                            @csrf @method('DELETE')
                            <button type="submit" class="tp-btn-action" onclick="return confirm('Hapus tugas ini?')">×</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="tp-empty">
                    <div class="tp-empty-icon">🏖️</div>
                    <div style="font-weight:700;">Semua tugas sudah beres!</div>
                </div>
            @endforelse
        </div>
    </div>

    <div class="tp-right">
        {{-- Calendar with Dots --}}
        <div class="tp-card calendar-widget">
            <div class="calendar-header">{{ now()->format('F Y') }}</div>
            <div class="calendar-days">
                @foreach(['S','M','S','R','K','J','S'] as $d)
                    <div class="day-name">{{ $d }}</div>
                @endforeach
                @php
                    $start       = now()->startOfMonth()->dayOfWeek;
                    $start       = $start === 0 ? 6 : $start - 1;
                    $daysInMonth = now()->daysInMonth;
                    $todayNum    = (int) now()->format('d');
                    
                    // Ambil daftar tanggal tenggat bulan ini
                    $datelines = \App\Models\Task::whereMonth('due_date', now()->month)
                                    ->whereYear('due_date', now()->year)
                                    ->pluck('due_date')
                                    ->map(fn($date) => (int) \Carbon\Carbon::parse($date)->format('d'))
                                    ->unique()
                                    ->toArray();
                @endphp
                @for($i = 0; $i < $start; $i++)
                    <div class="day-num muted"></div>
                @endfor
                @for($d = 1; $d <= $daysInMonth; $d++)
                    <div class="day-num {{ $d === $todayNum ? 'active' : '' }}">
                        {{ $d }}
                        @if(in_array($d, $datelines))
                            <div class="day-dot"></div>
                        @endif
                    </div>
                @endfor
            </div>
        </div>

        {{-- Kategori count --}}
        <div class="tp-card">
            <h3 style="font-size:11px;font-weight:800;color:var(--text-muted);text-transform:uppercase;letter-spacing:1px;margin:0 0 14px;">Ringkasan Kategori</h3>
            @php
                $catInfo = [
                    'work'     => ['icon'=>'💼','label'=>'Kerja',   'bg'=>'var(--p-purple)',  'color'=>'var(--p-purple-text)'],
                    'school'   => ['icon'=>'🎓','label'=>'Sekolah', 'bg'=>'var(--p-school)',  'color'=>'var(--p-school-text)'],
                    'personal' => ['icon'=>'🌿','label'=>'Pribadi', 'bg'=>'var(--p-personal)','color'=>'var(--p-personal-text)'],
                    'idea'     => ['icon'=>'💡','label'=>'Ide',     'bg'=>'var(--p-idea)',    'color'=>'var(--p-idea-text)'],
                ];
                $allTasks = \App\Models\Task::all();
            @endphp
            <div style="display:flex;flex-direction:column;gap:8px;">
                @foreach($catInfo as $key => $info)
                    @php $count = $allTasks->where('category', $key)->count(); @endphp
                    <a href="{{ route('tasks.index', ['category' => $key]) }}"
                       style="display:flex;align-items:center;justify-content:space-between;padding:10px 14px;border-radius:14px;background:{{ $info['bg'] }};color:{{ $info['color'] }};text-decoration:none;">
                        <span style="font-weight:700;font-size:13px;">{{ $info['icon'] }} {{ $info['label'] }}</span>
                        <span style="font-weight:800;font-size:13px;background:rgba(255,255,255,0.5);padding:2px 10px;border-radius:20px;">{{ $count }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
    </div>

</div>
</div>

<a href="/tasks/create" class="tp-fab">+</a>

<script>
    setTimeout(() => {
        const t = document.querySelector('.tp-toast');
        if (t) t.style.opacity = '0';
    }, 3000);
</script>

</x-app-layout>