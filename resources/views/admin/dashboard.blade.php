<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | BalikTag</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body {
            background: #f8fafc;
            font-family: "Inter", sans-serif;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #ffffff;
            border-right: 1px solid #e5e7eb;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 15px;
            border-radius: 10px;
            text-decoration: none;
            color: #334155;
            font-weight: 500;
            transition: 0.2s;
        }

        .sidebar a:hover {
            background: #f1f5f9;
        }

        .sidebar a.active {
            background: #e0f2fe;
            color: #0284c7;
        }

        /* Cards */
        .stat-card {
            border-radius: 16px;
            padding: 20px;
            background: white;
            border: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .icon-box {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }

        .overview-card {
            border-radius: 16px;
            padding: 25px;
            background: white;
            border: 1px solid #e5e7eb;
        }

        .status-box {
            background: #f8fafc;
            border-radius: 14px;
            padding: 18px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .status-icon {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        @media(max-width: 768px) {
            .sidebar {
                display: none;
            }
        }
    </style>
</head>
    <body>

    <div class="d-flex">

        <!-- SIDEBAR -->
        <aside class="sidebar p-4">

            <!-- Logo -->
            <div class="d-flex align-items-center gap-2 mb-4">
                <div class="bg-primary text-white rounded-circle p-2">
                    <i data-lucide="box"></i>
                </div>
                <h5 class="fw-bold mb-0">BalikTag</h5>
            </div>

            <p class="text-uppercase small text-muted mb-3">Navigation</p>

            <!-- Menu -->
            <nav class="d-flex flex-column gap-2">
                <a href="{{ route('admin.dashboard') }}"
                    class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i data-lucide="layout-dashboard"></i>
                    Dashboard
                </a>


                <a href="{{ route('admin.students') }}"
                    class="{{ request()->routeIs('admin.students') ? 'active' : '' }}">
                    <i data-lucide="users"></i>
                    Students
                </a>

                <a href="{{ route('admin.items') }}"
                    class="{{ request()->routeIs('admin.items') ? 'active' : '' }}">
                    <i data-lucide="package"></i>
                    Items
                </a>

                <a href="{{ route('admin.admins') }}"
                    class="{{ request()->routeIs('admin.admins') ? 'active' : '' }}">
                    <i data-lucide="shield"></i>
                    Admins
                </a>
            </nav>

            <!-- User -->
            <div class="mt-auto pt-5">
                <p class="mb-1 fw-semibold">{{ auth('admin')->user()->email }}</p>
                <small class="text-muted">Administrator</small>

                <form method="POST" action="{{ route('admin.logout') }}" class="mt-3">
                    @csrf
                    <button class="btn btn-light w-100 text-start rounded-3">
                        <i data-lucide="log-out" class="me-2"></i>
                        Sign Out
                    </button>
                </form>
            </div>
        </aside>


        <!-- MAIN CONTENT -->
        <main class="flex-fill p-4 p-md-5">

            <!-- Header -->
            <div class="mb-4">
                <h2 class="fw-bold">Dashboard</h2>
                <p class="text-muted mb-0">
                    Welcome back! Here's an overview of your BalikTag system.
                </p>
            </div>

            <!-- Stat Cards -->
            <div class="row g-4 mb-4">
                <div class="col-md-3 col-sm-6">
                    <div class="stat-card">
                        <div>
                            <small class="text-muted">Total Students</small>
                            <h3 class="fw-bold mb-0">{{ $totalStudents }}</h3>
                            <small class="text-muted">Registered students</small>
                        </div>
                        <div class="icon-box bg-primary">
                            <i data-lucide="graduation-cap"></i>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="stat-card">
                        <div>
                            <small class="text-muted">Total Items</small>
                            <h3 class="fw-bold mb-0">{{ $totalItems }}</h3>
                            <small class="text-muted">Items in system</small>
                        </div>
                        <div class="icon-box bg-purple" style="background:#8b5cf6;">
                            <i data-lucide="package"></i>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="stat-card">
                        <div>
                            <small class="text-muted">Lost Items</small>
                            <h3 class="fw-bold mb-0">{{ $lostItems }}</h3>
                            <small class="text-muted">Currently lost</small>
                        </div>
                        <div class="icon-box bg-danger">
                            <i data-lucide="search"></i>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="stat-card">
                        <div>
                            <small class="text-muted">Admins</small>
                            <h3 class="fw-bold mb-0">{{ $totalAdmins }}</h3>
                            <small class="text-muted">Active administrators</small>
                        </div>
                        <div class="icon-box bg-success">
                            <i data-lucide="shield-check"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Item Status Overview -->
            <div class="overview-card mb-5">
                <h5 class="fw-bold mb-4">Item Status Overview</h5>

                <div class="row g-3">
                    <div class="col-md-3 col-sm-6">
                        <div class="status-box">
                            <div class="status-icon bg-info text-white">
                                <i data-lucide="clock"></i>
                            </div>
                            <div>
                                <h5 class="mb-0 fw-bold">{{ $itemStatus['registered'] }}</h5>
                                <small class="text-muted">Registered</small>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-6">
                        <div class="status-box">
                            <div class="status-icon bg-danger text-white">
                                <i data-lucide="search"></i>
                            </div>
                            <div>
                                <h5 class="mb-0 fw-bold">{{ $itemStatus['lost'] }}</h5>
                                <small class="text-muted">Lost</small>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-6">
                        <div class="status-box">
                            <div class="status-icon bg-success text-white">
                                <i data-lucide="check-circle"></i>
                            </div>
                            <div>
                                <h5 class="mb-0 fw-bold">{{ $itemStatus['found'] }}</h5>
                                <small class="text-muted">Found</small>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-6">
                        <div class="status-box">
                            <div class="status-icon bg-primary text-white">
                                <i data-lucide="rotate-ccw"></i>
                            </div>
                            <div>
                                <h5 class="mb-0 fw-bold">{{ $itemStatus['returned'] }}</h5>
                                <small class="text-muted">Returned</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Item Status Yearly/Quarterly/Monthly Chart --> 
            <div class="overview-card"> 
                <h5 class="fw-bold mb-4">Item Status Report</h5> 
                <!-- Dropdown --> 
                <div class="mb-3 text-end"> 
                    <select id="chartPeriod" class="form-select w-auto d-inline"> 
                        <option value="monthly">Monthly (current month)</option> 
                        <option value="quarterly">Quarterly</option> 
                        <option value="yearly" selected>Yearly</option> 
                    </select> 
                </div> 
                    <canvas id="itemStatusChart" height="120"></canvas> 
            </div>

            <!-- Item Status Yearly Chart -->
            <div class="overview-card">
                <h5 class="fw-bold mb-4">Item Status Yearly Report</h5>
                <canvas id="itemStatusChart" height="120"></canvas>
            </div>
        </main>
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        lucide.createIcons();

        const ctx = document.getElementById('itemStatusChart').getContext('2d');

        const chartData = {
            monthly: @json($monthlyData),
            quarterly: @json($quarterlyData),
            yearly: @json($yearlyData)
        };

        const daysInMonth = new Date().getDate(); // current month days

        const labelsYearly = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
        const labelsQuarterly = ['Q1','Q2','Q3','Q4'];
        const labelsMonthly = Array.from({length: daysInMonth}, (_, i) => i+1);

        let chart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labelsYearly,
                datasets: [
                    {
                        label: 'Registered',
                        data: chartData.yearly.registered,
                        borderColor: '#3b82f6',
                        backgroundColor: '#3b82f6',
                        tension: 0.3,
                        fill: false
                    },
                    {
                        label: 'Lost',
                        data: chartData.yearly.lost,
                        borderColor: '#ef4444',
                        backgroundColor: '#ef4444',
                        tension: 0.3,
                        fill: false
                    },
                    {
                        label: 'Found',
                        data: chartData.yearly.found,
                        borderColor: '#10b981',
                        backgroundColor: '#10b981',
                        tension: 0.3,
                        fill: false
                    },
                    {
                        label: 'Returned',
                        data: chartData.yearly.returned,
                        borderColor: '#6366f1',
                        backgroundColor: '#6366f1',
                        tension: 0.3,
                        fill: false
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: { legend: { position: 'top' } },
                scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
            }
        });

        // Change period
        document.getElementById('chartPeriod').addEventListener('change', function() {
            const period = this.value;
            if(period === 'yearly'){
                chart.data.labels = labelsYearly;
            } else if(period === 'quarterly'){
                chart.data.labels = labelsQuarterly;
            } else {
                chart.data.labels = labelsMonthly;
            }

            chart.data.datasets[0].data = chartData[period].registered;
            chart.data.datasets[1].data = chartData[period].lost;
            chart.data.datasets[2].data = chartData[period].found;
            chart.data.datasets[3].data = chartData[period].returned;

            chart.update();
        });
    </script>
    </body>
</html>
