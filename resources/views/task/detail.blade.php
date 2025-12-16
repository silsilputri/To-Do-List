<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $list->name }} - TaskinAja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 0;
        }

        .sidebar {
            width: 280px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            padding: 24px;
            overflow-y: auto;
            z-index: 1000;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .sidebar.active {
            transform: translateX(0);
        }

        .sidebar-header {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px;
            margin-bottom: 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            box-shadow: 0 8px 24px rgba(102, 126, 234, 0.3);
        }

        .sidebar-logo {
            width: 45px;
            height: 45px;
            background: white;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .sidebar-title {
            font-size: 24px;
            font-weight: 900;
            color: white;
        }

        .user-card {
            padding: 18px;
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
            border-radius: 18px;
            margin-bottom: 28px;
        }

        .user-avatar {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 900;
            font-size: 20px;
            margin-bottom: 12px;
        }

        .nav-item {
            padding: 14px 16px;
            margin-bottom: 8px;
            border-radius: 14px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 12px;
            color: #666;
            text-decoration: none;
            font-weight: 700;
        }

        .nav-item.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .main-content {
            margin-left: 280px;
            min-height: 100vh;
            position: relative;
            z-index: 1;
        }

        .top-bar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 20px 36px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        .menu-toggle {
            display: none;
            background: none;
            border: none;
            color: #667eea;
            font-size: 28px;
            cursor: pointer;
        }

        .breadcrumb-custom {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 16px;
            color: #666;
            font-weight: 700;
        }

        .breadcrumb-custom a {
            color: #667eea;
            text-decoration: none;
        }

        .btn-logout {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
            border: none;
            color: white;
            padding: 12px 24px;
            border-radius: 14px;
            font-weight: 700;
            cursor: pointer;
        }

        .content-area {
            padding: 40px;
        }

        .list-banner {
            background: white;
            border-radius: 28px;
            padding: 40px;
            margin-bottom: 40px;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 4px solid transparent;
            background-clip: padding-box;
            position: relative;
        }

        .list-banner::before {
            content: '';
            position: absolute;
            top: -4px;
            left: -4px;
            right: -4px;
            bottom: -4px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            border-radius: 28px;
            z-index: -1;
        }

        .list-banner h3 {
            font-size: 36px;
            font-weight: 900;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 10px;
        }

        .stats-row {
            display: flex;
            gap: 36px;
        }

        .stat-box {
            text-align: center;
        }

        .stat-value {
            font-size: 42px;
            font-weight: 900;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stat-label {
            font-size: 13px;
            color: #666;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .task-input-box {
            background: white;
            border-radius: 24px;
            padding: 32px;
            margin-bottom: 36px;
            box-shadow: 0 10px 36px rgba(0, 0, 0, 0.1);
        }

        .task-input {
            background: #f8f9ff;
            border: 3px solid #e9ecef;
            border-radius: 16px;
            padding: 18px 24px;
            color: #333;
            font-size: 17px;
            width: 100%;
            font-weight: 700;
            transition: all 0.3s;
        }

        .task-input:focus {
            outline: none;
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }

        .btn-add-task {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 18px 40px;
            border-radius: 16px;
            font-size: 17px;
            font-weight: 800;
            cursor: pointer;
            margin-top: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 8px 28px rgba(102, 126, 234, 0.4);
            transition: all 0.3s;
        }

        .btn-add-task:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 36px rgba(102, 126, 234, 0.5);
        }

        .filter-tabs {
            display: flex;
            gap: 16px;
            margin-bottom: 32px;
            background: white;
            padding: 12px;
            border-radius: 20px;
            box-shadow: 0 6px 24px rgba(0, 0, 0, 0.08);
        }

        .filter-tab {
            flex: 1;
            background: transparent;
            border: none;
            color: #666;
            padding: 16px;
            font-size: 16px;
            font-weight: 800;
            cursor: pointer;
            border-radius: 14px;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .filter-tab.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }

        .badge-count {
            background: rgba(255, 255, 255, 0.3);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 13px;
            margin-left: 8px;
            font-weight: 900;
        }

        .filter-tab.active .badge-count {
            background: rgba(255, 255, 255, 0.2);
        }

        .tasks-container {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 28px;
        }

        .task-column {
            transition: all 0.4s;
        }

        .task-column.hidden {
            display: none;
        }

        .task-column.full {
            grid-column: 1 / -1;
        }

        .column-header {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 20px;
            padding: 20px 24px;
            background: white;
            border-radius: 18px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
        }

        .column-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .column-icon.progress {
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
            color: #ff6b6b;
        }

        .column-icon.done {
            background: linear-gradient(135deg, #d4fc79 0%, #96e6a1 100%);
            color: #22c55e;
        }

        .column-title {
            font-size: 18px;
            font-weight: 900;
            color: #333;
        }

        .column-count {
            margin-left: auto;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 900;
        }

        .task-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .task-item {
            background: white;
            border-radius: 18px;
            padding: 24px;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
            border-left: 6px solid #667eea;
        }

        .task-item:hover {
            transform: translateX(8px);
            box-shadow: 0 10px 32px rgba(102, 126, 234, 0.2);
        }

        .task-item.done {
            border-left-color: #22c55e;
            opacity: 0.8;
        }

        .task-item.done .task-text {
            text-decoration: line-through;
            color: #999;
        }

        .task-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
        }

        .task-text {
            font-size: 17px;
            color: #333;
            font-weight: 700;
            flex: 1;
            line-height: 1.6;
        }

        .task-actions {
            display: flex;
            gap: 10px;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .task-item:hover .task-actions {
            opacity: 1;
        }

        .task-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: white;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }

        .task-btn:hover {
            transform: scale(1.15) rotate(5deg);
        }

        .task-btn.delete {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
        }

        .edit-form {
            background: #f8f9ff;
            border-radius: 14px;
            padding: 20px;
            margin-top: 16px;
        }

        .edit-input {
            background: white;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 14px 18px;
            color: #333;
            font-size: 16px;
            width: 100%;
            font-weight: 700;
            margin-bottom: 16px;
        }

        .edit-input:focus {
            outline: none;
            border-color: #667eea;
        }

        .status-options {
            display: flex;
            gap: 20px;
            margin-bottom: 16px;
        }

        .status-option {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
        }

        .status-option input[type="radio"] {
            accent-color: #667eea;
            width: 20px;
            height: 20px;
        }

        .status-option label {
            color: #666;
            font-size: 15px;
            cursor: pointer;
            font-weight: 700;
        }

        .edit-actions {
            display: flex;
            gap: 12px;
        }

        .btn-update {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 800;
            cursor: pointer;
        }

        .btn-cancel {
            background: #e9ecef;
            border: none;
            color: #666;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 800;
            cursor: pointer;
        }

        .alert-custom {
            background: linear-gradient(135deg, #6bcf7f 0%, #4ecca3 100%);
            border: none;
            border-radius: 18px;
            padding: 20px 24px;
            margin-bottom: 28px;
            display: flex;
            align-items: center;
            gap: 16px;
            color: white;
            font-weight: 700;
            box-shadow: 0 6px 24px rgba(107, 207, 127, 0.3);
        }

        .alert-icon {
            font-size: 28px;
        }

        @media (max-width: 992px) {
            .tasks-container {
                grid-template-columns: 1fr;
            }
            
            .sidebar {
                transform: translateX(-100%);
            }

            .main-content {
                margin-left: 0;
            }

            .menu-toggle {
                display: block;
            }

            .list-banner {
                flex-direction: column;
                align-items: flex-start;
                gap: 24px;
            }

            .stats-row {
                width: 100%;
                justify-content: space-around;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">✨</div>
            <h1 class="sidebar-title">TaskinAja</h1>
        </div>

        <div class="user-card">
            <div class="user-avatar">{{ substr(Auth::user()->name, 0, 1) }}</div>
            <div style="font-size: 16px; font-weight: 900; color: #764ba2;">{{ Auth::user()->name }}</div>
            <div style="font-size: 13px; color: rgba(0,0,0,0.6); font-weight: 700;">{{ Auth::user()->email }}</div>
        </div>

        <nav>
            <a href="{{ route('lists.index') }}" class="nav-item active">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>My Lists</span>
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <div class="top-bar">
            <button class="menu-toggle" id="menuToggle">
                <i class="bi bi-list"></i>
            </button>

            <div class="breadcrumb-custom">
                <a href="{{ route('lists.index') }}"><i class="bi bi-house-fill"></i> Lists</a>
                <span>/</span>
                <span>{{ $list->name }}</span>
            </div>

            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>

        <div class="content-area">
            <!-- List Info Banner -->
            <div class="list-banner">
                <div>
                    <h3>{{ $list->name }}</h3>
                    <p style="color: #666; font-size: 16px; font-weight: 700; margin: 0;">{{ $list->description ?: 'Belum ada deskripsi' }}</p>
                </div>
                <div class="stats-row">
                    <div class="stat-box">
                        <div class="stat-value">{{ $totalTasks ?? 0 }}</div>
                        <div class="stat-label">Total</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-value">{{ $notStartedCount ?? 0 }}</div>
                        <div class="stat-label">Progress</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-value">{{ $completedCount ?? 0 }}</div>
                        <div class="stat-label">Done</div>
                    </div>
                </div>
            </div>

            <!-- Success Alert -->
            @if (session('success'))
            <div class="alert-custom">
                <i class="bi bi-check-circle-fill alert-icon"></i>
                <div>
                    <div style="font-size: 18px; margin-bottom: 4px;">Yeay! Berhasil!</div>
                    <div style="font-size: 14px; opacity: 0.9;">{{ session('success') }}</div>
                </div>
            </div>
            @endif

            <!-- Add Task -->
            <div class="task-input-box">
                <form action="{{ route('task.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="id_list" value="{{ $list->id }}">
                    <input type="text" class="task-input" name="task" placeholder="💡 Ketik task baru di sini..." autocomplete="off" required />
                    <button class="btn-add-task" type="submit">
                        <i class="bi bi-plus-circle-fill"></i> Tambahin Task!
                    </button>
                </form>
            </div>

            <!-- Filter Tabs -->
            <div class="filter-tabs">
                <button class="filter-tab active" data-filter="all">
                    Semua <span class="badge-count">{{ $tasks->total() }}</span>
                </button>
                <button class="filter-tab" data-filter="progress">
                    Dikerjain <span class="badge-count">{{ $notStartedCount }}</span>
                </button>
                <button class="filter-tab" data-filter="done">
                    Selesai <span class="badge-count">{{ $completedCount }}</span>
                </button>
            </div>

            <!-- Task Columns -->
            <div class="tasks-container">
                <!-- Progress Column -->
                <div class="task-column" id="progressColumn">
                    <div class="column-header">
                        <div class="column-icon progress">
                            <i class="bi bi-hourglass-split"></i>
                        </div>
                        <span class="column-title">Lagi Dikerjain</span>
                        <span class="column-count">{{ $notStartedCount ?? 0 }}</span>
                    </div>
                    <div class="task-list">
                        @forelse ($tasks as $item)
                            @if ($item->is_done == '0')
                            <div class="task-item">
                                <div class="task-header">
                                    <div class="task-text">{{ $item->task }}</div>
                                    <div class="task-actions">
                                        <button class="task-btn" onclick="toggleEdit('{{ $item->id }}')">
                                            <i class="bi bi-pencil-fill"></i>
                                        </button>
                                        <form action="{{ route('task.destroy', ['id' => $item->id]) }}" method="POST" style="margin: 0;" onsubmit="return confirm('Yakin mau hapus task ini?')">
                                            @csrf
                                            @method('delete')
                                            <button type="submit" class="task-btn delete">
                                                <i class="bi bi-trash3-fill"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                <div class="edit-form" id="edit-{{ $item->id }}" style="display: none;">
                                    <form action="{{ route('task.update', ['id' => $item->id]) }}" method="POST">
                                        @csrf
                                        @method('put')
                                        <input type="text" class="edit-input" name="task" value="{{ $item->task }}" autocomplete="off">
                                        <div class="status-options">
                                            <div class="status-option">
                                                <input type="radio" value="0" name="is_done" id="not-done-{{ $item->id }}" {{ $item->is_done == '0' ? 'checked' : '' }}>
                                                <label for="not-done-{{ $item->id }}">Dikerjain</label>
                                            </div>
                                            <div class="status-option">
                                                <input type="radio" value="1" name="is_done" id="done-{{ $item->id }}" {{ $item->is_done == '1' ? 'checked' : '' }}>
                                                <label for="done-{{ $item->id }}">Selesai</label>
                                            </div>
                                        </div>
                                        <div class="edit-actions">
                                            <button type="submit" class="btn-update">Update!</button>
                                            <button type="button" class="btn-cancel" onclick="toggleEdit('{{ $item->id }}')">Batal</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            @endif
                        @empty
                        @endforelse
                    </div>
                </div>

                <!-- Done Column -->
                <div class="task-column" id="doneColumn">
                    <div class="column-header">
                        <div class="column-icon done">
                            <i class="bi bi-check-circle-fill"></i>
                        </div>
                        <span class="column-title">Udah Kelar</span>
                        <span class="column-count">{{ $completedCount ?? 0 }}</span>
                    </div>
                    <div class="task-list">
                        @forelse ($tasks as $item)
                            @if ($item->is_done == '1')
                            <div class="task-item done">
                                <div class="task-header">
                                    <div class="task-text">{{ $item->task }}</div>
                                    <div class="task-actions">
                                        <form action="{{ route('task.destroy', ['id' => $item->id]) }}" method="POST" style="margin: 0;" onsubmit="return confirm('Yakin mau hapus task ini?')">
                                            @csrf
                                            @method('delete')
                                            <button type="submit" class="task-btn delete">
                                                <i class="bi bi-trash3-fill"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @endif
                        @empty
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        function toggleEdit(id) {
            const el = document.getElementById('edit-' + id);
            el.style.display = el.style.display === 'none' ? 'block' : 'none';
        }

        // sidebar mobile
        document.getElementById('menuToggle')?.addEventListener('click', () => {
            document.getElementById('sidebar').classList.toggle('active');
        });

        const tabs = document.querySelectorAll('.filter-tab');
        const progressColumn = document.getElementById('progressColumn');
        const doneColumn = document.getElementById('doneColumn');

        function resetColumns() {
            [progressColumn, doneColumn].forEach(col => {
                col.classList.remove('hidden', 'full');
            });
        }

        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                tabs.forEach(t => t.classList.remove('active'));
                tab.classList.add('active');

                const filter = tab.dataset.filter;
                resetColumns();

                if (filter === 'progress') {
                    doneColumn.classList.add('hidden');
                    progressColumn.classList.add('full');
                } else if (filter === 'done') {
                    progressColumn.classList.add('hidden');
                    doneColumn.classList.add('full');
                }
            });
        });
    </script>
</body>
</html>