<header class="topbar">
    <div class="topbar-leading">
        <button class="sidebar-toggle" id="sidebar-toggle" type="button" aria-label="Buka menu" aria-controls="app-sidebar" aria-expanded="false">
            <i class="bi bi-list"></i>
        </button>
        <div class="breadcrumb">Workspace <span style="margin:0 7px;color:#c4cad5">/</span> <strong>{{ $pageTitle }}</strong></div>
    </div>
    <div class="top-actions">
        <label class="search"><i class="bi bi-search"></i><input id="attendance-search" type="search" placeholder="Cari sesuatu..." aria-label="Cari karyawan"></label>
        <button class="icon-button" type="button" aria-label="Notifikasi" onclick="showNotice('Belum ada notifikasi baru.')"><i class="bi bi-bell"></i><span class="notification-dot"></span></button>
        <span class="avatar" aria-hidden="true">JF</span>
    </div>
</header>
