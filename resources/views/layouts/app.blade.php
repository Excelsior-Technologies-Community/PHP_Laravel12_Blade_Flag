<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Country Flags')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #0f172a;
            color: #e2e8f0;
            transition: all 0.3s;
            min-height: 100vh;
        }
        body.light-mode {
            background: #f1f5f9;
            color: #0f172a;
        }
        body.light-mode .glass {
            background: rgba(255,255,255,0.25);
            border: 1px solid rgba(255,255,255,0.3);
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
        }
        body.light-mode .glass-card {
            background: rgba(255,255,255,0.4);
        }
        body.light-mode .table {
            background: rgba(255,255,255,0.6);
            color: #0f172a;
        }
        body.light-mode .table td, body.light-mode .table th {
            border-color: rgba(0,0,0,0.1);
        }
        .glass {
            background: rgba(255,255,255,0.06);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.3);
        }
        .glass-card {
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(12px);
            border-radius: 16px;
            border: 1px solid rgba(255,255,255,0.08);
            padding: 20px;
        }
        .theme-toggle {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 1000;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: rgba(99,102,241,0.9);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.2);
            color: white;
            font-size: 24px;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 8px 25px rgba(99,102,241,0.4);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .theme-toggle:hover { transform: scale(1.1); }
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 10px;
            max-width: 400px;
            width: 100%;
        }
        .toast-item {
            padding: 16px 20px;
            border-radius: 16px;
            background: rgba(30,41,59,0.95);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.1);
            color: white;
            font-size: 14px;
            transform: translateX(100%);
            opacity: 0;
            transition: all 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            box-shadow: 0 8px 25px rgba(0,0,0,0.3);
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .toast-item.show {
            transform: translateX(0);
            opacity: 1;
        }
        .toast-item.success { border-left: 4px solid #22c55e; }
        .toast-item.error { border-left: 4px solid #ef4444; }
        .toast-item.info { border-left: 4px solid #3b82f6; }
        .toast-item .toast-close {
            cursor: pointer;
            margin-left: auto;
            opacity: 0.6;
            transition: all 0.3s;
            background: none;
            border: none;
            color: inherit;
            font-size: 18px;
        }
        .toast-item .toast-close:hover { opacity: 1; transform: scale(1.2); }
        body.light-mode .toast-item {
            background: rgba(255,255,255,0.95);
            color: #0f172a;
            border-color: rgba(0,0,0,0.1);
        }
        .flag-preview {
            width: 80px;
            height: 80px;
            border-radius: 12px;
            object-fit: cover;
            border: 2px solid rgba(255,255,255,0.1);
            transition: all 0.3s;
        }
        .flag-preview:hover { transform: scale(1.05); border-color: #6366f1; }
        .live-preview-box {
            display: none;
            padding: 20px;
            text-align: center;
            border-radius: 16px;
            background: rgba(255,255,255,0.05);
            border: 2px dashed rgba(99,102,241,0.3);
        }
        .live-preview-box.show { display: block; }
        .live-preview-box .preview-image {
            max-width: 120px;
            max-height: 120px;
            border-radius: 16px;
            object-fit: cover;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }
        .search-input {
            background: rgba(255,255,255,0.08);
            border: 2px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            padding: 12px 20px;
            color: white;
            width: 100%;
            transition: all 0.3s;
        }
        body.light-mode .search-input {
            background: rgba(0,0,0,0.05);
            border-color: rgba(0,0,0,0.1);
            color: #0f172a;
        }
        .search-input:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 4px rgba(99,102,241,0.2);
        }
        .search-input::placeholder {
            color: rgba(255,255,255,0.5);
        }
        body.light-mode .search-input::placeholder {
            color: rgba(0,0,0,0.4);
        }
        .pagination .page-link {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.1);
            color: #94a3b8;
        }
        body.light-mode .pagination .page-link {
            background: white;
            color: #475569;
            border-color: #e2e8f0;
        }
        .pagination .page-item.active .page-link {
            background: #6366f1;
            border-color: #6366f1;
            color: white;
        }
        body.light-mode .pagination .page-item.active .page-link {
            background: #6366f1;
            color: white;
        }
        .pagination .page-link:hover {
            background: rgba(99,102,241,0.2);
            color: #a5b4fc;
        }
        body.light-mode .pagination .page-link:hover {
            background: rgba(99,102,241,0.1);
            color: #6366f1;
        }
        @media (max-width: 768px) {
            .theme-toggle { width: 48px; height: 48px; font-size: 20px; bottom: 20px; right: 20px; }
            .toast-container { right: 10px; left: 10px; max-width: none; }
        }
    </style>
</head>
<body>
    <div class="container py-4">
        @yield('content')
    </div>

    <button class="theme-toggle" onclick="toggleTheme()" title="Toggle Theme">🌙</button>
    <div class="toast-container" id="toastContainer"></div>

    <script>
        function showToast(message, type = 'info') {
            const container = document.getElementById('toastContainer');
            const toast = document.createElement('div');
            const icons = {
                success: '✅',
                error: '❌',
                info: 'ℹ️'
            };
            toast.className = 'toast-item ' + type;
            toast.innerHTML = `
                <span>${icons[type] || 'ℹ️'}</span>
                <span>${message}</span>
                <button class="toast-close" onclick="this.parentElement.remove()">✕</button>
            `;
            container.appendChild(toast);
            setTimeout(() => toast.classList.add('show'), 50);
            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => toast.remove(), 500);
            }, 4000);
        }

        function toggleTheme() {
            const body = document.body;
            const btn = document.querySelector('.theme-toggle');
            body.classList.toggle('light-mode');
            if (body.classList.contains('light-mode')) {
                btn.textContent = '☀️';
                localStorage.setItem('theme', 'light');
                showToast('☀️ Light mode activated!', 'success');
            } else {
                btn.textContent = '🌙';
                localStorage.setItem('theme', 'dark');
                showToast('🌙 Dark mode activated!', 'success');
            }
        }

        if (localStorage.getItem('theme') === 'light') {
            document.body.classList.add('light-mode');
            document.querySelector('.theme-toggle').textContent = '☀️';
        }

        @if(session('success'))
            showToast('{{ session('success') }}', 'success');
        @endif

        @if(session('error'))
            showToast('{{ session('error') }}', 'error');
        @endif
    </script>

    @stack('scripts')
</body>
</html>