<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle ?? 'API Distribution Dashboard' }} - Cafeku</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
        }
        .api-layout {
            display: flex;
            min-height: 100vh;
        }
        .api-sidebar {
            width: 280px;
            background: #ffffff;
            border-right: 1px solid #dee2e6;
            flex-shrink: 0;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }
        .api-content {
            flex-grow: 1;
            background: #f8f9fa;
        }

        .sidebar-header {
            padding: 1.5rem 1.25rem;
            border-bottom: 1px solid #dee2e6;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .sidebar-header h5 {
            margin: 0;
            font-weight: 600;
        }

        .sidebar-header small {
            opacity: 0.9;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            padding: 0.875rem 1.25rem;
            color: #495057;
            text-decoration: none;
            transition: all 0.2s;
            border-left: 3px solid transparent;
        }

        .sidebar-link:hover {
            background: #f8f9fa;
            color: #212529;
        }

        .sidebar-link.active {
            background: #e7f3ff;
            color: #0d6efd;
            border-left-color: #0d6efd;
            font-weight: 500;
        }

        .sidebar-link.disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .sidebar-link.disabled:hover {
            background: transparent;
            color: #495057;
        }

        .sidebar-link i {
            font-size: 1.25rem;
            margin-right: 0.75rem;
            width: 24px;
            text-align: center;
        }

        .sidebar-divider {
            padding: 0.5rem 1.25rem;
            font-size: 0.75rem;
            color: #6c757d;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 1rem;
        }

        .status-badge {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            margin-left: auto;
        }

        .status-online {
            background: #10b981;
            box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.2);
        }
        .status-offline {
            background: #ef4444;
            box-shadow: 0 0 0 2px rgba(239, 68, 68, 0.2);
        }
        .status-pending {
            background: #f59e0b;
            box-shadow: 0 0 0 2px rgba(245, 158, 11, 0.2);
        }

        @media (max-width: 768px) {
            .api-sidebar {
                position: fixed;
                left: -280px;
                z-index: 1000;
                transition: left 0.3s;
                height: 100vh;
            }
            .api-sidebar.show {
                left: 0;
                box-shadow: 0 0 15px rgba(0,0,0,0.3);
            }
            .sidebar-toggle {
                position: fixed;
                top: 10px;
                left: 10px;
                z-index: 999;
            }
        }
    </style>

    @stack('styles')
</head>
<body>
    <div class="api-layout">
        @include('components.api-sidebar')

        <div class="api-content">
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
