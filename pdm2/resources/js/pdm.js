/* ===== PDM Tebo – Interactive JS ===== */
/* Hanya untuk interaksi UI: tema, mobile menu, tabs, filter. Tanpa data hardcode. */

document.addEventListener('DOMContentLoaded', function () {
    // ===== Mobile Menu =====
    const mbBtn = document.getElementById('mb');
    const nav = document.getElementById('nv');
    if (mbBtn && nav) {
        mbBtn.addEventListener('click', function () {
            nav.classList.toggle('open');
        });
        nav.addEventListener('click', function (e) {
            if (e.target.tagName === 'A') nav.classList.remove('open');
        });
    }

    // ===== Admin Sidebar Toggle (mobile) =====
    const sidebarToggle = document.getElementById('sidebar-toggle');
    const sidebar = document.querySelector('.sidebar');
    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', function () {
            sidebar.classList.toggle('open');
        });
    }

    // ===== Tabs Component =====
    document.querySelectorAll('[data-tabs]').forEach(function (tabGroup) {
        const buttons = tabGroup.querySelectorAll('.tab');
        const targetId = tabGroup.dataset.tabs;
        const panels = document.querySelectorAll('[data-tab-panel="' + targetId + '"]');

        buttons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                buttons.forEach(function (b) {
                    b.setAttribute('aria-pressed', 'false');
                    b.classList.remove('active');
                });
                btn.setAttribute('aria-pressed', 'true');
                btn.classList.add('active');

                const target = btn.dataset.target;
                panels.forEach(function (p) {
                    p.hidden = p.dataset.value !== target;
                });
            });
        });
    });

    // ===== Confirm Delete =====
    document.querySelectorAll('[data-confirm]').forEach(function (el) {
        el.addEventListener('click', function (e) {
            if (!confirm(el.dataset.confirm || 'Yakin ingin menghapus?')) {
                e.preventDefault();
            }
        });
    });

    // ===== Auto-dismiss alerts =====
    document.querySelectorAll('.alert[data-dismiss]').forEach(function (alert) {
        setTimeout(function () {
            alert.style.transition = 'opacity .3s';
            alert.style.opacity = '0';
            setTimeout(function () { alert.remove(); }, 300);
        }, 4000);
    });

    // ===== Card animations =====
    const observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.style.animationDelay = Math.min(entry.target.dataset.index || 0, 14) * 55 + 'ms';
                entry.target.classList.add('animate-up');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.card, .ag').forEach(function (el, i) {
        el.dataset.index = i;
        observer.observe(el);
    });
});
