<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Lists - TaskinAja</title>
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

        .floating-shapes {
            position: fixed;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            pointer-events: none;
            z-index: 0;
        }

        .shape {
            position: absolute;
            opacity: 0.1;
            animation: float 20s infinite ease-in-out;
        }

        .shape-1 {
            width: 80px;
            height: 80px;
            background: #fff;
            border-radius: 50%;
            top: 10%;
            left: 10%;
            animation-delay: 0s;
        }

        .shape-2 {
            width: 60px;
            height: 60px;
            background: #ffd93d;
            border-radius: 20px;
            top: 60%;
            right: 15%;
            animation-delay: 2s;
            transform: rotate(45deg);
        }

        .shape-3 {
            width: 100px;
            height: 100px;
            background: #6bcf7f;
            border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
            bottom: 10%;
            left: 20%;
            animation-delay: 4s;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            25% { transform: translateY(-30px) rotate(5deg); }
            50% { transform: translateY(-60px) rotate(-5deg); }
            75% { transform: translateY(-30px) rotate(3deg); }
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
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }

        .sidebar-title {
            font-size: 24px;
            font-weight: 900;
            color: white;
            letter-spacing: -0.5px;
        }

        .user-card {
            padding: 18px;
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
            border-radius: 18px;
            margin-bottom: 28px;
            box-shadow: 0 4px 16px rgba(252, 182, 159, 0.3);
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
            box-shadow: 0 4px 12px rgba(238, 90, 111, 0.4);
        }

        .nav-item {
            padding: 14px 16px;
            margin-bottom: 8px;
            border-radius: 14px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            gap: 12px;
            color: #666;
            text-decoration: none;
            font-weight: 700;
            font-size: 15px;
        }

        .nav-item:hover {
            background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
            color: #764ba2;
            transform: translateX(8px) scale(1.02);
        }

        .nav-item.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }

        .nav-item i {
            font-size: 22px;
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
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .page-title-top {
            font-size: 22px;
            font-weight: 900;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .btn-logout {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
            border: none;
            color: white;
            padding: 12px 24px;
            border-radius: 14px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 16px rgba(238, 90, 111, 0.3);
        }

        .btn-logout:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(238, 90, 111, 0.5);
        }

        .content-area {
            padding: 40px;
        }

        .page-header {
            margin-bottom: 40px;
            text-align: center;
        }

        .page-title {
            font-size: 48px;
            font-weight: 900;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 12px;
            letter-spacing: -2px;
            animation: slideDown 0.6s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .page-subtitle {
            font-size: 18px;
            color: rgba(0, 0, 0, 0.6);
            font-weight: 600;
        }

        .create-list-card {
            background: white;
            border-radius: 24px;
            padding: 32px;
            margin-bottom: 40px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            border: 3px solid transparent;
            background-clip: padding-box;
            position: relative;
            animation: fadeInUp 0.6s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .create-list-card::before {
            content: '';
            position: absolute;
            top: -3px;
            left: -3px;
            right: -3px;
            bottom: -3px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            border-radius: 24px;
            z-index: -1;
        }

        .form-label {
            font-size: 14px;
            font-weight: 800;
            color: #764ba2;
            margin-bottom: 10px;
            display: block;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .form-control {
            background: #f8f9ff;
            border: 2px solid #e9ecef;
            border-radius: 14px;
            padding: 14px 18px;
            color: #333;
            font-size: 16px;
            width: 100%;
            transition: all 0.3s;
            font-weight: 600;
        }

        .form-control:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            background: white;
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 16px 36px;
            border-radius: 14px;
            font-size: 16px;
            font-weight: 800;
            cursor: pointer;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 6px 24px rgba(102, 126, 234, 0.4);
        }

        .btn-primary-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 32px rgba(102, 126, 234, 0.5);
        }

        .lists-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
            gap: 28px;
        }

        .list-card {
            background: white;
            border-radius: 24px;
            padding: 28px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 28px rgba(0, 0, 0, 0.08);
            animation: fadeInUp 0.6s ease;
        }

        .list-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
        }

        .list-card:hover {
            transform: translateY(-12px) scale(1.02);
            box-shadow: 0 16px 48px rgba(102, 126, 234, 0.3);
        }

        .list-icon {
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 18px;
            box-shadow: 0 6px 20px rgba(252, 182, 159, 0.3);
        }

        .list-icon i {
            font-size: 32px;
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .list-title {
            font-size: 24px;
            font-weight: 900;
            color: #333;
            margin-bottom: 12px;
            letter-spacing: -0.5px;
        }

        .list-description {
            color: #666;
            font-size: 15px;
            margin-bottom: 20px;
            min-height: 45px;
            line-height: 1.6;
            font-weight: 600;
        }

        .list-stats {
            display: flex;
            gap: 20px;
            padding-top: 20px;
            border-top: 2px solid #f0f0f0;
        }

        .stat-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: #666;
            font-weight: 700;
        }

        .stat-item i {
            color: #667eea;
            font-size: 18px;
        }

        .list-actions {
            position: absolute;
            top: 24px;
            right: 24px;
            display: flex;
            gap: 10px;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .list-card:hover .list-actions {
            opacity: 1;
        }

        .action-btn {
            width: 40px;
            height: 40px;
            background: white;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: #666;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .action-btn:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-color: #667eea;
            color: white;
            transform: scale(1.1) rotate(5deg);
        }

        .action-btn.delete:hover {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
            border-color: #ff6b6b;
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
            animation: slideInRight 0.5s ease;
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .alert-icon {
            font-size: 28px;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(102, 126, 234, 0.6);
            backdrop-filter: blur(10px);
            z-index: 2000;
            align-items: center;
            justify-content: center;
        }

        .modal.show {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 28px;
            padding: 36px;
            max-width: 540px;
            width: 90%;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: popIn 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        @keyframes popIn {
            from {
                opacity: 0;
                transform: scale(0.8);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }

        .modal-title {
            font-size: 26px;
            font-weight: 900;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .close-btn {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
            border: none;
            color: white;
            font-size: 24px;
            cursor: pointer;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }

        .close-btn:hover {
            transform: rotate(90deg) scale(1.1);
            box-shadow: 0 4px 16px rgba(238, 90, 111, 0.4);
        }

        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .main-content {
                margin-left: 0;
            }

            .lists-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="floating-shapes">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
    </div>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">✨</div>
            <h1 class="sidebar-title">TaskinAja</h1>
        </div>

        <div class="user-card">
            <div class="user-avatar">A</div>
            <div style="font-size: 16px; font-weight: 900; color: #764ba2; margin-bottom: 4px;">{{ Auth::user()->name}}</div>
            <div style="font-size: 13px; color: rgba(0,0,0,0.6); font-weight: 700;">{{ Auth::user()->email}}</div>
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
            <div class="page-title-top">📋 My Awesome Lists</div>
            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>

        <div class="content-area">
            <div class="page-header">
                <h2 class="page-title">Yuk, Kelola List-mu! 🚀</h2>
                <p class="page-subtitle">Bikin list baru dan atur task kamu dengan mudah</p>
            </div>
            @if (session('success'))
            <div class="alert-custom">
                <i class="bi bi-check-circle-fill alert-icon"></i>
                <div>
                    <div style="font-size: 18px; margin-bottom: 4px;">Yeay! Berhasil!</div>
                    <div style="font-size: 14px; opacity: 0.9;">{{ session('success') }}</div>
                </div>
            </div>
            @endif
            <!-- Create List Form -->
            <div class="create-list-card">
                <h3 style="font-size: 22px; margin-bottom: 28px; color: #764ba2; font-weight: 900;">
                    <i class="bi bi-plus-circle-fill"></i> Bikin List Baru
                </h3>
                <form id="createListForm" method="post" action="{{ route('lists.store')}}">
                    @csrf
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label class="form-label">Nama List</label>
                        <input type="text" class="form-control" name="name" placeholder="Misalnya: Project Kuliah, Belanja Bulanan" required>
                    </div>
                    <div class="form-group" style="margin-bottom: 24px;">
                        <label class="form-label">Deskripsi</label>
                        <input type="text" class="form-control" name="description" placeholder="Ceritain dikit tentang list ini">
                    </div>
                    <button type="submit" class="btn-primary-custom">
                        <i class="bi bi-rocket-takeoff-fill"></i> Buat List!
                    </button>
                </form>
            </div>
            
            <!-- Lists Grid -->
            <div class="lists-grid">
                @foreach($lists as $list)
                <div class="list-card" onclick="window.location.href='{{ route('lists.show', $list->id) }}'">
                    <div class="list-actions">
                        <button class="action-btn" onclick="event.stopPropagation(); editList('{{ $list->id }}', '{{ $list->name }}', '{{ $list->description }}')">
                            <i class="bi bi-pencil-fill"></i>
                        </button>
                        <button class="action-btn delete" onclick="event.stopPropagation(); deleteList('{{$list->id}}')">
                            <i class="bi bi-trash3-fill"></i>
                        </button>
                    </div>
                    <div class="list-icon">
                        <i class="bi bi-trophy-fill"></i>
                    </div>
                    <h3 class="list-title">{{$list->name}}</h3>
                    <p class="list-description">{{$list->description}}</p>
                    <div class="list-stats">
                        <div class="stat-item">
                            <i class="bi bi-card-checklist"></i>
                            <span>{{ $list->tasks_count }} tasks</span>
                        </div>
                        <div class="stat-item">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>{{ $list->completed_tasks }} done</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </main>

    <!-- Edit Modal -->
    <div class="modal" id="editModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Edit List</h3>
                <button class="close-btn" onclick="document.getElementById('editModal').classList.remove('show')">×</button>
            </div>
            <form id="editListForm" method="post">
                @csrf
                @method('PUT')
                <div class="form-group" style="margin-bottom: 20px;">
                    <label class="form-label">Nama List</label>
                    <input type="text" class="form-control" id="editName" name="name" required>
                </div>
                <div class="form-group" style="margin-bottom: 24px;">
                    <label class="form-label">Deskripsi</label>
                    <input type="text" class="form-control" id="editDescription" name="description">
                </div>
                <button type="submit" class="btn-primary-custom">
                    <i class="bi bi-check2-circle"></i> Update List!
                </button>
            </form>
        </div>
    </div>
    <script>
        function editList(id, name, description) {
            const modal = document.getElementById('editModal');
            modal.classList.add('show');

            document.getElementById('editName').value = name;
            document.getElementById('editDescription').value = description;

            const form = document.getElementById('editListForm');
            form.action = `/lists/${id}`;
        }

        function closeModal() {
            document.getElementById('editModal').classList.remove('show');
        }

        function deleteList(id) {
            if (confirm('Are you sure you want to delete this list? All tasks in this list will be deleted.')) {
                const form = document.getElementById('deleteForm');
                form.action = `/lists/${id}`;
                form.submit();
            }
        }
    </script>
</body>
</html>
