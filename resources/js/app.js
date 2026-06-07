import './bootstrap';

window.dashboardShell = function dashboardShell() {
    return {
        sidebarOpen: false,
        profileMenuOpen: false,
        toggleTheme() {
            document.documentElement.classList.toggle('dark');
            localStorage.setItem('theme', document.documentElement.classList.contains('dark') ? 'dark' : 'light');
        },
    };
};

if (
    localStorage.getItem('theme') === 'dark'
    || (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches)
) {
    document.documentElement.classList.add('dark');
}

document.addEventListener('DOMContentLoaded', () => {
    if (window.lucide) {
        window.lucide.createIcons();
    }

    const activityChart = document.querySelector('#activityChart');

    if (activityChart && window.ApexCharts) {
        new window.ApexCharts(activityChart, {
            chart: {
                type: 'area',
                height: 320,
                toolbar: { show: false },
                foreColor: document.documentElement.classList.contains('dark') ? '#CBD5E1' : '#475569',
            },
            series: [
                { name: 'GitHub activity', data: [18, 31, 28, 45, 38, 52, 61] },
                { name: 'Portfolio traffic', data: [12, 22, 34, 30, 48, 55, 72] },
            ],
            colors: ['#3B82F6', '#14B8A6'],
            dataLabels: { enabled: false },
            stroke: { curve: 'smooth', width: 3 },
            fill: {
                type: 'gradient',
                gradient: { opacityFrom: 0.35, opacityTo: 0.03 },
            },
            grid: { borderColor: document.documentElement.classList.contains('dark') ? '#334155' : '#E2E8F0' },
            xaxis: { categories: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] },
        }).render();
    }
});
