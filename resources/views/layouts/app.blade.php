<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Data Induk Ketenagakerjaan') }}</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')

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