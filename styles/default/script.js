document.addEventListener('DOMContentLoaded', function () {
	const dashboards = document.querySelectorAll('.wp-dashboard');

	dashboards.forEach(function (dashboard) {
		const tabs = dashboard.querySelectorAll('.wp-dashboard-tab-btn');
		const panels = dashboard.querySelectorAll('.wp-dashboard-tab-panel');

		tabs.forEach(function (tab) {
			tab.addEventListener('click', function () {
				const target = this.getAttribute('data-tab');

				// Deactivate all tabs and panels inside this dashboard.
				tabs.forEach(function (t) {
					t.classList.remove('active');
					t.setAttribute('aria-selected', 'false');
				});
				panels.forEach(function (p) {
					p.classList.remove('active');
					p.setAttribute('hidden', 'hidden');
				});

				// Activate the current tab and panel.
				this.classList.add('active');
				this.setAttribute('aria-selected', 'true');
				const panel = document.getElementById('wp-dashboard-tab-' + target);
				if (panel) {
					panel.classList.add('active');
					panel.removeAttribute('hidden');
				}
			});
		});
	});
});