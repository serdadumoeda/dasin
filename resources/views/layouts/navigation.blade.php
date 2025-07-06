<div class="logo">
    <a href="{{ route('dashboard') }}" style="text-decoration: none; color: white; font-size: 24px; font-weight: bold;">
        SIAPkerja
    </a>
</div>

<ul>
    <li>
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="icon-dashboard"></i> Dashboard
        </a>
    </li>
    <li>
        <a href="{{ route('data.index') }}" class="{{ request()->routeIs('data.index') ? 'active' : '' }}">
            <i class="icon-data"></i> Data Detail
        </a>
    </li>

    @hasanyrole('Pimpinan Operator Pusdatik|Superadmin')
    <li>
        <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <i class="icon-users"></i> Manajemen Pengguna
        </a>
    </li>
    @endhasanyrole
    
    @hasanyrole('Operator Pusdatik|Pimpinan Operator Pusdatik|Superadmin')
    <li>
        <a href="{{ route('admin.requests.index') }}" class="{{ request()->routeIs('admin.requests.*') ? 'active' : '' }}">
            <i class="icon-approval"></i> Persetujuan Akses
        </a>
    </li>
    @endhasanyrole
</ul>