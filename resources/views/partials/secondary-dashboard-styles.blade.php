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
    body { margin: 0; background: linear-gradient(135deg, #f7f8fc 0%, var(--canvas) 55%, #f0f3fb 100%); color: var(--ink); font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; font-size: 14px; }
    button, input, select, textarea { font: inherit; }
    button { cursor: pointer; }
    .app { min-height: 100vh; }
    .sidebar { position: fixed; inset: 0 auto 0 0; z-index: 4; width: 248px; display: flex; flex-direction: column; padding: 27px 17px 20px; border-right: 1px solid var(--line); background: #fff; }
    .brand { display: flex; align-items: center; gap: 11px; padding: 0 12px; color: var(--ink); font-size: 19px; font-weight: 750; text-decoration: none; }
    .brand-mark { display: grid; width: 35px; height: 35px; place-items: center; border-radius: 11px; background: var(--blue); color: #fff; font-size: 18px; }
    .brand span span { color: var(--blue); }
    .company-switch { display: flex; align-items: center; gap: 10px; margin: 31px 2px 28px; padding: 12px; border: 1px solid var(--line); border-radius: 12px; }
    .company-icon { display: grid; width: 34px; height: 34px; place-items: center; border-radius: 9px; background: #eef0ff; color: var(--blue); }
    .company-info { flex: 1; min-width: 0; }
    .company-info strong, .company-info small { display: block; }
    .company-info strong { font-size: 12px; }
    .company-info small { margin-top: 3px; color: var(--muted); font-size: 10px; }
    .nav-label { margin: 0 12px 10px; color: #a4aec0; font-size: 10px; font-weight: 700; letter-spacing: 1.1px; text-transform: uppercase; }
    .nav-list { display: grid; gap: 5px; }
    .nav-link { display: flex; align-items: center; gap: 13px; min-height: 42px; padding: 0 13px; border-radius: 9px; color: #737f97; font-size: 12px; font-weight: 550; text-decoration: none; }
    .nav-link i { width: 16px; font-size: 16px; }
    .nav-link:hover, .nav-link.active { background: #f0f2ff; color: var(--blue); }
    .nav-badge { margin-left: auto; padding: 3px 7px; border-radius: 20px; background: #fff0e7; color: #e9864b; font-size: 10px; }
    .sidebar-bottom { margin-top: auto; }
    .help-card { margin: 0 2px 17px; padding: 14px; border-radius: 12px; background: #f6f7ff; }
    .help-card i { color: var(--blue); font-size: 18px; }
    .help-card strong { display: block; margin-top: 8px; font-size: 11px; }
    .help-card p { margin: 5px 0 10px; color: var(--muted); font-size: 10px; line-height: 1.5; }
    .help-card a { color: var(--blue); font-size: 10px; font-weight: 700; text-decoration: none; }
    .profile { display: flex; align-items: center; gap: 10px; padding: 14px 5px 0; border-top: 1px solid var(--line); }
    .avatar { display: grid; width: 36px; height: 36px; flex: 0 0 auto; place-items: center; border-radius: 50%; background: #ffe2cf; color: #a85d37; font-size: 11px; font-weight: 750; }
    .profile-copy { min-width: 0; flex: 1; }
    .profile-copy strong, .profile-copy small { display: block; }
    .profile-copy strong { font-size: 11px; }
    .profile-copy small { margin-top: 3px; color: var(--muted); font-size: 10px; }
    .main { min-height: 100vh; margin-left: 248px; }
    .topbar { position: sticky; top: 0; z-index: 3; display: flex; align-items: center; justify-content: space-between; height: 72px; padding: 0 39px; border-bottom: 1px solid var(--line); background: rgba(255,255,255,.94); backdrop-filter: blur(12px); }
    .topbar-leading { display: flex; align-items: center; gap: 12px; }
    .breadcrumb { color: var(--muted); font-size: 12px; }
    .breadcrumb strong { color: var(--ink); font-weight: 650; }
    .top-actions { display: flex; align-items: center; gap: 20px; }
    .search { display: flex; align-items: center; gap: 9px; width: 210px; padding: 9px 11px; border: 1px solid var(--line); border-radius: 8px; color: #a2acbd; }
    .search input { width: 100%; border: 0; outline: 0; color: var(--ink); font-size: 11px; }
    .search input::placeholder { color: #a2acbd; }
    .icon-button { position: relative; display: grid; width: 34px; height: 34px; place-items: center; border: 0; border-radius: 9px; background: transparent; color: #66728a; font-size: 17px; }
    .icon-button:hover { background: #f3f5fa; }
    .notification-dot { position: absolute; top: 7px; right: 7px; width: 6px; height: 6px; border: 1px solid #fff; border-radius: 50%; background: #f07878; }
    .content { max-width: 1440px; margin: 0 auto; padding: 34px 39px 48px; }
    .page-heading { display: flex; align-items: flex-end; justify-content: space-between; gap: 18px; margin-bottom: 24px; }
    .page-heading h1 { margin: 0; font-size: 22px; letter-spacing: -.6px; }
    .page-heading p { margin: 7px 0 0; color: var(--muted); font-size: 12px; }
    .date-chip { display: flex; align-items: center; gap: 8px; padding: 10px 12px; border: 1px solid var(--line); border-radius: 9px; background: #fff; color: #68748b; font-size: 11px; }
    .date-chip i { color: var(--blue); font-size: 14px; }
    .card { border: 1px solid var(--line); border-radius: 16px; background: #fff; box-shadow: 0 6px 20px rgba(32,45,75,.045); transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease; }
    .card:hover { border-color: #dfe5f2; box-shadow: 0 10px 26px rgba(32,45,75,.075); transform: translateY(-2px); }
    .section-heading { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin: 28px 0 13px; }
    .section-heading h2 { margin: 0; font-size: 14px; }
    .link-small { color: var(--blue); font-size: 10px; font-weight: 650; text-decoration: none; }
    .sidebar-toggle { display: none; width: 36px; height: 36px; place-items: center; border: 1px solid var(--line); border-radius: 10px; background: #fff; color: var(--ink); font-size: 18px; }
    .sidebar-backdrop { display: none; }
    .sidebar-backdrop[hidden] { display: none !important; }
    .notice { position: fixed; top: 88px; right: 24px; z-index: 10; display: flex; align-items: center; gap: 10px; max-width: calc(100% - 48px); padding: 13px 14px; overflow: hidden; border-radius: 10px; background: #263450; box-shadow: 0 8px 28px rgba(25,35,58,.2); color: #fff; font-size: 12px; opacity: 0; pointer-events: none; transform: translateY(-10px) scale(.98); transition: opacity .24s ease, transform .24s ease; }
    .notice.show { opacity: 1; pointer-events: auto; transform: translateY(0) scale(1); animation: notice-enter .28s ease-out; }
    .notice.notice-success { background: #207a54; }
    .notice.notice-error { background: #a93c3c; }
    .notice.notice-neutral { background: #263450; }
    .notice__icon { flex: 0 0 auto; font-size: 17px; }
    .notice__text { flex: 1; line-height: 1.45; }
    .notice__close { display: grid; width: 28px; height: 28px; flex: 0 0 auto; place-items: center; border: 0; border-radius: 8px; background: rgba(255,255,255,.12); color: #fff; font-size: 12px; transition: background .2s ease, transform .2s ease; }
    .notice__close:hover { background: rgba(255,255,255,.22); transform: scale(1.05); }
    .notice::after { content: ''; position: absolute; right: 0; bottom: 0; left: 0; height: 3px; background: rgba(255,255,255,.55); transform-origin: left; }
    .notice.show::after { animation: notice-progress var(--notice-duration, 3500ms) linear forwards; }
    @keyframes notice-enter { from { opacity: 0; transform: translateY(-10px) scale(.98); } to { opacity: 1; transform: translateY(0) scale(1); } }
    @keyframes notice-progress { from { transform: scaleX(1); } to { transform: scaleX(0); } }
    button:focus-visible, a:focus-visible, input:focus-visible, select:focus-visible, textarea:focus-visible { outline: 3px solid rgba(83,104,232,.3); outline-offset: 2px; }
    .schedule-summary { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 15px; margin-bottom: 22px; }
    .summary-card { display: flex; align-items: center; gap: 13px; padding: 18px; }
    .summary-icon { display: grid; width: 42px; height: 42px; flex: 0 0 auto; place-items: center; border-radius: 12px; background: #eff1ff; color: var(--blue); font-size: 18px; }
    .summary-copy small, .summary-copy strong { display: block; }
    .summary-copy small { color: var(--muted); font-size: 10px; }
    .summary-copy strong { margin-top: 5px; font-size: 17px; }
    .schedule-grid { display: grid; grid-template-columns: repeat(7, minmax(130px, 1fr)); gap: 12px; overflow-x: auto; padding: 2px 2px 12px; }
    .schedule-day { min-height: 155px; padding: 16px; }
    .schedule-day.off { background: #fafbfe; }
    .schedule-day-name { margin: 0; font-size: 12px; }
    .schedule-time { display: flex; align-items: center; gap: 7px; margin-top: 19px; color: #53627c; font-size: 11px; font-weight: 650; }
    .schedule-time i { color: var(--blue); }
    .day-state { display: inline-flex; margin-top: 13px; padding: 5px 8px; border-radius: 30px; background: #eaf8f1; color: #32966b; font-size: 9px; font-weight: 700; }
    .schedule-day.off .day-state { background: #f0f2f6; color: #8994a8; }
    .schedule-note { margin-top: 20px; padding: 16px 18px; color: #68748b; font-size: 11px; line-height: 1.6; }
    .requests-layout { display: grid; grid-template-columns: minmax(0, 1.1fr) minmax(290px, .9fr); gap: 18px; align-items: start; }
    .request-form-card, .request-list-card { padding: 21px; }
    .card-heading { margin: 0 0 17px; font-size: 13px; }
    .request-form { display: grid; gap: 14px; }
    .form-fields { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
    .form-field { display: grid; gap: 7px; color: #65728b; font-size: 11px; font-weight: 650; }
    .form-field.full { grid-column: 1 / -1; }
    .form-input { width: 100%; min-height: 42px; padding: 10px 12px; border: 1px solid #e3e8f1; border-radius: 9px; background: #fbfcfe; color: var(--ink); font-size: 12px; }
    textarea.form-input { min-height: 96px; resize: vertical; }
    .form-button { display: inline-flex; min-height: 40px; align-items: center; justify-content: center; gap: 8px; padding: 10px 16px; border: 0; border-radius: 9px; background: var(--blue); color: #fff; font-size: 11px; font-weight: 700; transition: background .2s ease, transform .2s ease; }
    .form-button:hover { background: var(--blue-dark); transform: translateY(-1px); }
    .form-actions { display: flex; justify-content: flex-end; }
    .request-list { display: grid; gap: 12px; }
    .request-item { padding: 14px; border: 1px solid var(--line); border-radius: 12px; background: #fff; }
    .request-item-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 10px; }
    .request-type { margin: 0; font-size: 11px; font-weight: 700; }
    .request-dates { margin: 6px 0 0; color: var(--muted); font-size: 10px; }
    .request-reason { margin: 11px 0 0; color: #53627c; font-size: 11px; line-height: 1.5; overflow-wrap: anywhere; }
    .request-status { flex: 0 0 auto; padding: 5px 8px; border-radius: 30px; background: #fff4e5; color: #b8792a; font-size: 9px; font-weight: 700; }
    .request-status.approved { background: #eaf8f1; color: #32966b; }
    .request-status.rejected { background: #fff0f0; color: #c45050; }
    .empty-state { padding: 30px 16px; color: var(--muted); font-size: 11px; text-align: center; }
    .table-card { overflow: hidden; }
    .data-table-wrapper { overflow-x: auto; }
    .data-table { width: 100%; min-width: 760px; border-collapse: collapse; text-align: left; }
    .data-table.wide { min-width: 980px; }
    .data-table th { padding: 13px 17px; background: #fafbfe; color: #8792a8; font-size: 9px; font-weight: 700; letter-spacing: .45px; text-transform: uppercase; white-space: nowrap; }
    .data-table td { padding: 14px 17px; border-top: 1px solid #f0f2f7; color: #5e6b83; font-size: 11px; vertical-align: middle; }
    .data-table tbody tr:hover { background: #fbfcff; }
    .table-person strong, .table-person small { display: block; }
    .table-person strong { color: var(--ink); font-size: 11px; }
    .table-person small { margin-top: 4px; color: var(--muted); font-size: 10px; }
    .status-label { display: inline-flex; align-items: center; padding: 5px 9px; border-radius: 30px; background: #eef2ff; color: #566bd7; font-size: 9px; font-weight: 700; white-space: nowrap; }
    .status-label.success { background: #eaf8f1; color: #32966b; }
    .status-label.warning { background: #fff4e5; color: #b8792a; }
    .status-label.danger { background: #fff0f0; color: #c45050; }
    .table-caption { margin: 0; padding: 11px 17px; border-top: 1px solid #f0f2f7; color: var(--muted); font-size: 10px; }
    .currency { color: var(--ink); font-variant-numeric: tabular-nums; white-space: nowrap; }
    .form-error { color: #c45050; font-size: 10px; font-weight: 500; }
    @media (max-width: 1100px) {
        .sidebar { width: 218px; }
        .main { margin-left: 218px; }
        .topbar { padding: 0 25px; }
        .content { padding-right: 25px; padding-left: 25px; }
        .schedule-grid { grid-template-columns: repeat(7, minmax(120px, 1fr)); }
    }
    @media (max-width: 780px) {
        .sidebar { z-index: 6; width: min(280px, 86vw); align-items: stretch; padding: 24px 17px 20px; box-shadow: 12px 0 32px rgba(20,32,58,.12); transform: translateX(-105%); transition: transform .24s ease; }
        .sidebar.is-open { transform: translateX(0); }
        .sidebar-bottom { display: flex; flex-direction: column; }
        .main { margin-left: 0; }
        .sidebar-toggle { display: grid; }
        .sidebar-backdrop { position: fixed; inset: 0; z-index: 5; display: block; width: 100%; height: 100%; border: 0; background: rgba(18,30,55,.4); opacity: 0; transition: opacity .24s ease; }
        .sidebar-backdrop.is-visible { opacity: 1; }
        body.sidebar-open { overflow: hidden; }
        .topbar { height: 62px; padding: 0 18px; }
        .content { padding: 26px 18px 38px; }
        .requests-layout { grid-template-columns: 1fr; }
    }
    @media (max-width: 520px) {
        .topbar { padding: 0 13px; }
        .top-actions { gap: 7px; }
        .search { width: 112px; }
        .breadcrumb { display: none; }
        .content { padding: 22px 13px 32px; }
        .page-heading { align-items: flex-start; flex-direction: column; gap: 10px; }
        .page-heading h1 { font-size: 19px; }
        .date-chip { padding: 8px; font-size: 9px; }
        .schedule-summary { gap: 9px; }
        .summary-card { gap: 9px; padding: 13px 10px; }
        .form-fields { grid-template-columns: 1fr; }
        .form-field.full { grid-column: auto; }
        .request-form-card, .request-list-card { padding: 16px; }
        .form-button { width: 100%; }
        .form-actions { flex-direction: column; }
    }
    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; }
    }
</style>
