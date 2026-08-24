document.addEventListener('DOMContentLoaded', function () {
    const dashboards = document.querySelectorAll('.wp-dashboard');

    dashboards.forEach(function (dashboard) {
        const tabs = dashboard.querySelectorAll('.wp-dashboard-tab-btn');
        const panels = dashboard.querySelectorAll('.wp-dashboard-tab-panel');

        tabs.forEach(function (tab) {
            tab.addEventListener('click', function () {
                const target = this.getAttribute('data-tab');

                // Deactivate all
                tabs.forEach(t => {
                    t.classList.remove('active');
                    t.setAttribute('aria-selected', 'false');
                });
                panels.forEach(p => {
                    p.classList.remove('active');
                });

                // Activate selected tab
                this.classList.add('active');
                this.setAttribute('aria-selected', 'true');

                // Show target panel with a tiny delay to let opacity transition work
                const panel = document.getElementById('wp-dashboard-tab-' + target);
                if (panel) {
                    setTimeout(() => {
                        panel.classList.add('active');
                        panel.removeAttribute('hidden');
                    }, 15); // 15ms is enough to retrigger CSS transition
                }
            });
        });
    });
});