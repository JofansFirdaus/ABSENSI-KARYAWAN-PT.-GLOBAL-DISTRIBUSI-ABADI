<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f6f8fc">
    <title>Dashboard Absensi | PT Global Distribusi Abadi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.css" rel="stylesheet">
    <style>
        :root {
            color-scheme: light;
            --ink: #1d2b45;
            --muted: #78859d;
            --blue: #5368e8;
            --blue-dark: #4054cf;
            --line: #e9edf5;
            --canvas: #f4f6fb;
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: linear-gradient(135deg, #f7f8fc 0%, var(--canvas) 55%, #f0f3fb 100%);
            color: var(--ink);
            font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            font-size: 14px;
        }
        button, input { font: inherit; }
        button { cursor: pointer; }
        .app { min-height: 100vh; }
        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 248px;
            display: flex;
            flex-direction: column;
            padding: 27px 17px 20px;
            background: #fff;
            border-right: 1px solid var(--line);
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 0 12px;
            color: var(--ink);
            font-size: 19px;
            font-weight: 750;
            text-decoration: none;
        }
        .brand-mark {
            display: grid;
            width: 35px;
            height: 35px;
            place-items: center;
            border-radius: 11px;
            background: var(--blue);
            color: white;
            font-size: 18px;
        }
        .brand span span { color: var(--blue); }
        .company-switch {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 31px 2px 28px;
            padding: 12px;
            border: 1px solid var(--line);
            border-radius: 12px;
        }
        .company-icon {
            display: grid;
            width: 34px;
            height: 34px;
            place-items: center;
            border-radius: 9px;
            background: #eef0ff;
            color: var(--blue);
        }
        .company-info { flex: 1; min-width: 0; }
        .company-info strong, .company-info small { display: block; }
        .company-info strong { font-size: 12px; }
        .company-info small { margin-top: 3px; color: var(--muted); font-size: 10px; }
        .nav-label {
            margin: 0 12px 10px;
            color: #a4aec0;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.1px;
            text-transform: uppercase;
        }
        .nav-list { display: grid; gap: 5px; }
        .nav-link {
            display: flex;
            align-items: center;
            gap: 13px;
            min-height: 42px;
            padding: 0 13px;
            border-radius: 9px;
            color: #737f97;
            font-size: 12px;
            font-weight: 550;
            text-decoration: none;
        }
        .nav-link i { width: 16px; font-size: 16px; }
        .nav-link:hover, .nav-link.active { background: #f0f2ff; color: var(--blue); }
        .nav-badge {
            margin-left: auto;
            padding: 3px 7px;
            border-radius: 20px;
            background: #fff0e7;
            color: #e9864b;
            font-size: 10px;
        }
        .sidebar-bottom { margin-top: auto; }
        .help-card {
            margin: 0 2px 17px;
            padding: 14px;
            border-radius: 12px;
            background: #f6f7ff;
        }
        .help-card i { color: var(--blue); font-size: 18px; }
        .help-card strong { display: block; margin-top: 8px; font-size: 11px; }
        .help-card p { margin: 5px 0 10px; color: var(--muted); font-size: 10px; line-height: 1.5; }
        .help-card a { color: var(--blue); font-size: 10px; font-weight: 700; text-decoration: none; }
        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 14px 5px 0;
            border-top: 1px solid var(--line);
        }
        .avatar {
            display: grid;
            width: 36px;
            height: 36px;
            place-items: center;
            border-radius: 50%;
            background: #ffe2cf;
            color: #a85d37;
            font-size: 11px;
            font-weight: 750;
        }
        .profile-copy { min-width: 0; flex: 1; }
        .profile-copy strong, .profile-copy small { display: block; }
        .profile-copy strong { font-size: 11px; }
        .profile-copy small { margin-top: 3px; color: var(--muted); font-size: 10px; }
        .main { min-height: 100vh; margin-left: 248px; }
        .topbar {
            position: sticky;
            top: 0;
            z-index: 3;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 72px;
            padding: 0 39px;
            border-bottom: 1px solid var(--line);
            background: rgba(255,255,255,.94);
            backdrop-filter: blur(12px);
        }
        .breadcrumb { color: var(--muted); font-size: 12px; }
        .breadcrumb strong { color: var(--ink); font-weight: 650; }
        .top-actions { display: flex; align-items: center; gap: 20px; }
        .search {
            display: flex;
            align-items: center;
            gap: 9px;
            width: 210px;
            padding: 9px 11px;
            border: 1px solid var(--line);
            border-radius: 8px;
            color: #a2acbd;
        }
        .search input { width: 100%; border: 0; outline: 0; color: var(--ink); font-size: 11px; }
        .search input::placeholder { color: #a2acbd; }
        .icon-button {
            position: relative;
            display: grid;
            width: 34px;
            height: 34px;
            place-items: center;
            border: 0;
            border-radius: 9px;
            background: transparent;
            color: #66728a;
            font-size: 17px;
        }
        .icon-button:hover { background: #f3f5fa; }
        .notification-dot {
            position: absolute;
            top: 7px;
            right: 7px;
            width: 6px;
            height: 6px;
            border: 1px solid white;
            border-radius: 50%;
            background: #f07878;
        }
        .content { max-width: 1440px; margin: 0 auto; padding: 34px 39px 48px; }
        .page-heading { display: flex; align-items: flex-end; justify-content: space-between; margin-bottom: 24px; }
        .page-heading h1 { margin: 0; font-size: 22px; letter-spacing: -.6px; }
        .page-heading p { margin: 7px 0 0; color: var(--muted); font-size: 12px; }
        .date-chip {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 12px;
            border: 1px solid var(--line);
            border-radius: 9px;
            background: #fff;
            color: #68748b;
            font-size: 11px;
        }
        .date-chip i { color: var(--blue); font-size: 14px; }
        .grid { display: grid; grid-template-columns: minmax(0, 1.65fr) minmax(275px, .9fr); gap: 18px; }
        .card {
            border: 1px solid var(--line);
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 6px 20px rgba(32, 45, 75, .045);
            transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease;
        }
        .card:hover { border-color: #dfe5f2; box-shadow: 0 10px 26px rgba(32, 45, 75, .075); transform: translateY(-2px); }
        .attendance-card { position: relative; overflow: hidden; padding: 24px 26px 21px; background: linear-gradient(125deg, #fff 42%, #f5f6ff 100%); }
        .attendance-card::after {
            position: absolute;
            top: -81px;
            right: -61px;
            width: 220px;
            height: 220px;
            border: 1px solid rgba(82,104,232,.08);
            border-radius: 50%;
            box-shadow: 0 0 0 25px rgba(82,104,232,.025), 0 0 0 52px rgba(82,104,232,.02);
            content: "";
            pointer-events: none;
        }
        .card-title-row { position: relative; z-index: 1; display: flex; align-items: center; justify-content: space-between; }
        .card-title { margin: 0; font-size: 13px; font-weight: 700; }
        .live-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 8px;
            border-radius: 20px;
            background: #eefaf4;
            color: #31a773;
            font-size: 9px;
            font-weight: 700;
        }
        .live-pill span { width: 5px; height: 5px; border-radius: 50%; background: currentColor; }
        .attendance-body { position: relative; z-index: 1; display: flex; align-items: center; justify-content: space-between; gap: 20px; padding: 27px 0 22px; }
        .time-label { color: var(--muted); font-size: 11px; }
        .clock { margin: 7px 0 4px; color: #172541; font-size: clamp(38px, 4.2vw, 50px); font-weight: 750; letter-spacing: -2.4px; line-height: 1.1; font-variant-numeric: tabular-nums; }
        .clock-zone { color: #a2acbd; font-size: 10px; }
        .attendance-status { margin-top: 13px; color: #748099; font-size: 11px; }
        .attendance-status strong { display: inline-block; margin-left: 4px; padding: 5px 9px; border-radius: 99px; background: #fff5e8; color: #c17a2d; font-size: 10px; font-weight: 700; }
        .checkin-button {
            display: flex;
            min-width: 158px;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 14px 19px;
            border: 0;
            border-radius: 11px;
            background: linear-gradient(135deg, #6175f2, var(--blue-dark));
            box-shadow: 0 8px 18px rgba(82,104,232,.25);
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            transition: box-shadow .2s ease, transform .2s ease;
        }
        .checkin-button:hover { box-shadow: 0 11px 22px rgba(82,104,232,.32); transform: translateY(-1px); }
        .checkin-button:disabled { cursor: default; opacity: .8; transform: none; }
        .camera-modal[hidden] { display: none !important; }
        .camera-modal {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: grid;
            place-items: center;
            padding: 20px;
            background: rgba(18, 30, 55, .68);
        }
        .camera-dialog {
            width: min(520px, 100%);
            padding: 22px;
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 24px 70px rgba(18, 30, 55, .28);
        }
        .camera-dialog h2 { margin: 0; font-size: 17px; }
        .camera-dialog p { margin: 7px 0 15px; color: var(--muted); font-size: 11px; line-height: 1.5; }
        .camera-preview {
            width: 100%;
            aspect-ratio: 4 / 3;
            border-radius: 13px;
            background: #172541;
            object-fit: cover;
            transform: scaleX(-1);
        }
        .camera-message { min-height: 18px; margin: 11px 0 0; color: #c45050; }
        .camera-actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 15px; }
        .location-card { padding-top: 13px; border-top: 1px solid var(--line); }
        .location-row { display: flex; align-items: center; gap: 7px; color: #9aa4b6; font-size: 10px; }
        .location-row i { color: #ec8989; }
        .location-row strong { color: #707d94; font-weight: 600; }
        .location-map {
            position: relative;
            z-index: 1;
            height: 150px;
            margin-top: 11px;
            overflow: hidden;
            border: 1px solid #dfe5ef;
            border-radius: 12px;
            background: #eef2f7;
        }
        .location-map .leaflet-control-attribution { font-size: 8px; }
        .location-map-fallback {
            display: grid;
            height: 100%;
            place-items: center;
            padding: 16px;
            color: #718099;
            font-size: 11px;
            text-align: center;
        }
        .today-card { padding: 20px 21px; }
        .today-card .card-title-row { margin-bottom: 17px; }
        .link-small { color: var(--blue); font-size: 10px; font-weight: 650; text-decoration: none; }
        .timeline { display: grid; }
        .timeline-item { display: grid; grid-template-columns: 19px 1fr auto; align-items: start; gap: 9px; min-height: 57px; }
        .timeline-icon { display: grid; width: 19px; height: 19px; place-items: center; border-radius: 6px; background: #eefaf4; color: #38a877; font-size: 10px; }
        .timeline-icon.out { background: #eef1ff; color: var(--blue); }
        .timeline-text strong, .timeline-text small { display: block; }
        .timeline-text strong { font-size: 10px; font-weight: 650; }
        .timeline-text small { margin-top: 4px; color: #9ba5b6; font-size: 9px; }
        .timeline-time { color: #59657d; font-size: 10px; font-weight: 650; }
        .timeline-line { width: 1px; height: 17px; margin: -1px auto 0; background: #e8ebf2; }
        .stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 15px; margin-top: 18px; }
        .stat-card { display: flex; align-items: center; gap: 12px; min-height: 78px; padding: 17px 16px; }
        .stat-icon { display: grid; width: 39px; height: 39px; place-items: center; border-radius: 11px; font-size: 17px; }
        .stat-card:hover { border-color: #d9e0f2; box-shadow: 0 12px 26px rgba(48, 66, 122, .12); transform: translateY(-4px); }
        .stat-card:hover .stat-icon { transform: scale(1.06); }
        .stat-icon { transition: transform .2s ease; }
        .stat-icon.blue { background: #eff1ff; color: #6879e9; }
        .stat-icon.green { background: #eaf8f1; color: #45b481; }
        .stat-icon.orange { background: #fff3e8; color: #e9a158; }
        .stat-icon.pink { background: #fff0f2; color: #e77b90; }
        .stat-copy small { display: block; color: var(--muted); font-size: 10px; }
        .stat-copy strong { display: block; margin-top: 5px; font-size: 17px; letter-spacing: -.3px; }
        .stat-copy strong span { color: #929cb0; font-size: 9px; font-weight: 500; }
        .section-heading { display: flex; align-items: center; justify-content: space-between; margin: 28px 0 13px; }
        .section-heading h2 { margin: 0; font-size: 14px; }
        .activity-card { overflow: hidden; }
        .form-card { padding: 22px; }
        .attendance-form { display: grid; gap: 16px; }
        .form-fields { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 14px; }
        .form-field { display: grid; gap: 7px; color: #65728b; font-size: 11px; font-weight: 650; }
        .form-input { width: 100%; min-height: 42px; padding: 10px 12px; border: 1px solid #e3e8f1; border-radius: 9px; background: #fbfcfe; color: var(--ink); font-size: 12px; transition: border-color .2s ease, box-shadow .2s ease; }
        .form-input:focus { border-color: #8190f2; outline: 0; box-shadow: 0 0 0 3px rgba(83,104,232,.12); }
        .form-actions { display: flex; justify-content: flex-end; gap: 10px; }
        .form-button { display: inline-flex; min-height: 39px; align-items: center; justify-content: center; padding: 10px 16px; border: 0; border-radius: 9px; background: var(--blue); color: #fff; font-size: 11px; font-weight: 700; text-decoration: none; transition: background .2s ease, transform .2s ease; }
        .form-button:hover { background: var(--blue-dark); transform: translateY(-1px); }
        .form-button.secondary { border: 1px solid #dfe4ef; background: #fff; color: #53627c; }
        .form-button.secondary:hover { background: #f7f8fc; }
        .table-scroll { overflow-x: auto; }
        .activity-head, .activity-row { display: grid; grid-template-columns: minmax(180px, 1.35fr) .85fr .85fr .85fr .65fr .8fr; align-items: center; gap: 12px; padding: 13px 19px; }
        .activity-head, .activity-row { min-width: 860px; }
        .activity-head { background: #fafbfe; color: #98a2b4; font-size: 9px; font-weight: 700; letter-spacing: .4px; text-transform: uppercase; }
        .activity-row { min-height: 59px; border-top: 1px solid #f1f3f7; color: #69758d; font-size: 10px; }
        .employee { display: flex; align-items: center; gap: 9px; color: var(--ink); font-size: 10px; font-weight: 650; }
        .employee .avatar { width: 29px; height: 29px; font-size: 9px; }
        .employee .avatar.mint { background: #dbf3e8; color: #328568; }
        .employee .avatar.lilac { background: #ebe5ff; color: #765eaf; }
        .employee .avatar.blue-bg { background: #dff0ff; color: #427eac; }
        .status-pill { justify-self: start; padding: 5px 8px; border-radius: 20px; background: #eaf8f1; color: #38a574; font-size: 9px; font-weight: 650; }
        .status-pill.late { background: #fff3e7; color: #d99347; }
        .status-pill.absence { background: #fff0f0; color: #c45050; }
        .activity-row.is-filtered, .activity-search-empty.is-hidden { display: none; }
        .activity-search-empty { min-width: 860px; padding: 18px; color: #7d8598; font-size: 11px; text-align: center; }
        .notice {
            position: fixed;
            right: 24px;
            top: 88px;
            z-index: 10;
            max-width: calc(100% - 48px);
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 13px 14px;
            border-radius: 10px;
            background: #263450;
            box-shadow: 0 8px 28px rgba(25,35,58,.2);
            color: white;
            font-size: 12px;
            opacity: 0;
            overflow: hidden;
            pointer-events: none;
            transform: translateY(-10px) scale(.98);
            transition: opacity .24s ease, transform .24s ease;
        }
        .notice.show {
            opacity: 1;
            pointer-events: auto;
            transform: translateY(0) scale(1);
            animation: notice-enter .28s ease-out;
        }
        .notice.notice-success { background: #207a54; }
        .notice.notice-error { background: #a93c3c; }
        .notice.notice-neutral { background: #263450; }
        .notice__icon { flex: 0 0 auto; font-size: 17px; }
        .notice__text { flex: 1; line-height: 1.45; }
        .notice__close {
            display: grid;
            width: 28px;
            height: 28px;
            flex: 0 0 auto;
            place-items: center;
            border: 0;
            border-radius: 8px;
            background: rgba(255,255,255,.12);
            color: #fff;
            font-size: 12px;
            transition: background .2s ease, transform .2s ease;
        }
        .notice__close:hover { background: rgba(255,255,255,.22); transform: scale(1.05); }
        .notice::after {
            content: '';
            position: absolute;
            right: 0;
            bottom: 0;
            left: 0;
            height: 3px;
            background: rgba(255,255,255,.55);
            transform-origin: left;
        }
        .notice.show::after { animation: notice-progress var(--notice-duration, 3500ms) linear forwards; }
        @keyframes notice-enter {
            from { opacity: 0; transform: translateY(-10px) scale(.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        @keyframes notice-progress {
            from { transform: scaleX(1); }
            to { transform: scaleX(0); }
        }
        button:focus-visible, a:focus-visible, input:focus-visible { outline: 3px solid rgba(83,104,232,.3); outline-offset: 2px; }

        @media (max-width: 1100px) {
            .sidebar { width: 218px; }
            .main { margin-left: 218px; }
            .topbar { padding: 0 25px; }
            .content { padding-right: 25px; padding-left: 25px; }
            .stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        .topbar-leading { display: flex; align-items: center; gap: 12px; }
        .sidebar-toggle {
            display: none;
            width: 36px;
            height: 36px;
            place-items: center;
            border: 1px solid var(--line);
            border-radius: 10px;
            background: #fff;
            color: var(--ink);
            font-size: 18px;
        }
        .sidebar-backdrop { display: none; }
        .sidebar-backdrop[hidden] { display: none !important; }

        @media (max-width: 780px) {
            .sidebar {
                z-index: 6;
                width: min(280px, 86vw);
                align-items: stretch;
                padding: 24px 17px 20px;
                box-shadow: 12px 0 32px rgba(20, 32, 58, .12);
                transform: translateX(-105%);
                transition: transform .24s ease;
            }
            .sidebar.is-open { transform: translateX(0); }
            .brand { padding: 0 12px; }
            .company-switch, .sidebar-bottom { display: flex; }
            .sidebar-bottom { flex-direction: column; }
            .nav-list { width: 100%; margin-top: 0; }
            .nav-link { justify-content: flex-start; padding: 0 13px; }
            .nav-link > span { display: inline; }
            .main { margin-left: 0; }
            .sidebar-toggle { display: grid; }
            .sidebar-backdrop {
                position: fixed;
                inset: 0;
                z-index: 5;
                display: block;
                width: 100%;
                height: 100%;
                border: 0;
                background: rgba(18, 30, 55, .4);
                opacity: 0;
                transition: opacity .24s ease;
            }
            .sidebar-backdrop.is-visible { opacity: 1; }
            body.sidebar-open { overflow: hidden; }
            .topbar { height: 62px; padding: 0 18px; }
            .content { padding: 26px 18px 38px; }
            .grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 520px) {
            .topbar { padding: 0 13px; }
            .top-actions { gap: 7px; }
            .search { width: 112px; }
            .breadcrumb { display: none; }
            .content { padding: 22px 13px 32px; }
            .page-heading { align-items: flex-start; gap: 10px; }
            .page-heading h1 { font-size: 19px; }
            .date-chip { padding: 8px; font-size: 9px; }
            .attendance-card { padding: 19px 17px 17px; }
            .attendance-body { align-items: flex-start; flex-direction: column; gap: 17px; }
            .checkin-button { width: 100%; }
            .stats { gap: 9px; }
            .stat-card { gap: 9px; padding: 12px 10px; }
            .form-card { padding: 16px; }
            .form-actions { flex-direction: column-reverse; }
            .form-button { width: 100%; }
            .page-heading { flex-direction: column; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; }
            .notice.show, .notice.show::after { animation: none !important; }
        }
    </style>
</head>
<body>
    <div class="app">
        @include('partials.sidebar')

        <main class="main" id="dashboard">
            @include('partials.dashboard-topbar', ['pageTitle' => 'Dashboard'])

            <div class="content">
                <div class="page-heading">
                    <div>
                        <h1>Dashboard Absensi</h1>
                        <p>Catat jam masuk dan pulang kerja Anda dengan mudah.</p>
                    </div>
                    <div class="date-chip"><i class="bi bi-calendar3"></i><span id="today-date">Memuat tanggal...</span></div>
                </div>

                <section class="grid" aria-label="Absensi hari ini">
                    <article class="card attendance-card" id="absensi">
                        <div class="card-title-row">
                            <h2 class="card-title">Kehadiran hari ini</h2>
                            <span class="live-pill"><span></span> Hari kerja</span>
                        </div>
                        <div class="attendance-body">
                            <div>
                                <div class="time-label">Waktu saat ini</div>
                                <div class="clock" id="live-clock">--:--:--</div>
                                <div class="clock-zone">WIB · Bekasi, Indonesia</div>
                                <div class="attendance-status">
                                    Status:
                                    @if (!$attendance)
                                        <strong>Belum absen masuk</strong>
                                    @elseif (!$attendance->check_out_at)
                                        <strong>Sudah absen masuk</strong>
                                    @else
                                        <strong>Absensi hari ini selesai</strong>
                                    @endif
                                </div>
                            </div>
                            @if (!$attendance)
                                <form action="{{ route('attendance.check-in') }}" method="POST" data-attendance-form>
                                    @csrf
                                    <input type="hidden" name="photo">
                                    <input type="hidden" name="latitude">
                                    <input type="hidden" name="longitude">
                                    <button class="checkin-button" id="attendance-button" type="submit">
                                        <i class="bi bi-box-arrow-in-right"></i><span>Absen masuk</span>
                                    </button>
                                </form>
                            @elseif (!$attendance->check_out_at)
                                <form action="{{ route('attendance.check-out') }}" method="POST" data-attendance-form>
                                    @csrf
                                    <input type="hidden" name="photo">
                                    <input type="hidden" name="latitude">
                                    <input type="hidden" name="longitude">
                                    <button class="checkin-button" id="attendance-button" type="submit">
                                        <i class="bi bi-box-arrow-right"></i><span>Absen pulang</span>
                                    </button>
                                </form>
                            @else
                                <button class="checkin-button" type="button" disabled>
                                    <i class="bi bi-check2-circle"></i><span>Absensi selesai</span>
                                </button>
                            @endif
                        </div>
                        <div class="location-card">
                            <div class="location-row">
                                <i class="bi bi-geo-alt-fill"></i>
                                <span>Lokasi terdeteksi:</span>
                                <strong>Bekasi Kota</strong>
                            </div>
                            <div
                                class="location-map"
                                id="location-map"
                                role="img"
                                aria-label="Peta lokasi absensi di Bekasi Kota"
                            >
                                <div class="location-map-fallback">Peta lokasi sedang dimuat...</div>
                            </div>
                        </div>
                    </article>

                    <article class="card today-card">
                        <div class="card-title-row">
                            <h2 class="card-title">Aktivitas hari ini</h2>
                            <a class="link-small" href="#aktivitas">Lihat semua</a>
                        </div>
                        <div class="timeline">
                            <div class="timeline-item">
                                <span class="timeline-icon"><i class="bi bi-box-arrow-in-right"></i></span>
                                <span class="timeline-text"><strong>Absen masuk</strong><small>{{ $attendance && $attendance->check_in_at ? 'Tercatat hari ini' : 'Belum tercatat' }}</small></span>
                                <span class="timeline-time">{{ $attendance && $attendance->check_in_at ? $attendance->check_in_at->format('H:i') : '--:--' }}</span>
                            </div>
                            <span class="timeline-line"></span>
                            <div class="timeline-item">
                                <span class="timeline-icon out"><i class="bi bi-box-arrow-right"></i></span>
                                <span class="timeline-text"><strong>Absen pulang</strong><small>{{ $attendance && $attendance->check_out_at ? 'Tercatat hari ini' : 'Belum tercatat' }}</small></span>
                                <span class="timeline-time">{{ $attendance && $attendance->check_out_at ? $attendance->check_out_at->format('H:i') : '--:--' }}</span>
                            </div>
                        </div>
                    </article>
                </section>

                <section class="stats" id="ringkasan" aria-label="Ringkasan kehadiran">
                    <article class="card stat-card">
                        <span class="stat-icon blue"><i class="bi bi-calendar2-week"></i></span>
                        <span class="stat-copy"><small>Total hari kerja</small><strong>{{ $totalWorkdays }} <span>hari</span></strong></span>
                    </article>
                    <article class="card stat-card">
                        <span class="stat-icon green"><i class="bi bi-check2-circle"></i></span>
                        <span class="stat-copy"><small>Hadir bulan ini</small><strong>{{ $daysPresent }} <span>hari</span></strong></span>
                    </article>
                    <article class="card stat-card">
                        <span class="stat-icon orange"><i class="bi bi-clock"></i></span>
                        <span class="stat-copy"><small>Terlambat</small><strong>{{ $lateCount }} <span>kali</span></strong></span>
                    </article>
                    <article class="card stat-card">
                        <span class="stat-icon pink"><i class="bi bi-calendar-heart"></i></span>
                        <span class="stat-copy"><small>Sisa cuti</small><strong>{{ $remainingLeaveDays }} <span>hari</span></strong></span>
                    </article>
                </section>

                <div class="section-heading" id="kelola-absensi">
                    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                    <h2>Kelola data absensi</h2>
                </div>
                <section class="card activity-card form-card">
                    <form class="attendance-form" action="{{ $editingAttendance ? route('attendance.update', $editingAttendance->id) : route('attendance.store') }}" method="POST">
                        @csrf
                        @if($editingAttendance)
                            @method('PUT')
                        @endif
                        <input type="hidden" name="session_key" value="{{ session('attendance_session_key', 'guest-' . request()->ip()) }}">

                        <div class="form-fields">
                            <label class="form-field">
                                Tanggal
                                <input class="form-input" type="date" name="work_date" value="{{ $editingAttendance ? $editingAttendance->work_date->format('Y-m-d') : now()->toDateString() }}" required>
                            </label>
                            <label class="form-field">
                                Jam masuk
                                <input class="form-input" type="time" name="check_in_at" value="{{ $editingAttendance && $editingAttendance->check_in_at ? $editingAttendance->check_in_at->format('H:i') : '08:00' }}" required>
                            </label>
                            <label class="form-field">
                                Jam pulang
                                <input class="form-input" type="time" name="check_out_at" value="{{ $editingAttendance && $editingAttendance->check_out_at ? $editingAttendance->check_out_at->format('H:i') : '' }}">
                            </label>
                        </div>

                        <div class="form-actions">
                            @if($editingAttendance)
                                <a class="form-button secondary" href="{{ route('attendance.index') }}">Batal</a>
                            @endif
                            <button class="form-button" type="submit">{{ $editingAttendance ? 'Update data' : 'Simpan data' }}</button>
                        </div>
                    </form>
                </section>

                <div class="section-heading" id="aktivitas">
                    <h2>Aktivitas tim</h2>
                    <a href="#aktivitas" class="link-small">Lihat semua</a>
                </div>
                <section class="card activity-card" aria-label="Aktivitas absensi tim">
                    <div class="table-scroll">
                    <div class="activity-head"><span>Nama karyawan</span><span>Tanggal</span><span>Jam masuk</span><span>Jam pulang</span><span>Aksi</span><span>Status</span></div>
                    @forelse ($attendanceRecords as $record)
                        @php
                            $attendanceStatus = !$record->check_in_at
                                ? 'Izin/Alpha'
                                : ($record->check_in_at->format('H:i') > config('attendance.shift_start_time') ? 'Terlambat' : 'Hadir');
                            $attendanceStatusClass = $attendanceStatus === 'Terlambat'
                                ? 'late'
                                : ($attendanceStatus === 'Izin/Alpha' ? 'absence' : '');
                        @endphp
                        <div class="activity-row" data-attendance-row>
                            <span class="employee"><span class="avatar mint">{{ strtoupper(substr($record->session_key, 0, 2)) }}</span>{{ $record->session_key }}</span>
                            <span>{{ \Illuminate\Support\Carbon::parse($record->work_date)->format('d/m/Y') }}</span>
                            <span>{{ $record->check_in_at ? \Illuminate\Support\Carbon::parse($record->check_in_at)->format('H:i') . ' WIB' : '--:--' }}</span>
                            <span>{{ $record->check_out_at ? \Illuminate\Support\Carbon::parse($record->check_out_at)->format('H:i') . ' WIB' : '—' }}</span>
                            <span style="display:flex;gap:6px;align-items:center;">
                                <a href="{{ route('attendance.index', ['edit' => $record->id]) }}" style="color:#5268e8; text-decoration:none; font-weight:700;">Edit</a>
                                <form action="{{ route('attendance.destroy', $record->id) }}" method="POST" onsubmit="return confirm('Hapus data absensi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="border:none; background:none; color:#d25050; font-weight:700; cursor:pointer; padding:0;">Hapus</button>
                                </form>
                            </span>
                            <span class="status-pill {{ $attendanceStatusClass }}">{{ $attendanceStatus }}</span>
                        </div>
                    @empty
                        <div class="activity-row" id="attendance-no-data">
                            <span style="grid-column: 1 / -1; text-align:center; color:#7d8598;">Belum ada data absensi.</span>
                        </div>
                    @endforelse
                    <div class="activity-search-empty is-hidden" id="attendance-search-empty">Tidak ada karyawan yang cocok dengan pencarian.</div>
                    </div>
                </section>
            </div>
        </main>
    </div>

    <div class="camera-modal" id="camera-modal" hidden>
        <div class="camera-dialog" role="dialog" aria-modal="true" aria-labelledby="camera-title">
            <h2 id="camera-title">Ambil selfie absensi</h2>
            <p>Pastikan wajah terlihat jelas. Kamera dan lokasi wajib digunakan untuk mencatat absensi.</p>
            <video class="camera-preview" id="camera-preview" autoplay playsinline muted></video>
            <canvas id="camera-canvas" hidden></canvas>
            <p class="camera-message" id="camera-message" aria-live="polite"></p>
            <div class="camera-actions">
                <button class="form-button secondary" id="camera-cancel" type="button">Batal</button>
                <button class="form-button" id="camera-capture" type="button"><i class="bi bi-camera"></i>Ambil selfie</button>
            </div>
        </div>
    </div>

    @include('partials.notice')

    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.js"></script>
    <script>
        const dateFormatter = new Intl.DateTimeFormat('id-ID', {
            weekday: 'long',
            day: 'numeric',
            month: 'long',
            year: 'numeric',
            timeZone: 'Asia/Jakarta'
        });
        const timeFormatter = new Intl.DateTimeFormat('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false,
            timeZone: 'Asia/Jakarta'
        });
        function updateClock() {
            const now = new Date();
            document.getElementById('today-date').textContent = dateFormatter.format(now);
            document.getElementById('live-clock').textContent = timeFormatter.format(now);
        }

        updateClock();
        window.setInterval(updateClock, 1000);

        let locationMap;
        let locationMarker;
        const defaultLat = -6.227242720778225;
        const defaultLng = 106.97825810912526;
        const geolocationOptions = {
            enableHighAccuracy: true,
            timeout: 10000,
            maximumAge: 0
        };

        function initLocationMap() {
            const mapElement = document.getElementById('location-map');
            if (!mapElement) return;

            if (typeof window.L === 'undefined') {
                mapElement.innerHTML = '<div class="location-map-fallback">Peta tidak dapat dimuat. Lokasi tetap terdeteksi: Bekasi Kota.</div>';
                return;
            }

            const defaultCoordinates = [defaultLat, defaultLng];
            locationMap = window.L.map(mapElement, {
                scrollWheelZoom: false,
                attributionControl: true
            }).setView(defaultCoordinates, 14);

            window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap'
            }).addTo(locationMap);

            locationMarker = window.L.circleMarker(defaultCoordinates, {
                radius: 8,
                color: '#ffffff',
                weight: 3,
                fillColor: '#5368e8',
                fillOpacity: 1
            }).addTo(locationMap).bindPopup('<strong>Bekasi Kota</strong><br>Lokasi absensi').openPopup();
        }

        initLocationMap();

        const cameraModal = document.getElementById('camera-modal');
        const cameraPreview = document.getElementById('camera-preview');
        const cameraCanvas = document.getElementById('camera-canvas');
        const cameraMessage = document.getElementById('camera-message');
        const cameraCapture = document.getElementById('camera-capture');
        const cameraCancel = document.getElementById('camera-cancel');
        let cameraStream;
        let pendingAttendanceForm;

        function stopCamera() {
            if (cameraStream) {
                cameraStream.getTracks().forEach(function (track) {
                    track.stop();
                });
                cameraStream = null;
            }
            cameraPreview.srcObject = null;
        }

        async function startCamera() {
            cameraMessage.textContent = '';
            cameraCapture.disabled = true;

            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                cameraMessage.textContent = 'Kamera tidak didukung oleh browser ini.';
                return;
            }

            try {
                cameraStream = await navigator.mediaDevices.getUserMedia({
                    video: { facingMode: 'user', width: { ideal: 640 }, height: { ideal: 480 } },
                    audio: false
                });
                cameraPreview.srcObject = cameraStream;
                await cameraPreview.play();
                cameraCapture.disabled = false;
            } catch (error) {
                cameraMessage.textContent = 'Izinkan akses kamera untuk melanjutkan absensi.';
            }
        }

        function closeCameraModal() {
            stopCamera();
            cameraModal.hidden = true;
            pendingAttendanceForm = null;
        }

        function updateLocationMap(latitude, longitude) {
            const coordinates = [latitude, longitude];
            const locationLabel = document.querySelector('.location-row strong');

            if (locationLabel) {
                locationLabel.textContent = latitude.toFixed(5) + ', ' + longitude.toFixed(5);
            }

            if (locationMap && locationMarker && window.L) {
                locationMarker.setLatLng(coordinates);
                locationMap.setView(coordinates, 16);
                locationMarker.bindPopup('<strong>Lokasi absensi saat ini</strong>').openPopup();
            }
        }

        function applyFallbackLocation(form, warningMessage) {
            if (form) {
                form.elements.latitude.value = defaultLat;
                form.elements.longitude.value = defaultLng;
            }

            updateLocationMap(defaultLat, defaultLng);

            const locationLabel = document.querySelector('.location-row strong');
            if (locationLabel) {
                locationLabel.textContent = 'Gg. Tirta (' + defaultLat.toFixed(5) + ', ' + defaultLng.toFixed(5) + ')';
            }

            if (cameraModal && !cameraModal.hidden) {
                cameraMessage.textContent = warningMessage;
            }

            const locationRow = document.querySelector('.location-row');
            if (locationRow) {
                let warning = locationRow.querySelector('[data-location-warning]');
                if (!warning) {
                    warning = document.createElement('small');
                    warning.dataset.locationWarning = '';
                    warning.style.cssText = 'margin-left:auto;color:#c17a2d;font-size:9px;';
                    locationRow.appendChild(warning);
                }
                warning.textContent = 'Fallback lokasi';
            }
        }

        function requestLocation(form, submitAfterLocation) {
            if (cameraModal && !cameraModal.hidden) {
                cameraMessage.textContent = 'Mendeteksi lokasi...';
            }

            if (!navigator.geolocation) {
                applyFallbackLocation(form, 'Lokasi tidak didukung. Menggunakan lokasi fallback.');
                if (submitAfterLocation && form) form.submit();
                return;
            }

            navigator.geolocation.getCurrentPosition(function (position) {
                const latitude = position.coords.latitude;
                const longitude = position.coords.longitude;
                if (form) {
                    form.elements.latitude.value = latitude;
                    form.elements.longitude.value = longitude;
                }
                updateLocationMap(latitude, longitude);

                const warning = document.querySelector('[data-location-warning]');
                if (warning) warning.remove();

                if (submitAfterLocation && form) {
                    stopCamera();
                    cameraModal.hidden = true;
                    form.submit();
                }
            }, function (error) {
                const warningMessage = error && error.code === 1
                    ? 'Izin lokasi ditolak. Menggunakan lokasi fallback Gg. Tirta.'
                    : 'Lokasi tidak dapat dideteksi. Menggunakan lokasi fallback Gg. Tirta.';
                applyFallbackLocation(form, warningMessage);
                if (submitAfterLocation && form) form.submit();
            }, geolocationOptions);
        }

        requestLocation(null, false);

        cameraCapture.addEventListener('click', function () {
            if (!cameraPreview.videoWidth || !cameraPreview.videoHeight) {
                cameraMessage.textContent = 'Kamera belum siap. Silakan coba lagi.';
                return;
            }

            cameraCanvas.width = cameraPreview.videoWidth;
            cameraCanvas.height = cameraPreview.videoHeight;
            const context = cameraCanvas.getContext('2d');
            context.translate(cameraCanvas.width, 0);
            context.scale(-1, 1);
            context.drawImage(cameraPreview, 0, 0, cameraCanvas.width, cameraCanvas.height);
            pendingAttendanceForm.elements.photo.value = cameraCanvas.toDataURL('image/jpeg', .82);
            requestLocation(pendingAttendanceForm, true);
        });

        cameraCancel.addEventListener('click', closeCameraModal);
        cameraModal.addEventListener('click', function (event) {
            if (event.target === cameraModal) closeCameraModal();
        });

        document.querySelectorAll('[data-attendance-form]').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (form.elements.photo.value) return;

                event.preventDefault();
                pendingAttendanceForm = form;
                cameraModal.hidden = false;
                startCamera();
                requestLocation(form, false);
            });
        });

        const attendanceSearch = document.getElementById('attendance-search');
        if (attendanceSearch) {
            const attendanceRows = Array.from(document.querySelectorAll('[data-attendance-row]'));
            const noDataMessage = document.getElementById('attendance-no-data');
            const noResultsMessage = document.getElementById('attendance-search-empty');

            const filterAttendanceRows = function () {
                const searchTerm = attendanceSearch.value.trim().toLocaleLowerCase('id');
                let visibleRows = 0;

                attendanceRows.forEach(function (row) {
                    const employeeName = row.querySelector('.employee').textContent.toLocaleLowerCase('id');
                    const matches = employeeName.includes(searchTerm);

                    row.classList.toggle('is-filtered', !matches);
                    if (matches) visibleRows++;
                });

                if (noDataMessage) noDataMessage.classList.toggle('is-filtered', searchTerm.length > 0);
                if (noResultsMessage) noResultsMessage.classList.toggle('is-hidden', searchTerm.length === 0 || visibleRows > 0);
            };

            attendanceSearch.addEventListener('input', filterAttendanceRows);
            filterAttendanceRows();
        }
    </script>
    @include('partials.mobile-sidebar-script')
</body>
</html>
