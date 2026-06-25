@extends('admin.layouts.app')

@push('styles_top')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

    .dashboard-wrapper {
        font-family: 'Inter', sans-serif;
        color: #111827;
        padding: 24px;
        background: #f9fafb;
        min-height: 100vh;
    }

    /* Header */
    .dashboard-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px; }
    .header-title { font-size: 24px; font-weight: 700; margin-bottom: 4px; }
    .header-subtitle { font-size: 14px; color: #6b7280; }
    .header-actions { display: flex; gap: 12px; }
    .filter-btn, .filter-select {
        display: flex; align-items: center; gap: 8px; background: #fff; border: 1px solid #e5e7eb; border-radius: 8px;
        padding: 8px 16px; font-size: 14px; font-weight: 500; color: #374151; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); cursor: pointer;
    }
    .filter-select {
        padding-right: 32px; appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%236b7280'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
        background-repeat: no-repeat; background-position: right 8px center; background-size: 16px;
    }

    /* KPI Cards */
    .kpi-row { display: grid; grid-template-columns: 1fr 1fr 1.6fr 1fr 1fr; gap: 16px; margin-bottom: 24px; }
    .kpi-card { background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 20px; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05); display: flex; flex-direction: column; justify-content: space-between; }
    .kpi-card.highlight-border { border: 1px solid #a855f7; box-shadow: 0 0 0 1px #a855f720; }
    .kpi-top { display: flex; align-items: flex-start; gap: 12px; }
    .kpi-icon { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }
    .kpi-info { display: flex; flex-direction: column; }
    .kpi-title { font-size: 13px; color: #6b7280; font-weight: 500; margin-bottom: 4px; }
    .kpi-value { font-size: 24px; font-weight: 700; color: #111827; line-height: 1; }
    .kpi-trend-row { margin-top: 16px; font-size: 12px; color: #6b7280; display: flex; align-items: center; gap: 6px; }
    .kpi-trend { font-weight: 600; display: flex; align-items: center; gap: 2px; }
    .kpi-trend.up { color: #10b981; }
    .kpi-trend.down { color: #ef4444; }

    /* Active vs Inactive Card */
    .kpi-wide-title { text-align: center; font-size: 14px; font-weight: 600; margin-bottom: 16px; }
    .kpi-split { display: flex; justify-content: space-around; }
    .kpi-split-item { display: flex; flex-direction: column; align-items: center; text-align: center; }
    .split-header { display: flex; align-items: center; gap: 8px; margin-bottom: 12px; }
    .split-icon { width: 24px; height: 24px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 12px; }
    .split-title { font-size: 13px; font-weight: 500; color: #374151; }
    .split-value { font-size: 20px; font-weight: 700; margin-bottom: 4px; }
    .split-percent { font-size: 13px; font-weight: 600; margin-bottom: 8px; }
    .split-item-green .split-icon { background: #d1fae5; color: #059669; }
    .split-item-green .split-value, .split-item-green .split-percent { color: #059669; }
    .split-item-red .split-icon { background: #fee2e2; color: #dc2626; }
    .split-item-red .split-value, .split-item-red .split-percent { color: #dc2626; }

    /* Charts Section */
    .charts-container { background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 24px; margin-bottom: 24px; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05); }
    .chart-tabs-wrapper { display: flex; justify-content: center; margin-bottom: 24px; }
    .chart-tabs { display: flex; border: 1px solid #e5e7eb; border-radius: 8px; padding: 4px; background: #fff; }
    .chart-tab { padding: 8px 24px; border-radius: 6px; font-size: 13px; font-weight: 600; color: #6b7280; border: none; background: transparent; cursor: pointer; transition: all 0.2s; }
    .chart-tab.active { background: #4f46e5; color: #fff; }
    .charts-grid { display: grid; grid-template-columns: 1fr; gap: 32px; }
    .chart-box { display: flex; flex-direction: column; }
    .chart-header { display: flex; justify-content: flex-start; gap: 12px; margin-bottom: 16px; }
    .chart-select { border: 1px solid #e5e7eb; border-radius: 6px; padding: 4px 28px 4px 12px; font-size: 12px; color: #374151; background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%236b7280'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E") no-repeat right 8px center; background-size: 12px; appearance: none; }
    .chart-footer { text-align: center; font-size: 12px; color: #6b7280; margin-top: 16px; }

    /* Leaderboard */
    .leaderboard-card { background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 24px; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05); }
    .leaderboard-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
    .leaderboard-title { font-size: 18px; font-weight: 700; display: flex; align-items: center; gap: 8px; }
    .leaderboard-actions { display: flex; align-items: center; gap: 16px; }
    .toggle-group { display: flex; background: #f3f4f6; border-radius: 6px; padding: 2px; }
    .toggle-btn { padding: 4px 16px; border-radius: 4px; font-size: 12px; font-weight: 600; color: #6b7280; border: none; background: transparent; cursor: pointer; }
    .toggle-btn.active { background: #fff; color: #111827; box-shadow: 0 1px 2px rgba(0,0,0,0.05); }
    .sort-by-wrap { display: flex; align-items: center; gap: 8px; font-size: 12px; color: #6b7280; }
    .sort-by-select { border: none; background: transparent url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%236b7280'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E") no-repeat right center; background-size: 12px; padding-right: 16px; font-weight: 600; color: #111827; appearance: none; outline: none; }
    .table { width: 100%; border-collapse: collapse; }
    .table th { text-align: left; font-size: 12px; font-weight: 500; color: #6b7280; padding: 12px 16px; border-bottom: 1px solid #f3f4f6; }
    .table td { padding: 16px; font-size: 13px; font-weight: 500; color: #374151; border-bottom: 1px solid #f9fafb; vertical-align: middle; }
    .sector-col { display: flex; align-items: center; gap: 12px; font-weight: 600; color: #111827; }
    .sector-icon { color: #8b5cf6; font-size: 16px; }
    .progress-bar-bg { width: 80px; height: 6px; background: #f3f4f6; border-radius: 3px; display: inline-block; vertical-align: middle; margin-left: 12px; overflow: hidden; }
    .progress-bar-fill { height: 100%; background: #10b981; border-radius: 3px; }
    .rating-star { color: #fbbf24; font-size: 12px; margin-left: 4px; }
    
    @media (max-width: 1200px) { .kpi-row { grid-template-columns: 1fr 1fr; } }
    @media (max-width: 768px) { .kpi-row { grid-template-columns: 1fr; } .dashboard-header { flex-direction: column; gap: 16px; } }
</style>
@endpush

@section('content')
<div class="dashboard-wrapper">
    <!-- Header -->
    <div class="dashboard-header">
        <div>
            <h1 class="header-title">{{ __('main.overview') }}</h1>
            <p class="header-subtitle">{{ __('main.general_overview') }}</p>
        </div>
        
        <form action="" method="GET" id="filterForm" class="header-actions">
            <button type="button" class="filter-btn" id="datePickerBtn">
                <i class="far fa-calendar-alt"></i>
                <span>May 1 - May 31, 2026</span>
                <i class="fas fa-chevron-down" style="font-size: 10px; margin-left: 4px;"></i>
            </button>

            <select name="sector_id" class="filter-select">
                <option value="">{{ __('main.all_branches') }}</option>
                <option value="1">{{ __('main.riyadh_branch') }}</option>
                <option value="2">{{ __('main.jeddah_branch') }}</option>
            </select>
        </form>
    </div>

    <!-- KPI Cards -->
    <div class="kpi-row">
        <!-- Total Learners -->
        <div class="kpi-card">
            <div class="kpi-top">
                <div class="kpi-icon" style="background: #f3e8ff; color: #9333ea;"><i class="fas fa-users"></i></div>
                <div class="kpi-info">
                    <span class="kpi-title">{{ __('main.total_users') }}</span>
                    <span class="kpi-value">5,432</span>
                </div>
            </div>
            <div class="kpi-trend-row">
                <span class="kpi-trend up"><i class="fas fa-arrow-up"></i> 6.2%</span>
                <span>vs Apr 1 - Apr 30</span>
            </div>
        </div>

        <!-- Total Courses -->
        <div class="kpi-card">
            <div class="kpi-top">
                <div class="kpi-icon" style="background: #e0f2fe; color: #0284c7;"><i class="fas fa-book-open"></i></div>
                <div class="kpi-info">
                    <span class="kpi-title">{{ __('main.total_courses') }}</span>
                    <span class="kpi-value">128</span>
                </div>
            </div>
            <div class="kpi-trend-row">
                <span class="kpi-trend up"><i class="fas fa-arrow-up"></i> 4.5%</span>
                <span>vs Apr 1 - Apr 30</span>
            </div>
        </div>

        <!-- Active vs Inactive Learner -->
        <div class="kpi-card">
            <div class="kpi-wide-title">{{ __('main.active_vs_inactive') }}</div>
            <div class="kpi-split">
                <div class="kpi-split-item split-item-green">
                    <div class="split-header">
                        <div class="split-icon"><i class="fas fa-user"></i></div>
                        <span class="split-title">{{ __('main.active_learners') }}</span>
                    </div>
                    <div class="split-value">4,120</div>
                    <div class="split-percent">(75.8%)</div>
                    <div class="kpi-trend up"><i class="fas fa-arrow-up"></i> 12.6%</div>
                </div>
                <div class="kpi-split-item split-item-red">
                    <div class="split-header">
                        <div class="split-icon"><i class="fas fa-user"></i></div>
                        <span class="split-title">{{ __('main.inactive_learners') }}</span>
                    </div>
                    <div class="split-value">1,312</div>
                    <div class="split-percent">(24.2%)</div>
                    <div class="kpi-trend down"><i class="fas fa-arrow-down"></i> -7.3%</div>
                </div>
            </div>
        </div>

        <!-- Total Training Hours -->
        <div class="kpi-card">
            <div class="kpi-top">
                <div class="kpi-icon" style="background: #fef3c7; color: #d97706;"><i class="far fa-clock"></i></div>
                <div class="kpi-info">
                    <span class="kpi-title">{{ __('main.total_training_hours') }}</span>
                    <span class="kpi-value">24,500</span>
                </div>
            </div>
            <div class="kpi-trend-row">
                <span class="kpi-trend up"><i class="fas fa-arrow-up"></i> 12.5%</span>
                <span>vs Apr 1 - Apr 30</span>
            </div>
        </div>

        <!-- Avg Completion Rate -->
        <div class="kpi-card highlight-border">
            <div class="kpi-top">
                <div class="kpi-icon" style="background: #f3e8ff; color: #9333ea;"><i class="far fa-check-circle"></i></div>
                <div class="kpi-info">
                    <span class="kpi-title">{{ __('main.avg_completion_rate') }}</span>
                    <span class="kpi-value">82%</span>
                </div>
            </div>
            <div class="kpi-trend-row">
                <span class="kpi-trend up"><i class="fas fa-arrow-up"></i> 2.8%</span>
                <span>vs Apr 1 - Apr 30</span>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="charts-container">
        <div class="chart-tabs-wrapper">
            <div class="chart-tabs">
                <button class="chart-tab active" id="tabEngagement" onclick="toggleChartTabs('engagement')">{{ __('main.engagement') }}</button>
                <button class="chart-tab" id="tabActivation" onclick="toggleChartTabs('activation')">{{ __('main.activation') }}</button>
            </div>
        </div>

        <div class="charts-grid" id="chartsGrid">
            <div class="chart-box" id="engagementBox">
                <div class="chart-header">
                    <select class="chart-select"><option>{{ __('main.this_month') }}</option></select>
                    <select class="chart-select"><option>{{ __('main.all_learners') }}</option></select>
                </div>
                <div style="position: relative; height: 300px; width: 100%;">
                    <canvas id="engagementChart"></canvas>
                </div>
            </div>

            <div class="chart-box" id="activationBox" style="display: none;">
                <div class="chart-header" style="justify-content: flex-end;">
                    <select class="chart-select"><option>{{ __('main.this_month') }}</option></select>
                </div>
                <div style="position: relative; height: 300px; width: 100%;">
                    <canvas id="activationChart"></canvas>
                </div>
                <div class="chart-footer">
                    {{ __('main.showing_comparison') }}
                </div>
            </div>
        </div>
    </div>

    <!-- Leaderboard -->
    <div class="leaderboard-card">
        <div class="leaderboard-header">
            <div class="leaderboard-title">
                {{ __('main.leaderboard') }} <i class="far fa-info-circle text-muted" style="font-size: 14px;"></i>
            </div>
            <div class="leaderboard-actions">
                <div class="toggle-group">
                    <button class="toggle-btn active" id="btnTop" onclick="toggleTopLeast('top')">{{ __('main.top') }}</button>
                    <button class="toggle-btn" id="btnLeast" onclick="toggleTopLeast('least')">{{ __('main.least') }}</button>
                </div>
                <div class="sort-by-wrap">
                    <span>{{ __('main.sort_by') }}</span>
                    <select class="sort-by-select" onchange="sortTable(this)">
                        <option value="Active Learners">{{ __('main.active_learners') }}</option>
                        <option value="Engagement">{{ __('main.engagement') }}</option>
                        <option value="Training Hours">{{ __('main.total_training_hours') }}</option>
                        <option value="Rating">{{ __('main.avg_courses_rating') }}</option>
                    </select>
                </div>
            </div>
        </div>

        <table class="table" id="leaderboardTable">
            <thead>
                <tr>
                    <th style="width: 40px;">#</th>
                    <th>{{ __('main.branch') }}</th>
                    <th>{{ __('main.active_learners') }} <i class="fas fa-sort" style="color:#d1d5db; margin-left:4px;"></i></th>
                    <th>{{ __('main.engagement') }} % <i class="fas fa-sort" style="color:#d1d5db; margin-left:4px;"></i></th>
                    <th>{{ __('main.total_training_hours') }} <i class="fas fa-sort" style="color:#d1d5db; margin-left:4px;"></i></th>
                    <th>{{ __('main.avg_courses_rating') }} <i class="fas fa-sort" style="color:#d1d5db; margin-left:4px;"></i></th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="color: #6b7280;">1</td>
                    <td>
                        <div class="sector-col">
                            <i class="fas fa-desktop sector-icon"></i>
                            <span>Riyadh HQ</span>
                        </div>
                    </td>
                    <td>1,245</td>
                    <td>
                        85%
                        <div class="progress-bar-bg">
                            <div class="progress-bar-fill" style="width: 85%"></div>
                        </div>
                    </td>
                    <td>12,500</td>
                    <td>4.8 <i class="fas fa-star rating-star"></i></td>
                </tr>
                <tr>
                    <td style="color: #6b7280;">2</td>
                    <td>
                        <div class="sector-col">
                            <i class="fas fa-desktop sector-icon"></i>
                            <span>Jeddah Branch</span>
                        </div>
                    </td>
                    <td>890</td>
                    <td>
                        72%
                        <div class="progress-bar-bg">
                            <div class="progress-bar-fill" style="width: 72%"></div>
                        </div>
                    </td>
                    <td>8,200</td>
                    <td>4.5 <i class="fas fa-star rating-star"></i></td>
                </tr>
                <tr>
                    <td style="color: #6b7280;">3</td>
                    <td>
                        <div class="sector-col">
                            <i class="fas fa-desktop sector-icon"></i>
                            <span>Dammam Office</span>
                        </div>
                    </td>
                    <td>650</td>
                    <td>
                        68%
                        <div class="progress-bar-bg">
                            <div class="progress-bar-fill" style="width: 68%"></div>
                        </div>
                    </td>
                    <td>5,400</td>
                    <td>4.2 <i class="fas fa-star rating-star"></i></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts_bottom')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const chartLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'];
    
    const engageConfig = {
        type: 'line',
        data: {
            labels: chartLabels,
            datasets: [
                {
                    label: 'Active Learners',
                    data: [150, 200, 250, 220, 300, 350, 400],
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37,99,235,0.10)',
                    fill: true,
                    borderWidth: 2,
                    pointBackgroundColor: '#2563eb',
                    pointRadius: 3
                },
                {
                    label: 'Inactive Learners',
                    data: [80, 70, 60, 50, 45, 40, 30],
                    borderColor: '#9ca3af',
                    borderDash: [5, 5],
                    fill: false,
                    borderWidth: 2,
                    pointBackgroundColor: '#9ca3af',
                    pointRadius: 3
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'top', labels: { usePointStyle: true, boxWidth: 6, font: { family: "'Inter', sans-serif", size: 12 } } } },
            scales: {
                y: { beginAtZero: true, grid: { borderDash: [4, 4], color: '#f3f4f6' }, border: { display: false } },
                x: { grid: { display: false }, border: { display: false } }
            },
            elements: { line: { tension: 0.4 } }
        }
    };

    const actConfig = {
        type: 'line',
        data: {
            labels: chartLabels,
            datasets: [
                {
                    label: 'Activated Users',
                    data: [100, 150, 200, 250, 280, 310, 350],
                    borderColor: '#7c3aed',
                    fill: false,
                    borderWidth: 2,
                    pointBackgroundColor: '#7c3aed',
                    pointRadius: 3
                },
                {
                    label: 'Invited Users',
                    data: [50, 40, 30, 20, 10, 5, 0],
                    borderColor: '#9ca3af',
                    borderDash: [5, 5],
                    fill: false,
                    borderWidth: 2,
                    pointBackgroundColor: '#9ca3af',
                    pointRadius: 3
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'top', labels: { usePointStyle: true, boxWidth: 6, font: { family: "'Inter', sans-serif", size: 12 } } } },
            scales: {
                y: { beginAtZero: true, grid: { borderDash: [4, 4], color: '#f3f4f6' }, border: { display: false } },
                x: { grid: { display: false }, border: { display: false } }
            },
            elements: { line: { tension: 0.4 } }
        }
    };

    let engagementChartInstance = null;
    let activationChartInstance  = null;

    function createEngagementOnly() {
        if (engagementChartInstance) { engagementChartInstance.destroy(); }
        if (activationChartInstance)  { activationChartInstance.destroy(); }
        engagementChartInstance = new Chart(document.getElementById('engagementChart'), engageConfig);
    }

    function createActivationOnly() {
        if (engagementChartInstance) { engagementChartInstance.destroy(); }
        if (activationChartInstance)  { activationChartInstance.destroy(); }
        activationChartInstance = new Chart(document.getElementById('activationChart'), actConfig);
    }

    createEngagementOnly();

    let activeChartTab = 'engagement';

    window.toggleChartTabs = function(type) {
        if (activeChartTab === type) return;

        const tabEngagement = document.getElementById('tabEngagement');
        const tabActivation = document.getElementById('tabActivation');
        const engagementBox = document.getElementById('engagementBox');
        const activationBox = document.getElementById('activationBox');

        activeChartTab = type;
        
        if (type === 'engagement') {
            tabEngagement.classList.add('active');
            tabActivation.classList.remove('active');
            activationBox.style.display = 'none';
            engagementBox.style.display = '';
            setTimeout(createEngagementOnly, 60);
        } else {
            tabActivation.classList.add('active');
            tabEngagement.classList.remove('active');
            engagementBox.style.display = 'none';
            activationBox.style.display = '';
            setTimeout(createActivationOnly, 60);
        }
    };

    window.toggleTopLeast = function(type) {
        let isCurrentlyTop = document.getElementById('btnTop').classList.contains('active');
        if ((type === 'top' && isCurrentlyTop) || (type === 'least' && !isCurrentlyTop)) return;

        document.getElementById('btnTop').classList.remove('active');
        document.getElementById('btnLeast').classList.remove('active');
        
        if (type === 'top') { document.getElementById('btnTop').classList.add('active'); } 
        else { document.getElementById('btnLeast').classList.add('active'); }

        let select = document.querySelector('.sort-by-select');
        window.sortTable(select);
    };

    window.sortTable = function(select) {
        let sortIndex = 2;
        if (select.value === 'Engagement') sortIndex = 3;
        else if (select.value === 'Training Hours') sortIndex = 4;
        else if (select.value === 'Rating') sortIndex = 5;

        let tbody = document.querySelector('#leaderboardTable tbody');
        let rows = Array.from(tbody.querySelectorAll('tr'));
        
        rows.sort((a, b) => {
            let valA = parseFloat(a.children[sortIndex].textContent.replace(/[^0-9.-]+/g,"")) || 0;
            let valB = parseFloat(b.children[sortIndex].textContent.replace(/[^0-9.-]+/g,"")) || 0;
            let isTop = document.getElementById('btnTop').classList.contains('active');
            return isTop ? (valB - valA) : (valA - valB);
        });

        tbody.innerHTML = '';
        rows.forEach((row, index) => {
            row.children[0].textContent = index + 1;
            tbody.appendChild(row);
        });
    };
</script>
@endpush
