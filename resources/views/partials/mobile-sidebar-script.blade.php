<script>
    (function () {
        const sidebar = document.getElementById('app-sidebar');
        const toggle = document.getElementById('sidebar-toggle');
        const backdrop = document.getElementById('sidebar-backdrop');
        const notice = document.getElementById('notice');
        let noticeTimer;

        window.showNotice = function (message) {
            if (!notice) return;
            notice.textContent = message;
            notice.classList.add('show');
            window.clearTimeout(noticeTimer);
            noticeTimer = window.setTimeout(function () {
                notice.classList.remove('show');
            }, 2800);
        };

        if (notice && notice.textContent.trim()) {
            noticeTimer = window.setTimeout(function () {
                notice.classList.remove('show');
            }, 3500);
        }

        if (!sidebar || !toggle || !backdrop) return;

        function closeSidebar() {
            sidebar.classList.remove('is-open');
            backdrop.classList.remove('is-visible');
            toggle.setAttribute('aria-expanded', 'false');
            toggle.setAttribute('aria-label', 'Buka menu');
            toggle.querySelector('i').className = 'bi bi-list';
            document.body.classList.remove('sidebar-open');
            window.setTimeout(function () {
                if (!backdrop.classList.contains('is-visible')) backdrop.hidden = true;
            }, 240);
        }

        function openSidebar() {
            backdrop.hidden = false;
            window.requestAnimationFrame(function () {
                backdrop.classList.add('is-visible');
                sidebar.classList.add('is-open');
            });
            toggle.setAttribute('aria-expanded', 'true');
            toggle.setAttribute('aria-label', 'Tutup menu');
            toggle.querySelector('i').className = 'bi bi-x-lg';
            document.body.classList.add('sidebar-open');
        }

        toggle.addEventListener('click', function () {
            if (sidebar.classList.contains('is-open')) {
                closeSidebar();
            } else {
                openSidebar();
            }
        });
        backdrop.addEventListener('click', closeSidebar);
        sidebar.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                if (window.matchMedia('(max-width: 780px)').matches) closeSidebar();
            });
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && sidebar.classList.contains('is-open')) closeSidebar();
        });
        window.addEventListener('resize', function () {
            if (window.innerWidth > 780 && sidebar.classList.contains('is-open')) closeSidebar();
        });
    })();
</script>
