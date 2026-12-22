<aside class="sidebar" id="app-sidebar">
    <a class="brand" href="{{ route('attendance.index') }}" aria-label="PT Global Distribusi Abadi">
        <span class="brand-mark"><i class="bi bi-layers-half"></i></span>
        <span>global<span>distribusi</span></span>
    </a>

    <div class="company-switch">
        <span class="company-icon"><i class="bi bi-buildings"></i></span>
        <span class="company-info"><strong>PT Global Distribusi Abadi</strong><small>Bekasi Kota</small></span>
        <i class="bi bi-chevron-expand" style="color:#98a2b4;font-size:12px"></i>
    </div>

    <p class="nav-label">Menu utama</p>
    <nav class="nav-list" aria-label="Navigasi utama">
        <a class="nav-link {{ request()->routeIs('attendance.index') ? 'active' : '' }}" href="{{ route('attendance.index') }}#dashboard">
            <i class="bi bi-grid-1x2"></i><span>Dashboard</span>
        </a>
        <a class="nav-link {{ request()->routeIs('attendance.check-in', 'attendance.check-out') ? 'active' : '' }}" href="{{ route('attendance.index') }}#absensi">
            <i class="bi bi-clock-history"></i><span>Absensi</span><span class="nav-badge">Hari ini</span>
        </a>
        <a class="nav-link {{ request()->routeIs('schedule.index') ? 'active' : '' }}" href="{{ route('schedule.index') }}">
            <i class="bi bi-calendar3"></i><span>Jadwal kerja</span>
        </a>
        <a class="nav-link {{ request()->routeIs('requests.*') ? 'active' : '' }}" href="{{ route('requests.index') }}">
            <i class="bi bi-calendar2-check"></i><span>Pengajuan</span>
        </a>
        <a class="nav-link {{ request()->routeIs('admin.requests.*') ? 'active' : '' }}" href="{{ route('admin.requests.index') }}">
            <i class="bi bi-check2-square"></i><span>Approval Cuti</span>
        </a>
        <a class="nav-link {{ request()->routeIs('payroll.*') ? 'active' : '' }}" href="{{ route('payroll.index') }}">
            <i class="bi bi-wallet2"></i><span>Penggajian</span>
        </a>
        <a class="nav-link {{ request()->routeIs('team.*') ? 'active' : '' }}" href="{{ route('team.index') }}">
            <i class="bi bi-people"></i><span>Tim saya</span>
        </a>
        <a class="nav-link {{ request()->routeIs('apps-script.*') ? 'active' : '' }}" href="{{ route('apps-script.index') }}">
            <i class="bi bi-phone"></i><span>Aplikasi GDA</span>
        </a>
    </nav>

    <div class="sidebar-bottom">
        <div class="help-card">
            <i class="bi bi-headset"></i>
            <strong>Butuh bantuan?</strong>
            <p>Tim support PT Global Distribusi Abadi siap membantu Anda.</p>
            <a href="mailto:support@gda.co.id">Hubungi support <i class="bi bi-arrow-up-right"></i></a>
        </div>
        <div class="profile">
            <span class="avatar">JF</span>
            <span class="profile-copy"><strong>Jofan's Firdaus</strong><small>Absensi mandiri</small></span>
            <i class="bi bi-three-dots" style="color:#8c97aa"></i>
        </div>
    </div>
</aside>
<button class="sidebar-backdrop" id="sidebar-backdrop" type="button" aria-label="Tutup menu" hidden></button>
