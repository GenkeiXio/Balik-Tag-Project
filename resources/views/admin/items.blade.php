<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Items | BalikTag</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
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

        /* Card Container */
        .content-card {
            border-radius: 18px;
            padding: 30px;
            background: white;
            border: 1px solid #e5e7eb;
            min-height: 400px;
        }

        /* Search */
        .search-box {
            max-width: 280px;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            color: #64748b;
            margin-top: 100px;
            font-size: 16px;
        }

        @media(max-width: 768px) {
            .sidebar {
                display: none;
            }

            .search-box {
                width: 100%;
                max-width: 100%;
                margin-top: 15px;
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

            <!-- Links -->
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
        <div class="mb-4">
            <h1 class="fw-bold">Items</h1>
            <p class="text-muted">Manage registered items and their status</p>
        </div>

        <div class="content-card">

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
                <div>
                    <h4 class="fw-bold mb-0">All Items</h4>
                    <small class="text-muted">{{ $items->count() }} items in system</small>
                </div>

                <div class="search-box position-relative">
                    <input type="text" id="itemSearch" class="form-control ps-5 rounded-3" placeholder="Search by item type...">
                    <span class="position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"><i data-lucide="search" style="width:18px;"></i></span>
                </div>
            </div>

            @if($items->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle" id="itemsTable">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Item Type</th>
                                <th>Brand</th>
                                <th>Model</th>
                                <th>Color</th>
                                <th>Status</th>
                                <th>Registered At</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($items as $item)
                                <tr>
                                    <td>{{ $item->student->name }}</td>
                                    <td>{{ $item->item_type }}</td>
                                    <td>{{ $item->brand }}</td>
                                    <td>{{ $item->model }}</td>
                                    <td>{{ $item->color }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('admin.items.updateStatus', $item->item_id) }}">
                                            @csrf
                                            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                                <option value="registered" {{ $item->status === 'registered' ? 'selected' : '' }}>Registered</option>
                                                <option value="lost" {{ $item->status === 'lost' ? 'selected' : '' }}>Lost</option>
                                                <option value="found" {{ $item->status === 'found' ? 'selected' : '' }}>Found</option>
                                                <option value="returned" {{ $item->status === 'returned' ? 'selected' : '' }}>Returned</option>
                                            </select>
                                        </form>
                                    </td>
                                    <td>{{ $item->created_at->format('M d, Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">No items registered yet</div>
            @endif

        </div>
    </main>
    </div>


    <!-- Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        lucide.createIcons();

        // Search Filter
        document.getElementById('itemSearch').addEventListener('input', function() {
            const query = this.value.toLowerCase();
            const rows = document.querySelectorAll('#itemsTable tbody tr');
            rows.forEach(row => {
                const type = row.cells[1].textContent.toLowerCase();
                row.style.display = type.includes(query) ? '' : 'none';
            });
        });
    </script>

    </body>
</html>
