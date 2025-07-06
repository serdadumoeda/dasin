<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')

    <style>
        .content-card {
            background-color: #ffffff;
            border-radius: 8px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .card-header h3 {
            font-size: 1.25rem;
            font-weight: 600;
            color: #1f2937;
        }
        .table-responsive {
            overflow-x: auto;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        .data-table th, .data-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }
        .data-table th {
            background-color: #f9fafb;
            font-weight: 600;
            color: #374151;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .data-table td {
            font-size: 0.875rem;
            color: #4b5563;
        }
        .data-table tbody tr:last-child td {
            border-bottom: none;
        }
        .data-table tbody tr:hover {
            background-color: #f9fafb;
        }
        .badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .badge-info {
            background-color: #e0f2fe;
            color: #0c4a6e;
        }
        .action-cell {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 8px 16px;
            border-radius: 6px;
            border: 1px solid transparent;
            font-weight: 600;
            font-size: 0.875rem;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
        }
        .btn i {
            font-size: 0.8rem;
        }
        .btn-primary { background-color: #007bff; color: white; border-color: #007bff; }
        .btn-primary:hover { background-color: #0056b3; border-color: #0056b3; }
        .btn-secondary { background-color: #6c757d; color: white; border-color: #6c757d; }
        .btn-secondary:hover { background-color: #5a6268; border-color: #545b62; }
        .btn-edit { color: #0056b3; background-color: transparent; }
        .btn-edit:hover { background-color: #e0f2fe; }
        .btn-delete { color: #dc3545; background-color: transparent; }
        .btn-delete:hover { background-color: #f8d7da; }

        /* Form Styling */
        .form-card { max-width: 768px; margin: auto; }
        .form-group { margin-bottom: 1.5rem; }
        .form-label { display: block; margin-bottom: 0.5rem; font-weight: 600; color: #374151; }
        .form-input { display: block; width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 6px; }
        .form-input:focus { border-color: #007bff; box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.25); outline: none; }
        .form-checkbox-group .form-checkbox-label { display: flex; align-items: center; margin-bottom: 0.5rem; font-weight: normal;}
        .form-checkbox-group input { margin-right: 0.5rem; }
        .form-actions { display: flex; justify-content: flex-end; align-items: center; gap: 1rem; margin-top: 2rem; border-top: 1px solid #e5e7eb; padding-top: 1.5rem; }
        .form-error { color: #dc3545; font-size: 0.875rem; margin-top: 0.25rem; }
        
        /* Alert & Pagination Styling */
        .alert { padding: 1rem; margin-bottom: 1.5rem; border-radius: 6px; }
        .alert-success { background-color: #d1fae5; color: #065f46; }
        .alert-danger { background-color: #fee2e2; color: #991b1b; }
        .pagination-container { margin-top: 20px; }
        .pagination { display: flex; list-style: none; }
        .pagination li a, .pagination li span { padding: 8px 16px; margin: 0 2px; border: 1px solid #dee2e6; color: #007bff; text-decoration: none; border-radius: 4px; }
        .pagination li.active span { background-color: #007bff; color: white; border-color: #007bff; }
        .pagination li.disabled span { color: #6c757d; background-color: #e9ecef; }
        .pagination li a:hover { background-color: #e9ecef; }
        .pagination-container { 
            margin-top: 25px; 
            display: flex;
            justify-content: flex-end; /* Posisikan pagination ke kanan */
        }
        .pagination { 
            display: flex; 
            list-style: none; 
            padding: 0;
            margin: 0;
        }
        .pagination .page-item .page-link { 
            padding: 8px 16px; 
            margin: 0 4px; 
            border: 1px solid #dee2e6; 
            color: #007bff; 
            text-decoration: none; 
            border-radius: 6px; 
            transition: all 0.2s ease;
        }
        .pagination .page-item.active .page-link { 
            background-color: #007bff; 
            color: white; 
            border-color: #007bff; 
            z-index: 3;
        }
        .pagination .page-item.disabled .page-link { 
            color: #6c757d; 
            background-color: #e9ecef;
            pointer-events: none;
        }
        .pagination .page-item .page-link:hover { 
            background-color: #e9ecef;
            border-color: #dee2e6;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo">DIK</div>
                <span class="app-name">Data Induk<br>Ketenagakerjaan</span>
            </div>
            
            <nav class="sidebar-nav">
                <ul>
                    <li class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <a href="{{ route('dashboard') }}"><i class="fas  fa-map-location-dot"></i> GIS Ketenagakerjaan</a>
                    </li>
                    <li class="{{ request()->routeIs('demografi.index') ? 'active' : '' }}">
                        <a href="{{ route('demografi.index') }}"><i class="fas fa-users"></i> Demografi</a>
                    </li>
                    <li class="{{ request()->routeIs('disabilitas.index') ? 'active' : '' }}">
                        <a href="{{ route('disabilitas.index') }}"><i class="fas fa-wheelchair"></i> Disabilitas</a>
                    </li>
                    <li class="{{ request()->routeIs('bansos.index') ? 'active' : '' }}">
                        <a href="{{ route('bansos.index') }}"><i class="fas fa-hand-holding-heart"></i> Akses Bansos</a>
                    </li>
                    <li class="{{ request()->routeIs('jamsostk.index') ? 'active' : '' }}">
                        <a href="{{ route('jamsostk.index') }}"><i class="fas fa-shield-alt"></i> Akses Jamsos TK</a>
                    </li>
                    <li class="{{ request()->routeIs('data.index') ? 'active' : '' }}">
                        <a href="{{ route('data.index') }}"><i class="fas fa-table"></i> Data Detail</a>
                    </li>


                    @hasanyrole('Operator Pusdatik|Pimpinan Operator Pusdatik|Superadmin')
                    <li class="{{ request()->routeIs('admin.requests.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.requests.index') }}"><i class="fas fa-check-circle"></i> Persetujuan Akses</a>
                    </li>
                    @endhasanyrole

                    @hasanyrole('Pimpinan Operator Pusdatik|Superadmin')
                    <li class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.users.index') }}"><i class="fas fa-users-cog"></i> Manajemen Pengguna</a>
                    </li>
                    @endhasanyrole
                </ul>
            </nav>

            <div class="sidebar-footer">
                <div class="user-profile">
                    <i class="fas fa-user-circle user-avatar"></i>
                    <div class="user-info">
                        <span class="user-name">{{ Auth::user()->name }}</span>
                        <span class="user-role">{{ Auth::user()->getRoleNames()->first() }}</span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <a href="{{ route('logout') }}" 
                           onclick="event.preventDefault(); this.closest('form').submit();" 
                           class="logout-icon" title="Log Out">
                           <i class="fas fa-sign-out-alt"></i>
                        </a>
                    </form>
                </div>
            </div>
        </aside>

        <main class="main-content">
            @if (isset($header))
            <header class="main-header">
                <h1>{{ $header }}</h1>
            </header>
            @endif

            {{ $slot }}
        </main>
        
        <button class="sidebar-toggle"><i class="fas fa-bars"></i></button>
    </div>

    @stack('scripts')
</body>
</html>