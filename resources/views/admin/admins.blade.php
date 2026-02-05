<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admins | BalikTag</title>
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
        }

        .sidebar a:hover {
            background: #f1f5f9;
        }

        .sidebar a.active {
            background: #e0f2fe;
            color: #0284c7;
        }

        /* Card */
        .content-card {
            border-radius: 18px;
            padding: 30px;
            background: white;
            border: 1px solid #e5e7eb;
        }

        /* Search */
        .search-box {
            max-width: 280px;
        }

        /* Table */
        .table th {
            font-size: 13px;
            text-transform: uppercase;
            color: #64748b;
        }

        .badge-status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
        }

        @media(max-width:768px) {
            .sidebar {
                display: none;
            }

            .search-box {
                max-width: 100%;
                width: 100%;
                margin-top: 10px;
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

                <nav class="d-flex flex-column gap-2">
                    <a href="{{ route('admin.dashboard') }}">
                        <i data-lucide="layout-dashboard"></i>
                        Dashboard
                    </a>

                    <a href="{{ route('admin.students') }}">
                        <i data-lucide="users"></i>
                        Students
                    </a>

                    <a href="{{ route('admin.items') }}">
                        <i data-lucide="package"></i>
                        Items
                    </a>

                    <a href="{{ route('admin.admins') }}" class="active">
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
                    <h1 class="fw-bold">Admins</h1>
                    <p class="text-muted">Manage administrator accounts</p>
                </div>

                <div class="content-card">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
                        <div>
                            <h4 class="fw-bold mb-0">All Admin Accounts</h4>
                            <small class="text-muted">List of system admins</small>
                        </div>
                        <div class="d-flex gap-2 flex-wrap">
                            <div class="search-box position-relative">
                                <input type="text" class="form-control ps-5 rounded-3" placeholder="Search admin...">
                                <span class="position-absolute top-50 start-0 translate-middle-y ms-3 text-muted">
                                    <i data-lucide="search" style="width:18px;"></i>
                                </span>
                            </div>
                            <button class="btn btn-primary rounded-3 px-4" data-bs-toggle="modal" data-bs-target="#addAdminModal">
                                <i data-lucide="plus" class="me-1"></i> Add Admin
                            </button>
                        </div>
                    </div>

                    <!-- Admin Table -->
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($admins as $admin)
                                <tr>
                                    <td>{{ $admin->name }}</td>
                                    <td>{{ $admin->email }}</td>
                                    <td>{{ $admin->role }}</td>
                                    <td>
                                        @if($admin->status === 'active')
                                            <span class="badge bg-success badge-status">Active</span>
                                        @else
                                            <span class="badge bg-danger badge-status">Inactive</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if($admin->admin_id !== auth('admin')->id())
                                            <!-- RESET PASSWORD -->
                                            <button class="btn btn-sm btn-outline-primary"
                                                    title="Reset Password"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#resetPasswordModal{{ $admin->admin_id }}">
                                                <i data-lucide="key"></i>
                                            </button>

                                            <!-- ACTIVATE / DEACTIVATE -->
                                            <form method="POST" action="{{ route('admin.admins.toggle', $admin->admin_id) }}" class="d-inline">
                                                @csrf
                                                @if($admin->status === 'active')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Deactivate Admin">
                                                        <i data-lucide="user-x"></i>
                                                    </button>
                                                @else
                                                    <button type="submit" class="btn btn-sm btn-outline-success" title="Activate Admin">
                                                        <i data-lucide="user-check"></i>
                                                    </button>
                                                @endif
                                            </form>
                                        @else
                                            <span class="text-muted small d-inline-flex align-items-center gap-1">
                                                <i data-lucide="shield-check" style="width:14px;"></i> You
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-5">No admin accounts found</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Reset Password Modals -->
                @foreach($admins as $admin)
                @if($admin->admin_id !== auth('admin')->id())
                <div class="modal fade" id="resetPasswordModal{{ $admin->admin_id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <form method="POST" action="{{ route('admin.admins.reset', $admin->admin_id) }}" class="modal-content">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title d-flex align-items-center gap-2">
                                    <i data-lucide="key"></i> Reset Password
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <input type="password" name="new_password" class="form-control" placeholder="New password" minlength="6" required>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary">Reset Password</button>
                            </div>
                        </form>
                    </div>
                </div>
                @endif
                @endforeach

                <!-- Add Admin Modal -->
                <div class="modal fade" id="addAdminModal">
                    <div class="modal-dialog">
                        <form method="POST" action="{{ route('admin.admins.store') }}" class="modal-content">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title">Add New Admin</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <input type="text" name="name" class="form-control mb-3" placeholder="Full Name" required>
                                <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
                                <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
                                <select name="role" class="form-control" required>
                                    <option value="Admin">Admin</option>
                                    <option value="Super Admin">Super Admin</option>
                                </select>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary">Create Admin</button>
                            </div>
                        </form>
                    </div>
                </div>

            </main>
        </div>


        <!-- Add Admin Modal -->
        <div class="modal fade" id="addAdminModal">
            <div class="modal-dialog">
                <form method="POST"
                    action="{{ route('admin.admins.store') }}"
                    class="modal-content">
                    @csrf

                    <div class="modal-header">
                        <h5 class="modal-title">Add New Admin</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">

                        <input type="text" name="name" class="form-control mb-3" placeholder="Full Name" required>

                        <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>

                        <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

                        <select name="role" class="form-control" required>
                            <option value="Admin">Admin</option>
                            <option value="Super Admin">Super Admin</option>
                        </select>

                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button class="btn btn-primary">Create Admin</button>
                    </div>

                </form>
            </div>
        </div>


        <!-- Bootstrap -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

        <script>
            lucide.createIcons();
        </script>
    </body>
</html>
