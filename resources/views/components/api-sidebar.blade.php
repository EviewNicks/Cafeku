<div class="api-sidebar">
    <div class="sidebar-header">
        <h5><i class="bi bi-diagram-3-fill"></i> API Dashboard</h5>
        <small>Sistem Komputasi - 10 Kelompok</small>
    </div>

    <a href="{{ route('menu.index') }}" class="sidebar-link">
        <i class="bi bi-house-fill"></i>
        <span>Cafeku Menu</span>
    </a>

    <a href="{{ route('api.index') }}" class="sidebar-link {{ Request::is('api-distribution') && !Request::is('api-distribution/*') ? 'active' : '' }}">
        <i class="bi bi-grid-3x3-gap-fill"></i>
        <span>Dashboard Overview</span>
    </a>

    <div class="sidebar-divider">Kelompok APIs</div>

    @foreach(config('api_kelompok') as $id => $kelompok)
        @if($kelompok['status'] === 'active')
            <a href="{{ route('api.show', $id) }}" class="sidebar-link {{ Request::is("api-distribution/{$id}") ? 'active' : '' }}">
                <i class="bi {{ $kelompok['icon'] }}" style="color: {{ $kelompok['color'] }}"></i>
                <span>Kelompok {{ $id }}</span>
                <span class="status-badge status-online"></span>
            </a>
        @else
            <a href="{{ route('api.show', $id) }}" class="sidebar-link {{ Request::is("api-distribution/{$id}") ? 'active' : '' }}">
                <i class="bi {{ $kelompok['icon'] }}" style="color: {{ $kelompok['color'] }}"></i>
                <span>Kelompok {{ $id }}</span>
                <span class="status-badge status-pending"></span>
            </a>
        @endif
    @endforeach
</div>
