<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login | BalikTag</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
    <body class="bg-light">
        <div class="min-vh-100 d-flex align-items-center justify-content-center position-relative">

            <!-- Back to Home -->
            <a href="{{ url('/') }}"
            class="position-absolute top-0 start-0 m-4 d-flex align-items-center gap-2 text-decoration-none text-muted">
                <i data-lucide="arrow-left" style="width:18px;height:18px;"></i>
                <span>Back to Home</span>
            </a>

            <!-- Login Card -->
            <div class="bg-white rounded-4 shadow-sm p-4 p-md-5"
                style="width:100%; max-width:420px;">

                <!-- Icon -->
                <div class="d-flex justify-content-center mb-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                        style="width:56px;height:56px;background:#eef2ff;">
                        <i data-lucide="lock"
                        style="width:24px;height:24px;color:#1d4ed8;"></i>
                    </div>
                </div>

                <!-- Title -->
                <h4 class="fw-bold text-center mb-1">Admin Login</h4>
                <p class="text-muted text-center mb-4">
                    Sign in to access the admin dashboard
                </p>

                <!-- Form (UI only) -->
                <form method="POST" action="{{ route('admin.login.submit') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-medium">Email</label>
                        <input
                            type="email"
                            name="email"
                            class="form-control form-control-lg"
                            placeholder="admin@example.com"
                            required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-medium">Password</label>
                        <input
                            type="password"
                            name="password"
                            class="form-control form-control-lg"
                            placeholder="••••••••"
                            required>
                    </div>

                    <button type="submit"
                        class="btn btn-primary btn-lg w-100 rounded-3"
                        style="background:#0b3b8c;border:none;">
                        Sign In
                    </button>
                </form>
            </div>

            @if(session('deactivated'))
                <!-- Deactivated Modal -->
                <div class="modal fade" id="deactivatedModal" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Account Deactivated</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <p>{{ session('deactivated') }}</p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <script>
            lucide.createIcons();

            window.addEventListener('DOMContentLoaded', () => {
                let deactivatedModal = new bootstrap.Modal(document.getElementById('deactivatedModal'));
                deactivatedModal.show();
            });
        </script>
    </body>
</html>
